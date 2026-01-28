<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_News_Featured_List extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_news_featured_list'; }
  public function get_title(){ return 'AyoubZE: News Featured + List'; }
  public function get_icon(){ return 'eicon-posts-grid'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('label',[
      'label'=>'Label',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'أخبار'
    ]);
    $this->add_control('category_id',[
      'label'=>'Category',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_categories_options(),
      'multiple'=>true,
      'default'=>[]
    ]);
    $this->add_control('total',[
      'label'=>'Total Posts',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>2,'max'=>20,'step'=>1,'default'=>5
    ]);
    $this->add_control('excerpt_len',[
      'label'=>'Featured Excerpt Words',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>5,'max'=>60,'step'=>1,'default'=>22
    ]);
    $this->add_control('show_thumb',[
      'label'=>'Show Featured Image',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'return_value'=>'yes','default'=>'yes'
    ]);
    $this->add_control('list_spacing',[
      'label'=>'List Spacing',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'range'=>['px'=>['min'=>0,'max'=>50]],
      'default'=>['size'=>18,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-newsSide'=>'gap: {{SIZE}}{{UNIT}};']
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-mini, {{WRAPPER}} .azb-feat');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub','{{WRAPPER}} .azb-kicker');
    $this->azb_register_query_controls();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $total = max(2, (int)((isset($s['total']) ? $s['total'] : 5)));
    $offset = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);

    $args = [
      'post_type'=>'post',
      'posts_per_page'=>$total,
      'post_status'=>'publish',
      'ignore_sticky_posts'=>true,
      'paged' => $paged,
      'order' => isset($s['order']) ? $s['order'] : 'DESC',
    ];

    if ($offset > 0) {
      $args['offset'] = $offset + (($paged - 1) * $total);
    }

    if(!empty($s['category_id'])) {
      $args['category__in'] = array_map('intval', (array)$s['category_id']);
    }
    $q = new \WP_Query($args);

    if ($offset > 0) {
        $total_posts = max(0, $q->found_posts - $offset);
        $q->max_num_pages = ceil($total_posts / $total);
    }

    if(!$q->have_posts()) return;

    $posts = $q->posts;
    $featured = array_shift($posts);

    $label = esc_html((isset($s['label']) ? $s['label'] : ''));
    $feat_title = get_the_title($featured);
    $feat_link = get_permalink($featured);
    $feat_excerpt = has_excerpt($featured) ? $featured->post_excerpt : $featured->post_content;
    $feat_excerpt = esc_html($this->azb_words($feat_excerpt, (int)((isset($s['excerpt_len']) ? $s['excerpt_len'] : 22))));
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>" data-lang="<?php echo esc_attr(azb_lang()); ?>">
      <div class="azb-news">
        <div class="azb-card azb-feat">
          <?php if(((isset($s['show_thumb']) ? $s['show_thumb'] : ''))==='yes' && has_post_thumbnail($featured)): ?>
            <div class="azb-img" style="height:360px"><?php echo get_the_post_thumbnail($featured, 'large'); ?></div>
          <?php endif; ?>
          <div class="azb-pad">
            <div class="azb-kicker"><?php echo $label; ?></div>
            <h3 class="azb-title" style="font-size:26px">
              <a href="<?php echo esc_url($feat_link); ?>" style="color:var(--azb-title);text-decoration:none"><?php echo esc_html($feat_title); ?></a>
            </h3>
            <p class="azb-sub" style="font-size:15px"><?php echo $feat_excerpt; ?></p>
          </div>
        </div>
        <div class="azb-newsSideWrapper">
          <div class="azb-newsSide">
            <?php foreach($posts as $p): ?>
              <div class="azb-card azb-mini azb-pad">
                <div class="azb-kicker"><?php echo $label; ?></div>
                <h3 class="azb-title" style="font-size:18px;margin-bottom:6px">
                  <a href="<?php echo esc_url(get_permalink($p)); ?>" class="azb-link" style="color:var(--azb-title);text-decoration:none"><?php echo esc_html(get_the_title($p)); ?></a>
                </h3>
                <p class="azb-sub"><?php echo esc_html($this->azb_words(has_excerpt($p) ? $p->post_excerpt : $p->post_content, 14)); ?></p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
      <?php if ($s['pagination'] === 'yes') $this->azb_render_pagination($q); ?>
    </div>
    <?php
    wp_reset_postdata();
  }
}
