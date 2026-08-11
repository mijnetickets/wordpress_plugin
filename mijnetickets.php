<?php
/*
  Plugin Name: mijnetickets.nl
  Plugin URI:  https://www.mijnetickets.nl
  Description: mijnetickets.nl webshop plugin
  Version:     1.1
  Author:      mijnetickets.nl
  Author URI:  https://mijnetickets.nl/
  Text Domain: mijnetickets-nl
  Requires at least: 5.5
  Requires PHP: 7.0
  License:     GPLv2 or later
  License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

defined( 'ABSPATH' ) || die();

define( 'MIJNETICKETS_VERSION', '1.1' );
define( 'MIJNETICKETS_DIR', plugin_dir_path( __FILE__ ) );
define( 'MIJNETICKETS_URL', plugin_dir_url( __FILE__ ) );

require MIJNETICKETS_DIR . 'includes/api.php';
require MIJNETICKETS_DIR . 'includes/initialize.php';
require MIJNETICKETS_DIR . 'includes/shortcode.php';
