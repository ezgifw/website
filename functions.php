<?php

// Fix "?p=" links in the Load More response (?ajax-action=getPosts).
// Rewrites each post's "url" to its real permalink, whatever code builds the response.
if ( isset( $_GET['ajax-action'] ) && $_GET['ajax-action'] === 'getPosts' ) {
  ob_start( 'fw_fix_getposts_urls' );
}

function fw_fix_getposts_urls( $buffer ) {
  $data = json_decode( $buffer ); // objects, so the JSON shape is preserved
  if ( ! is_object( $data ) || empty( $data->posts ) || ! is_array( $data->posts ) ) {
    return $buffer; // not the response we expect, so leave it alone
  }

  foreach ( $data->posts as $item ) {
    if ( empty( $item->post->ID ) || empty( $item->post->post_name ) ) {
      continue;
    }
    $type = $item->post->post_type ?? 'post';
    $url  = '';

    if ( $type === 'post' || post_type_exists( $type ) ) {
      $url = get_permalink( (int) $item->post->ID );
    }
    // Fallback if the post type isn't registered yet when this runs
    if ( ! $url || ( $type !== 'post' && strpos( $url, '?' ) !== false ) ) {
      $url = home_url( user_trailingslashit( str_replace( '_', '-', $type ) . '/' . $item->post->post_name ) );
    }
    $item->url = $url;
  }

  return wp_json_encode( $data );
}

// Remove parent categories from category URL
add_filter('term_link', 'remove_parent_category_slug', 10, 3);
function remove_parent_category_slug($url, $term, $taxonomy) {
    if ($taxonomy != 'category') return $url;
    return home_url(user_trailingslashit($term->slug, 'category'));
}

// Rewrite rules for all categories (including subcategories)
add_action('init', 'custom_rewrite_rules_for_categories');
function custom_rewrite_rules_for_categories() {
    $categories = get_categories(array('hide_empty' => false));
    foreach ($categories as $category) {
        $slug = $category->slug;
        add_rewrite_rule("^{$slug}/?$", "index.php?category_name={$slug}", 'top');
        add_rewrite_rule("^{$slug}/page/([0-9]+)/?$", "index.php?category_name={$slug}&paged=\$matches[1]", 'top');
    }
}



// include composer packages
require_once( 'vendor/autoload.php' );
// Post Types, taxonomies, more
require_once( 'functions/class-init.php' );
new ThemeInit();

// Add ACF JSON Support
require_once( 'functions/acf/acf-json.php');
// Enqueue scripts and styles.
require_once( 'functions/enqueue-scripts.php' );
// Login screen modifications.
require_once( 'functions/login.php' );
// Register theme support for title tag, etc.
require_once( 'functions/theme-support.php' );
// Register menu locations to be used by Appearance > Menus.
require_once( 'functions/menus.php' );
// Clean up some WP stuff we don't want or need.
require_once( 'functions/cleanup.php' );
// Load helper functions.
require_once( 'functions/helper-functions.php' );
// Load media functions.
require_once( 'functions/media.php' );
// Theme modifications and text domain translation registration.
require_once( 'functions/theme-mods.php' );
// Comments callback function.
require_once( 'functions/comments.php' );
// Admin functions & modifications.
require_once( 'functions/admin.php' );
// Advanced Custom Field plugin.
require_once( 'functions/acf.php' );
// Add handler for cURL requests and other wp-rest tasks
require_once( 'functions/rest-routes.php' );
// Add walkers for the main nav
require_once( 'classes/nav-drawer.php' );
require_once( 'classes/nav-desktop.php' );

// Add Advising CPT and functionality
require_once( 'post-type/advising.php' );

// Add Home Repair CPT and functionality
require_once( 'post-type/home-repair.php' );

// Add Counseling Agency  CPT and functionality
require_once( 'post-type/counseling-agency.php' );

// we only need this when setting up a multisite network that uses subfolders
// this is because the site itself is considreed too old to use subdirectories, according wo WP
// add_filter( 'allow_subdirectory_install',
// 	create_function( '', 'return true;' )
// );



