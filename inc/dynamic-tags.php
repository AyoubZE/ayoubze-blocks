<?php
if (!defined('ABSPATH')) exit;

class AZB_Dynamic_Tags_Module {

    public function __construct() {
        add_action('elementor/dynamic_tags/register', [$this, 'register_tags']);
    }

    public function register_tags($dynamic_tags) {
        // We register one "Group" for our tags
        \Elementor\Plugin::$instance->dynamic_tags->register_group('ayoubze-tags', [
            'title' => 'AyoubZE Fields'
        ]);
        
        require_once __DIR__ . '/dynamic-tags/azb-event-date.php';
        require_once __DIR__ . '/dynamic-tags/azb-text-field.php';
        require_once __DIR__ . '/dynamic-tags/azb-url-field.php';

        $dynamic_tags->register(new \AZB_Event_Date_Tag());
        $dynamic_tags->register(new \AZB_Text_Field_Tag());
        $dynamic_tags->register(new \AZB_URL_Field_Tag());
    }
}

new AZB_Dynamic_Tags_Module();
