<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Event_Card extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_event_card'; }
  public function get_title(){ return 'AyoubZE: Event Card (CPT)'; }
  public function get_icon(){ return 'eicon-calendar'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);

    $this->add_control('event_id',[
      'label'=>'Select Event',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->events_options(),
      'multiple'=>false,
      'default'=>''
    ]);

    $this->add_control('fallback_title',[
      'label'=>'Fallback Title (if none selected)',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'دورة المهارات الرقمية للشباب'
    ]);
    $this->add_control('fallback_date',[
      'label'=>'Fallback Date',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'05 سبتمبر 2024'
    ]);
    $this->add_control('fallback_desc',[
      'label'=>'Fallback Description',
      'type'=>\Elementor\Controls_Manager::TEXTAREA,
      'default'=>'دورة تدريبية مكثفة لمدة أسبوعين، تهدف لتزويد الشباب بالمهارات الرقمية الأساسية...'
    ]);
    $this->add_control('btn_text',[
      'label'=>'Button Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'سجل الآن'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-eventSingle');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub',null);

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
  }

  private function events_options(){
    $out = ['' => '— Select —'];
    $q = get_posts(['post_type'=>'bh_event','numberposts'=>200,'post_status'=>'publish']);
    foreach($q as $p){
      $out[(string)$p->ID] = $p->post_title;
    }
    return $out;
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();

    $title = (isset($s['fallback_title']) ? $s['fallback_title'] : '');
    $date  = (isset($s['fallback_date']) ? $s['fallback_date'] : '');
    $desc  = (isset($s['fallback_desc']) ? $s['fallback_desc'] : '');
    $btn_text = (isset($s['btn_text']) ? $s['btn_text'] : 'سجل الآن');
    $btn_url = '#';
    $img = '';

    if(!empty($s['event_id'])){
      $id = (int)$s['event_id'];
      $p = get_post($id);
      if($p && $p->post_status==='publish'){
        $title = get_the_title($id);
        $desc = get_the_excerpt($id) ?: $this->azb_words(get_post_field('post_content',$id), 26);
        $raw = get_post_meta($id, '_azb_event_date', true);
        if($raw) $date = date_i18n('d F Y', strtotime($raw));
        $btn_url = get_post_meta($id, '_azb_event_btn_url', true) ?: get_permalink($id);
        $img = get_the_post_thumbnail_url($id, 'large');
      }
    }

    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <div class="azb-card azb-eventSingle" style="overflow:hidden">
        <?php if($img): ?>
          <div class="azb-img" style="height:340px"><?php echo wp_get_attachment_image(get_post_thumbnail_id((int)$s['event_id']), 'large'); ?></div>
        <?php endif; ?>
        <div class="azb-pad" style="text-align:center">
          <div class="azb-kicker" style="color:var(--azb-accent)"><?php echo esc_html($date); ?></div>
          <h3 class="azb-title" style="font-size:26px"><?php echo esc_html($title); ?></h3>
          <p class="azb-sub" style="max-width:520px;margin:0 auto 16px"><?php echo esc_html($desc); ?></p>
          <a class="azb-btn" href="<?php echo esc_url($btn_url); ?>" style="min-width:220px;padding:14px 18px"><?php echo esc_html($btn_text); ?></a>
        </div>
      </div>
    </div>
    <?php
  }
}
