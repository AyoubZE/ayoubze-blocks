<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Event_Header_Widget extends \Elementor\Widget_Base {
    use AZB_Widget_Helpers;

    public function get_name() { return 'azb_event_header'; }
    public function get_title() { return 'AyoubZE: Event Header'; }
    public function get_icon() { return 'eicon-post-title'; }
    public function get_categories() { return ['ayoubze-blocks']; }

    protected function _register_controls() {
        $this->start_controls_section('content', ['label' => 'Content']);
        
        $this->add_control('show_cats', [
            'label' => 'Show Categories',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        
        $this->add_control('show_date', [
            'label' => 'Show Date Badge',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        
        $this->add_control('show_title', [
            'label' => 'Show Title',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ]);

        $this->end_controls_section();
        
        $this->start_controls_section('style', ['label' => 'Style', 'tab' => \Elementor\Controls_Manager::TAB_STYLE]);
        
        $this->add_responsive_control('align', [
            'label' => 'Alignment',
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title'=>'Left','icon'=>'eicon-text-align-left'],
                'center' => ['title'=>'Center','icon'=>'eicon-text-align-center'],
                'right' => ['title'=>'Right','icon'=>'eicon-text-align-right'],
            ],
            'selectors' => [
                '{{WRAPPER}} .azb-event-header' => 'text-align: {{VALUE}};',
                '{{WRAPPER}} .azb-event-categories' => 'justify-content: {{VALUE}}',
            ],
            'default' => 'center',
        ]);
        
        $this->azb_add_typo_controls('{{WRAPPER}} .azb-event-title', null, '{{WRAPPER}} .azb-event-cat-badge');

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = get_the_ID();
        
        // Data
        $categories = get_the_terms($id, 'bh_event_cat');
        $date = get_post_meta($id, '_azb_event_date', true);
        
        echo '<div class="azb-event-header">';
        
        if ($settings['show_cats'] === 'yes' && $categories && !is_wp_error($categories)) {
            echo '<div class="azb-event-categories" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;">';
            foreach ($categories as $cat) {
                 echo '<span class="azb-event-cat-badge" style="display:inline-block;padding:6px 14px;background:var(--azb-accent, #C2A878);color:#fff;border-radius:20px;font-size:13px;font-weight:700;text-transform:uppercase;">' . esc_html($cat->name) . '</span>';
            }
            echo '</div>';
        }
        
        if ($settings['show_date'] === 'yes' && $date) {
            echo '<div class="azb-event-date-badge" style="display:inline-flex;align-items:center;gap:12px;padding:12px 24px;background:linear-gradient(135deg, var(--azb-accent, #C2A878) 0%, var(--azb-green, #7A9E7E) 100%);color:#fff;border-radius:50px;font-weight:900;font-size:16px;margin-bottom:20px;box-shadow:0 4px 15px rgba(0,0,0,0.1);">';
            echo '<svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>';
            echo esc_html(date_i18n('d F Y', strtotime($date)));
            echo '</div>';
        }
        
        if ($settings['show_title'] === 'yes') {
             echo '<h1 class="azb-event-title" style="margin:0 0 20px;line-height:1.2;">' . get_the_title() . '</h1>';
        }
        
        echo '</div>';
    }
}
