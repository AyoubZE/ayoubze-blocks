<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Contact_Info extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_contact_info'; }
  public function get_title(){ return 'AyoubZE: Contact Info Card'; }
  public function get_icon(){ return 'eicon-mail'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('title',[
      'label'=>'Title',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'معلومات الاتصال'
    ]);
    $this->add_control('address',[
      'label'=>'Address',
      'type'=>\Elementor\Controls_Manager::TEXTAREA,
      'default'=>'شارع النهضة، رام الله، فلسطين'
    ]);
    $this->add_control('email',[
      'label'=>'Email',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'info@AyoubZE.ps'
    ]);
    $this->add_control('phone',[
      'label'=>'Phone',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'+970 2 295 1234'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-contactCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-title','{{WRAPPER}} .azb-sub',null);
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <div class="azb-card azb-contactCard azb-pad">
        <h3 class="azb-title"><?php echo esc_html((isset($s['title']) ? $s['title'] : '')); ?></h3>
        <p class="azb-sub"><b>عنواننا</b><br><?php echo nl2br(esc_html((isset($s['address']) ? $s['address'] : ''))); ?></p>
        <p class="azb-sub" style="margin-top:12px"><b>البريد الإلكتروني</b><br><?php echo esc_html((isset($s['email']) ? $s['email'] : '')); ?></p>
        <p class="azb-sub" style="margin-top:12px"><b>الهاتف</b><br><?php echo esc_html((isset($s['phone']) ? $s['phone'] : '')); ?></p>
      </div>
    </div>
    <?php
  }
}
