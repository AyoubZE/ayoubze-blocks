<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Events extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_events'; }
  public function get_title(){ return 'AyoubZE: Events (CPT)'; }
  public function get_icon(){ return 'eicon-calendar'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('layout',[
      'label'=>'Layout',
      'type'=>\Elementor\Controls_Manager::SELECT,
      'options'=>['list'=>'List','grid'=>'Grid'],
      'default'=>'list'
    ]);
    $this->add_control('category_id',[
      'label'=>'Event Category',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_terms_options('bh_event_cat'),
      'multiple'=>true,
      'default'=>[]
    ]);
    $this->add_control('count',[
      'label'=>'Count',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>30,'step'=>1,'default'=>2
    ]);
    $this->add_control('default_btn_label',[
      'label'=>'Default Button Label',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'تفاصيل'
    ]);

    $this->add_control('event_status', [
      'label' => 'Event Status',
      'type' => \Elementor\Controls_Manager::SELECT,
      'options' => [
        'all'      => 'All Events',
        'upcoming' => 'Upcoming',
        'past'     => 'Past (Archive)',
      ],
      'default' => 'all',
    ]);

    $this->add_control('show_featured_image', [
      'label' => 'Show Featured Image',
      'type' => \Elementor\Controls_Manager::SWITCHER,
      'default' => 'yes',
      'separator' => 'before',
      'condition' => ['layout' => 'grid']
    ]);

    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-eventRow, {{WRAPPER}} .azb-eventCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-eventTitle','{{WRAPPER}} .azb-eventDesc',null);

    $this->start_controls_section('s_btn', ['label'=>'Button','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_control('btn_bg',[
      'label'=>'BG',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn'=>'background: {{VALUE}};']
    ]);
    $this->add_control('btn_color',[
      'label'=>'Text',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn'=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'btn_typo',
      'selector'=>'{{WRAPPER}} .azb-btn'
    ]);
    $this->end_controls_section();
    $this->azb_register_query_controls();
  }

  private function month_ar($m){
    $map = ['01'=>'يناير','02'=>'فبراير','03'=>'مارس','04'=>'أبريل','05'=>'مايو','06'=>'يونيو','07'=>'يوليو','08'=>'أغسطس','09'=>'سبتمبر','10'=>'أكتوبر','11'=>'نوفمبر','12'=>'ديسمبر'];
    return isset($map[$m]) ? $map[$m] : $m;
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(1, (int)((isset($s['count']) ? $s['count'] : 2)));
    $offset = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);

    $lang = '';
    if (function_exists('pll_current_language')) {
      $lang = pll_current_language('slug');
    }
    if (empty($lang) && function_exists('pll_default_language')) {
      $lang = pll_default_language('slug');
    }
    
    $tax_query = [];
    $cat_ids = isset($s['category_id']) ? (array)$s['category_id'] : [];
    $cat_ids = array_filter(array_map('intval', $cat_ids));

    if(!empty($cat_ids)){
      $tax_query[] = [
        'taxonomy'=>'bh_event_cat',
        'field'=>'term_id',
        'terms'=>$cat_ids,
        'operator'=>'IN'
      ];
    }

// Fetch all possible events to handle merged pagination manually
$today = date('Y-m-d');
$status = isset($s['event_status']) ? $s['event_status'] : 'all';

$args_dated = [
  'post_type'      => 'bh_event',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'tax_query'      => $tax_query,
  'meta_query'     => [
    'relation' => 'AND',
    [
      'key'     => '_azb_event_date',
      'compare' => 'EXISTS',
    ],
  ],
  'meta_key'       => '_azb_event_date',
  'orderby'        => 'meta_value',
  'meta_type'      => 'DATE',
  'order'          => ($status === 'upcoming') ? 'ASC' : (isset($s['order']) ? $s['order'] : 'DESC'),
];

if ($status === 'upcoming') {
    $args_dated['meta_query'][] = [
        'key'     => '_azb_event_date',
        'value'   => $today,
        'compare' => '>=',
        'type'    => 'DATE',
    ];
} elseif ($status === 'past') {
    $args_dated['meta_query'][] = [
        'key'     => '_azb_event_date',
        'value'   => $today,
        'compare' => '<',
        'type'    => 'DATE',
    ];
}

$args_undated = [
  'post_type'      => 'bh_event',
  'posts_per_page' => -1,
  'post_status'    => 'publish',
  'tax_query'      => $tax_query,
  'meta_query'     => [
    [
      'key'     => '_azb_event_date',
      'compare' => 'NOT EXISTS',
    ],
  ],
  'orderby'        => 'date',
  'order'          => isset($s['order']) ? $s['order'] : 'DESC',
];

$dated_events = get_posts($args_dated);
$undated_events = ($status === 'upcoming') ? [] : get_posts($args_undated);
$all_events = array_merge($dated_events, $undated_events);

$total_events = count($all_events);
if ($offset > 0) {
    $all_events = array_slice($all_events, $offset);
    $total_events = count($all_events);
}

$max_pages = ceil($total_events / $count);
$offset_paged = ($paged - 1) * $count;
$posts_to_show = array_slice($all_events, $offset_paged, $count);

