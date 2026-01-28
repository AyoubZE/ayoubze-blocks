<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Project_Header_Widget extends \Elementor\Widget_Base {
    use AZB_Widget_Helpers;

    public function get_name() { return 'azb_project_header'; }
    public function get_title() { return 'AyoubZE: Project Header'; }
    public function get_icon() { return 'eicon-post-title'; }
    public function get_categories() { return ['ayoubze-blocks']; }

    protected function _register_controls() {
        $this->start_controls_section('content', ['label' => 'Content']);
        
        $this->add_control('show_cats', [
            'label' => 'Show Categories',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        
        $this->add_control('show_meta', [
            'label' => 'Show Meta (Client/Date)',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);
        
        $this->add_control('show_title', [
            'label' => 'Show Title',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
        ]);
        
        $this->add_control('title_tag', [
            'label' => 'Title Tag',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => ['h1'=>'H1','h2'=>'H2','h3'=>'H3'],
            'default' => 'h1',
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
                '{{WRAPPER}} .azb-project-header' => 'text-align: {{VALUE}};',
                '{{WRAPPER}} .azb-project-cats' => 'justify-content: {{VALUE}}',
                '{{WRAPPER}} .azb-project-meta' => 'justify-content: {{VALUE}}',
            ],
            'default' => 'center',
        ]);
        
        $this->azb_add_typo_controls('{{WRAPPER}} .azb-project-title', null, '{{WRAPPER}} .azb-project-cat-badge');

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = get_the_ID();
        
        // Data
        $categories = get_the_terms($id, 'bh_project_cat');
        $client = get_post_meta($id, '_azb_project_client', true);
        $date = get_post_meta($id, '_azb_project_date', true);
        
        echo '<div class="azb-project-header">';
        
        if ($settings['show_cats'] === 'yes' && $categories && !is_wp_error($categories)) {
            echo '<div class="azb-project-cats" style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;">';
            foreach ($categories as $cat) {
                 echo '<span class="azb-project-cat-badge" style="display:inline-block;padding:6px 14px;background:var(--azb-accent, #C2A878);color:#fff;border-radius:20px;font-size:13px;font-weight:700;text-transform:uppercase;">' . esc_html($cat->name) . '</span>';
            }
            echo '</div>';
        }

        if ($settings['show_title'] === 'yes') {
            $tag = $settings['title_tag'];
            echo "<$tag class='azb-project-title' style='margin:0 0 20px;line-height:1.2;'>" . get_the_title() . "</$tag>";
        }
        
        if ($settings['show_meta'] === 'yes' && ($client || $date)) {
            echo '<div class="azb-project-meta" style="display:flex;gap:20px;flex-wrap:wrap;opacity:0.7;margin-bottom:20px;">';
            if ($client) {
                echo '<span><strong>' . (is_rtl()?'العميل:':'Client:') . '</strong> ' . esc_html($client) . '</span>';
            }
            if ($date) {
                echo '<span><strong>' . (is_rtl()?'التاريخ:':'Date:') . '</strong> ' . esc_html($date) . '</span>';
            }
            echo '</div>';
        }
        
        echo '</div>';
    }
}
