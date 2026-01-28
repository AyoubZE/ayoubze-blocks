<?php
if (!defined('ABSPATH')) exit;

trait AZB_Widget_Helpers {
  protected function azb_dir_class(){
    return azb_is_rtl() ? 'azb-dir-rtl' : 'azb-dir-ltr';
  }

  protected function azb_words($text, $limit){
    $text = wp_strip_all_tags($text);
    $arr = preg_split('/\s+/', trim($text));
    if (count($arr) <= $limit) return $text;
    return implode(' ', array_slice($arr, 0, $limit)) . '...';
  }

  protected function azb_terms_options($tax){
    $terms = get_terms(['taxonomy'=>$tax,'hide_empty'=>false]);
    $out = ['' => 'All'];
    if (!is_wp_error($terms)) foreach ($terms as $t) $out[(string)$t->term_id] = $t->name;
    return $out;
  }

  protected function azb_categories_options(){
    $terms = get_terms(['taxonomy'=>'category','hide_empty'=>false]);
    $out = ['' => 'All'];
    if (!is_wp_error($terms)) foreach ($terms as $t) $out[(string)$t->term_id] = $t->name;
    return $out;
  }

  protected function azb_add_card_style_controls($wrapper_selector){
    // Container
    $this->start_controls_section('azb_style_card', ['label'=>'Card','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
      'name' => 'card_bg',
      'selector' => $wrapper_selector,
    ]);
    $this->add_responsive_control('card_padding', [
      'label'=>'Padding',
      'type'=>\Elementor\Controls_Manager::DIMENSIONS,
      'size_units'=>['px','em','%'],
      'default'=>['top'=>22,'right'=>22,'bottom'=>22,'left'=>22,'unit'=>'px'],
      'selectors'=>[$wrapper_selector=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']
    ]);
    $this->add_responsive_control('card_radius', [
      'label'=>'Border Radius',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>0,'max'=>50]],
      'default'=>['size'=>18,'unit'=>'px'],
      'selectors'=>[$wrapper_selector=>'border-radius: {{SIZE}}{{UNIT}};']
    ]);

    $this->end_controls_section();
  }

  protected function azb_add_typo_controls($title_sel, $sub_sel, $kicker_sel=null){
    $this->start_controls_section('azb_style_text', ['label'=>'Typography','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);

    if($kicker_sel){
      $this->add_control('kicker_color', [
        'label'=>'Kicker Color',
        'type'=>\Elementor\Controls_Manager::COLOR,
        'selectors'=>[$kicker_sel=>'color: {{VALUE}};']
      ]);
      $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
        'name'=>'kicker_typo',
        'selector'=>$kicker_sel
      ]);
    }

    $this->add_control('title_color', [
      'label'=>'Title Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>[$title_sel=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'title_typo',
      'selector'=>$title_sel
    ]);

    $this->add_control('sub_color', [
      'label'=>'Text Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>[$sub_sel=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'sub_typo',
      'selector'=>$sub_sel
    ]);

    $this->end_controls_section();
  }

  protected function azb_register_query_controls() {
    $this->start_controls_section('azb_query_section', ['label' => 'Query & Pagination', 'tab' => \Elementor\Controls_Manager::TAB_CONTENT]);
    
    $this->add_control('offset', [
      'label' => 'Offset',
      'type' => \Elementor\Controls_Manager::NUMBER,
      'min' => 0,
      'default' => 0,
      'description' => 'Number of posts to skip.'
    ]);

    $this->add_control('pagination', [
      'label' => 'Enable Pagination',
      'type' => \Elementor\Controls_Manager::SWITCHER,
      'label_on' => 'Yes',
      'label_off' => 'No',
      'return_value' => 'yes',
      'default' => '',
    ]);

    $this->add_control('order', [
      'label' => 'Order',
      'type' => \Elementor\Controls_Manager::SELECT,
      'options' => [
        'DESC' => 'Newest First',
        'ASC'  => 'Oldest First',
      ],
      'default' => 'DESC',
    ]);

    $this->end_controls_section();
  }

  protected function azb_render_pagination($query) {
    if ($query->max_num_pages <= 1) return;

    $big = 999999999;
    echo '<div class="azb-pagination">';
    echo paginate_links([
      'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
      'format' => '?paged=%#%',
      'current' => max(1, get_query_var('paged')),
      'total' => $query->max_num_pages,
      'prev_text' => '«',
      'next_text' => '»',
    ]);
    echo '</div>';
  }
}

