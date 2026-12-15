# Favorites

## Greffon favoris pour GLPI / Plugin favorites to GLPI

[![GLPI](https://img.shields.io/badge/GLPI-12.0.x-2c5a8c?logo=glpi&logoColor=white)](https://glpi-project.org)
[![PHP](https://img.shields.io/badge/PHP-8.3%2B-777BB4?logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/license-GPL%20v3%2B-blue.svg)](LICENSE)
[![Version](https://img.shields.io/badge/version-1.0.8-success.svg)](CHANGELOG.md)
[![AR / AZ / BE / BG / BN / CA / CZ / DA / DE / EL / EN / EO / ES / ET / FA / FI / FR / GL / HE / HI / HR / HU / ID / IS / IT / JA / KM / KO / LT / LV / MN / MS / NB / NL / NN / PL / PT / RO / RU / SK / SL / SQ / SR / SV / TH / TR / UK / VI / ZH](https://img.shields.io/badge/i18n-AR%20%2F%20AZ%20%2F%20BE%20%2F%20BG%20%2F%20BN%20%2F%20CA%20%2F%20CZ%20%2F%20DA%20%2F%20DE%20%2F%20EL%20%2F%20EN%20%2F%20EO%20%2F%20ES%20%2F%20ET%20%2F%20FA%20%2F%20FI%20%2F%20FR%20%2F%20GL%20%2F%20HE%20%2F%20HI%20%2F%20HR%20%2F%20HU%20%2F%20ID%20%2F%20IS%20%2F%20IT%20%2F%20JA%20%2F%20KM%20%2F%20KO%20%2F%20LT%20%2F%20LV%20%2F%20MN%20%2F%20MS%20%2F%20NB%20%2F%20NL%20%2F%20NN%20%2F%20PL%20%2F%20PT%20%2F%20RO%20%2F%20RU%20%2F%20SK%20%2F%20SL%20%2F%20SQ%20%2F%20SR%20%2F%20SV%20%2F%20TH%20%2F%20TR%20%2F%20UK%20%2F%20VI%20%2F%20ZH-informational.svg)](locales)

---

### Français

Ce plugin vous permet de gérer les favoris des menus les plus utilisés. Très utile pour les administrateurs qui voient tous les menus.
* Chaque utilisateur pourra depuis ses préférences, dans l'onglet "favoris", choisir les menus les plus utilisés.

#### 📦 Installation

2 méthodes :
1) Rendez-vous dans votre dossier plugins et tapez 
``git clone https://github.com/brouardt/glpi-plugin-favorites.git favorites`` [entrer]
2) Télécharger le dernière version ``https://github.com/brouardt/glpi-plugin-favorites/releases`` directement depuis GitHub, extraire l'archive, renommer le dossier en "favorites" et le glisser dans le dossier plugin de votre GLPI

#### ⚙️ Configuration
Pour ajouter ou supprimer des menus en favoris, il vous suffit de vous rendre dans vos préférences dans l'onglet Favoris et de sélectionner dans les menus à afficher ceux que vous préférez.  
Vous pouvez choisir de placer en premier le menu favoris ou de le laisser à la fin des autres menus.  
Vous pouvez choisir de supprimer le menu additionnel [Créer un ticket] du menu ticket.

#### 📄 Licence
Distribué sous licence **GPL v3**. Voir [LICENCE](LICENSE.md).

#### 🧑‍💻 Conventions de développement
Ce plugin cible GLPI 12 : classes PSR-4 sous `src/`, style PSR-12, accès aux données via les API GLPI et aucun `FOREIGN KEY` SQL. Les contrôles de droits sont effectués dans les formulaires. Références : [conventions de code GLPI](https://glpi-developer-documentation.readthedocs.io/en/master/codingstandards.html), [guide des plugins](https://glpi-developer-documentation.readthedocs.io/en/master/plugins/guidelines.html) et [tutoriel plugin](https://glpi-developer-documentation.readthedocs.io/en/master/plugins/tutorial.html).

#### 👤 Auteur
Développé par **brouardt**

Si ce plugin vous est utile, pensez à ⭐ le dépôt !

---

### English

This plugin lets you manage favorite for your most frequently used menus. Very useful for administrators who see all menus.
* Users will be able to select their most frequently used menus from their preferences, under the "Favorites" tab.

#### 📦 Install

2 methods
1) Reach your plugins folder et write
``git clone https://github.com/brouardt/glpi-plugin-favorites.git favorites`` [enter]
2) Download the latest release ``https://github.com/brouardt/glpi-plugin-favorites/releases`` directly from GitHub, extract the archive, rename the folder to "favorites" and move it into your GLPI plugins folder.

#### ⚙️ Configuration
To add or remove favorite menus, simply go to your preferences under the "Favorites" tab and select the menus you prefer to display.  
You can choose to place the "Favorites" menu first or leave it at the end of the other menus.  
You can choose to remove the [Create Ticket] option from the "Ticket" menu.

#### 📄 License
Distributed under **GPL v3** license. See [LICENSE](LICENSE.md).

#### 🧑‍💻 Development conventions
This plugin targets GLPI 12: PSR-4 classes in `src/`, PSR-12 style, GLPI database APIs, and no SQL `FOREIGN KEY` constraints. Form handlers enforce access rights. See the [GLPI coding standards](https://glpi-developer-documentation.readthedocs.io/en/master/codingstandards.html), [plugin guidelines](https://glpi-developer-documentation.readthedocs.io/en/master/plugins/guidelines.html), and [plugin tutorial](https://glpi-developer-documentation.readthedocs.io/en/master/plugins/tutorial.html).

#### 👤 Author
Developed by **brouardt**

If you find this plugin useful, consider ⭐ the repository!
