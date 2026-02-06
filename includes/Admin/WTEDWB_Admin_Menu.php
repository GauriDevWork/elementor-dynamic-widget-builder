<?php
namespace WTEDWB\Admin;

if ( ! defined( 'ABSPATH' ) ) exit;

class WTEDWB_Admin_Menu {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'register_menu' ] );
    }

    public function register_menu() {
        add_menu_page(
            __( 'Dynamic Widgets', 'webtechee-edwb' ),
            __( 'Dynamic Widgets', 'webtechee-edwb' ),
            'manage_options',
            'wtedwb-dynamic-widgets',
            [ $this, 'render_list_page' ],
            'dashicons-layout',
            58
        );

        add_submenu_page(
            'wtedwb-dynamic-widgets',
            __( 'Add Widget', 'webtechee-edwb' ),
            __( 'Add New', 'webtechee-edwb' ),
            'manage_options',
            'wtedwb-add-widget',
            [ $this, 'render_add_widget_page' ]
        );

    }

    public function render_list_page() {
        echo '<div class="wrap"><h1>Webtechee Dynamic Widgets</h1></div>';
    }

    public function render_add_widget_page() {
        $editor = new \WTEDWB\Admin\WTEDWB_Widget_Editor();
        $editor->render_editor();
    }
}

new WTEDWB_Admin_Menu();
