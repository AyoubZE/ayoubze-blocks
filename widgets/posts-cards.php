<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Posts_Cards extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_posts_cards'; }
  public function get_title(){ return 'AyoubZE: Posts Cards'; }
  public function get_icon(){ return 'eicon-post-list'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('category_id',[
      'label'=>'Category',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_categories_options(),
      'multiple'=>true,
      'default'=>[]
    ]);
    $this->add_control('count',[
      'label'=>'Count',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>12,'step'=>1,'default'=>3
    ]);
    $this->add_control('readmore',[
      'label'=>'Read More Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'اقرأ المزيد →'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-cardItem');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub','{{WRAPPER}} .azb-kicker');
    $this->azb_register_query_controls();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(1, (int)((isset($s['count']) ? $s['count'] : 3)));
    $offset = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);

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

    if(!empty($s['category_id'])) {
      $args['category__in'] = array_map('intval', (array)$s['category_id']);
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
      <div class="azb-grid azb-cards-3">
        <?php while($q->have_posts()): $q->the_post();
          $subtitle = get_post_meta(get_the_ID(), '_azb_subtitle', true);
          $subtitle = $subtitle ? $subtitle : $this->azb_words(get_the_excerpt() ?: get_the_content(), 16);
        ?>
          <div class="azb-card azb-cardItem azb-pad">
            <div class="azb-kicker"><?php echo wp_kses_post(get_the_category_list('، ')); ?></div>
            <h3 class="azb-title"><?php the_title(); ?></h3>
            <p class="azb-sub"><?php echo esc_html($subtitle); ?></p>
            <a class="azb-link" href="<?php the_permalink(); ?>"><?php echo $rm; ?></a>
          </div>
        <?php endwhile; ?>
      </div>
      <?php if ($s['pagination'] === 'yes') $this->azb_render_pagination($q); ?>
    </div>
    <?php
    wp_reset_postdata();
  }
}
