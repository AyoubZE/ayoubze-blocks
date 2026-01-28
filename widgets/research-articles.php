<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Research_Articles extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_research_articles'; }
  public function get_title(){ return 'AyoubZE: Researches & Articles'; }
  public function get_icon(){ return 'eicon-post-list'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    
    $this->add_control('category_ids',[
      'label'=>'Limit to Categories',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_categories_options(),
      'multiple'=>true,
      'default'=>[],
      'description' => 'If empty, all categories will be available in the filter.'
    ]);

    $this->add_control('count',[
      'label'=>'Posts Per Page',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>30,'step'=>1,'default'=>10
    ]);

    $this->add_control('filter_title',[
      'label'=>'Filter Title',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'تصفية النتائج'
    ]);

    $this->add_control('search_placeholder',[
      'label'=>'Search Placeholder',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'بحث بالعنوان أو الكاتب...'
    ]);

    $this->add_control('apply_label',[
      'label'=>'Apply Button Label',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'تطبيق الفلاتر'
    ]);

    $this->add_control('show_search',[
      'label'=>'Show Search Filter',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'label_on' => 'Show',
      'label_off' => 'Hide',
      'return_value' => 'yes',
      'default' => 'yes',
    ]);

    $this->add_control('show_cat',[
      'label'=>'Show Category Filter',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'label_on' => 'Show',
      'label_off' => 'Hide',
      'return_value' => 'yes',
      'default' => 'yes',
    ]);

    $this->add_control('show_year',[
      'label'=>'Show Year Filter',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'label_on' => 'Show',
      'label_off' => 'Hide',
      'return_value' => 'yes',
      'default' => 'yes',
    ]);

    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-researchCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub','{{WRAPPER}} .azb-meta');
    $this->azb_register_query_controls();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(1, (int)((isset($s['count']) ? $s['count'] : 10)));
    $offset_base = isset($s['offset']) ? (int)$s['offset'] : 0;
    $paged = get_query_var('paged') ? get_query_var('paged') : (get_query_var('page') ? get_query_var('page') : 1);

    // Filter values from GET
    $f_search = isset($_GET['azb_s']) ? sanitize_text_field($_GET['azb_s']) : '';
    $f_cat = isset($_GET['azb_cat']) ? (int)$_GET['azb_cat'] : 0;
    $f_year = isset($_GET['azb_year']) ? (int)$_GET['azb_year'] : 0;

    $args = [
      'post_type' => 'post',
      'posts_per_page' => $count,
      'post_status' => 'publish',
      'paged' => $paged,
      'order' => isset($s['order']) ? $s['order'] : 'DESC',
    ];

    if (!empty($f_search)) {
        $args['s'] = $f_search;
    }

    $tax_query = [];
    if ($f_cat > 0) {
        $tax_query[] = ['taxonomy' => 'category', 'field' => 'term_id', 'terms' => $f_cat];
    } elseif (!empty($s['category_ids'])) {
        $tax_query[] = ['taxonomy' => 'category', 'field' => 'term_id', 'terms' => array_map('intval', (array)$s['category_ids']), 'operator' => 'IN'];
    }

    if (!empty($tax_query)) {
        $args['tax_query'] = $tax_query;
    }

    if ($f_year > 0) {
        $args['date_query'] = [['year' => $f_year]];
    }

    if ($offset_base > 0) {
        $args['offset'] = $offset_base + (($paged - 1) * $count);
    }

    $q = new \WP_Query($args);

    if ($offset_base > 0) {
        $total_posts = max(0, $q->found_posts - $offset_base);
        $q->max_num_pages = ceil($total_posts / $count);
    }

    // Prepare Categories for filter dropdown
    $filter_cats = [];
    if ($s['show_cat'] === 'yes') {
        $filter_cats_args = ['taxonomy' => 'category', 'hide_empty' => true];
        if (!empty($s['category_ids'])) {
            $filter_cats_args['include'] = $s['category_ids'];
        }
        $filter_cats = get_terms($filter_cats_args);
    }

    // Prepare Years for filter dropdown (last 15 years)
    $years = [];
    if ($s['show_year'] === 'yes') {
        $current_year = (int)date('Y');
        for ($i = 0; $i < 15; $i++) {
            $years[] = $current_year - $i;
        }
    }

    $show_sidebar = ($s['show_search'] === 'yes' || $s['show_cat'] === 'yes' || $s['show_year'] === 'yes');
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?> azb-research-wrap" dir="<?php echo esc_attr($dir); ?>">
      <div class="azb-research-grid <?php echo !$show_sidebar ? 'no-sidebar' : ''; ?>">
        <?php if ($show_sidebar): ?>
        <aside class="azb-research-sidebar">
          <div class="azb-sidebar-card">
            <h3 class="azb-sidebar-title"><?php echo esc_html($s['filter_title']); ?></h3>
            <form method="GET" action="<?php echo esc_url(get_permalink()); ?>" class="azb-filter-form">
              <?php if ($s['show_search'] === 'yes'): ?>
                <div class="azb-filter-group">
                    <label><?php _e('البحث', 'ayoubze-blocks'); ?></label>
                    <div class="azb-input-with-icon">
                        <input type="text" name="azb_s" value="<?php echo esc_attr($f_search); ?>" placeholder="<?php echo esc_attr($s['search_placeholder']); ?>">
                        <i class="eicon-search"></i>
                    </div>
                </div>
              <?php endif; ?>

              <?php if ($s['show_cat'] === 'yes' && !empty($filter_cats)): ?>
                <div class="azb-filter-group">
                    <label><?php _e('الفئة', 'ayoubze-blocks'); ?></label>
                    <select name="azb_cat">
                    <option value="0"><?php _e('جميع الفئات', 'ayoubze-blocks'); ?></option>
                    <?php foreach ($filter_cats as $cat): ?>
                        <option value="<?php echo $cat->term_id; ?>" <?php selected($f_cat, $cat->term_id); ?>><?php echo esc_html($cat->name); ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
              <?php endif; ?>

              <?php if ($s['show_year'] === 'yes'): ?>
                <div class="azb-filter-group">
                    <label><?php _e('السنة', 'ayoubze-blocks'); ?></label>
                    <select name="azb_year">
                    <option value="0"><?php _e('جميع السنوات', 'ayoubze-blocks'); ?></option>
                    <?php foreach ($years as $yr): ?>
                        <option value="<?php echo $yr; ?>" <?php selected($f_year, $yr); ?>><?php echo $yr; ?></option>
                    <?php endforeach; ?>
                    </select>
                </div>
              <?php endif; ?>
              <button type="submit" class="azb-apply-btn"><?php echo esc_html($s['apply_label']); ?></button>
            </form>
          </div>
        </aside>
        <?php endif; ?>

        <main class="azb-research-main">
          <?php if ($q->have_posts()): ?>
            <div class="azb-research-list">
              <?php while ($q->have_posts()): $q->the_post();
                $subtitle = get_post_meta(get_the_ID(), '_azb_subtitle', true);
                $subtitle = $subtitle ? $subtitle : $this->azb_words(get_the_excerpt() ?: get_the_content(), 22);
                $categories = get_the_category();
                $cat_names = wp_list_pluck($categories, 'name');
                $date = get_the_date('j F Y');
              ?>
                <article class="azb-card azb-researchCard azb-pad">
                  <div class="azb-research-meta">
                    <span class="azb-cat"><?php echo implode(' ، ', $cat_names); ?></span>
                    <span class="azb-sep">•</span>
                    <span class="azb-date"><?php echo esc_html($date); ?></span>
                  </div>
                  <h3 class="azb-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h3>
                  <p class="azb-sub"><?php echo esc_html($subtitle); ?></p>
                </article>
              <?php endwhile; ?>
            </div>
            <?php if ($s['pagination'] === 'yes') $this->azb_render_pagination($q); ?>
          <?php else: ?>
            <p class="azb-no-results"><?php _e('لا توجد نتائج تطابق بحثك.', 'ayoubze-blocks'); ?></p>
          <?php endif; ?>
        </main>
      </div>
    </div>
    <?php
    wp_reset_postdata();
  }
}
