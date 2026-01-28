<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Contact_Form extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_contact_form'; }
  public function get_title(){ return 'AyoubZE: Contact Form'; }
  public function get_icon(){ return 'eicon-form-horizontal'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('title',[
      'label'=>'Title',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'أرسل لنا رسالة'
    ]);
    $this->add_control('to_email',[
      'label'=>'Send To Email',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>get_option('admin_email')
    ]);
    $this->add_control('btn_text',[
      'label'=>'Button Text',
      'type'=>\Elementor\Controls_Manager::TEXT,
      'default'=>'إرسال الرسالة'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-formCard');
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

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();

    $id = 'azb_cf_' . $this->get_id();
    $notice = '';

    if (!empty($_POST['azb_cf_id']) && $_POST['azb_cf_id'] === $id && isset($_POST['azb_cf_nonce']) && wp_verify_nonce($_POST['azb_cf_nonce'], 'azb_cf_send')) {
      $name = sanitize_text_field((isset($_POST['name']) ? $_POST['name'] : ''));
      $lname = sanitize_text_field((isset($_POST['lname']) ? $_POST['lname'] : ''));
      $email = sanitize_email((isset($_POST['email']) ? $_POST['email'] : ''));
      $subject = sanitize_text_field((isset($_POST['subject']) ? $_POST['subject'] : ''));
      $message = sanitize_textarea_field((isset($_POST['message']) ? $_POST['message'] : ''));

      $to = sanitize_email((isset($s['to_email']) ? $s['to_email'] : get_option('admin_email')));
      $full_name = trim($name . ' ' . $lname);
      $mail_subject = $subject ? $subject : 'Contact Form Message';
      $body = "Name: {$full_name}\nEmail: {$email}\n\nMessage:\n{$message}";
      $headers = [];
      if ($email) $headers[] = 'Reply-To: ' . $email;

      $sent = wp_mail($to, $mail_subject, $body, $headers);
      $notice = $sent ? '<div class="azb-sub" style="margin-bottom:12px;color:#2a6a36;font-weight:900">تم إرسال الرسالة بنجاح.</div>'
                      : '<div class="azb-sub" style="margin-bottom:12px;color:#b10000;font-weight:900">تعذر إرسال الرسالة. حاول لاحقًا.</div>';
    }
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <div class="azb-card azb-formCard azb-pad">
        <h3 class="azb-title"><?php echo esc_html((isset($s['title']) ? $s['title'] : '')); ?></h3>
        <?php echo $notice; ?>
        <form method="post">
          <?php wp_nonce_field('azb_cf_send','azb_cf_nonce'); ?>
          <input type="hidden" name="azb_cf_id" value="<?php echo esc_attr($id); ?>">
          <div class="azb-contact-grid" style="margin-top:16px">
            <div>
              <label class="azb-sub" style="font-weight:900">الاسم الأول</label>
              <input class="azb-field" name="name" required>
            </div>
            <div>
              <label class="azb-sub" style="font-weight:900">اسم العائلة</label>
              <input class="azb-field" name="lname" required>
            </div>
          </div>
          <div style="margin-top:14px">
            <label class="azb-sub" style="font-weight:900">البريد الإلكتروني</label>
            <input class="azb-field" type="email" name="email" required>
          </div>
          <div style="margin-top:14px">
            <label class="azb-sub" style="font-weight:900">الموضوع</label>
            <input class="azb-field" name="subject">
          </div>
          <div style="margin-top:14px">
            <label class="azb-sub" style="font-weight:900">رسالتك</label>
            <textarea class="azb-field" name="message" rows="6" required></textarea>
          </div>
          <div style="margin-top:16px">
            <button class="azb-btn" type="submit" style="width:100%;padding:14px 18px"><?php echo esc_html((isset($s['btn_text']) ? $s['btn_text'] : '')); ?></button>
          </div>
        </form>
      </div>
    </div>
    <?php
  }
}
