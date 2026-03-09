<?php

// Initialization code for GLPI Asset Inventory Plugin

// Prevent direct access
if (!defined('GLPI_ROOT')) {
    die("Permission denied");
}

require_once 'config.php';  // Considering there is a configuration file

// Plugin initialization
function plugin_init_assetinventory() {
    global $PLUGIN_HOOKS;

    // Adding plugin's functionalities
    $PLUGIN_HOOKS['addDropdown']['assetinventory'] = 'plugin_item_addDropdown';
    $PLUGIN_HOOKS['configpage']['assetinventory'] = 'plugin_config_page'; // Registration of configuration page
}

// Register the plugin initialization function
plugin_init_assetinventory();

?>