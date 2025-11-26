<?php
/**
 * Admin features for DBS Signage.
 *
 * @package DBS_Signage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handles admin UI and settings.
 */
class DBS_Signage_Admin {
    const OPTION_KEY = 'dbs_signage_settings';

    /**
     * Register the settings page under Settings.
     *
     * @return void
     */
    public function register_settings_page() {
        add_options_page(
            __( 'DBS Signage', 'dbssignage' ),
            __( 'DBS Signage', 'dbssignage' ),
            'manage_options',
            'dbs-signage',
            array( $this, 'render_settings_page' )
        );
    }

    /**
     * Register plugin settings.
     *
     * @return void
     */
    public function register_settings() {
        register_setting( 'dbs_signage', self::OPTION_KEY );

        add_settings_section(
            'dbs_signage_general',
            __( 'General', 'dbssignage' ),
            '__return_empty_string',
            'dbs_signage'
        );

        add_settings_field(
            'dbs_signage_refresh_interval',
            __( 'Refresh interval (seconds)', 'dbssignage' ),
            array( $this, 'render_refresh_field' ),
            'dbs_signage',
            'dbs_signage_general'
        );
    }

    /**
     * Enqueue admin assets.
     *
     * @return void
     */
    public function enqueue_assets( $hook ) {
        if ( 'settings_page_dbs-signage' !== $hook ) {
            return;
        }

        wp_enqueue_style(
            'dbs-signage-admin',
            DBS_SIGNAGE_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            DBS_SIGNAGE_VERSION
        );
    }

    /**
     * Render settings page.
     *
     * @return void
     */
    public function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'DBS Signage Settings', 'dbssignage' ); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'dbs_signage' );
                do_settings_sections( 'dbs_signage' );
                submit_button( __( 'Save Settings', 'dbssignage' ) );
                ?>
            </form>
        </div>
        <?php
    }

    /**
     * Render the refresh interval field.
     *
     * @return void
     */
    public function render_refresh_field() {
        $options = get_option( self::OPTION_KEY, array( 'refresh_interval' => 60 ) );
        $value   = isset( $options['refresh_interval'] ) ? intval( $options['refresh_interval'] ) : 60;
        ?>
        <input
            type="number"
            id="dbs-signage-refresh"
            name="<?php echo esc_attr( self::OPTION_KEY ); ?>[refresh_interval]"
            value="<?php echo esc_attr( $value ); ?>"
            min="5"
            class="small-text"
        />
        <p class="description"><?php esc_html_e( 'How often signage clients should refresh content.', 'dbssignage' ); ?></p>
        <?php
    }
}
