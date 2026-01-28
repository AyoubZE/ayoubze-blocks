<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Breadcrumbs_Widget extends \Elementor\Widget_Base {
    use AZB_Widget_Helpers;

    public function get_name() { return 'azb_breadcrumbs'; }
    public function get_title() { return 'AyoubZE: Breadcrumbs'; }
    public function get_icon() { return 'eicon-product-breadcrumbs'; }
    public function get_categories() { return ['ayoubze-blocks']; }

    protected function _register_controls() {
        $this->start_controls_section('section_content', [
            'label' => 'Content',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('separator', [
            'label' => 'Separator',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => '→',
        ]);
        
        $this->add_control('show_home_icon', [
            'label' => 'Show Home Icon',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
        ]);

        $this->add_control('show_current', [
            'label' => 'Show Current Page',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_style', [
            'label' => 'Style',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('align', [
            'label' => 'Alignment',
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title'=>'Left','icon'=>'eicon-text-align-left'],
                'center' => ['title'=>'Center','icon'=>'eicon-text-align-center'],
                'right' => ['title'=>'Right','icon'=>'eicon-text-align-right'],
            ],
            'selectors' => [
                '{{WRAPPER}} .azb-breadcrumbs' => 'text-align: {{VALUE}};',
                '{{WRAPPER}} .azb-breadcrumbs div' => 'justify-content: {{VALUE}};', // Flex support
            ],
        ]);

        $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
            'name' => 'typography',
            'selector' => '{{WRAPPER}} .azb-breadcrumbs',
        ]);

        $this->add_control('text_color', [
            'label' => 'Text Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .azb-breadcrumbs' => 'color: {{VALUE}};'],
        ]);

        $this->add_control('link_color', [
            'label' => 'Link Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .azb-breadcrumbs a' => 'color: {{VALUE}};'],
        ]);
        
        $this->add_control('separator_color', [
            'label' => 'Separator Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .azb-breadcrumbs .sep' => 'color: {{VALUE}};'],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $sep = $settings['separator'];
        $home_icon = $settings['show_home_icon'] === 'yes';
        
        $home_text = $home_icon ? '<i class="eicon-home" aria-hidden="true"></i>' : (is_rtl()?'الرئيسية':'Home');
        
        echo '<nav class="azb-breadcrumbs" aria-label="Breadcrumb">';
        echo '<div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;transition:all 0.3s;">';
        
        echo '<a href="' . esc_url(home_url('/')) . '" style="text-decoration:none;transition:color 0.3s">' . $home_text . '</a>';
        
        if (is_singular() || is_archive()) {
            $post_type = get_post_type();
            $post_type_obj = get_post_type_object($post_type);
            
            if ($post_type !== 'post' && $post_type !== 'page' && $post_type_obj) {
                echo '<span class="sep" style="opacity:0.5">' . esc_html($sep) . '</span>';
                if (is_singular()) {
                    echo '<a href="' . esc_url(get_post_type_archive_link($post_type)) . '" style="text-decoration:none">' . esc_html($post_type_obj->labels->name) . '</a>';
                } else {
                    echo '<span class="current" style="font-weight:700">' . esc_html($post_type_obj->labels->name) . '</span>';
                }
            } else if ($post_type === 'post' && is_singular()) {
                 $cats = get_the_category();
                 if ($cats) {
                     echo '<span class="sep" style="opacity:0.5">' . esc_html($sep) . '</span>';
                     echo '<a href="' . esc_url(get_category_link($cats[0]->term_id)) . '" style="text-decoration:none">' . esc_html($cats[0]->name) . '</a>';
                 }
            }
        }
        
        if (is_singular() && $settings['show_current'] === 'yes') {
            echo '<span class="sep" style="opacity:0.5">' . esc_html($sep) . '</span>';
            echo '<span class="current" style="font-weight:700;opacity:0.7">' . wp_trim_words(get_the_title(), 5) . '</span>';
        }
        
        echo '</div>';
        echo '</nav>';
    }
}
