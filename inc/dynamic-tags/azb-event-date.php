<?php
if (!defined('ABSPATH')) exit;

class AZB_Event_Date_Tag extends \Elementor\Core\DynamicTags\Tag {
    public function get_name() { return 'azb-event-date'; }
    public function get_title() { return 'AyoubZE: Event Date'; }
    public function get_group() { return 'ayoubze-tags'; }
    public function get_categories() { return [\Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY]; }

    protected function _register_controls() {
        $this->add_control('format', [
            'label' => 'Format',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'default' => 'Default (d F Y)',
                'custom' => 'Custom',
            ],
            'default' => 'default',
        ]);
        
        $this->add_control('custom_format', [
            'label' => 'Custom Format',
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'd/m/Y',
            'condition' => ['format' => 'custom'],
        ]);
    }

    public function render() {
        $id = get_the_ID();
        $date = get_post_meta($id, '_azb_event_date', true);
        
        if (!$date) return;
        
        $settings = $this->get_settings();
        $format = $settings['format'] === 'custom' ? $settings['custom_format'] : 'd F Y';
        
        echo date_i18n($format, strtotime($date));
    }
}
