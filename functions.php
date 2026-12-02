<?php
/**
 * Setup theme
 */
function parsberg_theme_setup() {

	register_nav_menus(
		array(
			'main'   => __( 'Main Menu', 'parsberg' ),
			'footer' => __( 'Footer Menu', 'parsberg' ),
			'footer terms' => __( 'Footer Terms Menu', 'parsberg' ),
		)
	);

	add_theme_support( 'menus' );

	add_theme_support( 'custom-logo' );

	add_theme_support( 'title-tag' );

	add_theme_support( 'post-thumbnails' );

	add_image_size( 'single-case-studie-featured-image', 1320, 720, array( 'center', 'center' ) );

	add_image_size( 'activity-thumb', 430, 430, array( 'center', 'center' ) );

	add_image_size( 'zimmer-gallery-thumb', 350, 350, array( 'center', 'center' ) );

	add_image_size( 'gallery-image', 300, 300, array( 'center', 'center' ) );

	add_theme_support( 'html5', array( 'comment-list', 'comment-form', 'search-form', 'gallery', 'caption', 'style', 'script' ) );

}

add_action( 'after_setup_theme', 'parsberg_theme_setup' );

/**
 * Register our sidebars and widgetized areas.
 */
function parsberg_theme_footer_widgets_init() {

	register_sidebar(
		array(
			'name'          => 'Footer',
			'id'            => 'footer',
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		),
	);

}

add_action( 'widgets_init', 'parsberg_theme_footer_widgets_init' );

if ( ! function_exists( 'parsberg_get_font_face_styles' ) ) :

	/**
	 * Get font face styles.
	 * Montserrat is self-hosted in assets/fonts/montserrat (no requests to Google servers – GDPR).
	 * Used on the frontend (inline after theme-styles) and on the login page.
	 */
	function parsberg_get_font_face_styles() {

		$font_dir = get_theme_file_uri( '/assets/fonts/montserrat/' );

		// Subset => unicode-range. Montserrat is a variable font, so one file covers all weights.
		$subsets = array(
			'cyrillic-ext' => 'U+0460-052F, U+1C80-1C88, U+20B4, U+2DE0-2DFF, U+A640-A69F, U+FE2E-FE2F',
			'cyrillic'     => 'U+0301, U+0400-045F, U+0490-0491, U+04B0-04B1, U+2116',
			'vietnamese'   => 'U+0102-0103, U+0110-0111, U+0128-0129, U+0168-0169, U+01A0-01A1, U+01AF-01B0, U+1EA0-1EF9, U+20AB',
			'latin-ext'    => 'U+0100-024F, U+0259, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20CF, U+2113, U+2C60-2C7F, U+A720-A7FF',
			'latin'        => 'U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+2000-206F, U+2074, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD',
		);

		$css = '';
		foreach ( $subsets as $subset => $range ) {
			$css .= "@font-face{font-family:'Montserrat';font-style:normal;font-weight:300 700;font-display:swap;src:url('" . esc_url( $font_dir . 'montserrat-' . $subset . '.woff2' ) . "') format('woff2');unicode-range:" . $range . ";}\n";
		}

		return $css;

	}

endif;

if ( ! function_exists( 'parsberg__preload_webfonts' ) ) :

	/**
	 * Preloads the main web font (latin subset) to improve performance.
	 */
	function parsberg__preload_webfonts() {
		?>
		<link rel="preload" as="font" type="font/woff2" href="<?php echo esc_url( get_theme_file_uri( '/assets/fonts/montserrat/montserrat-latin.woff2' ) ); ?>" crossorigin>
		<?php
	}

endif;

add_action( 'wp_head', 'parsberg__preload_webfonts' );

/**
 * Add custom classes to posts body
 */
function custom_body_classes( $classes ) {
	if ( is_single() ) {
		global $post;
		foreach ( ( get_the_category( $post->ID ) ) as $category ) {
			$classes[] = $category->category_nicename;
		}
	}
	return $classes;
}
add_filter( 'body_class', 'custom_body_classes' );


/**
 * Preload the homepage hero background image to improve LCP.
 */
function parsberg_preload_hero_image() {
	if ( ! is_page_template( 'page-templates/page-home.php' ) ) {
		return;
	}
	$bgi = get_field( 'hero_section_image' );
	if ( ! $bgi ) {
		return;
	}
	$url = wp_get_attachment_image_url( $bgi, 'full' );
	if ( ! $url ) {
		return;
	}
	echo '<link rel="preload" as="image" href="' . esc_url( $url ) . '" fetchpriority="high">' . "\n";
}

add_action( 'wp_head', 'parsberg_preload_hero_image', 1 );

/**
 * Remove unnecessary block/Gutenberg styles on the frontend.
 * This is a classic (non-block) theme — these stylesheets are unused.
 */
