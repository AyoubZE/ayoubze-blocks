<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Info_Card extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_info_card'; }
  public function get_title(){ return __('AyoubZE: Info Card', 'AyoubZE-widgets'); }
  public function get_icon(){ return 'eicon-info-box'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>__('Content','AyoubZE-widgets'),'tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    
    $this->add_control('icon', [
      'label' => __('Icon', 'AyoubZE-widgets'),
      'type' => \Elementor\Controls_Manager::ICONS,
      'default' => [
        'value' => 'fas fa-eye',
        'library' => 'fa-solid',
      ],
    ]);
    
    $this->add_control('title', [
        'label' => __('Title', 'AyoubZE-widgets'),
        'type' => \Elementor\Controls_Manager::TEXT,
        'default' => __('رؤيتنا', 'AyoubZE-widgets'),
    ]);
    
    $this->add_control('desc', [
        'label' => __('Description', 'AyoubZE-widgets'),
        'type' => \Elementor\Controls_Manager::TEXTAREA,
        'default' => __('مستقبل تزدهر فيه المجتمعات البدوية مع كامل حقوقها والاعتراف بها وتقرير مصيرها.', 'AyoubZE-widgets'),
    ]);
    
    $this->end_controls_section();

    // Style - Icon
    $this->start_controls_section('s_icon', ['label'=>__('Icon','AyoubZE-widgets'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    
    $this->add_control('icon_color', [
        'label'=>__('Color','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::COLOR, 
        'default'=>'#3b5f2b',
        'selectors'=>['{{WRAPPER}} .azb-ic-icon i'=>'color: {{VALUE}};', '{{WRAPPER}} .azb-ic-icon svg'=>'fill: {{VALUE}};']
    ]);
    
    $this->add_control('icon_bg', [
        'label'=>__('Background','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::COLOR, 
        'default'=>'#f6eed9',
        'selectors'=>['{{WRAPPER}} .azb-ic-icon'=>'background-color: {{VALUE}};']
    ]);
    
    $this->add_responsive_control('icon_size', [
        'label'=>__('Size (Box)','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::SLIDER,
        'size_units'=>['px'],
        'range'=>['px'=>['min'=>40,'max'=>150]],
        'default'=>['size'=>90,'unit'=>'px'],
        'selectors'=>['{{WRAPPER}} .azb-ic-icon'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']
    ]);
    
    $this->add_responsive_control('icon_font_size', [
        'label'=>__('Icon Size','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::SLIDER,
        'size_units'=>['px'],
        'range'=>['px'=>['min'=>10,'max'=>80]],
        'default'=>['size'=>32,'unit'=>'px'],
        'selectors'=>['{{WRAPPER}} .azb-ic-icon i'=>'font-size: {{SIZE}}{{UNIT}};', '{{WRAPPER}} .azb-ic-icon svg'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']
    ]);
    
    $this->end_controls_section();

    // Typography
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-ic-title', '{{WRAPPER}} .azb-ic-desc', null);

    // Card Style (Custom: Fixed centering, no global shadow)
    $this->start_controls_section('s_card', ['label'=>__('Card','AyoubZE-widgets'),'tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    
    $this->add_control('card_bg', [
        'label'=>__('Background','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::COLOR, 
        'default'=>'rgba(255, 255, 255, 0.1)',
        'selectors'=>['{{WRAPPER}} .azb-card'=>'background-color: {{VALUE}};']
    ]);
    
    $this->add_responsive_control('card_padding', [
        'label'=>__('Padding','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::DIMENSIONS,
        'size_units'=>['px','em','%'],
        'default'=>['top'=>40,'right'=>40,'bottom'=>40,'left'=>40,'unit'=>'px'],
        'selectors'=>['{{WRAPPER}} .azb-card'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']
    ]);
    
    $this->add_responsive_control('card_radius', [
        'label'=>__('Radius','AyoubZE-widgets'),
        'type'=>\Elementor\Controls_Manager::SLIDER,
        'size_units'=>['px'],
        'default'=>['size'=>18,'unit'=>'px'],
        'selectors'=>['{{WRAPPER}} .azb-card'=>'border-radius: {{SIZE}}{{UNIT}};']
    ]);
    
    $this->end_controls_section();
  }

  protected function render(){
    $settings = $this->get_settings_for_display();
    $dir = azb_dir();
    $lang = azb_lang();
    
    // Empty state for editor
    if (\Elementor\Plugin::$instance->editor->is_edit_mode() && empty($settings['title'])) {
      ?>
      <div class="azb-wrap" dir="<?php echo esc_attr($dir); ?>">
        <div class="azb-card" style="border:2px dashed rgba(122,158,126,0.3);background:#fafafa;text-align:center;padding:40px 30px">
          <div style="font-size:40px;margin-bottom:12px;opacity:0.3">ℹ️</div>
          <h3 style="font-size:18px;font-weight:900;margin:0 0 10px;color:#666">AyoubZE: Info Card</h3>
          <p style="font-size:14px;color:#999;margin:0">
            <?php echo $dir === 'rtl' ? 'أضف عنوانًا ووصفًا لبطاقة المعلومات' : 'Add a title and description for your info card'; ?>
          </p>
        </div>
      </div>
      <?php
      return;
    }
    
    // Explicit centering overrides any RTL/LTR alignment defaults
    ?>
    <div class="azb-wrap" dir="<?php echo esc_attr($dir); ?>" data-lang="<?php echo esc_attr($lang); ?>">
      <div class="azb-card azb-info-card" style="text-align:center; display:flex; flex-direction:column; align-items:center;">
        
        <div class="azb-ic-icon" style="display:inline-flex; align-items:center; justify-content:center; border-radius:50%; margin-bottom:20px;">
          <?php \Elementor\Icons_Manager::render_icon($settings['icon'], ['aria-hidden'=>'true']); ?>
        </div>
        
        <h3 class="azb-ic-title azb-title" style="margin:0 0 10px;">
            <?php echo esc_html($settings['title']); ?>
        </h3>
        
        <p class="azb-ic-desc azb-sub" style="margin:0; max-width:400px; line-height:1.6;">
            <?php echo esc_html($settings['desc']); ?>
        </p>
        
      </div>
    </div>
    <?php
  }
}
