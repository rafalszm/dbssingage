<?php
/**
 * Custom post type registration for DBS Signage.
 *
 * @package DBS_Signage
 */

defined( 'ABSPATH' ) || exit;

/**
 * Handles the signage custom post type.
 */
class DBS_Signage_Post_Type {
    const POST_TYPE = 'dbs_slide';

    /**
     * Register the custom post type.
     *
     * @return void
     */
    public function register() {
        $labels = array(
            'name'               => _x( 'Slides', 'post type general name', 'dbssignage' ),
            'singular_name'      => _x( 'Slide', 'post type singular name', 'dbssignage' ),
            'menu_name'          => __( 'DBS Signage', 'dbssignage' ),
            'name_admin_bar'     => __( 'Slide', 'dbssignage' ),
            'add_new'            => __( 'Add New', 'dbssignage' ),
            'add_new_item'       => __( 'Add New Slide', 'dbssignage' ),
            'new_item'           => __( 'New Slide', 'dbssignage' ),
            'edit_item'          => __( 'Edit Slide', 'dbssignage' ),
            'view_item'          => __( 'View Slide', 'dbssignage' ),
            'all_items'          => __( 'All Slides', 'dbssignage' ),
            'search_items'       => __( 'Search Slides', 'dbssignage' ),
            'not_found'          => __( 'No slides found.', 'dbssignage' ),
            'not_found_in_trash' => __( 'No slides found in Trash.', 'dbssignage' ),
        );

        $args = array(
            'labels'             => $labels,
            'public'             => true,
            'show_in_menu'       => true,
            'menu_position'      => 20,
            'menu_icon'          => 'dashicons-images-alt2',
            'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes' ),
            'has_archive'        => false,
            'rewrite'            => array( 'slug' => 'dbs-slide' ),
            'show_in_rest'       => true,
        );

        register_post_type( self::POST_TYPE, $args );
    }
}
