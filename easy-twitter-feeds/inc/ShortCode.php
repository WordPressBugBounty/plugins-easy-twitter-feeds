<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class EASY_TF_ShortCode{
	public function __construct(){
		add_action( 'wp_enqueue_scripts', [$this, 'registerScripts'] );
		// Shortcode names are kept as released, so pages that already use them keep working
		add_shortcode( 'timeline', [$this, 'timelineShortCode'] );
		add_shortcode( 'follow_button', [$this, 'followButtonShortCode'] );
	}
 
    function registerScripts(){
        wp_register_script( 'easy-tf-widget', 'https://platform.twitter.com/widgets.js', [], EASY_TF_VERSION, true );
    }

    function timelineShortCode( $atts ){
        wp_enqueue_script( 'easy-tf-widget' ); 
        $a = shortcode_atts( array(
            'username' => null,
            'width' => null,
            'height' => null,				
            'theme' => 'dark',
            'title' => null,
            'lang' => null,		
            'chrome' => null,
        ), $atts );
        $username = ltrim( trim( (string) $a['username'] ), '@' );
        $width = $a['width'];
        $height = $a['height'];
        $theme = $a['theme'];
        $title = $a['title'];
        $lang = $a['lang'];
        $chrome = $a['chrome'];
        
        ob_start(); ?>
        <div>
        <?php if (!empty($username)){  ?>
            <a class="twitter-timeline" data-width="<?php echo esc_attr($width); ?>" data-lang="<?php echo esc_attr($lang);  ?>"
                data-chrome="<?php echo esc_attr($chrome);  ?>" data-height="<?php echo esc_attr($height); ?>"
                data-theme="<?php echo esc_attr($theme); ?>" href="<?php echo esc_url( 'https://twitter.com/' . rawurlencode( $username ) ); ?>"
                rel="nofollow">
                <?php echo esc_html($title); ?> <?php echo esc_html($username); ?>
            </a>

            <?php }else{ echo '<h2>' . esc_html__( 'You must enter your Twitter handle in the username attribute of the shortcode.', 'easy-twitter-feeds' ) . '</h2>';}
        ?></div> 
        <?php return ob_get_clean();
    }

    function followButtonShortCode( $atts ){
        wp_enqueue_script( 'easy-tf-widget' );
        $a = shortcode_atts( array(
            'username' => null,
            'size' => null,
            'count' => null,
        ), $atts );
        $username = ltrim( trim( (string) $a['username'] ), '@' );
        $size = $a['size'];
        $count = $a['count'];
    
        ob_start(); ?>
        <div>
        <?php if (!empty($username)){ ?>
            <a href="<?php echo esc_url( 'https://twitter.com/' . rawurlencode( $username ) ); ?>" class="twitter-follow-button"
                data-size="<?php echo esc_attr($size); ?>" data-show-count="<?php echo esc_attr($count); ?>">
                Follow @<?php echo esc_html($username); ?>
            </a>
            <?php }else{ echo '<h2>' . esc_html__( 'You must enter your Twitter handle in the username attribute of the shortcode.', 'easy-twitter-feeds' ) . '</h2>';}
        ?>
        </div>
        <?php return ob_get_clean();
    }
}
new EASY_TF_ShortCode;