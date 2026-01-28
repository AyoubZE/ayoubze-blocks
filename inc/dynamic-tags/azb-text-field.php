<?php
if (!defined('ABSPATH')) exit;

class AZB_Text_Field_Tag extends \Elementor\Core\DynamicTags\Tag {
    public function get_name() { return 'azb-text-field'; }
    public function get_title() { return 'AyoubZE: Text Field'; }
    public function get_group() { return 'ayoubze-tags'; }
    public function get_categories() { return [\Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY]; }

    protected function _register_controls() {
        $this->add_control('key', [
            'label' => 'Field',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                '_azb_project_client' => 'Project: Client Name',
                '_azb_event_btn_label' => 'Event: Button Label',
                'custom' => 'Custom Meta Key',
            ],
            'default' => '_azb_project_client',
        ]);
        
        $this->add_control('custom_key', [
            'label' => 'Meta Key',
            'type' => \Elementor\Controls_Manager::TEXT,
            'condition' => ['key' => 'custom'],
        ]);
    }

    public function render() {
        $settings = $this->get_settings();
        $key = $settings['key'] === 'custom' ? $settings['custom_key'] : $settings['key'];
        
        if (empty($key)) return;
        
        $val = get_post_meta(get_the_ID(), $key, true);
        echo wp_kses_post($val);
    }
}
