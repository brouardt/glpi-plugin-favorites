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

use GlpiPlugin\Favorites\Preference;
use GlpiPlugin\Favorites\Profile;

/**
 * Plugin install process
 */
function plugin_favorites_install(): bool
{
    $config = new Config();
    $current = $config->getConfigurationValue(PLUGIN_FAVORITES_CONFIG, 'version');
    favorites_install_sql($current);

    Config::setConfigurationValues(PLUGIN_FAVORITES_CONFIG, ['version' => PLUGIN_FAVORITES_VERSION]);

    Profile::initProfile();
    $profile_id = $_SESSION['glpiactiveprofile']['id'] ?? null;
    if ($current === null && $profile_id !== null) {
        Profile::createFirstAccess((int) $profile_id);
    }

    return true;
}

/**
 * Plugin uninstall process
 */
function plugin_favorites_uninstall(): bool
{
    /** @var DBmysql $DB */
    global $DB;

    $config = new Config();
    $my_config = array_keys(Config::getConfigurationValues(PLUGIN_FAVORITES_CONFIG));
    $config->deleteConfigurationValues(PLUGIN_FAVORITES_CONFIG, $my_config);

    foreach (Profile::getAllRights() as $right) {
        ProfileRight::deleteProfileRights([$right['field']]);
    }

    $DB->dropTable(Preference::getTable(), true);

    return true;
}

/**
 * plugin_favorites_install_sql
 * @param string|null $current_version
 * @return void
 */
function favorites_install_sql(?string $current_version): void
{
    /** @var DBmysql $DB */
    global $DB;

    $current_version ??= '0.0.0';
    $table = Preference::getTable();

    if (!$DB->tableExists($table)) {
        $DB->runFile(PLUGIN_FAVORITES_DIR . '/scripts/sql/up-1.0.0.sql');
    }

    if ($DB->tableExists($table)) {
        $has_always_in_first = $DB->fieldExists($table, 'always_in_first');
        $has_disable_additive_ticket_menu = $DB->fieldExists($table, 'disable_additive_ticket_menu');

        if (!$has_always_in_first && !$has_disable_additive_ticket_menu) {
            $DB->runFile(PLUGIN_FAVORITES_DIR . '/scripts/sql/up-1.0.1.sql');
        } elseif ($has_always_in_first !== $has_disable_additive_ticket_menu) {
            $migration = new Migration(PLUGIN_FAVORITES_VERSION);
            if (!$has_always_in_first) {
                $migration->addField($table, 'always_in_first', 'bool', [
                    'value' => 1,
                    'after' => 'types',
                ]);
            }
            if (!$has_disable_additive_ticket_menu) {
                $migration->addField($table, 'disable_additive_ticket_menu', 'bool', [
                    'value' => 0,
                    'after' => 'always_in_first',
                ]);
            }
            $migration->executeMigration();
        }
    }

    if (version_compare($current_version, '1.0.7', '<')) {
        $migration = new Migration(PLUGIN_FAVORITES_VERSION);
        $migration->dropForeignKeyContraint($table, 'users_id');
        $migration->executeMigration();
    }
}
