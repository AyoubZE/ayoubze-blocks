<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Hero_Widget extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_hero'; }
  public function get_title(){ return 'AyoubZE: Hero'; }
  public function get_icon(){ return 'eicon-banner'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

    $this->add_control('image',[
      'label'=>'Image',
      'type'=>\Elementor\Controls_Manager::MEDIA,
      'default'=>['url'=>\Elementor\Utils::get_placeholder_image_src()]
    ]);

    $this->add_control('title',[
      'label'=>'Title',
      'type'=>\Elementor\Controls_Manager::TEXTAREA,
      'default'=>"حماية الحقوق،\nوصون التراث"
    ]);

    $this->add_control('desc',[
      'label'=>'Description',
      'type'=>\Elementor\Controls_Manager::TEXTAREA,
      'default'=>'منظمة البيدر هي منظمة غير حكومية تكرس جهودها للدفاع عن حقوق المجتمعات البدوية والحفاظ على ثقافتها.'
    ]);

    $this->add_control('btn_primary_text',[
      'label'=>'Primary Button Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'شارك معنا'
    ]);
    $this->add_control('btn_primary_link',[
      'label'=>'Primary Button Link',
      'type'=>\Elementor\Controls_Manager::URL,
      'default'=>['url'=>'#'],
      'options'=>['url','is_external','nofollow']
    ]);

    $this->add_control('btn_ghost_text',[
      'label'=>'Secondary Button Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'اعرف المزيد'
    ]);
    $this->add_control('btn_ghost_link',[
      'label'=>'Secondary Button Link',
      'type'=>\Elementor\Controls_Manager::URL,
      'default'=>['url'=>'#'],
      'options'=>['url','is_external','nofollow']
    ]);

    // decorations
    $this->add_control('show_shapes',[
      'label'=>'Show Decorations',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'return_value'=>'yes',
      'default'=>'yes'
    ]);
    $this->add_control('animate_shapes',[
      'label'=>'Animate Decorations',
      'type'=>\Elementor\Controls_Manager::SWITCHER,
      'return_value'=>'yes',
      'default'=>'yes',
      'condition'=>['show_shapes'=>'yes']
    ]);
    $this->add_control('float_speed',[
      'label'=>'Float Speed (s)',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>2,'max'=>12,'step'=>0.5,'default'=>4,
      'condition'=>['show_shapes'=>'yes','animate_shapes'=>'yes']
    ]);

    $this->end_controls_section();

    // Style sections
    $this->start_controls_section('s_hero', ['label'=>'Hero Style','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_group_control(\Elementor\Group_Control_Background::get_type(), [
      'name'=>'hero_bg',
      'selector'=>'{{WRAPPER}} .azb-hero'
    ]);
    $this->add_responsive_control('hero_padding',[
      'label'=>'Padding',
      'type'=>\Elementor\Controls_Manager::DIMENSIONS,
      'size_units'=>['px','em','%'],
      'default'=>['top'=>54,'right'=>54,'bottom'=>54,'left'=>54,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-hero'=>'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};']
    ]);
    $this->add_responsive_control('hero_radius',[
      'label'=>'Radius',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>0,'max'=>60]],
      'default'=>['size'=>28,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-hero'=>'border-radius: {{SIZE}}{{UNIT}};']
    ]);
    $this->end_controls_section();

    $this->azb_add_typo_controls('{{WRAPPER}} .azb-hero-title','{{WRAPPER}} .azb-hero-desc',null);

    $this->start_controls_section('s_btn', ['label'=>'Buttons','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_control('primary_bg',[
      'label'=>'Primary BG',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn-primary'=>'background: {{VALUE}};']
    ]);
    $this->add_control('primary_color',[
      'label'=>'Primary Text',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn-primary'=>'color: {{VALUE}};']
    ]);
    $this->add_control('ghost_bg',[
      'label'=>'Secondary BG',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn-ghost'=>'background: {{VALUE}};']
    ]);
    $this->add_control('ghost_color',[
      'label'=>'Secondary Text',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-btn-ghost'=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'btn_typo',
      'selector'=>'{{WRAPPER}} .azb-btn-primary, {{WRAPPER}} .azb-btn-ghost'
    ]);
    $this->end_controls_section();

    $this->start_controls_section('s_shapes', ['label'=>'Decorations','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_control('square_color',[
      'label'=>'Square Border Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'default'=>'#e2c27a',
      'selectors'=>['{{WRAPPER}} .azb-square'=>'border-color: {{VALUE}};']
    ]);
    $this->add_responsive_control('square_border',[
      'label'=>'Square Border',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>1,'max'=>14]],
      'default'=>['size'=>6,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-square'=>'border-width: {{SIZE}}{{UNIT}};']
    ]);
    $this->add_responsive_control('square_tr_size',[
      'label'=>'TR Size',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>40,'max'=>240]],
      'default'=>['size'=>140,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-square.tr'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']
    ]);
    $this->add_responsive_control('square_tl_size',[
      'label'=>'TL Size',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>40,'max'=>240]],
      'default'=>['size'=>110,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-square.tl'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']
    ]);
    $this->add_control('circle_color',[
      'label'=>'Circle Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'default'=>'#cbd2b9',
      'selectors'=>['{{WRAPPER}} .azb-circle'=>'background: {{VALUE}};']
    ]);
    $this->add_responsive_control('circle_size',[
      'label'=>'Circle Size',
      'type'=>\Elementor\Controls_Manager::SLIDER,
      'size_units'=>['px'],
      'range'=>['px'=>['min'=>40,'max'=>260]],
      'default'=>['size'=>150,'unit'=>'px'],
      'selectors'=>['{{WRAPPER}} .azb-circle'=>'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};']
    ]);
    $this->add_control('shape_opacity',[
      'label'=>'Opacity',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>0.05,'max'=>1,'step'=>0.05,'default'=>0.35,
      'selectors'=>['{{WRAPPER}} .azb-square, {{WRAPPER}} .azb-circle'=>'opacity: {{VALUE}};']
    ]);
    $this->end_controls_section();

    // Card Shadow (optional)
    $this->start_controls_section('azb_card_style', [
      'label' => 'Card',
      'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
    ]);
    $this->add_control('card_shadow_enable', [
      'label' => 'Enable Shadow',
      'type'  => \Elementor\Controls_Manager::SWITCHER,
      'return_value' => 'yes',
      'default' => '',
    ]);
    $this->add_group_control(\Elementor\Group_Control_Box_Shadow::get_type(), [
      'name' => 'card_shadow',
      'selector' => '{{WRAPPER}} .azb-card',
      'condition' => ['card_shadow_enable' => 'yes'],
    ]);
    $this->end_controls_section();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();

    $img = !empty($s['image']['url']) ? esc_url($s['image']['url']) : '';
    $title = wp_kses_post(nl2br((isset($s['title']) ? $s['title'] : '')));
    $desc = wp_kses_post((isset($s['desc']) ? $s['desc'] : ''));

    // Empty state for editor
    if (\Elementor\Plugin::$instance->editor->is_edit_mode() && empty($img) && empty($title)) {
      ?>
      <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
        <div class="azb-card azb-pad" style="border:2px dashed rgba(194,168,120,0.3);background:#fafafa;text-align:center;padding:60px 40px">
          <div style="font-size:48px;margin-bottom:16px;opacity:0.3">🎨</div>
          <h3 style="font-size:20px;font-weight:900;margin:0 0 12px;color:#666">AyoubZE: Hero Widget</h3>
          <p style="font-size:15px;color:#999;margin:0 0 20px;max-width:400px;margin-left:auto;margin-right:auto">
            <?php echo $dir === 'rtl' ? 'قم بإضافة صورة وعنوان لبدء تصميم قسم البطل الخاص بك' : 'Add an image and title to start designing your hero section'; ?>
          </p>
          <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;font-size:13px;color:#999">
            <span>✓ <?php echo $dir === 'rtl' ? 'صورة' : 'Image'; ?></span>
            <span>✓ <?php echo $dir === 'rtl' ? 'عنوان' : 'Title'; ?></span>
            <span>✓ <?php echo $dir === 'rtl' ? 'وصف' : 'Description'; ?></span>
            <span>✓ <?php echo $dir === 'rtl' ? 'أزرار' : 'Buttons'; ?></span>
          </div>
        </div>
      </div>
      <?php
      return;
    }

    $p = (isset($s['btn_primary_link']) ? $s['btn_primary_link'] : []);
    $g = (isset($s['btn_ghost_link']) ? $s['btn_ghost_link'] : []);

    $p_url = !empty($p['url']) ? esc_url($p['url']) : '#';
    $g_url = !empty($g['url']) ? esc_url($g['url']) : '#';

    $p_rel = !empty($p['nofollow']) ? 'nofollow' : '';
    $g_rel = !empty($g['nofollow']) ? 'nofollow' : '';

    $p_t = !empty($p['is_external']) ? ' target="_blank"' : '';
    $g_t = !empty($g['is_external']) ? ' target="_blank"' : '';

    $show_shapes = !empty($s['show_shapes']) && $s['show_shapes']==='yes';
    $animate = $show_shapes && !empty($s['animate_shapes']) && $s['animate_shapes']==='yes';
    $speed = isset($s['float_speed']) && is_numeric($s['float_speed']) ? floatval($s['float_speed']) : 4;
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>" data-lang="<?php echo esc_attr(azb_lang()); ?>">
      <div class="azb-card azb-hero azb-pad">
        <div class="azb-row">
          <div class="azb-hero-media">
            <div class="azb-hero-imgCard" style="--azb-float-speed: <?php echo esc_attr($speed.'s'); ?>">
              <?php if($show_shapes): ?>
                <div class="azb-deco">
                  <div class="azb-square tr <?php echo $animate ? 'azb-floatA' : ''; ?>"></div>
                  <div class="azb-square tl <?php echo $animate ? 'azb-floatB' : ''; ?>"></div>
                  <div class="azb-circle"></div>
                </div>
              <?php endif; ?>
              <?php if($img): ?><img src="<?php echo $img; ?>" alt=""><?php endif; ?>
            </div>
          </div>
          <div class="azb-hero-content">
            <h2 class="azb-hero-title"><?php echo $title; ?></h2>
            <p class="azb-hero-desc"><?php echo $desc; ?></p>
            <div class="azb-hero-actions">
              <a class="azb-btn-primary" style="display:inline-flex;align-items:center;justify-content:center;padding:14px 22px;border-radius:999px;text-decoration:none;font-weight:900" href="<?php echo $p_url; ?>" rel="<?php echo esc_attr($p_rel); ?>"<?php echo $p_t; ?>>
                <?php echo esc_html((isset($s['btn_primary_text']) ? $s['btn_primary_text'] : '')); ?>
              </a>
              <a class="azb-btn-ghost" style="display:inline-flex;align-items:center;justify-content:center;padding:14px 22px;border-radius:999px;text-decoration:none;font-weight:900" href="<?php echo $g_url; ?>" rel="<?php echo esc_attr($g_rel); ?>"<?php echo $g_t; ?>>
                <?php echo esc_html((isset($s['btn_ghost_text']) ? $s['btn_ghost_text'] : '')); ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
  }
}
