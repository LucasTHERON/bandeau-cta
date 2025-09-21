<?php

/**
 * Plugin Name: Bandeau CTA
 * Description: Gestion du bandeau CTA qui s'affiche en haut du site
 * Version: 1.0.0
 * Author: Ydakar
 */

if ( ! defined('ABSPATH') ) exit;

// Auto-chargement simple
require_once plugin_dir_path(__FILE__) . 'includes/class-BandeauCTA.php';

// Initialiser le plugin
function run_bandeauCTA() {
    $plugin = new BandeauCTA();
    $plugin->run();
}

run_bandeauCTA();