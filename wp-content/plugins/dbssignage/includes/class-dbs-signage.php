<?php
/**
 * Core bootstrap for DBS Signage.
 *
 * @package DBS_Signage
 */

defined( 'ABSPATH' ) || exit;

require_once DBS_SIGNAGE_PLUGIN_DIR . 'includes/class-dbs-signage-post-type.php';
require_once DBS_SIGNAGE_PLUGIN_DIR . 'includes/class-dbs-signage-admin.php';

if ( ! function_exists( 'dbs_signage' ) ) {
    /**
     * Retrieve the plugin instance.
     *
     * @return DBS_Signage
     */
    function dbs_signage() {
        static $instance = null;

        if ( null === $instance ) {
            $instance = new DBS_Signage();
        }

        return $instance;
    }
}

/**
 * Main plugin class.
 */
class DBS_Signage {
    /**
     * Custom post type handler.
     *
     * @var DBS_Signage_Post_Type
     */
    protected $post_type;

    /**
     * Admin handler.
     *
     * @var DBS_Signage_Admin
     */
    protected $admin;

    /**
     * Hook registrations for the plugin.
     *
     * @return void
     */
    public function run() {
        $this->post_type = new DBS_Signage_Post_Type();
        $this->admin     = new DBS_Signage_Admin();

        add_action( 'init', array( $this->post_type, 'register' ) );
        add_action( 'init', array( $this, 'register_shortcode' ) );
        add_action( 'admin_menu', array( $this->admin, 'register_settings_page' ) );
        add_action( 'admin_init', array( $this->admin, 'register_settings' ) );
        add_action( 'admin_enqueue_scripts', array( $this->admin, 'enqueue_assets' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_public_assets' ) );
    }

    /**
     * Register the signage shortcode.
     *
     * @return void
     */
    public function register_shortcode() {
        add_shortcode( 'dbs_signage', array( $this, 'render_shortcode' ) );
    }

    /**
     * Render signage markup for the shortcode.
     *
     * @param array       $atts    Shortcode attributes.
     * @param string|null $content Enclosed content.
     *
     * @return string
     */
    public function render_shortcode( $atts, $content = null ) {
        $defaults = array(
            'limit'   => 10,
            'order'   => 'ASC',
            'orderby' => 'menu_order',
        );

        $args = shortcode_atts( $defaults, $atts, 'dbs_signage' );

        $query = new WP_Query(
            array(
                'post_type'      => DBS_Signage_Post_Type::POST_TYPE,
                'posts_per_page' => intval( $args['limit'] ),
                'order'          => $args['order'],
                'orderby'        => $args['orderby'],
            )
        );

        if ( ! $query->have_posts() ) {
            return '<div class="dbs-signage-empty">' . esc_html__( 'No slides available', 'dbssignage' ) . '</div>';
        }

        ob_start();
        ?>
        <div class="dbs-signage">
            <?php
            while ( $query->have_posts() ) :
                $query->the_post();
                ?>
                <article class="dbs-signage__slide">
                    <h3 class="dbs-signage__title"><?php the_title(); ?></h3>
                    <div class="dbs-signage__content"><?php the_content(); ?></div>
                </article>
                <?php
            endwhile;
            ?>
        </div>
        <?php
        wp_reset_postdata();

        return ob_get_clean();
    }

    /**
     * Enqueue public styles.
     *
     * @return void
     */
    public function enqueue_public_assets() {
        wp_enqueue_style(
            'dbs-signage-public',
            DBS_SIGNAGE_PLUGIN_URL . 'assets/css/public.css',
            array(),
            DBS_SIGNAGE_VERSION
        );
    }
}