function parsberg_dequeue_block_styles() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
	wp_dequeue_style( 'wp-block-paragraph' );
}

add_action( 'wp_enqueue_scripts', 'parsberg_dequeue_block_styles', 100 );

/**
 * Enqueue styles and scripts
 */

function parsberg_theme_enqueue_styles() {

	//Get the theme data
	$the_theme     = wp_get_theme(); 
	$theme_version = $the_theme->get( 'Version' );

	// Register Theme main style.
	wp_register_style( 'theme-styles', get_template_directory_uri() . '/dist/css/app.css', array(), $theme_version );

	// Add styles inline.
	wp_add_inline_style( 'theme-styles', parsberg_get_font_face_styles() );

	// Enqueue theme stylesheet.
	wp_enqueue_style( 'theme-styles' );

	wp_enqueue_script( 'jquery' );
	wp_enqueue_script( 'theme-scripts', get_stylesheet_directory_uri() . '/dist/js/app.js', array( 'jquery' ), $theme_version, false );
	if ( is_page_template( 'page-templates/page-contact.php' ) ) :
		// The Google Maps API is NOT enqueued here: google-maps.js loads it only after
		// Cookiebot consent or a click on "Karte laden" (GDPR).
		wp_enqueue_script( 'google-map-settings', get_stylesheet_directory_uri() . '/assets/js/google-maps.js', array(), $theme_version, true );
		wp_localize_script(
			'google-map-settings',
			'parsbergMaps',
			array(
				'apiUrl'          => 'https://maps.googleapis.com/maps/api/js?key=AIzaSyBAZN5TfX1aWmjodZ4e_6sOcaJV4D59jfo&callback=initMap',
				'consentCategory' => parsberg_google_consent_category(),
			)
		);
	endif;
	/*if ( is_page_template( array( 'page-templates/page-home.php', 'page-templates/page-contact.php' ) ) ) :
		wp_enqueue_script( 'google-map-api', 'https://maps.googleapis.com/maps/api/js?key=AIzaSyDWfZm2mgcrwPZBLQO2YhYFlM2GKqLOZsM', array(), $theme_version, true );
		wp_enqueue_script( 'google-map-settings', get_stylesheet_directory_uri() . '/assets/js/google-maps.js', array( 'jquery' ), $theme_version, true );
	endif;*/
}

add_action( 'wp_enqueue_scripts', 'parsberg_theme_enqueue_styles' );

/**
 * Enqueue styles and scripts
 */
/*function consent_mode_script() {
	// Enqueue your custom script code with a lower priority.
	wp_enqueue_script( 'consent_mode_script', get_stylesheet_directory_uri() . '/asset/js/consent-mode.js', array(), '1.0', false );
}

// Hook the function to the wp_enqueue_scripts action with a higher priority.
add_action( 'wp_enqueue_scripts', 'onsent_mode_script', 1 );*/

//Google Map Init
function my_acf_init() {
	if ( is_admin() ) :
	acf_update_setting('google_api_key', 'AIzaSyBAZN5TfX1aWmjodZ4e_6sOcaJV4D59jfo');
	endif;
}
add_action('acf/init', 'my_acf_init');

/**
 * Wrap the post thumbnail image in a figure element only in the blog posts and project posts.
 */
function parsberg_wrap_post_thumbnail_in_figure( $html, $post_id, $post_thumbnail_id, $size, $attr ) {
	$allowed_sizes = array( 'card-post-thumbnail', 'card-project-thumbnail-portrait', 'card-project-thumbnail-landscape' );
	if ( ! in_array( $size, $allowed_sizes ) ) :
		return $html;
	endif;
	return '<a href="' . get_the_permalink() . '"><figure>' . $html . '</figure></a>';
}

add_filter( 'post_thumbnail_html', 'parsberg_wrap_post_thumbnail_in_figure', 10, 5 );

// Remove <p> from Contact Form 7
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Cookiebot consent category required for Google services (reCAPTCHA, Google Maps).
 */
function parsberg_google_consent_category() {
	return apply_filters( 'parsberg_google_consent_category', 'marketing' );
}

/**
 * Google reCAPTCHA (Contact Form 7) only with Cookiebot consent and only on pages with a form (GDPR).
 *
 * CF7 enqueues reCAPTCHA on every page (wp_enqueue_scripts, priority 20) without consent,
 * so its scripts are always dequeued here. On pages with a form, assets/js/recaptcha-consent.js
 * loads reCAPTCHA once the visitor has given consent and adds the token on submit;
 * without consent it shows a notice instead of sending the form.
 * Forms live in the contact page template (ACF field 'contact_form_shortcode');
 * a [contact-form-7] shortcode in the post content is also honoured as a fallback.
 */
