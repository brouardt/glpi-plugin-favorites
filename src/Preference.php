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
use CommonGLPI;
use Glpi\Application\View\TemplateRenderer;
use Session;
use Toolbox;

if (!defined('GLPI_ROOT')) {
    die("Sorry. You can't access directly to this file");
}

class Preference extends CommonDBTM
{
    public static string $rightname = PLUGIN_FAVORITES_RIGHTS;

    public bool $can_be_translated = true;


    /**
     * @param int $nb
     * @return string
     */
    public static function getTypeName($nb = 0): string
    {
        return __s('Favorites', PLUGIN_FAVORITES);
    }

    /**
     * @return string
     */
    public static function getIcon(): string
    {
        return 'ti ti-heart';
    }

    /**
     * @return void
     */
    public static function showPreferences(): void
    {
        $preference = self::getPreferences();

        if ($preference) {
            $types = json_decode($preference['types'] ?? '[]', true);
            $preference['types'] = is_array($types) ? $types : [];
            $mode = 'update';
        } else {
            $preference['id'] = Session::getLoginUserID();
            $preference['types'] = [];
            $preference['always_in_first'] = 1;
            $preference['disable_additive_ticket_menu'] = 0;
            $mode = 'add';
        }

        $can_edit = self::canCreate() || self::canUpdate();

        // compose multiple choice menu
        $menu = $_SESSION['glpimenu'] ?? [];
        $list = [];
        foreach ($menu as $item => $object) {
            if (!empty($object['types'])) {
                foreach ($object['types'] as $type) {
                    if (!empty($type)
                        && isset($object['content'][strtolower($type)]['title'])
                        && !empty($object['content'][strtolower($type)]['title'])
                    ) {
                        $list[$object['title']][$type] = $object['content'][strtolower($type)]['title'];
                    }
                }
            }
        }

        TemplateRenderer::getInstance()->display('@favorites/preference.html.twig', [
            'action' => Toolbox::getItemTypeFormURL(self::class),
            'preference' => $preference,
            'menus' => $list,
            'mode' => $mode,
            'can_edit' => $can_edit,
        ]);
    }


    /**
     * @param CommonGLPI $item
     * @param int $withtemplate
     * @return string
     */
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = 0): string
    {
        if ($item instanceof \Preference) {
            return self::createTabEntry(self::getTypeName(), 0, $item::getType(), self::getIcon());
        }
        return '';
    }

    /**
     * @param CommonGLPI $item
     * @param int $tabnum
     * @param int $withtemplate
     * @return true
     */
    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = 0): bool
    {
        if ($item instanceof \Preference) {
            self::showPreferences();
        }

        return true;
    }

    /**
     * @return array|false
     */
    public static function getPreferences(): array|false
    {
        global $DB;

        return $DB->request([
            'SELECT' => ['id', 'types', 'always_in_first', 'disable_additive_ticket_menu'],
            'FROM' => self::getTable(),
            'WHERE' => ['id' => Session::getLoginUserID()],
        ])->current();
    }

    /**
     * @param $input
     * @return array|bool
     */
    private function preparePreferencesInput($input): array|bool
    {
        if (!is_array($input)) {
            return false;
        }

        if (isset($input['types'])) {
            $types = is_array($input['types']) ? $input['types'] : [];
            $types = array_values(array_filter($types, 'is_string'));
            $input['types'] = json_encode($types, JSON_INVALID_UTF8_SUBSTITUTE) ?: '[]';
        }

        return $input;
    }

    /**
     * @param $input
     * @return array|bool
     */
    public function prepareInputForAdd($input): array|bool
    {
        return $this->preparePreferencesInput($input);
    }

    /**
     * @param $input
     * @return array|bool
     */
    public function prepareInputForUpdate($input): array|bool
    {
        return $this->preparePreferencesInput($input);
    }

}
