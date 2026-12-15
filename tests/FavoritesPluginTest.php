<?php

namespace tests\units;

use CommonDBTM;
use Composer\Autoload\ClassLoader;
use GlpiPlugin\Favorites\Favorite;
use GlpiPlugin\Favorites\Preference;
use GlpiPlugin\Favorites\Profile;
use PHPUnit\Framework\TestCase;

class FavoritesMenuTestItem extends CommonDBTM
{
    public static function getMenuContent()
    {
        return [
            'favorites-test-item' => [
                'title' => 'Test item',
            ],
        ];
    }
}

final class FavoritesPluginTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        $plugin_dir = dirname(__DIR__);
        $glpi_root = dirname(__DIR__, 3);

        if (!defined('GLPI_ROOT')) {
            define('GLPI_ROOT', $glpi_root);
        }

        if (!defined('PLUGIN_FAVORITES_DIR')) {
            define('PLUGIN_FAVORITES_DIR', $plugin_dir);
        }

        /** @var ClassLoader $loader */
        $loader = require $glpi_root . '/vendor/autoload.php';
        $loader->addPsr4('GlpiPlugin\\Favorites\\', $plugin_dir . '/src');

        require_once $plugin_dir . '/setup.php';
    }

    public function testPluginSupportsGlpi12(): void
    {
        $requirements = plugin_version_favorites()['requirements']['glpi'];

        $this->assertSame('12.0.0', $requirements['min']);
        $this->assertSame('12.0.99', $requirements['max']);
    }

    public function testPluginClassesLoadAndNormalizePreferences(): void
    {
        $this->assertTrue(class_exists(Favorite::class));
        $this->assertTrue(class_exists(Preference::class));
        $this->assertTrue(class_exists(\GlpiPlugin\Favorites\Profile::class));

        $preference = new Preference();
        $prepared = $preference->prepareInputForAdd([
            'id' => 42,
            'types' => [FavoritesMenuTestItem::class],
        ]);

        $this->assertSame(42, $prepared['id']);
        $this->assertSame([FavoritesMenuTestItem::class], json_decode($prepared['types'], true));

        $prepared = $preference->prepareInputForUpdate(['types' => FavoritesMenuTestItem::class]);
        $this->assertSame([], json_decode($prepared['types'], true));
    }

    public function testExistingProfileRightsArePreserved(): void
    {
        $original_session = $_SESSION ?? null;
        global $DB;
        $original_db = $DB ?? null;

        $_SESSION['glpiactiveprofile']['id'] = 42;
        $DB = new class {
            public function request(array $criteria): object
            {
                return new class {
                    public function current(): array
                    {
                        return [
                            'id' => 1,
                            'rights' => READ,
                        ];
                    }
                };
            }
        };

        try {
            Profile::addDefaultProfileInfos(42, [PLUGIN_FAVORITES_RIGHTS => CREATE]);

            $this->assertSame(READ, $_SESSION['glpiactiveprofile'][PLUGIN_FAVORITES_RIGHTS]);
        } finally {
            if ($original_session === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $original_session;
            }

            if ($original_db === null) {
                unset($DB);
            } else {
                $DB = $original_db;
            }
        }
    }

    public function testFirstInstallInitializesNewProfileRight(): void
    {
        $original_session = $_SESSION ?? null;
        global $DB;
        $original_db = $DB ?? null;

        $_SESSION['glpiactiveprofile']['id'] = 42;
        $DB = new class {
            public array $updates = [];

            public function request(array $criteria): object
            {
                return new class {
                    public function current(): array
                    {
                        return [
                            'id' => 7,
                            'rights' => 0,
                        ];
                    }
                };
            }

            public function update(string $table, array $values, array $where): bool
            {
                $this->updates[] = [
                    'table' => $table,
                    'values' => $values,
                    'where' => $where,
                ];

                return true;
            }
        };

        try {
            Profile::createFirstAccess(42);
            $expected_rights = CREATE + READ + UPDATE + PURGE;

            $this->assertSame(
                [[
                    'table' => \ProfileRight::getTable(),
                    'values' => ['rights' => $expected_rights],
                    'where' => ['id' => 7],
                ]],
                $DB->updates
            );
            $this->assertSame($expected_rights, $_SESSION['glpiactiveprofile'][PLUGIN_FAVORITES_RIGHTS]);
        } finally {
            if ($original_session === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $original_session;
            }

            if ($original_db === null) {
                unset($DB);
            } else {
                $DB = $original_db;
            }
        }
    }

    public function testFavoritesMenuUsesStoredPreferencesAndPosition(): void
    {
        $original_session = $_SESSION ?? null;
        global $DB;
        $original_db = $DB ?? null;

        $_SESSION['glpiactiveprofile'][PLUGIN_FAVORITES_RIGHTS] = READ;
        $DB = new class {
            public function isReplica(): bool
            {
                return false;
            }

            public function request(array $criteria): object
            {
                return new class {
                    public function current(): array
                    {
                        return [
                            'id' => 42,
                            'types' => json_encode([FavoritesMenuTestItem::class]),
                            'always_in_first' => 1,
                            'disable_additive_ticket_menu' => 0,
                        ];
                    }
                };
            }
        };

        try {
            $menus = Favorite::redefineMenus([
                'assets' => [
                    'title' => 'Assets',
                ],
            ]);

            $this->assertSame(PLUGIN_FAVORITES, array_key_first($menus));
            $this->assertSame(
                [strtolower(FavoritesMenuTestItem::class) => ['favorites-test-item' => ['title' => 'Test item']]],
                $menus[PLUGIN_FAVORITES]['content']
            );
        } finally {
            if ($original_session === null) {
                unset($_SESSION);
            } else {
                $_SESSION = $original_session;
            }

            if ($original_db === null) {
                unset($DB);
            } else {
                $DB = $original_db;
            }
        }
    }

    public function testGlpi12FormsAndMigrationsUseCurrentConventions(): void
    {
        $plugin_dir = dirname(__DIR__);

        $preference_template = file_get_contents($plugin_dir . '/templates/preference.html.twig');
        $profile_template = file_get_contents($plugin_dir . '/templates/profile.html.twig');
        $hook = file_get_contents($plugin_dir . '/hook.php');
        $profile_form = file_get_contents($plugin_dir . '/front/profile.form.php');

        $this->assertStringNotContainsString('_glpi_csrf_token', $preference_template);
        $this->assertStringNotContainsString('_glpi_csrf_token', $profile_template);
        $this->assertStringNotContainsString('csrf_token()', $preference_template . $profile_template);
        $this->assertStringContainsString('$profile->check(', $profile_form);
        $this->assertStringContainsString(', UPDATE)', $profile_form);
        $this->assertStringContainsString('dropForeignKeyContraint', $hook);
        $this->assertStringContainsString('version_compare($current_version, \'1.0.7\', \'<\')', $hook);
        $this->assertStringNotContainsString('deleteDir(PLUGIN_FAVORITES_DIR)', $hook);
    }
}