<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Projects_Grid extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_projects_grid'; }
  public function get_title(){ return 'AyoubZE: Projects Grid (CPT)'; }
  public function get_icon(){ return 'eicon-gallery-grid'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('category_id',[
      'label'=>'Project Category',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_terms_options('bh_project_cat'),
      'multiple'=>true,
      'default'=>[]
    ]);
    $this->add_control('count',[
      'label'=>'Count',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>30,'step'=>1,'default'=>3
    ]);
    $this->add_control('readmore',[
      'label'=>'Read More Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'اقرأ المزيد →'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-projCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub',null);
    $this->azb_register_query_controls();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(1, (int)((isset($s['count']) ? $s['count'] : 3)));
    $offset = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);

    $tax_query = [];
    $cat_ids = isset($s['category_id']) ? (array)$s['category_id'] : [];
    $cat_ids = array_filter(array_map('intval', $cat_ids));

    if(!empty($cat_ids)){
      $tax_query[] = [
        'taxonomy'=>'bh_project_cat',
        'field'=>'term_id',
        'terms'=>$cat_ids,
        'operator'=>'IN'
      ];
    }

    $args = [
      'post_type'=>'bh_project',
      'posts_per_page'=>$count,
      'post_status'=>'publish',
      'tax_query'=>$tax_query,
      'paged' => $paged,
      'order' => isset($s['order']) ? $s['order'] : 'DESC',
    ];

    if ($offset > 0) {
      $args['offset'] = $offset + (($paged - 1) * $count);
    }

    $q = new \WP_Query($args);

    if ($offset > 0) {
        $total_posts = max(0, $q->found_posts - $offset);
        $q->max_num_pages = ceil($total_posts / $count);
    }

    if(!$q->have_posts()) return;
    $rm = esc_html((isset($s['readmore']) ? $s['readmore'] : 'اقرأ المزيد →'));
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <div class="azb-grid azb-projects">
        <?php while($q->have_posts()): $q->the_post();
          $subtitle = get_post_meta(get_the_ID(), '_azb_subtitle', true);
          $subtitle = $subtitle ? $subtitle : $this->azb_words(get_the_excerpt() ?: get_the_content(), 16);
        ?>
          <div class="azb-card azb-projCard">
            <?php if(has_post_thumbnail()): ?>
              <div class="azb-img" style="height:220px"><?php the_post_thumbnail('large'); ?></div>
            <?php endif; ?>
            <div class="azb-projBody">
              <h3 class="azb-title azb-projTitle"><?php the_title(); ?></h3>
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