// Make a "query-like" object for the render loop
$q = new \WP_Query(['post_type'=>'bh_event','posts_per_page'=>1]);
$q->posts = $posts_to_show;
$q->post_count = count($posts_to_show);
$q->found_posts = $total_events;
$q->max_num_pages = $max_pages;
$q->rewind_posts();
    if(!$q->have_posts()) {
      if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
        echo '<div class="azb-wrap '.$dir_class.'" dir="'.esc_attr($dir).'">' 
          . '<div class="azb-card azb-pad" style="border:2px dashed rgba(0,0,0,.18)">' 
          . '<div class="azb-title" style="font-size:18px">AyoubZE: Events</div>' 
          . '<div class="azb-sub">No events found. Create <b>Events</b> (CPT: <code>bh_event</code>) and publish them, then refresh.</div>' 
          . '</div></div>';
      } else {
        // Beautiful empty state for front-end
        $empty_msg_ar = 'لا توجد فعاليات لعرضها';
        $empty_msg_en = 'No Events to Show';
        $current_lang = azb_is_rtl() ? 'ar' : 'en';
        $empty_msg = $current_lang === 'ar' ? $empty_msg_ar : $empty_msg_en;
        echo '<div class="azb-wrap '.$dir_class.'" dir="'.esc_attr($dir).'">' 
          . '<div class="azb-empty-state">' 
          . '<div class="azb-empty-icon"><svg width="80" height="80" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></div>'
          . '<div class="azb-empty-text">' . esc_html($empty_msg) . '</div>' 
          . '</div></div>';
      }
      return;
    }

    $layout = (isset($s['layout']) ? $s['layout'] : 'list');
    $default_btn = (isset($s['default_btn_label']) ? $s['default_btn_label'] : 'تفاصيل');
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <?php if($layout==='grid'): ?>
        <div class="azb-grid azb-eventsGrid">
          <?php while($q->have_posts()): $q->the_post();
            $date = get_post_meta(get_the_ID(), '_azb_event_date', true);
            $btn_label = get_post_meta(get_the_ID(), '_azb_event_btn_label', true) ?: $default_btn;
            $btn_url = get_post_meta(get_the_ID(), '_azb_event_btn_url', true) ?: get_permalink();
            $day = $date ? date('d', strtotime($date)) : date('d');
            $mon = $date ? $this->month_ar(date('m', strtotime($date))) : $this->month_ar(date('m'));
            $desc = esc_html($this->azb_words(get_the_excerpt() ?: get_the_content(), 18));
            $show_img = isset($s['show_featured_image']) && $s['show_featured_image'] === 'yes';
          ?>
            <div class="azb-card azb-eventCard azb-pad">
              <?php if($show_img && has_post_thumbnail()): ?>
                <div class="azb-eventThumb" style="margin-bottom:16px;border-radius:8px;overflow:hidden;">
                  <?php the_post_thumbnail('medium', ['style' => 'width:100%;height:auto;display:block;']); ?>
                </div>
              <?php endif; ?>
              <div style="display:flex;gap:14px;align-items:center;margin-bottom:10px" class="azb-row">
                <div class="azb-dateBadge" style="width:72px;height:72px">
                  <div class="azb-dateDay" style="font-size:26px"><?php echo esc_html($day); ?></div>
                  <div class="azb-dateMon" style="font-size:12px"><?php echo esc_html($mon); ?></div>
                </div>
                <div>
                  <h3 class="azb-eventTitle" style="font-size:18px"><?php the_title(); ?></h3>
                  <p class="azb-eventDesc"><?php echo $desc; ?></p>
                </div>
              </div>
              <a class="azb-btn" href="<?php echo esc_url($btn_url); ?>"><?php echo esc_html($btn_label); ?></a>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="azb-eventsList">
          <?php while($q->have_posts()): $q->the_post();
            $date = get_post_meta(get_the_ID(), '_azb_event_date', true);
            $btn_label = get_post_meta(get_the_ID(), '_azb_event_btn_label', true) ?: $default_btn;
            $btn_url = get_post_meta(get_the_ID(), '_azb_event_btn_url', true) ?: get_permalink();
            $day = $date ? date('d', strtotime($date)) : date('d');
            $mon = $date ? $this->month_ar(date('m', strtotime($date))) : $this->month_ar(date('m'));
            $desc = esc_html($this->azb_words(get_the_excerpt() ?: get_the_content(), 18));
          ?>
            <div class="azb-card azb-eventRow">
              <div class="azb-dateBadge">
                <div class="azb-dateDay"><?php echo esc_html($day); ?></div>
                <div class="azb-dateMon"><?php echo esc_html($mon); ?></div>
              </div>
              <div>
                <h3 class="azb-eventTitle"><?php the_title(); ?></h3>
                <p class="azb-eventDesc"><?php echo $desc; ?></p>
              </div>
              <a class="azb-btn" href="<?php echo esc_url($btn_url); ?>"><?php echo esc_html($btn_label); ?></a>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
      <?php if ($s['pagination'] === 'yes') $this->azb_render_pagination($q); ?>
    </div>
    <?php
    wp_reset_postdata();
  }
}
