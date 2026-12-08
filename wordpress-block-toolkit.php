<?php
/**
 * Plugin Name: WordPress Block Toolkit
 * Description: Native Gutenberg blocks and responsive styling extensions.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: wordpress-block-toolkit
 */
if (!defined('ABSPATH')) exit;
define('WBT_VERSION', '1.0.0');
define('WBT_DIR', plugin_dir_path(__FILE__));
define('WBT_URL', plugin_dir_url(__FILE__));
require_once WBT_DIR . 'includes/blocks.php';
require_once WBT_DIR . 'includes/admin.php';
