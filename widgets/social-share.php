<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Social_Share_Widget extends \Elementor\Widget_Base {
    use AZB_Widget_Helpers;

    public function get_name() { return 'azb_social_share'; }
    public function get_title() { return 'AyoubZE: Social Share'; }
    public function get_icon() { return 'eicon-share'; }
    public function get_categories() { return ['ayoubze-blocks']; }

    public function get_platforms() {
        return [
            'facebook' => 'Facebook',
            'twitter' => 'X (Twitter)',
            'linkedin' => 'LinkedIn',
            'whatsapp' => 'WhatsApp',
            'pinterest' => 'Pinterest',
            'reddit' => 'Reddit',
            'messenger' => 'Messenger',
            'telegram' => 'Telegram',
            'wechat' => 'WeChat',
            'qzone' => 'QZone',
            'copylink' => 'Copy Link',
            'email' => 'Email',
            'tumblr' => 'Tumblr',
            'digg' => 'Digg',
            'skype' => 'Skype',
            'stumbleupon' => 'StumbleUpon',
            'mix' => 'Mix',
            'pocket' => 'Pocket',
            'xing' => 'Xing',
            'weibo' => 'Weibo',
            'qq' => 'QQ',
            'douban' => 'Douban',
            'vk' => 'VK',
            'ok' => 'OK.ru',
            'line' => 'Line',
            'viber' => 'Viber',
            'threads' => 'Threads',
            'bluesky' => 'Bluesky',
            'mastodon' => 'Mastodon',
            'discord' => 'Discord',
            'instagram' => 'Instagram (Link Only)',
            'tiktok' => 'TikTok (Link Only)',
            'youtube' => 'YouTube (Link Only)',
            'snapchat' => 'Snapchat (Link Only)',
            'lemon8' => 'Lemon8 (Link Only)',
            'nextdoor' => 'Nextdoor (Link Only)',
            'twitch' => 'Twitch (Link Only)',
            'bereal' => 'BeReal (Link Only)'
        ];
    }

    protected function _register_controls() {
        // Content Tab
        $this->start_controls_section('section_buttons', [
            'label' => 'Social Buttons',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $repeater = new \Elementor\Repeater();

        $repeater->add_control('platform', [
            'label' => 'Platform',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => $this->get_platforms(),
            'default' => 'facebook',
        ]);

        $repeater->add_control('text', [
            'label' => 'Custom Text',
            'type' => \Elementor\Controls_Manager::TEXT,
            'placeholder' => 'Default'
        ]);

        $this->add_control('buttons', [
            'label' => 'Buttons',
            'type' => \Elementor\Controls_Manager::REPEATER,
            'fields' => $repeater->get_controls(),
            'default' => [
                ['platform' => 'facebook'],
                ['platform' => 'twitter'],
                ['platform' => 'linkedin'],
            ],
            'title_field' => '{{{ platform }}}',
        ]);

        $this->add_control('view', [
            'label' => 'View',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'icon-text' => 'Icon & Text',
                'icon' => 'Icon',
                'text' => 'Text',
            ],
            'default' => 'icon-text',
            'separator' => 'before',
        ]);

        $this->add_control('skin', [
            'label' => 'Skin',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'gradient' => 'Gradient',
                'minimal' => 'Minimal',
                'framed' => 'Framed',
                'boxed' => 'Boxed Icon',
                'flat' => 'Flat',
            ],
            'default' => 'gradient',
        ]);

        $this->add_control('shape', [
            'label' => 'Shape',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'square' => 'Square',
                'rounded' => 'Rounded',
                'circle' => 'Circle',
            ],
            'default' => 'rounded',
            'condition' => [
                'skin!' => 'minimal',
            ],
        ]);
        
        $this->add_responsive_control('columns', [
            'label' => 'Columns',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => 'auto',
            'options' => [
                'auto' => 'Auto',
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
                '6' => '6',
            ],
            'prefix_class' => 'elementor-grid%s-',
        ]);

        $this->add_responsive_control('align', [
            'label' => 'Alignment',
            'type' => \Elementor\Controls_Manager::CHOOSE,
            'options' => [
                'left' => ['title'=>'Left','icon'=>'eicon-text-align-left'],
                'center' => ['title'=>'Center','icon'=>'eicon-text-align-center'],
                'right' => ['title'=>'Right','icon'=>'eicon-text-align-right'],
                'justify' => ['title'=>'Justify','icon'=>'eicon-text-align-justify'],
            ],
            'default' => 'center',
            'selectors' => [
                '{{WRAPPER}} .azb-share-buttons' => 'justify-content: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();

        // Style Tab
        $this->start_controls_section('section_style', [
            'label' => 'Style',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);

        $this->add_responsive_control('column_gap', [
            'label' => 'Columns Gap',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'default' => ['size' => 10],
            'selectors' => [
                '{{WRAPPER}} .azb-share-buttons' => 'gap: {{SIZE}}px;',
            ],
        ]);

        $this->add_control('button_size', [
            'label' => 'Button Size',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['px' => ['min'=>0.5, 'max'=>2, 'step'=>0.1]],
            'selectors' => [
                '{{WRAPPER}} .azb-share-btn' => 'font-size: {{SIZE}}em;',
            ],
        ]);
        
        $this->add_control('icon_size', [
            'label' => 'Icon Size',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'range' => ['em' => ['min'=>0.5, 'max'=>4, 'step'=>0.1]],
            'selectors' => [
                '{{WRAPPER}} .azb-share-btn__icon' => 'font-size: {{SIZE}}em;',
            ],
        ]);

        $this->add_control('bg_color', [
            'label' => 'Background Color',
            'type' => \Elementor\Controls_Manager::COLOR,
            'condition' => ['skin' => ['flat', 'minimal']],
             'selectors' => [
                '{{WRAPPER}} .azb-share-btn' => 'background-color: {{VALUE}};',
            ],
        ]);

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $post_url = get_permalink();
        $post_title = get_the_title();

        echo '<div class="azb-share-buttons azb-skin-' . esc_attr($settings['skin']) . ' azb-shape-' . esc_attr($settings['shape']) . ' azb-view-' . esc_attr($settings['view']) . '">';

        foreach ($settings['buttons'] as $button) {
            $platform = $button['platform'];
            $text = !empty($button['text']) ? $button['text'] : $this->get_platform_label($platform);
            
            $url = $this->get_share_url($platform, $post_url, $post_title);
            $icon = $this->get_platform_icon($platform);
            
            $attr = 'href="' . esc_url($url) . '" target="_blank" rel="noopener noreferrer"';
            if ($platform === 'copylink' || strpos($this->get_platform_label($platform), 'Link Only') !== false) {
                 // Inline JS for copy link behavior
                 $attr = 'href="javascript:void(0);" onclick="navigator.clipboard.writeText(\''.esc_js($post_url).'\');alert(\'Link Copied!\')"';
            }

            echo '<a class="azb-share-btn azb-share-btn--' . esc_attr($platform) . '" ' . $attr . ' title="Share on ' . esc_attr($this->get_platform_label($platform)) . '">';
            
            if ($settings['view'] !== 'text') {
                echo '<span class="azb-share-btn__icon">' . $icon . '</span>';
            }
            if ($settings['view'] !== 'icon') {
                 echo '<span class="azb-share-btn__text">' . esc_html($text) . '</span>';
            }
            
            echo '</a>';
        }

        echo '</div>';
        
        // Inline CSS for the widget instance (essential styles)
        ?>
        <style>
            .azb-share-buttons { display: flex; flex-wrap: wrap; }
            .azb-share-btn { display: inline-flex; align-items: center; justify-content: center; text-decoration: none; transition: all 0.3s; padding: 10px 20px; }
            .azb-share-btn__icon { line-height: 1; margin-right: 8px; }
            .azb-view-icon .azb-share-btn__icon { margin-right: 0; }
            .azb-shape-circle .azb-share-btn { border-radius: 50%; padding: 12px; width: 40px; height: 40px; } /* Simplification */
            
            /* Native Colors - default fallback */
            .azb-share-btn--facebook { background-color: #1877f2; color: #fff; }
            .azb-share-btn--twitter { background-color: #000; color: #fff; }
            .azb-share-btn--linkedin { background-color: #0077b5; color: #fff; }
            .azb-share-btn--whatsapp { background-color: #25d366; color: #fff; }
            .azb-share-btn--copylink { background-color: #666; color: #fff; }
            /* ... add more standard colors ideally via CSS file, but for now inline basics */
            
            .azb-skin-minimal .azb-share-btn { background: transparent; color: #333; padding: 0; }
            .azb-skin-minimal .azb-share-btn:hover { color: #000; transform: translateY(-2px); }
        </style>
        <?php
    }

    private function get_platform_label($platform) {
        $platforms = $this->get_platforms();
        return isset($platforms[$platform]) ? $platforms[$platform] : $platform;
    }
    
    private function get_platform_icon($platform) {
        // Return SVG or FontAwesome class
        // I will use simple SVGs for main ones
        $svgs = [
           'facebook' => '<svg width="1em" height="1em" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>',
           'twitter' => '<svg width="1em" height="1em" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>',
           // ... others fallback to generic
        ];
        return isset($svgs[$platform]) ? $svgs[$platform] : '<i class="eicon-share"></i>';
    }

    private function get_share_url($platform, $url, $title) {
        $u = urlencode($url);
        $t = urlencode($title);
        switch($platform) {
            case 'facebook': return "https://www.facebook.com/sharer/sharer.php?u=$u";
            case 'twitter': return "https://twitter.com/intent/tweet?url=$u&text=$t";
            case 'linkedin': return "https://www.linkedin.com/sharing/share-offsite/?url=$u";
            case 'whatsapp': return "https://wa.me/?text=$t%20$u";
            case 'email': return "mailto:?subject=$t&body=$u";
            default: return '#';
        }
    }
}