function parsberg_recaptcha_with_consent() {
	if ( ! wp_script_is( 'wpcf7-recaptcha', 'enqueued' ) ) :
		return; // reCAPTCHA not active in CF7.
	endif;

	wp_dequeue_script( 'wpcf7-recaptcha' );
	wp_dequeue_script( 'google-recaptcha' );

	$post          = get_queried_object();
	$has_form_page = is_page_template( 'page-templates/page-contact.php' )
		|| ( $post instanceof WP_Post && ( has_shortcode( $post->post_content, 'contact-form-7' ) || has_shortcode( $post->post_content, 'contact-form' ) ) );

	if ( ! $has_form_page || ! class_exists( 'WPCF7_RECAPTCHA' ) ) :
		return;
	endif;

	$theme_version = wp_get_theme()->get( 'Version' );
	$actions       = apply_filters( 'wpcf7_recaptcha_actions', array( 'contactform' => 'contactform' ) );

	wp_enqueue_script( 'parsberg-recaptcha-consent', get_theme_file_uri( '/assets/js/recaptcha-consent.js' ), array(), $theme_version, true );
	wp_localize_script(
		'parsberg-recaptcha-consent',
		'parsbergRecaptcha',
		array(
			'sitekey'         => WPCF7_RECAPTCHA::get_instance()->get_sitekey(),
			'action'          => isset( $actions['contactform'] ) ? $actions['contactform'] : 'contactform',
			'consentCategory' => parsberg_google_consent_category(),
			'notice'          => __( 'Zum Schutz vor Spam nutzt dieses Formular Google reCAPTCHA. Um eine Nachricht zu senden, akzeptieren Sie bitte die Marketing-Cookies.', 'parsberg' ),
			'button'          => __( 'Cookie-Einstellungen', 'parsberg' ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'parsberg_recaptcha_with_consent', 21 );

/**
 * Keep the consent scripts out of WP Rocket's "Delay JavaScript execution":
 * they must react to the first click (Karte laden / form submit) and do not load anything from Google by themselves.
 */
function parsberg_rocket_delay_js_exclusions( $exclusions ) {
	$exclusions[] = 'parsberg/assets/js/google-maps.js';
	$exclusions[] = 'parsberg/assets/js/recaptcha-consent.js';
	$exclusions[] = 'parsbergMaps';
	$exclusions[] = 'parsbergRecaptcha';
	return $exclusions;
}

add_filter( 'rocket_delay_js_exclusions', 'parsberg_rocket_delay_js_exclusions' );


/**
 * Create a customized options page and store the data in a variable for later use
 */
function parsberg_theme_acf_op_gc_init() {
	if ( function_exists( 'acf_add_options_page' ) ) :
		$option_page = acf_add_options_page(
			array(
				'page_title' => __( 'Parsberg General Content', 'parsberg' ),
				'menu_title' => __( 'General Content', 'parsberg' ),
				'menu_slug'  => 'parsberg-theme-general-content',
				'capability' => 'edit_posts',
				'redirect'   => false,
			)
		);
		$options_sub_page = acf_add_options_sub_page(
			array(
				'page_title'  => 'Zimmer Archive',
				'menu_title'  => 'Zimmer Archive',
				'parent_slug' => 'parsberg-theme-general-content',
				'capability'  => 'edit_posts',
				'post_id'     => 'zimmer_archive',
			)
		);
		$options_sub_page = acf_add_options_sub_page(
			array(
				'page_title'  => 'Aktivitaten Archive',
				'menu_title'  => 'Aktivitaten Archive',
				'parent_slug' => 'parsberg-theme-general-content',
				'capability'  => 'edit_posts',
				'post_id'     => 'aktivitaten_archive',
			)
		);
	endif;
}

add_action( 'acf/init', 'parsberg_theme_acf_op_gc_init' );

/**
 * Lowers the metabox priority to 'core' for Yoast SEO's metabox.
 *
 * @param string $priority The current priority.
 *
 * @return string $priority The potentially altered priority.
 */
function parsber_theme_lower_yoast_metabox_priority( $priority ) {
	return 'core';
}

add_filter( 'wpseo_metabox_prio', 'parsber_theme_lower_yoast_metabox_priority' );

/**
 * Remove the "Archives:" from a custom post type archive page title.
 */
function parsberg_theme_remove_archive_prefix( $title ) {
	if ( is_post_type_archive( 'zimmer' ) ) :
			$title = post_type_archive_title( '', false );
	elseif ( is_post_type_archive( 'aktivitaten' ) ) :
		$title = post_type_archive_title( '', false );
	endif;
	return $title;
}

add_filter( 'get_the_archive_title', 'parsberg_theme_remove_archive_prefix' );

// Theme custom Walker.
require get_template_directory() . '/inc/theme-custom-walker.php';

// Theme customizer options.
require get_template_directory() . '/inc/customizer.php';

// Theme custom template tags.
require get_template_directory() . '/inc/theme-template-tags.php';

// The theme admin settings
require get_template_directory() . '/inc/theme-admin-settings.php';