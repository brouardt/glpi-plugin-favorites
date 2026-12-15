<?php

/**
 * -------------------------------------------------------------------------
 * favorites plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * GPLv3 License
 *
 * Copyright (C) 2026  Thierry Brouard
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2026 by the favorites plugin team.
 * @license   GPL-3.0 https://opensource.org/license/gpl-3.0
 * @link      https://github.com/brouardt/glpi-plugin-favorites
 * -------------------------------------------------------------------------
 */

namespace GlpiPlugin\Favorites;

use CommonGLPI;
use Glpi\Application\View\TemplateRenderer;
use ProfileRight;
use Session;
use Toolbox;

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly to this file");
}

class Profile extends \Profile
{
    public static string $rightname = 'profile';

    /**
     * @param CommonGLPI $item
     * @param int $withtemplate
     * @return string
     */
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0): string
    {
        if ($item instanceof \Profile) {
            return self::createTabEntry(__s('Favorites', PLUGIN_FAVORITES));
        }

        return '';
    }

    /**
     * @return string
     */
    public static function getIcon(): string
    {
        return 'ti ti-heart';
    }

    /**
     * @param CommonGLPI $item
     * @param int $tabnum
     * @param int $withtemplate
     * @return bool
     */
    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0): bool
    {
        if (!$item instanceof \Profile || !self::canView()) {
            return false;
        }

        $profile = new \Profile();
        $profile->getFromDB($item->getID());

        TemplateRenderer::getInstance()->display('@favorites/profile.html.twig', [
            'action' => Toolbox::getItemTypeFormURL(self::class),
            'id' => $item->getID(),
            'profile' => $profile,
            'title' => __s('Favorites', PLUGIN_FAVORITES),
            'rights' => self::getAllRights(),
            'can_edit' => Session::haveRightsOr(self::$rightname, [CREATE, UPDATE, PURGE]),
        ]);

        return true;
    }

    /**
     * @return array
     */
    public static function getAllRights(): array
    {
        return [
            [
                'itemtype' => Preference::class,
                'label' => __s('Favorites', PLUGIN_FAVORITES),
                'field' => PLUGIN_FAVORITES_RIGHTS,
                'rights' => \Profile::getRightsFor(Preference::class)
            ]
        ];
    }

    /**
     * @param int $profile_id
     * @return void
     */
    public static function createFirstAccess(int $profile_id): void
    {
        self::addDefaultProfileInfos(
            $profile_id,
            [PLUGIN_FAVORITES_RIGHTS => (CREATE + READ + UPDATE + PURGE)],
            true
        );
    }

    /**
     * @param int $profiles_id
     * @param array $rights
     * @param bool $initialize_empty_rights
     * @return void
     */
    public static function addDefaultProfileInfos(
        int $profiles_id,
        array $rights,
        bool $initialize_empty_rights = false
    ): void
    {
        global $DB;

        $profileRight = new ProfileRight();

        foreach ($rights as $right => $value) {
            $existing_right = $DB->request([
                'SELECT' => ['id', 'rights'],
                'FROM' => ProfileRight::getTable(),
                'WHERE' => [
                    'profiles_id' => $profiles_id,
                    'name' => $right,
                ],
            ])->current();

            if ($existing_right === false) {
                $profileRight->add([
                    'profiles_id' => $profiles_id,
                    'name' => $right,
                    'rights' => $value,
                ]);
                $active_rights = $value;
            } elseif ($initialize_empty_rights && (int) $existing_right['rights'] === 0) {
                $active_rights = $DB->update(
                    ProfileRight::getTable(),
                    ['rights' => $value],
                    ['id' => $existing_right['id']]
                ) ? $value : $existing_right['rights'];
            } else {
                $active_rights = $existing_right['rights'];
            }

            if ((int) ($_SESSION['glpiactiveprofile']['id'] ?? 0) === $profiles_id) {
                $_SESSION['glpiactiveprofile'][$right] = $active_rights;
            }
        }
    }

    /**
     * Initialize profiles
     */
    public static function initProfile(): void
    {
        global $DB;

        // Ensure the plugin right exists in the profile-rights registry.
        foreach (self::getAllRights() as $data) {
            if ($DB->request([
                'SELECT' => 'id',
                'FROM' => ProfileRight::getTable(),
                'WHERE' => ['name' => $data['field']],
            ])->current() === false) {
                ProfileRight::addProfileRights([$data['field']]);
            }
        }

        $profile_id = $_SESSION['glpiactiveprofile']['id'] ?? null;
        if ($profile_id === null) {
            return;
        }

        $it = $DB->request([
            'FROM' => ProfileRight::getTable(),
            'WHERE' => [
                'profiles_id' => $profile_id,
                'name' => array_column(self::getAllRights(), 'field'),
            ],
        ]);
        foreach ($it as $prof) {
            $_SESSION['glpiactiveprofile'][$prof['name']] = $prof['rights'];
        }
    }

    /**
     * @return void
     */
    public static function removeRightsFromSession(): void
    {
        foreach (self::getAllRights() as $right) {
            if (isset($_SESSION['glpiactiveprofile'][$right['field']])) {
                unset($_SESSION['glpiactiveprofile'][$right['field']]);
            }
        }
    }
}