/***** Exclude pages from search result ********/
add_action( 'pre_get_posts', 'search_filter_exclude_pages_post' );
function search_filter_exclude_pages_post( $query ) {
  if ( ! $query->is_admin && $query->is_search && $query->is_main_query() ) {
    $query->set( 'post__not_in', array( 7854, 3245, 7373, 7270, 2410, 7184, 6302, 5744, 2972, 6110, 7152, 5066, 1932, 7581, 2919, 7530, 7572, 7714, 7532, 5965, 2997, 6258, 7188, 1447 ) );
  }
}

add_filter('acf/settings/show_admin', '__return_true');

if ( ! function_exists( 'framework_head_css' ) ) {
	function framework_head_css() {?>
	<style>
		body.home .content-banner:before {
			display: none;
		}
		.page-id-11307 .intro-text-block {
			z-index: 11;
			position: relative;
		}

		@media screen and (min-width: 1200px) {
			body .cookie-announce {
			bottom: 0;
			top: auto;
			}
			body .toolbar.hide-on-scroll {
				display: flex !important;
			}
			body .header__nav {
				padding: 15px 75px 15px;
			}
			body .header {
				padding-bottom: 125px;
			}
			body .header--home {
				padding-bottom: 0;
			}
			body .header--home {
				padding-bottom: 0;
			}
			body.page-id-11387 .hero__text {
				margin-bottom: 18%;
			}
			body.page-id-11387 .hero__text h1 {
				line-height: 6.2rem !important;
			}
			body .toolbar.toolbar--home.hide-on-scroll {
				background-color: #fff;
			}
		}
	</style>
	<?php }
}
add_action( 'wp_head', 'framework_head_css' );

// Add to functions.php of your child theme (or use Code Snippets plugin)
function fh_mortgage_calculator_shortcode( $atts ) {
    // Enqueue Chart.js and our script + style (loads in footer)
    wp_enqueue_script( 'chartjs-cdn', 'https://cdn.jsdelivr.net/npm/chart.js', array(), null, true );
    wp_enqueue_script( 'fh-mortgage-calculator', get_stylesheet_directory_uri() . '/js/mortgage-calculator.js', array('chartjs-cdn'), filemtime( get_stylesheet_directory() . '/js/mortgage-calculator.js' ), true );
    wp_enqueue_style( 'fh-mortgage-calculator', get_stylesheet_directory_uri() . '/css/mortgage-calculator.css', array(), filemtime( get_stylesheet_directory() . '/css/mortgage-calculator.css' ) );

    ob_start();
    ?>
    <div class="fh-mortgage-calculator">
      <h2>Mortgage Calculator</h2>

      <label>Loan Amount ($)
        <input type="number" class="fh-amount" placeholder="e.g. 250000" />
      </label>

      <label>Annual Interest Rate (%)
        <input type="number" step="0.01" class="fh-interest" placeholder="e.g. 6.5" />
      </label>

      <label>Loan Term (Years)
        <input type="number" class="fh-years" placeholder="e.g. 30" />
      </label>

      <label>Extra Monthly Payment ($)
        <input type="number" class="fh-extra" placeholder="Optional" />
      </label>

      <button class="fh-calc-btn" type="button">Calculate</button>

      <div class="fh-results" aria-live="polite"></div>

      <canvas class="fh-amortization-chart" aria-hidden="false"></canvas>

      <button class="fh-download-csv" type="button" style="display:none">Download Amortization CSV</button>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode( 'mortgage_calculator', 'fh_mortgage_calculator_shortcode' );

add_action('pre_get_posts', function ($query) {
  if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
    return;
  }

  // Content types to hide from search, by their display name
  $exclude_labels = ['Advising', 'Home Repair Funds', 'PHFA Counseling'];

  // Start with every content type that's normally searchable
  $types = get_post_types(['public' => true, 'exclude_from_search' => false], 'objects');

  $keep = [];
  foreach ($types as $slug => $type) {
    if (!in_array($type->labels->name, $exclude_labels, true)) {
      $keep[] = $slug;
    }
  }

  $query->set('post_type', $keep);
});

