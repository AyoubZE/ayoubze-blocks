<?php
if (!defined('ABSPATH')) exit;

class AZB_Lang_Switcher extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name() { return 'azb-lang-switcher'; }
  public function get_title() { return 'AyoubZE: Polylang Switcher'; }
  public function get_icon() { return 'eicon-global-settings'; }
  public function get_categories() { return ['general']; }

  protected function _register_controls() {
    $this->start_controls_section('c', ['label'=>'Content']);

    $this->add_control('layout', [
      'label'=>'Layout',
      'type'=>\Elementor\Controls_Manager::SELECT,
      'options'=>[
        'dropdown' => 'Dropdown',
        'list'     => 'List (Inline)',
        'button'   => 'Single "Other" Button',
      ],
      'default'=>'dropdown'
    ]);

    $this->add_control('show_names', [
      'label'=>'Show Names',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'default'=>'yes'
    ]);

    $this->add_control('show_flags', [
      'label'=>'Show Flags',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'default'=>'yes'
    ]);

    $this->add_control('hide_current', [
      'label'=>'Hide Current Language',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'default'=>''
    ]);

    $this->end_controls_section();

    // Style Sections
    $this->start_controls_section('s_common', ['label'=>'General Styling','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    
    $this->add_control('text_color', [
      'label'=>'Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-lang-item, {{WRAPPER}} .azb-lang-trigger'=>'color: {{VALUE}};']
    ]);

    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'text_typo',
      'selector'=>'{{WRAPPER}} .azb-lang-item, {{WRAPPER}} .azb-lang-trigger'
    ]);

    $this->add_control('flag_size', [
      'label'=>'Flag Size (px)',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>10,'max'=>100]],
      'default'=>['size'=>18],
      'selectors'=>['{{WRAPPER}} img.pll-flag'=>'width: {{SIZE}}{{UNIT}}; height: auto;']
    ]);

    $this->end_controls_section();

    $this->start_controls_section('s_dropdown', [
      'label'=>'Dropdown Specific',
      'tab'=>\Elementor\Controls_Manager::TAB_STYLE,
      'condition'=>['layout'=>'dropdown']
    ]);

    $this->add_control('drop_bg', [
      'label'=>'Menu Background',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-lang-dropdown-menu'=>'background: {{VALUE}};']
    ]);

    $this->end_controls_section();
  }

  protected function render() {
    if (!function_exists('pll_the_languages')) return;

    $s = $this->get_settings_for_display();
    $langs = pll_the_languages(['raw' => 1]);
    if (empty($langs)) return;

    $dir = azb_dir();
    $current = null;
    $others = [];

    foreach ($langs as $l) {
      if ($l['current_lang']) {
        $current = $l;
      } else {
        $others[] = $l;
      }
    }

    echo '<div class="azb-lang-wrapper azb-layout-' . esc_attr($s['layout']) . '" dir="'.esc_attr($dir).'">';

    if ($s['layout'] === 'button') {
      // Single button for the next common language or first other
      if (!empty($others)) {
        $target = $others[0];
        $this->render_item($target, $s, 'azb-lang-btn');
      }
    } elseif ($s['layout'] === 'list') {
      echo '<div class="azb-lang-list">';
      foreach ($langs as $l) {
        if ($s['hide_current'] === 'yes' && $l['current_lang']) continue;
        $this->render_item($l, $s, 'azb-lang-item' . ($l['current_lang'] ? ' is-active' : ''));
      }
      echo '</div>';
    } else {
      // Dropdown
      echo '<div class="azb-lang-dropdown">';
      echo '<div class="azb-lang-trigger">';
      if ($current) $this->render_lang_item($current, $s);
      echo ' <i class="eicon-chevron-down"></i></div>';
      echo '<div class="azb-lang-dropdown-menu">';
      foreach ($langs as $l) {
        if ($s['hide_current'] === 'yes' && $l['current_lang']) continue;
        $this->render_item($l, $s, 'azb-lang-item' . ($l['current_lang'] ? ' is-active' : ''));
      }
      echo '</div></div>';
    }

    echo '</div>';
  }

  public function render_item($l, $s, $class) {
    echo '<a href="' . esc_url($l['url']) . '" class="' . esc_attr($class) . '">';
    $this->render_lang_item($l, $s);
    echo '</a>';
  }

  private function render_lang_item($l, $s) {
    if ($s['show_flags'] === 'yes' && !empty($l['flag'])) {
        echo $l['flag']; // Polylang returns <img> tag
    }
    if ($s['show_names'] === 'yes') {
        echo '<span class="azb-lang-name">' . esc_html($l['name']) . '</span>';
    }
  }
}
