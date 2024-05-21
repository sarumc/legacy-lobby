<?php

namespace saru\lobby\utils;

use pocketmine\utils\TextFormat;

interface Languages {

    const FRENCH = [
        "WELCOME_TOAST_TITLE" => "Bienvenue sur Saru MC !",
        "WELCOME_TOAST_MESSAGE" => "Faîtes /rules pour prendre connaissance de notre règlement.",

        // UI //

        //Cosmetics
        "COSMETICS_MENU_TITLE" => TextFormat::AQUA . "-" . TextFormat::WHITE . " Cosmétiques " . TextFormat::AQUA,
        "COSMETICS_MENU_DESCRIPTION" => "Bienvenue sur notre réseau, ici vous pouvez customiser votre aventure.\n\nVous pourrez bientôt avoir plus d'informations sur ce menu.",
        "CAPES_BUTTON" => "Capes",

        //Lang
        "LANG_MENU_TITLE" => "§b- §fLang §b-",
        "LANG_MENU_DESCRIPTION" => "Choisissez votre langage sur le serveur",
        "FRENCH_BUTTON" => "Français",
        "ENGLISH_BUTTON" => "Anglais",

        //Navigator
        "NAVIGATOR_MENU_TITLE" => TextFormat::AQUA . "-" . TextFormat::WHITE . " §fServeurs " . TextFormat::AQUA,
        "NAVIGATOR_MENU_DESCRIPTION" => "Choisissez un serveur",

        //Settings
        "SETTINGS_MENU_TITLE" => "Customisez vos paramètres",
        "SCOREBOARD_TOGGLE" => "Scoreboard",
        "DARK_MOD_TOGGLE" => "Mode sombre",
    ];

    const ENGLISH = [
        "WELCOME_TOAST_TITLE" => "Welcome on our network !",
        "WELCOME_TOAST_MESSAGE" => "Type /rules before doing any actions on this server",

        // UI //

        //Cosmetics
        "COSMETICS_MENU_TITLE" => TextFormat::AQUA . "-" . TextFormat::WHITE . " Cosmetics " . TextFormat::AQUA,
        "COSMETICS_MENU_DESCRIPTION" => "Welcome to our network, here you can customize your adventure.\n\nYou can see soon more information about this menu.",
        "CAPES_BUTTON" => "Capes",

        //Lang
        "LANG_MENU_TITLE" => "§b- §fLang §b-",
        "LANG_MENU_DESCRIPTION" => "Choose your language on the server",
        "FRENCH_BUTTON" => "French",
        "ENGLISH_BUTTON" => "English",

        //Navigator
        "NAVIGATOR_MENU_TITLE" => TextFormat::AQUA . "-" . TextFormat::WHITE . " §fServers " . TextFormat::AQUA,
        "NAVIGATOR_MENU_DESCRIPTION" => "Choose a server",

        //Settings
        "SETTINGS_MENU_TITLE" => "Customize your settings",
        "SCOREBOARD_TOGGLE" => "Scoreboard",
        "DARK_MOD_TOGGLE" => "Dark mod",
    ];
}