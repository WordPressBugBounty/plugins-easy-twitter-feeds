<?php 
/*
 * Plugin Name: Easy Twitter Feeds – Embed Social Media Posts with Live Updates
 * Plugin URI:  https://twitter-feed.bplugins.com/
 * Description: You can Embed your Twitter timeline feed, Follow widget anywhere in WordPress using Shortcode.  
 * Version: 1.3.0
 * Requires at least: 6.6
 * Requires PHP: 7.4
 * Author: bPlugins LLC
 * Author URI: https://bplugins.com/
 * Text Domain: easy-twitter-feeds
 * Domain Path:  /languages
 * License: GPLv2 or later
 * License URI: http://www.gnu.org/licenses/gpl-2.0.html
 */

// ABS PATH
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
    // Constants
    define( 'EASY_TF_VERSION', '1.3.0' );
    define( 'EASY_TF_DIR_URL', plugin_dir_url( __FILE__ ) );
    define( 'EASY_TF_DIR_PATH', plugin_dir_path( __FILE__ ) );

    require_once EASY_TF_DIR_PATH . 'inc/CustomPost.php';
    require_once EASY_TF_DIR_PATH . 'inc/ShortCode.php';
    require_once EASY_TF_DIR_PATH . 'inc/LegacyData.php';
    
    class EASY_TF_EASY_TWITTER_FEEDS
    {
        public function __construct(){
            $this->load_classes();
            add_action( 'init', [$this, 'onInit'] );
            add_action('admin_enqueue_scripts', [$this, 'adminEnqueueScripts']);
            add_action( 'enqueue_block_editor_assets', [$this, 'editorData'] );
        }

        function onInit(){
            register_block_type( __DIR__ . '/build' );

            // block.json CSS is versioned with the WordPress version, so an update could load cached CSS: use the file time
            foreach ( [ 'editorStyle' => 'build/index.css', 'style' => 'build/view.css' ] as $field => $file ) {
                $style = wp_styles()->query( generate_block_asset_handle( 'etf/twitter-feed', $field ), 'registered' );
                if ( $style && file_exists( EASY_TF_DIR_PATH . $file ) ) {
                    $style->ver = (string) filemtime( EASY_TF_DIR_PATH . $file );
                }
            }
        }

        // The editor's Pro card links here: the dashboard's Pricing tab for admins, the public pricing page for others
        public function editorData(){
            $pricing_url = current_user_can( 'manage_options' )
                ? admin_url( 'edit.php?post_type=easy-twitter-feeds&page=easy-twitter-feeds#/pricing' )
                : 'https://bplugins.com/products/easy-twitter-feeds/pricing';

            wp_add_inline_script(
                generate_block_asset_handle( 'etf/twitter-feed', 'editorScript' ),
                'var easyTfEditor = ' . wp_json_encode( [ 'pricingUrl' => esc_url_raw( $pricing_url ) ] ) . ';',
                'before'
            );
        }

        public function load_classes(){
            require_once plugin_dir_path(__FILE__) . '/inc/admin-menu.php';
        }
 
        public function adminEnqueueScripts($hook)
        {
            global $post_type;

            if ( $post_type === 'easy-twitter-feeds' ) {
                wp_enqueue_style( 'easy-tf-admin', EASY_TF_DIR_URL . 'assets/css/admin.css', [], (string) filemtime( EASY_TF_DIR_PATH . 'assets/css/admin.css' ) );
                wp_enqueue_script( 'easy-tf-admin', EASY_TF_DIR_URL . 'assets/js/admin.js', ['wp-i18n'], (string) filemtime( EASY_TF_DIR_PATH . 'assets/js/admin.js' ), true );
            }
        }
    }
    new EASY_TF_EASY_TWITTER_FEEDS();