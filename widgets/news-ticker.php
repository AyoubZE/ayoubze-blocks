<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_News_Ticker extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_news_ticker'; }
  public function get_title(){ return 'AyoubZE: News Ticker'; }
  public function get_icon(){ return 'eicon-text-area'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    
    $this->add_control('label',[
      'label'=>'Main Label',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'آخر الأخبار'
    ]);

    $repeater = new \Elementor\Repeater();

    $repeater->add_control('cat_id', [
      'label' => 'Category',
      'type' => \Elementor\Controls_Manager::SELECT,
      'options' => $this->azb_categories_options(),
    ]);

    $repeater->add_control('label_text', [
      'label' => 'Item Label',
      'type' => \Elementor\Controls_Manager::TEXT,
      'placeholder' => 'تقرير جديد',
    ]);

    $repeater->add_control('label_color', [
      'label' => 'Label Color Override',
      'type' => \Elementor\Controls_Manager::COLOR,
    ]);

    $this->add_control('items_repeater', [
      'label' => 'Ticker Categories',
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $repeater->get_controls(),
      'default' => [],
      'title_field' => '{{{ label_text }}}',
    ]);

    $this->add_control('count',[
      'label'=>'Posts Per Category',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>20,'step'=>1,'default'=>5
    ]);

    $this->add_control('show_cat',[
      'label'=>'Show Category Label',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'label_on' => 'Show',
      'label_off' => 'Hide',
      'return_value' => 'yes',
      'default' => 'yes',
    ]);

    $this->add_control('speed',[ 
      'label'=>'Speed (Seconds)',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>5,'max'=>60,'step'=>1,'default'=>20,
      'description' => 'Time to complete one loop. Smaller = Faster.'
    ]);

    $this->add_control('separator_type',[
      'label'=>'Separator Type',
      'type'=>\Elementor\Controls_Manager::SELECT,
      'options'=>[
        'circle' => 'Circle (Default)',
        'text' => 'Custom Text',
        'icon' => 'Icon'
      ],
      'default'=>'circle',
      'separator' => 'before',
    ]);

    $this->add_control('separator_text',[
      'label'=>'Separator Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'|',
      'condition'=>['separator_type'=>'text'],
      'description' => 'Enter custom separator text (e.g., •, |, —)'
    ]);

    $this->add_control('separator_icon',[
      'label'=>'Separator Icon',
      'type'=>\Elementor\Controls_Manager::ICONS,
      'default'=>[
        'value'=>'fas fa-circle',
        'library'=>'fa-solid'
      ],
      'condition'=>['separator_type'=>'icon'],
    ]);

    $this->add_control('separator_color',[
      'label'=>'Separator Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'default'=>'rgba(184, 142, 47, 0.6)',
      'selectors'=>[
        '{{WRAPPER}} .azb-ticker-sep'=>'border-color: {{VALUE}};',
        '{{WRAPPER}} .azb-ticker-sep-text'=>'color: {{VALUE}};',
        '{{WRAPPER}} .azb-ticker-sep-icon'=>'color: {{VALUE}};'
      ]
    ]);

    $this->end_controls_section();

    $this->start_controls_section('s_style', ['label'=>'Style','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    
    $this->add_control('bg_color',[
      'label'=>'Background',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-ticker-wrap'=>'background: {{VALUE}};']
    ]);

    $this->add_control('text_color',[
      'label'=>'Text Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-ticker-item a'=>'color: {{VALUE}};']
    ]);

    $this->add_control('accent_color',[
      'label'=>'Accent Color (Labels)',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>[
        '{{WRAPPER}} .azb-ticker-label'=>'background: {{VALUE}};',
        '{{WRAPPER}} .azb-ticker-cat'=>'color: {{VALUE}};'
      ]
    ]);

    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'ticker_typo',
      'selector'=>'{{WRAPPER}} .azb-ticker-item, {{WRAPPER}} .azb-ticker-label'
    ]);

    $this->end_controls_section();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir = azb_dir();
    $repeater_items = isset($s['items_repeater']) ? $s['items_repeater'] : [];
    $count_per_cat = max(1, (int)$s['count']);

    $all_ticker_items = [];

    foreach ($repeater_items as $r_item) {
        if (empty($r_item['cat_id'])) continue;

        $args = [
            'post_type' => 'post',
            'posts_per_page' => $count_per_cat,
            'post_status' => 'publish',
            'ignore_sticky_posts' => true,
            'category__in' => [(int)$r_item['cat_id']]
        ];

        $q = new \WP_Query($args);
        while($q->have_posts()){
            $q->the_post();
            $all_ticker_items[] = [
                'title' => get_the_title(),
                'link'  => get_the_permalink(),
                'label' => !empty($r_item['label_text']) ? $r_item['label_text'] : '',
                'color' => !empty($r_item['label_color']) ? $r_item['label_color'] : '',
                'timestamp' => get_the_time('U')
            ];
        }
        wp_reset_postdata();
    }

    if (empty($all_ticker_items)) return;

    // Sort all by date DESC
    usort($all_ticker_items, function($a, $b) {
        return $b['timestamp'] - $a['timestamp'];
    });

    // Duplicate list items as a single array for the double-loop technique
    $final_list = array_merge($all_ticker_items, $all_ticker_items);

    $speed = isset($s['speed']) ? (int)$s['speed'] : 20;
    ?>
    <div class="azb-ticker-wrap azb-dir-<?php echo esc_attr($dir); ?>" dir="<?php echo esc_attr($dir); ?>">
      <?php if(!empty($s['label'])): ?>
        <div class="azb-ticker-label"><?php echo esc_html($s['label']); ?></div>
      <?php endif; ?>
      <div class="azb-ticker-container">
        <div class="azb-ticker-scroll" style="animation-duration: <?php echo $speed; ?>s;">
          <?php foreach($final_list as $item): ?>
            <div class="azb-ticker-item">
              <?php if($s['show_cat'] === 'yes' && !empty($item['label'])): ?>
                <span class="azb-ticker-cat" style="<?php echo !empty($item['color']) ? 'color:'.esc_attr($item['color']).';' : ''; ?>">
                    <?php echo esc_html($item['label']); ?>
                </span>
              <?php endif; ?>
              <a class="azb-ticker-title" href="<?php echo esc_url($item['link']); ?>"><?php echo esc_html($item['title']); ?></a>
              <?php 
                // Dynamic separator based on settings
                $sep_type = isset($s['separator_type']) ? $s['separator_type'] : 'circle';
                $sep_color = isset($s['separator_color']) ? $s['separator_color'] : 'rgba(184, 142, 47, 0.6)';
                
                if ($sep_type === 'text') {
                  $sep_text = isset($s['separator_text']) ? $s['separator_text'] : '|';
                  echo '<span class="azb-ticker-sep-text" style="color:' . esc_attr($sep_color) . ';">' . esc_html($sep_text) . '</span>';
                } elseif ($sep_type === 'icon') {
                  if (!empty($s['separator_icon']['value'])) {
                    echo '<span class="azb-ticker-sep-icon" style="color:' . esc_attr($sep_color) . ';">';
                    \Elementor\Icons_Manager::render_icon($s['separator_icon'], ['aria-hidden' => 'true']);
                    echo '</span>';
                  } else {
                    echo '<span class="azb-ticker-sep"></span>'; // Fallback to circle
                  }
                } else {
                  // Default circle separator
                  echo '<span class="azb-ticker-sep"></span>';
                }
              ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <?php
  }
}
