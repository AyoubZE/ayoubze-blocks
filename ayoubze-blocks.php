<?php
/**
 * Plugin Name: AyoubZE Blocks
 * Description: Elementor widgets (Hero, News, Posts, Events, Projects, Team, Contact) with CPT integration + Polylang-aware RTL/LTR flipping.
 * Version: 1.2.0
 * Author: Ayoub Zeineddin
 * Author URI: https://ayoubze.xyz
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 *
 * Copyright (C) 2026 Ayoub Zeineddin
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/inc/settings.php';
require_once __DIR__ . '/inc/dynamic-tags.php';




// Flush rewrites on (de)activation so single/archive URLs work immediately.
register_activation_hook(__FILE__, function(){
  if (function_exists('azb_register_cpts')) { azb_register_cpts(); }
  flush_rewrite_rules();
});
register_deactivation_hook(__FILE__, function(){
  flush_rewrite_rules();
});

// AyoubZE RTL helpers (force direction + right alignment when is_rtl())
add_action('wp_enqueue_scripts', function(){
  wp_enqueue_style('azb-rtl', plugin_dir_url(__FILE__) . 'assets/azb-rtl.css', [], '1.0.5');
}, 20);
add_action('elementor/editor/after_enqueue_styles', function(){
  wp_enqueue_style('azb-rtl', plugin_dir_url(__FILE__) . 'assets/azb-rtl.css', [], '1.0.5');
}, 20);


/**
 * Helpers
 */
function azb_is_rtl(){
  // Polylang will set locale and is_rtl() will reflect RTL languages (Arabic/Hebrew/etc.)
  return function_exists('is_rtl') ? is_rtl() : false;
}
function azb_dir(){
  return azb_is_rtl() ? 'rtl' : 'ltr';
}
function azb_lang(){
  if (function_exists('pll_current_language')) {
    $slug = pll_current_language('slug');
    if ($slug) return $slug;
  }
  return determine_locale();
}

/**
 * CPTs
 */
function azb_register_cpts(){
register_post_type('bh_event', [
    'labels' => [
      'name' => 'Events',
      'singular_name' => 'Event',
      'add_new_item' => 'Add New Event',
      'edit_item' => 'Edit Event',
    ],
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-calendar-alt',
    'supports' => ['title','editor','thumbnail','excerpt'],
    'rewrite' => ['slug' => 'events'],
    'show_in_rest' => true,
  ]);

  register_post_type('bh_project', [
    'labels' => [
      'name' => 'Projects',
      'singular_name' => 'Project',
      'add_new_item' => 'Add New Project',
      'edit_item' => 'Edit Project',
    ],
    'public' => true,
    'has_archive' => true,
    'menu_icon' => 'dashicons-portfolio',
    'supports' => ['title','editor','thumbnail','excerpt'],
    'rewrite' => ['slug' => 'projects'],
    'show_in_rest' => true,
  ]);

  register_post_type('bh_team', [
    'labels' => [
      'name' => 'Team Members',
      'singular_name' => 'Team Member',
      'add_new_item' => 'Add Team Member',
      'edit_item' => 'Edit Team Member',
    ],
    'public' => true,
    'has_archive' => false,
    'menu_icon' => 'dashicons-groups',
    'supports' => ['title','thumbnail','editor','excerpt'],
    'rewrite' => ['slug' => 'team'],
    'show_in_rest' => true,
  ]);

  register_taxonomy('bh_event_cat', ['bh_event'], [
    'labels' => ['name'=>'Event Categories','singular_name'=>'Event Category'],
    'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,
    'rewrite'=>['slug'=>'event-category'],
  ]);

  register_taxonomy('bh_project_cat', ['bh_project'], [
    'labels' => ['name'=>'Project Categories','singular_name'=>'Project Category'],
    'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,
    'rewrite'=>['slug'=>'project-category'],
  ]);

  register_taxonomy('bh_team_cat', ['bh_team'], [
    'labels' => ['name'=>'Team Categories','singular_name'=>'Team Category'],
    'public'=>true,'hierarchical'=>true,'show_in_rest'=>true,
    'rewrite'=>['slug'=>'team-category'],
  ]);

}

/**
 * Meta boxes
 */
add_action('add_meta_boxes', function () {
  add_meta_box('bh_event_meta', 'Event Details', 'azb_event_meta_box', 'bh_event', 'side', 'default');
  add_meta_box('bh_subtitle_meta', 'Subtitle', 'azb_subtitle_meta_box', 'bh_project', 'side', 'default');
  add_meta_box('bh_subtitle_meta_post', 'Subtitle', 'azb_subtitle_meta_box', 'post', 'side', 'default');
  add_meta_box('bh_team_meta', 'Team Details', 'azb_team_meta_box', 'bh_team', 'side', 'default');

});

