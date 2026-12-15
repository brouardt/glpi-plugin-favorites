<?php

/**
 * -------------------------------------------------------------------------
 * Favorites plugin for GLPI
 * -------------------------------------------------------------------------
 *
 * LICENSE
 *
 * This file is part of Favorites.
 *
 * Favorites is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 3 of the License, or
 * (at your option) any later version.
 *
 * Favorites is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Favorites. If not, see <http://www.gnu.org/licenses/>.
 * -------------------------------------------------------------------------
 * @copyright Copyright (C) 2026 by the favorites plugin team.
 * @license   GPLv3 https://www.gnu.org/licenses/gpl-3.0.html
 * @link      https://github.com/brouardt/glpi-plugin-favorites
 * -------------------------------------------------------------------------
 */

require_once dirname(__DIR__, 3) . '/inc/includes.php';

Session::checkRight('profile', UPDATE);

$profile = new \Profile();

//Save profile
if (isset($_POST['update'], $_POST['id'])) {
    $profile->check($_POST['id'], UPDATE);
    $profile->update($_POST);
}

Html::back();
