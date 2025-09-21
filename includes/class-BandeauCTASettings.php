<?php

class BandeauCTASettings {

    public static function register() {
        register_setting('bandeau_cta_group', 'bandeau_cta_options');

        self::add_field('active', 'Afficher le bandeau ?', 'checkbox');
        self::add_field('bandeau_text', 'Texte du bandeau', 'text');

        add_settings_section('bandeau_cta_section', 'Paramètres du bandeau', null, 'bandeau_cta_settings');

    }

    private static function add_field($id, $label, $type) {
        add_settings_field(
            "bandeau_cta_$id",
            $label,
            [__CLASS__, 'render_field'],
            'bandeau_cta_settings',
            'bandeau_cta_section',
            ['id' => $id, 'type' => $type]
        );
    }

    public static function render_field($args) {
        $options = get_option('bandeau_cta_options');
        $id = $args['id'];
        $type = $args['type'];
        $value = $options[$id] ?? '';
        switch ($type) {
            case 'checkbox':
                echo "<input type='checkbox' name='bandeau_cta_options[$id]' value='1' " . checked(1, $value, false) . " />";
                break;
            case 'textarea':
                echo "<textarea name='bandeau_cta_options[$id]' rows='4' cols='50'>" . esc_textarea($value) . "</textarea>";
                break;
            default:
                echo "<input type='$type' name='bandeau_cta_options[$id]' value='" . esc_attr($value) . "' />";
        }
    }

    public static function get($key, $default = '') {
        $options = get_option('bandeau_cta_options', []);
        return $options[$key] ?? $default;
    }
}
