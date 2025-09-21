<?php

class BandeauCTAAdmin {
    
    public function init() {
        add_action('admin_menu', [$this, 'add_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }

    public function add_menu() {
        
        add_menu_page(
            'Bandeau CTA',
            'Bandeau CTA',
            'manage_options',
            'dashicons-align-wide',
            [$this, 'render_settings_page']
        );
    }

    public function register_settings() {
        BandeauCTASettings::register();
    }

    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1>Ajouter le bandeau CTA</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('bandeau_cta_group');
                do_settings_sections('bandeau_cta_settings');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }
}
