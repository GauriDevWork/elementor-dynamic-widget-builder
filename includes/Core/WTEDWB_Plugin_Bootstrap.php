<?php
namespace WTEDWB\Core;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WTEDWB_Plugin_Bootstrap {

    private static $instance = null;

    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->maybe_show_elementor_notice();
    }

    private function load_dependencies() {
        require_once WTEDWB_PLUGIN_PATH . 'includes/Data/WTEDWB_Widget_Definition_CPT.php';
        require_once WTEDWB_PLUGIN_PATH . 'includes/Data/WTEDWB_Widget_Meta.php';
        require_once WTEDWB_PLUGIN_PATH . 'includes/Admin/WTEDWB_Admin_Menu.php';
        require_once WTEDWB_PLUGIN_PATH . 'includes/Admin/WTEDWB_Widget_Editor.php';
    }

    private function maybe_show_elementor_notice() {
        if ( ! did_action( 'elementor/loaded' ) ) {
            add_action( 'admin_notices', [ $this, 'render_elementor_missing_notice' ] );
        }
    }

    public function render_elementor_missing_notice() {
        ?>
        <div class="notice notice-error">
            <p>
                <?php esc_html_e(
                    'Webtechee Elementor Dynamic Widget Builder requires Elementor to be installed and active.',
                    'webtechee-edwb'
                ); ?>
            </p>
        </div>
        <?php
    }
}
