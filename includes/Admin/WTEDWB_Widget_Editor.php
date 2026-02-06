<?php
namespace WTEDWB\Admin;

use WTEDWB\Data;

if ( ! defined( 'ABSPATH' ) ) exit;

class WTEDWB_Widget_Editor {

    public function __construct() {
        add_action( 'admin_post_wtedwb_save_widget', [ $this, 'save_widget' ] );
    }

    public function render_editor( $post_id = 0 ) {
        $schema = get_post_meta( $post_id, '_wtedwb_field_schema', true );
        $layout = get_post_meta( $post_id, '_wtedwb_layout_html', true );
        $enabled = get_post_meta( $post_id, '_wtedwb_is_enabled', true );
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Widget Builder', 'webtechee-edwb' ); ?></h1>

            <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
                <?php wp_nonce_field( 'wtedwb_save_widget' ); ?>
                <input type="hidden" name="action" value="wtedwb_save_widget">
                <input type="hidden" name="post_id" value="<?php echo esc_attr( $post_id ); ?>">

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="widget_title"><?php esc_html_e( 'Widget Name', 'webtechee-edwb' ); ?></label>
                        </th>
                        <td>
                            <input
                                type="text"
                                name="widget_title"
                                id="widget_title"
                                class="regular-text"
                                value="<?php echo esc_attr( get_the_title( $post_id ) ); ?>"
                                required
                            >
                        </td>
                    </tr>
                </table>

                <h2>Fields</h2>
                <textarea name="wtedwb_field_schema" rows="8" class="large-text"><?php
                    echo esc_textarea( $schema );
                ?></textarea>

                <h2>Layout</h2>
                <textarea name="wtedwb_layout_html" rows="10" class="large-text"><?php
                    echo esc_textarea( $layout );
                ?></textarea>

                <p>
                    <label>
                        <input type="checkbox" name="wtedwb_is_enabled" value="1" <?php checked( $enabled ); ?>>
                        <?php esc_html_e( 'Enable this widget', 'webtechee-edwb' ); ?>
                    </label>
                </p>

                <?php submit_button( __( 'Save Widget', 'webtechee-edwb' ) ); ?>
            </form>
        </div>
        <?php
    }

    public function save_widget() {
        if (
            ! isset( $_POST['_wpnonce'] ) ||
            ! wp_verify_nonce( $_POST['_wpnonce'], 'wtedwb_save_widget' ) ||
            ! current_user_can( 'manage_options' )
        ) {
            wp_die( __( 'Unauthorized', 'webtechee-edwb' ) );
        }

        $post_id = absint( $_POST['post_id'] ?? 0 );

        if ( ! $post_id ) {
            $post_id = wp_insert_post( [
                'post_type'   => 'wtedwb_widget_definition',
                'post_title'  => sanitize_text_field( $_POST['widget_title'] ?? 'Untitled Widget' ),
                'post_status' => 'publish',
            ] );
        }

        update_post_meta(
            $post_id,
            '_wtedwb_field_schema',
            wp_unslash( $_POST['wtedwb_field_schema'] ?? '' )
        );

        update_post_meta(
            $post_id,
            '_wtedwb_layout_html',
            wp_unslash( $_POST['wtedwb_layout_html'] ?? '' )
        );

        update_post_meta(
            $post_id,
            '_wtedwb_is_enabled',
            isset( $_POST['wtedwb_is_enabled'] )
        );

        wp_redirect( admin_url( 'admin.php?page=wtedwb-dynamic-widgets' ) );
        exit;
    }
}

new WTEDWB_Widget_Editor();
