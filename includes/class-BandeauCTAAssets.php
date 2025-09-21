<?php

class BandeauCTAAssets {
    public function init() {
        add_action('wp_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    public function enqueue_assets() {
        wp_enqueue_style('bandeau-cta-style', plugin_dir_url(__FILE__) . '../assets/bandeau-cta.css');
        wp_enqueue_script('bandeau-cta-script', plugin_dir_url(__FILE__) . '../assets/bandeau-cta.js', [], '1.0.0', true);
    }
}