add_action('init','azb_register_cpts');

function azb_event_meta_box($post){
  wp_nonce_field('azb_save_meta', 'azb_meta_nonce');
  $date = get_post_meta($post->ID, '_azb_event_date', true); // YYYY-MM-DD
  $btn_label = get_post_meta($post->ID, '_azb_event_btn_label', true);
  $btn_url = get_post_meta($post->ID, '_azb_event_btn_url', true);
  echo '<p><label><b>Date</b></label><br><input type="date" name="azb_event_date" value="'.esc_attr($date).'" style="width:100%"></p>';
  echo '<p><label><b>Button Label</b></label><br><input type="text" name="azb_event_btn_label" value="'.esc_attr($btn_label).'" style="width:100%"></p>';
  echo '<p><label><b>Button URL</b></label><br><input type="url" name="azb_event_btn_url" value="'.esc_attr($btn_url).'" style="width:100%"></p>';
}

function azb_subtitle_meta_box($post){
  wp_nonce_field('azb_save_meta', 'azb_meta_nonce');
  $subtitle = get_post_meta($post->ID, '_azb_subtitle', true);
  echo '<p><label><b>Subtitle</b></label><br><input type="text" name="azb_subtitle" value="'.esc_attr($subtitle).'" style="width:100%"></p>';
}

function azb_team_meta_box($post){
  wp_nonce_field('azb_save_meta', 'azb_meta_nonce');
  $role = get_post_meta($post->ID, '_azb_role', true);
  echo '<p><label><b>Role</b></label><br><input type="text" name="azb_role" value="'.esc_attr($role).'" style="width:100%"></p>';
}

add_action('save_post', function ($post_id) {
  if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
  if (!isset($_POST['azb_meta_nonce']) || !wp_verify_nonce($_POST['azb_meta_nonce'], 'azb_save_meta')) return;
  if (!current_user_can('edit_post', $post_id)) return;

  if (isset($_POST['azb_event_date'])) update_post_meta($post_id, '_azb_event_date', sanitize_text_field($_POST['azb_event_date']));
  if (isset($_POST['azb_event_btn_label'])) update_post_meta($post_id, '_azb_event_btn_label', sanitize_text_field($_POST['azb_event_btn_label']));
  if (isset($_POST['azb_event_btn_url'])) update_post_meta($post_id, '_azb_event_btn_url', esc_url_raw($_POST['azb_event_btn_url']));

  if (isset($_POST['azb_subtitle'])) update_post_meta($post_id, '_azb_subtitle', sanitize_text_field($_POST['azb_subtitle']));
  if (isset($_POST['azb_role'])) update_post_meta($post_id, '_azb_role', sanitize_text_field($_POST['azb_role']));
});

/**
 * CPT templates fallback (if theme does not provide single-bh_event.php etc.)
 */
add_filter('template_include', function($template){
  
  // IMPORTANT: Only run this filter for our custom post types
  // Early return for regular posts, pages, and other post types
  $is_our_cpt = is_singular(['bh_event', 'bh_project', 'bh_team']) || 
                is_post_type_archive(['bh_event', 'bh_project', 'bh_team']) || 
                is_tax(['bh_event_cat', 'bh_project_cat', 'bh_team_cat']);
  
  if (!$is_our_cpt) {
    return $template; // Don't interfere with regular posts/pages
  }

  // If Elementor Pro Theme Builder already resolved a template, do not override it.
  if (is_string($template) && (strpos($template, 'elementor') !== false || strpos($template, 'elementor-pro') !== false)) {
    return $template;
  }

  // If Elementor Pro is active and a Theme Builder template exists for this location, let Elementor handle it.
  $elementor_has_tb = function($location){
  if (!did_action('elementor/loaded')) return false;
  if (!class_exists('\ElementorPro\Plugin')) return false;
  if (!method_exists('\ElementorPro\Plugin', 'instance')) return false;
  $pro = \ElementorPro\Plugin::instance();
  if (!$pro || !isset($pro->modules_manager) || !method_exists($pro->modules_manager, 'get_modules')) return false;
  $theme_builder = $pro->modules_manager->get_modules('theme-builder');
  if (!$theme_builder || !method_exists($theme_builder, 'get_conditions_manager')) return false;
  $cm = $theme_builder->get_conditions_manager();
  if (!$cm || !method_exists($cm, 'get_documents_for_location')) return false;
  $docs = $cm->get_documents_for_location($location);
  return !empty($docs);
};

  // Determine Theme Builder location for this request.
  $location = null;
  if (is_singular(['bh_event', 'bh_project', 'bh_team'])) {
    $location = 'single';
  } elseif (is_post_type_archive(['bh_event', 'bh_project', 'bh_team']) || is_tax(['bh_event_cat','bh_project_cat','bh_team_cat'])) {
    $location = 'archive';
  }

  if ($location && $elementor_has_tb($location)) {
    return $template;
  }

  // Plugin fallback templates (only if Theme Builder does NOT provide one)

  if (is_post_type_archive('bh_event')) {
    $t = __DIR__ . '/templates/archive-bh_event.php';
    if (file_exists($t)) return $t;
  }
  if (is_tax('bh_event_cat')) {
    $t = __DIR__ . '/templates/taxonomy-bh_event_cat.php';
    if (file_exists($t)) return $t;
  }


  if (is_post_type_archive('bh_project')) {
    $t = __DIR__ . '/templates/archive-bh_project.php';
    if (file_exists($t)) return $t;
  }
  if (is_tax('bh_project_cat')) {
    $t = __DIR__ . '/templates/taxonomy-bh_project_cat.php';
    if (file_exists($t)) return $t;
  }


  if (is_post_type_archive('bh_team')) {
    $t = __DIR__ . '/templates/archive-bh_team.php';
    if (file_exists($t)) return $t;
  }
  if (is_tax('bh_team_cat')) {
    $t = __DIR__ . '/templates/taxonomy-bh_team_cat.php';
    if (file_exists($t)) return $t;
  }
  


  return $template;
}, 99999);

