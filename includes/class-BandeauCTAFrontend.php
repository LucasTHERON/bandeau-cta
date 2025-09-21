<?php

class BandeauCTAFrontend {
    public function init() {
        add_action('wp_footer', [$this, 'render_popup']);
    }

    public function render_popup() {
        if (!BandeauCTASettings::get('active')) return;

        $text = BandeauCTASettings::get('bandeau_text');

        ?>
            <div id="bandeau-cta" class="bandeau-cta" >
                <div class="bandeau-cta-content">
                    <p><?php echo esc_html($text) ?></p>
                </div>
            </div>
        <?php
    }
}
