<?php

class BandeauCTA {
    private $admin;
    private $frontend;
    private $assets;

    public function __construct() {
        require_once plugin_dir_path(__FILE__) . 'class-BandeauCTAAdmin.php';
        require_once plugin_dir_path(__FILE__) . 'class-BandeauCTASettings.php';
        require_once plugin_dir_path(__FILE__) . 'class-BandeauCTAFrontend.php';
        require_once plugin_dir_path(__FILE__) . 'class-BandeauCTAAssets.php';

        $this->admin    = new BandeauCTAAdmin();
        $this->frontend = new BandeauCTAFrontend();
        $this->assets   = new BandeauCTAAssets();
    }

    public function run() {
        if ( is_admin() ) {
            $this->admin->init();
        } else {
            $this->frontend->init();
        }
        
        $this->assets->init();
    }
}
