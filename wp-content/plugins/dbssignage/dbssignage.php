<?php
/**
 * Plugin Name: DBS Signage
 * Description: Manage signage slides and display them via shortcode.
 * Version: 0.1.0
 * Author: DBS Team
 * License: GPL2+
 * Text Domain: dbssignage
 * Domain Path: /languages
 */

defined( 'ABSPATH' ) || exit;

define( 'DBS_SIGNAGE_VERSION', '0.1.0' );
define( 'DBS_SIGNAGE_PLUGIN_FILE', __FILE__ );
define( 'DBS_SIGNAGE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'DBS_SIGNAGE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once DBS_SIGNAGE_PLUGIN_DIR . 'includes/class-dbs-signage.php';

dbs_signage()->run();
