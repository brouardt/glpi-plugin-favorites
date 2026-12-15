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

use CommonDBTM;

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly to this file");
}

class Favorite extends CommonDBTM
{
    public static string $rightname = PLUGIN_FAVORITES_RIGHTS;

    /**
     * @param int $nb
     * @return string
     */
    public static function getTypeName($nb = 0): string
    {
        return _n('Favorite', 'Favorites', $nb, PLUGIN_FAVORITES);
    }

    /**
     * @return string
     */
    public static function getMenuName(): string
    {
        return __s('Favorites', PLUGIN_FAVORITES);
    }

    /**
     * @return string
     */
    public static function getIcon(): string
    {
        return "ti ti-heart";
    }


    /**
     * @param array $menus
     * @return array
     */
    public static function redefineMenus(array $menus): array
    {
        if (self::canView()) {
            $preference = Preference::getPreferences();

            if (is_array($preference) && isset($preference['types'])) {

                $types = json_decode((string) ($preference['types'] ?? '[]'), true);
                if (!is_array($types)) {
                    $types = [];
                }

                $favorites_menu = [
                    PLUGIN_FAVORITES => [
                        'title' => self::getMenuName(),
                        'types' => $types,
                        'icon' => self::getIcon(),
                        'content' => [],
                    ],
                ];

                if (!empty($types)) {
                    foreach ($types as $type) {
                        if (!is_string($type)
                            || !class_exists($type)
                            || !is_a($type, CommonDBTM::class, true)
                            || !method_exists($type, 'getMenuContent')
                        ) {
                            continue;
                        }
                        $data = $type::getMenuContent();
                        if (!is_array($data)) {
                            continue;
                        }
                        if (
                            !empty($preference['disable_additive_ticket_menu'])
                            && array_key_exists('create_ticket', $data)
                            && isset($data['ticket'])
                        ) {
                            $data = $data['ticket'];
                        }
                        if (isset($data['is_multi_entries']) && $data['is_multi_entries']) {
                            $favorites_menu[PLUGIN_FAVORITES]['content'] += $data;
                        } else {
                            $favorites_menu[PLUGIN_FAVORITES]['content'][strtolower($type)] = $data;
                        }
                    }
                }

                if (!empty($preference['always_in_first'])) {
                    // return favorites menu always in first
                    $menus = $favorites_menu + $menus;
                } else {
                    $menus += $favorites_menu;
                }
            }
        }

        return $menus;
    }
}
