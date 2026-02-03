<?php
namespace WTEDWB\Data;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WTEDWB_Widget_Definition_CPT {

    public function __construct() {
        add_action( 'init', [ $this, 'register_widget_definition_cpt' ] );
    }

    public function register_widget_definition_cpt() {

        register_post_type( 'wtedwb_widget_definition', [
            'labels' => [
                'name'          => __( 'Webtechee Dynamic Widgets', 'webtechee-edwb' ),
                'singular_name' => __( 'Webtechee Dynamic Widget', 'webtechee-edwb' ),
            ],
            'public'              => false,
            'show_ui'             => true,
            'show_in_menu'        => true,
            'menu_icon'           => 'dashicons-layout',
            'supports'            => [ 'title' ],
            'exclude_from_search' => true,
            'show_in_rest'        => false,
        ]);
    }
}

new WTEDWB_Widget_Definition_CPT();
