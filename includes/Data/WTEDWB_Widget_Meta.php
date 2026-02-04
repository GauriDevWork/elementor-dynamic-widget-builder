<?php
namespace WTEDWB\Data;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WTEDWB_Widget_Meta {

    public function __construct() {
        add_action( 'init', [ $this, 'register_meta' ] );
    }

    public function register_meta() {

        $meta_args = [
            'type'              => 'string',
            'single'            => true,
            'sanitize_callback' => 'wp_kses_post',
            'auth_callback'     => function () {
                return current_user_can( 'manage_options' );
            },
            'show_in_rest'      => false,
        ];

        register_post_meta(
            'wtedwb_widget_definition',
            '_wtedwb_layout_html',
            $meta_args
        );

        register_post_meta(
            'wtedwb_widget_definition',
            '_wtedwb_custom_css',
            $meta_args
        );

        register_post_meta(
            'wtedwb_widget_definition',
            '_wtedwb_custom_js',
            $meta_args
        );

        register_post_meta(
            'wtedwb_widget_definition',
            '_wtedwb_field_schema',
            [
                'type'              => 'string',
                'single'            => true,
                'sanitize_callback' => [ $this, 'sanitize_field_schema' ],
                'auth_callback'     => $meta_args['auth_callback'],
                'show_in_rest'      => false,
            ]
        );

        register_post_meta(
            'wtedwb_widget_definition',
            '_wtedwb_is_enabled',
            [
                'type'              => 'boolean',
                'single'            => true,
                'sanitize_callback' => 'rest_sanitize_boolean',
                'auth_callback'     => $meta_args['auth_callback'],
                'show_in_rest'      => false,
            ]
        );
    }

    public function sanitize_field_schema( $value ) {

        $decoded = json_decode( $value, true );

        if ( json_last_error() !== JSON_ERROR_NONE || ! is_array( $decoded ) ) {
            return wp_json_encode( [] );
        }

        return wp_json_encode( $decoded );
    }
}

new WTEDWB_Widget_Meta();
