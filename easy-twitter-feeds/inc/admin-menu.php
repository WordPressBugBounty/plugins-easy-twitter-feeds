<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class EASY_TF_AdminMenu
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', [$this, 'adminEnqueueScripts']);
        add_action('admin_menu', [$this, 'adminMenu']);
    }

    public function adminEnqueueScripts($hook)
    {
        if( strpos( $hook, 'easy-twitter-feeds_page_easy-twitter-feeds' ) !== false ){
            $asset = require EASY_TF_DIR_PATH . 'build/admin-dashboard.asset.php';

            wp_enqueue_style( 'easy-tf-admin-dashboard', EASY_TF_DIR_URL . 'build/admin-dashboard.css', [], $asset['version'] );
            wp_style_add_data( 'easy-tf-admin-dashboard', 'rtl', 'replace' );
            wp_enqueue_script( 'easy-tf-admin-dashboard', EASY_TF_DIR_URL . 'build/admin-dashboard.js', $asset['dependencies'], $asset['version'], true );
            wp_set_script_translations( 'easy-tf-admin-dashboard', 'easy-twitter-feeds', EASY_TF_DIR_PATH . 'languages' );
        }
    }

    public function adminMenu(){
        add_submenu_page(
            'edit.php?post_type=easy-twitter-feeds',
            __('Demo and Help', 'easy-twitter-feeds'),
            __('Demo and Help', 'easy-twitter-feeds'),
            'manage_options',
            'easy-twitter-feeds',
            [$this, 'helpPage'],
        );
    }

    public function helpPage()
    {?>
        <div id='etfDashboard'
        data-info='<?php echo esc_attr( wp_json_encode( [
                'version' => EASY_TF_VERSION,
                'adminUrl' => admin_url(),
                'thumbnail' => EASY_TF_DIR_URL . 'assets/images/thumbnail.png',
            ] ) ); ?>'
        ></div>
    <?php }
}
new EASY_TF_AdminMenu();
