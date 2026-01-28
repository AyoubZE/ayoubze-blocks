<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Posts_Grid_Filter extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_posts_grid_filter'; }
  public function get_title(){ return 'AyoubZE: Posts Grid + Filters'; }
  public function get_icon(){ return 'eicon-posts-grid'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

    $this->add_control('category_ids',[
      'label'=>'Categories (multi)',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_categories_options(),
      'multiple'=>true,
      'default'=>[]
    ]);

    $this->add_control('count',[
      'label'=>'Posts Count',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>3,'max'=>60,'step'=>1,'default'=>9
    ]);

    $this->add_control('show_filters',[
      'label'=>'Show Category Filters',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'return_value'=>'yes','default'=>'yes'
    ]);

    $this->add_control('show_search',[
      'label'=>'Show Instant Search',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'return_value'=>'yes','default'=>'yes'
    ]);

    $this->add_control('all_label',[
      'label'=>'All Label',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'كل الأنواع'
    ]);

    $this->add_control('search_placeholder',[
      'label'=>'Search Placeholder',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'ابحث في الأرشيف...'
    ]);

    $this->add_control('readmore',[
      'label'=>'Read More Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'اقرأ المزيد →'
    ]);

    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-postCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub','{{WRAPPER}} .azb-kicker');
    $this->azb_register_query_controls();

    $this->start_controls_section('s_filter', ['label'=>'Filters UI','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_control('pill_bg',[
      'label'=>'Pill BG',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-pill'=>'background: {{VALUE}};']
    ]);
    $this->add_control('pill_color',[
      'label'=>'Pill Text',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-pill'=>'color: {{VALUE}};']
    ]);
    $this->add_control('search_bg',[
      'label'=>'Search BG',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-search'=>'background: {{VALUE}};']
    ]);
    $this->add_control('search_color',[
      'label'=>'Search Text',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-search'=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'filter_typo',
      'selector'=>'{{WRAPPER}} .azb-pill, {{WRAPPER}} .azb-search'
    ]);
    $this->end_controls_section();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(3, (int)((isset($s['count']) ? $s['count'] : 9)));
    $offset = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);
    $cat_ids = (isset($s['category_ids']) ? $s['category_ids'] : []);
    $cat_ids = is_array($cat_ids) ? array_values(array_filter(array_map('intval', $cat_ids))) : [];

    $args = [
      'post_type'=>'post',
      'posts_per_page'=>$count,
      'post_status'=>'publish',
      'ignore_sticky_posts'=>true,
      'paged' => $paged,
      'order' => isset($s['order']) ? $s['order'] : 'DESC',
    ];

    if ($offset > 0) {
      $args['offset'] = $offset + (($paged - 1) * $count);
    }

    if(!empty($cat_ids)){
      $args['tax_query'] = [[
        'taxonomy'=>'category',
        'field'=>'term_id',
        'terms'=>$cat_ids,
        'operator'=>'IN',
      ]];
    }

    $q = new \WP_Query($args);

    if ($offset > 0) {
        $total_posts = max(0, $q->found_posts - $offset);
        $q->max_num_pages = ceil($total_posts / $count);
    }

    if(!$q->have_posts()) return;

    // Build filter categories from selected cats (or from posts if none selected)
    $filter_terms = [];
    if(!empty($cat_ids)){
      $terms = get_terms(['taxonomy'=>'category','include'=>$cat_ids,'hide_empty'=>false]);
      if(!is_wp_error($terms)) $filter_terms = $terms;
    } else {
      // derive from returned posts
      $seen = [];
      foreach($q->posts as $p){
        $ts = get_the_terms($p->ID, 'category');
        if(!$ts || is_wp_error($ts)) continue;
        foreach($ts as $t){
          if(isset($seen[$t->term_id])) continue;
          $seen[$t->term_id]=true;
          $filter_terms[] = $t;
        }
      }
    }

    $show_filters = ((isset($s['show_filters']) ? $s['show_filters'] : '')) === 'yes';
    $show_search = ((isset($s['show_search']) ? $s['show_search'] : '')) === 'yes';
    $all_label = esc_html((isset($s['all_label']) ? $s['all_label'] : 'All'));
    $ph = esc_attr((isset($s['search_placeholder']) ? $s['search_placeholder'] : 'Search...'));
    $rm = esc_html((isset($s['readmore']) ? $s['readmore'] : 'اقرأ المزيد →'));

    $root_id = 'azb_filter_' . $this->get_id();
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>" id="<?php echo esc_attr($root_id); ?>" data-azb-filter-root>
      <?php if($show_filters || $show_search): ?>
        <div class="azb-filters">
          <?php if($show_filters): ?>
            <button type="button" class="azb-pill active" data-azb-pill="all"><?php echo $all_label; ?></button>
            <?php foreach($filter_terms as $t): ?>
              <button type="button" class="azb-pill" data-azb-pill="<?php echo esc_attr($t->slug); ?>"><?php echo esc_html($t->name); ?></button>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php if($show_search): ?>
            <input class="azb-search" data-azb-search placeholder="<?php echo $ph; ?>" />
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <div class="azb-grid azb-cards-3">
        <?php while($q->have_posts()): $q->the_post();
          $subtitle = get_post_meta(get_the_ID(), '_azb_subtitle', true);
          $subtitle = $subtitle ? $subtitle : $this->azb_words(get_the_excerpt() ?: get_the_content(), 18);
          $cats = get_the_terms(get_the_ID(), 'category');
          $slugs = [];
          if($cats && !is_wp_error($cats)) foreach($cats as $t) $slugs[] = $t->slug;
          $cats_csv = implode(',', $slugs);
          $text = wp_strip_all_tags(get_the_title().' '.$subtitle);
        ?>
          <div class="azb-card azb-postCard" data-azb-card data-azb-cats="<?php echo esc_attr($cats_csv); ?>" data-azb-text="<?php echo esc_attr($text); ?>">
            <?php if(has_post_thumbnail()): ?>
              <div class="azb-img" style="height:220px"><?php the_post_thumbnail('large'); ?></div>
            <?php endif; ?>
            <div class="azb-projBody">
              <div class="azb-kicker"><?php echo wp_kses_post(get_the_category_list('، ')); ?></div>
              <h3 class="azb-title"><?php the_title(); ?></h3>
              <p class="azb-sub" style="margin-bottom:12px"><?php echo esc_html($subtitle); ?></p>
              <a class="azb-link" href="<?php the_permalink(); ?>"><?php echo $rm; ?></a>
            </div>
          </div>
        <?php endwhile; ?>
      </div>
      <?php if ($s['pagination'] === 'yes') $this->azb_render_pagination($q); ?>
    </div>
    <?php
    wp_reset_postdata();
  }
}
