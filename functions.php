<?php

require_once __DIR__ . '/vendor/autoload.php';

Timber\Timber::init();

class StarterSite extends Timber\Site {
	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'theme_supports' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		add_action( 'init', array( $this, 'register_post_types' ) );
		add_filter( 'timber/context', array( $this, 'add_to_context' ) );
		parent::__construct();
	}

	public function add_to_context( $context ) {
		$context['menu']  = Timber::get_menu( 'primary' );
		$context['menu_mobile'] = Timber::get_menu( 'mobile' );
		$context['menu_footer_left'] = Timber::get_menu( 'footer_left' );
		$context['menu_footer_right'] = Timber::get_menu( 'footer_right' );
		$context['site']  = $this;
		return $context;
	}

	public function register_post_types() {
		// Register Staff Post Type
		register_post_type( 'staff', array(
			'labels' => array(
				'name' => __( 'Staff', 'awl-theme' ),
				'singular_name' => __( 'Staff Member', 'awl-theme' ),
			),
			'public' => true,
			'has_archive' => true,
			'rewrite' => array( 'slug' => 'staff' ),
			'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'menu_icon' => 'dashicons-groups',
		) );

		// Register Board of Directors Post Type
		register_post_type( 'board_member', array(
			'labels' => array(
				'name' => __( 'Board of Directors', 'awl-theme' ),
				'singular_name' => __( 'Board Member', 'awl-theme' ),
			),
			'public' => true,
			'has_archive' => true,
			'rewrite' => array( 'slug' => 'board-of-directors' ),
			'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
			'menu_icon' => 'dashicons-businessman',
		) );
	}

	public function theme_supports() {
		add_theme_support( 'menus' );
		add_theme_support( 'post-thumbnails' );
		register_nav_menus( array(
			'primary' => 'Main Menu',
			'mobile' => 'Mobile Menu',
			'footer_left' => 'Left Footer Menu',
			'footer_right' => 'Right Footer Menu',
		) );
		add_theme_support( 'html5', array(
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );
	}

	public function enqueue_assets() {
        // Enqueue TypeKit
        wp_enqueue_style( 'typekit-fonts', 'https://use.typekit.net/acr7uad.css', [], null );

        // Enqueue Font Awesome
        wp_enqueue_script( 'font-awesome', 'https://kit.fontawesome.com/4c9fcba52e.js', [], null, false );
        wp_script_add_data( 'font-awesome', 'crossorigin', 'anonymous' );

        // Enqueue Swiper
        wp_enqueue_style( 'swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css', [], null );
        wp_enqueue_script( 'swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js', [], null, false );

        // Simple check for development mode. 
        // In a real setup, you might check WP_ENV or a specific constant.
        // For this starter, we'll check if the Vite dev server is likely running 
        // by checking if we are on localhost and the manifest is missing, 
        // or you can define VITE_DEV in wp-config.php.
        $is_development = (defined('WP_ENV') && WP_ENV === 'development') || (defined('VITE_DEV') && VITE_DEV);
        
        if ($is_development) {
            // Development: Load from Vite dev server
            // Note: You need to ensure the Vite server is running (npm run dev)
            wp_enqueue_script('vite-client', 'http://localhost:5173/@vite/client', [], null, true);
            wp_enqueue_script('theme-js', 'http://localhost:5173/resources/js/app.js', ['swiper-js'], null, true);
            wp_enqueue_style('theme-css', 'http://localhost:5173/resources/css/app.css', [], null);
            
            // Add type="module" to Vite scripts
            add_filter('script_loader_tag', function($tag, $handle) {
                if ($handle === 'vite-client' || $handle === 'theme-js') {
                    return str_replace('<script ', '<script type="module" ', $tag);
                }
                return $tag;
            }, 10, 2);
        } else {
            // Production: Load from manifest
            $manifest_path = get_theme_file_path('dist/.vite/manifest.json');
            
            if (!file_exists($manifest_path)) {
                 // Fallback for older Vite versions or different config
                 $manifest_path = get_theme_file_path('dist/manifest.json');
            }

            if (file_exists($manifest_path)) {
                $manifest = json_decode(file_get_contents($manifest_path), true);
                
                // Load JS
                if (isset($manifest['resources/js/app.js'])) {
                    $js_file = $manifest['resources/js/app.js']['file'];
                    wp_enqueue_script('theme-js', get_theme_file_uri('dist/' . $js_file), [], null, true);
                    
                    // Load CSS imported by JS
                    if (isset($manifest['resources/js/app.js']['css'])) {
                        foreach ($manifest['resources/js/app.js']['css'] as $css_file) {
                            wp_enqueue_style('theme-css-' . $css_file, get_theme_file_uri('dist/' . $css_file), [], null);
                        }
                    }
                }
                
                // Load CSS entry point
                if (isset($manifest['resources/css/app.css'])) {
                     $css_file = $manifest['resources/css/app.css']['file'];
                     wp_enqueue_style('theme-css-main', get_theme_file_uri('dist/' . $css_file), [], null);
                }
            }
        }
	}
}

new StarterSite();
