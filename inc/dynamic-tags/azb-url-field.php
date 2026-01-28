<?php
if (!defined('ABSPATH')) exit;

class AZB_URL_Field_Tag extends \Elementor\Core\DynamicTags\Data_Tag {
    public function get_name() { return 'azb-url-field'; }
    public function get_title() { return 'AyoubZE: URL Field'; }
    public function get_group() { return 'ayoubze-tags'; }
    public function get_categories() { return [\Elementor\Modules\DynamicTags\Module::URL_CATEGORY]; }

    protected function _register_controls() {
        $this->add_control('key', [
            'label' => 'Field',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                '_azb_event_btn_url' => 'Event: Button URL',
                '_azb_project_url' => 'Project: Project URL',
                'custom' => 'Custom Meta Key',
            ],
            'default' => '_azb_event_btn_url',
        ]);
        
        $this->add_control('custom_key', [
            'label' => 'Meta Key',
            'type' => \Elementor\Controls_Manager::TEXT,
            'condition' => ['key' => 'custom'],
        ]);
    }

    public function get_value(array $options = []) {
        $settings = $this->get_settings();
        $key = $settings['key'] === 'custom' ? $settings['custom_key'] : $settings['key'];
        
        if (empty($key)) return '';
        
        $val = get_post_meta(get_the_ID(), $key, true);
        return $val;
    }
}