/**
 * Elementor bootstrap
 */
add_action('plugins_loaded', function () {
  if (!did_action('elementor/loaded')) return;

    // Add custom Elementor category
  add_action('elementor/elements/categories_registered', function($elements_manager){
    $elements_manager->add_category('ayoubze-blocks', [
      'title' => 'AyoubZE Blocks',
      'icon'  => 'fa fa-layer-group',
    ]);
  });

add_action('elementor/widgets/register', function ($manager) {
    require_once __DIR__ . '/widgets/_helpers.php';
    require_once __DIR__ . '/widgets/hero.php';
    require_once __DIR__ . '/widgets/news-featured-list.php';
    require_once __DIR__ . '/widgets/posts-cards.php';
    require_once __DIR__ . '/widgets/events.php';
    require_once __DIR__ . '/widgets/projects-grid.php';
    require_once __DIR__ . '/widgets/team-members.php';
    require_once __DIR__ . '/widgets/contact-info.php';
    require_once __DIR__ . '/widgets/contact-form.php';
    require_once __DIR__ . '/widgets/posts-grid-filter.php';
    require_once __DIR__ . '/widgets/event-card.php';
    require_once __DIR__ . '/widgets/research-articles.php';
    require_once __DIR__ . '/widgets/news-ticker.php';
    require_once __DIR__ . '/widgets/lang-switcher.php';

    $manager->register(new \AZB_Hero_Widget());
    $manager->register(new \AZB_News_Featured_List());
    $manager->register(new \AZB_Posts_Cards());
    $manager->register(new \AZB_Events());
    $manager->register(new \AZB_Projects_Grid());
    $manager->register(new \AZB_Team_Members());
    $manager->register(new \AZB_Contact_Info());
    $manager->register(new \AZB_Contact_Form());
    $manager->register(new \AZB_Posts_Grid_Filter());
    $manager->register(new \AZB_Event_Card());
    $manager->register(new \AZB_Research_Articles());
    $manager->register(new \AZB_News_Ticker());
    $manager->register(new \AZB_Lang_Switcher());
    
    require_once __DIR__ . '/widgets/info-card.php';
    $manager->register(new \AZB_Info_Card());

    // New Single Post Widgets (v1.2)
    require_once __DIR__ . '/widgets/breadcrumbs.php';
    require_once __DIR__ . '/widgets/social-share.php';
    require_once __DIR__ . '/widgets/related-content.php';
    require_once __DIR__ . '/widgets/event-header.php';
    require_once __DIR__ . '/widgets/project-header.php';
    
    $manager->register(new \AZB_Breadcrumbs_Widget());
    $manager->register(new \AZB_Social_Share_Widget());
    $manager->register(new \AZB_Related_Content_Widget());
    $manager->register(new \AZB_Event_Header_Widget());
    $manager->register(new \AZB_Project_Header_Widget());
  });

  add_action('wp_enqueue_scripts', function () {
    wp_register_style('azb-widgets', plugins_url('assets/azb-widgets.css', __FILE__), [], '1.0.0');
    wp_enqueue_style('azb-widgets');

    wp_register_script('azb-filters', plugins_url('assets/azb-filters.js', __FILE__), [], '1.0.0', true);
    wp_enqueue_script('azb-filters');
  }, 20);
});
