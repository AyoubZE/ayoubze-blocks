<?php
if (!defined('ABSPATH')) exit;

/**
 * Get Google Fonts List
 */
function azb_get_google_fonts_list() {
    return [
        // Serif Fonts
        'Playfair Display' => 'Playfair Display (Serif)',
        'Merriweather' => 'Merriweather (Serif)',
        'Lora' => 'Lora (Serif)',
        'Crimson Text' => 'Crimson Text (Serif)',
        'PT Serif' => 'PT Serif (Serif)',
        
        // Sans-Serif Fonts
        'Inter' => 'Inter (Sans-Serif)',
        'Roboto' => 'Roboto (Sans-Serif)',
        'Montserrat' => 'Montserrat (Sans-Serif)',
        'Poppins' => 'Poppins (Sans-Serif)',
        'Open Sans' => 'Open Sans (Sans-Serif)',
        'Lato' => 'Lato (Sans-Serif)',
        'Raleway' => 'Raleway (Sans-Serif)',
        'Work Sans' => 'Work Sans (Sans-Serif)',
        'Nunito' => 'Nunito (Sans-Serif)',
        'Rubik' => 'Rubik (Sans-Serif)',
        'DM Sans' => 'DM Sans (Sans-Serif)',
        'Manrope' => 'Manrope (Sans-Serif)',
        'Plus Jakarta Sans' => 'Plus Jakarta Sans (Sans-Serif)',
        
        // Display Fonts
        'Bebas Neue' => 'Bebas Neue (Display)',
        'Oswald' => 'Oswald (Display)',
        'Archivo Black' => 'Archivo Black (Display)',
        'Righteous' => 'Righteous (Display)',
        
        // Arabic Support
        'Cairo' => 'Cairo (Arabic)',
        'Tajawal' => 'Tajawal (Arabic)',
        'Almarai' => 'Almarai (Arabic)',
        'Amiri' => 'Amiri (Arabic)',
        'Noto Sans Arabic' => 'Noto Sans Arabic (Arabic)',
    ];
}

/**
 * Get plugin option
 */
function azb_get_option($key, $default = '') {
    $options = get_option('azb_settings', []);
    return isset($options[$key]) ? $options[$key] : $default;
}

/**
 * Register Settings
 */
add_action('admin_init', function () {
    register_setting('azb_settings_group', 'azb_settings');
});

/**
 * Add Settings Page
 */
add_action('admin_menu', function () {
    add_menu_page(
        'AyoubZE Blocks',
        'AyoubZE Blocks',
        'manage_options',
        'ayoubze-blocks',
        'azb_render_settings_page',
        'dashicons-layout',
        30
    );
});

/**
 * Render Professional Settings Page
 */
function azb_render_settings_page() {
    $active_tab = isset($_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'typography';
    $google_fonts = azb_get_google_fonts_list();
    ?>
    <div class="wrap azb-settings-wrap">
        <h1 class="azb-settings-title">
            <span class="azb-logo">🎨</span>
            AyoubZE Blocks Settings
            <span class="azb-version">v1.2.0</span>
        </h1>
        
        <nav class="azb-nav-tabs">
            <a href="?page=ayoubze-blocks&tab=typography" class="azb-tab <?php echo $active_tab === 'typography' ? 'active' : ''; ?>">
                <span class="dashicons dashicons-editor-textcolor"></span>
                Typography
            </a>
            <a href="?page=ayoubze-blocks&tab=colors" class="azb-tab <?php echo $active_tab === 'colors' ? 'active' : ''; ?>">
                <span class="dashicons dashicons-art"></span>
                Colors
            </a>

            <a href="?page=ayoubze-blocks&tab=advanced" class="azb-tab <?php echo $active_tab === 'advanced' ? 'active' : ''; ?>">
                <span class="dashicons dashicons-admin-settings"></span>
                Advanced
            </a>
        </nav>

        <form method="post" action="options.php" class="azb-settings-form">
            <?php settings_fields('azb_settings_group'); ?>
            
            <div class="azb-tab-content">
                <?php if ($active_tab === 'typography'): ?>
                    <div class="azb-settings-section">
                        <h2 class="azb-section-title">
                            <span class="dashicons dashicons-editor-textcolor"></span>
                            Typography Settings
                        </h2>
                        <p class="azb-section-desc">Choose Google Fonts for different text elements across your site.</p>
                        
                        <div class="azb-settings-grid">
                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">H1 Headings</span>
                                    <span class="azb-label-hint">Main page titles</span>
                                </label>
                                <select name="azb_settings[font_h1]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_h1', 'Playfair Display'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">H2 Headings</span>
                                    <span class="azb-label-hint">Section titles</span>
                                </label>
                                <select name="azb_settings[font_h2]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_h2', 'Montserrat'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">H3-H6 Headings</span>
                                    <span class="azb-label-hint">Subheadings</span>
                                </label>
                                <select name="azb_settings[font_h3]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_h3', 'Montserrat'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">Paragraph Text</span>
                                    <span class="azb-label-hint">Body content</span>
                                </label>
                                <select name="azb_settings[font_p]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_p', 'Inter'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">Buttons</span>
                                    <span class="azb-label-hint">Call-to-action buttons</span>
                                </label>
                                <select name="azb_settings[font_button]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_button', 'Montserrat'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">Links</span>
                                    <span class="azb-label-hint">Hyperlinks</span>
                                </label>
                                <select name="azb_settings[font_link]" class="azb-select">
                                    <?php foreach ($google_fonts as $key => $label): ?>
                                        <option value="<?php echo esc_attr($key); ?>" <?php selected(azb_get_option('font_link', 'Inter'), $key); ?>>
                                            <?php echo esc_html($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="azb-setting-item azb-setting-toggle">
                            <label class="azb-toggle-label">
                                <input type="checkbox" name="azb_settings[force_fonts]" value="1" <?php checked(azb_get_option('force_fonts'), '1'); ?> class="azb-toggle-input">
                                <span class="azb-toggle-slider"></span>
                                <span class="azb-toggle-text">
                                    <strong>Force Fonts Across Website</strong>
                                    <span class="azb-toggle-hint">Override theme fonts globally</span>
                                </span>
                            </label>
                        </div>
                    </div>

                <?php elseif ($active_tab === 'colors'): ?>
                    <div class="azb-settings-section">
                        <h2 class="azb-section-title">
                            <span class="dashicons dashicons-art"></span>
                            Global Color Palette
                        </h2>
                        <p class="azb-section-desc">Define your brand colors used across all widgets and templates.</p>
                        
                        <div class="azb-color-grid">
                            <div class="azb-color-item">
                                <label class="azb-color-label">
                                    <span class="azb-color-name">Primary Color</span>
                                    <span class="azb-color-desc">Sands - Main brand color</span>
                                </label>
                                <div class="azb-color-picker-wrap">
                                    <input type="color" name="azb_settings[primary_color]" value="<?php echo esc_attr(azb_get_option('primary_color', '#C2A878')); ?>" class="azb-color-input">
                                    <input type="text" value="<?php echo esc_attr(azb_get_option('primary_color', '#C2A878')); ?>" class="azb-color-text" readonly>
                                </div>
                            </div>

                            <div class="azb-color-item">
                                <label class="azb-color-label">
                                    <span class="azb-color-name">Secondary Color</span>
                                    <span class="azb-color-desc">Oasis - Supporting color</span>
                                </label>
                                <div class="azb-color-picker-wrap">
                                    <input type="color" name="azb_settings[secondary_color]" value="<?php echo esc_attr(azb_get_option('secondary_color', '#7A9E7E')); ?>" class="azb-color-input">
                                    <input type="text" value="<?php echo esc_attr(azb_get_option('secondary_color', '#7A9E7E')); ?>" class="azb-color-text" readonly>
                                </div>
                            </div>

                            <div class="azb-color-item">
                                <label class="azb-color-label">
                                    <span class="azb-color-name">Accent Color</span>
                                    <span class="azb-color-desc">Terracotta - Highlights</span>
                                </label>
                                <div class="azb-color-picker-wrap">
                                    <input type="color" name="azb_settings[accent_color]" value="<?php echo esc_attr(azb_get_option('accent_color', '#D1603D')); ?>" class="azb-color-input">
                                    <input type="text" value="<?php echo esc_attr(azb_get_option('accent_color', '#D1603D')); ?>" class="azb-color-text" readonly>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="azb-settings-section">
                        <h2 class="azb-section-title">
                            <span class="dashicons dashicons-admin-settings"></span>
                            Advanced Settings
                        </h2>
                        <p class="azb-section-desc">Advanced configuration options for developers.</p>
                        
                        <div class="azb-settings-grid">


                            <div class="azb-setting-item">
                                <label class="azb-label">
                                    <span class="azb-label-text">Custom CSS</span>
                                    <span class="azb-label-hint">Add custom styles (optional)</span>
                                </label>
                                <textarea name="azb_settings[custom_css]" rows="6" class="azb-textarea" placeholder="/* Your custom CSS here */"><?php echo esc_textarea(azb_get_option('custom_css', '')); ?></textarea>
                            </div>
                        </div>

                        <div class="azb-info-box">
                            <div class="azb-info-icon">ℹ️</div>
                            <div>
                                <strong>Plugin Information</strong>
                                <p>Version: 1.2.0 | Author: Ayoub Zeineddin</p>
                                <p>Website: <a href="https://ayoubze.xyz" target="_blank" rel="noopener">ayoubze.xyz</a></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php submit_button('Save Settings', 'primary azb-save-btn', 'submit', false); ?>
        </form>
    </div>

    <style>
        .azb-settings-wrap {
            max-width: 1200px;
            margin: 20px 0;
        }
        .azb-settings-title {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #1d2327;
        }
        .azb-logo {
            font-size: 32px;
        }
        .azb-version {
            font-size: 14px;
            background: #f0f0f1;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
            color: #50575e;
        }
        .azb-nav-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 30px;
            border-bottom: 2px solid #f0f0f1;
        }
        .azb-tab {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            text-decoration: none;
            color: #50575e;
            font-weight: 500;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
            margin-bottom: -2px;
        }
        .azb-tab:hover {
            color: #2271b1;
            background: #f6f7f7;
        }
        .azb-tab.active {
            color: #2271b1;
            border-bottom-color: #2271b1;
            background: #f6f7f7;
        }
        .azb-tab .dashicons {
            font-size: 18px;
            width: 18px;
            height: 18px;
        }
        .azb-settings-form {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .azb-settings-section {
            margin-bottom: 30px;
        }
        .azb-section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 600;
            margin: 0 0 8px;
            color: #1d2327;
        }
        .azb-section-desc {
            color: #646970;
            margin: 0 0 24px;
        }
        .azb-settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        .azb-setting-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .azb-label {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .azb-label-text {
            font-weight: 600;
            color: #1d2327;
        }
        .azb-label-hint {
            font-size: 13px;
            color: #646970;
        }
        .azb-select {
            padding: 8px 12px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-size: 14px;
            width: 100%;
        }
        .azb-input-number {
            padding: 8px 12px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-size: 14px;
            width: 100px;
        }
        .azb-textarea {
            padding: 8px 12px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-size: 14px;
            font-family: monospace;
            width: 100%;
        }
        .azb-color-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
        }
        .azb-color-item {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .azb-color-label {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .azb-color-name {
            font-weight: 600;
            color: #1d2327;
        }
        .azb-color-desc {
            font-size: 13px;
            color: #646970;
        }
        .azb-color-picker-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .azb-color-input {
            width: 60px;
            height: 60px;
            border: 2px solid #8c8f94;
            border-radius: 8px;
            cursor: pointer;
        }
        .azb-color-text {
            padding: 8px 12px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-family: monospace;
            font-size: 14px;
            background: #f6f7f7;
        }
        .azb-setting-toggle {
            padding: 16px;
            background: #f6f7f7;
            border-radius: 8px;
            border-left: 4px solid #2271b1;
        }
        .azb-toggle-label {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }
        .azb-toggle-input {
            display: none;
        }
        .azb-toggle-slider {
            position: relative;
            width: 50px;
            height: 26px;
            background: #8c8f94;
            border-radius: 26px;
            transition: 0.3s;
        }
        .azb-toggle-slider:before {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            left: 3px;
            top: 3px;
            background: white;
            border-radius: 50%;
            transition: 0.3s;
        }
        .azb-toggle-input:checked + .azb-toggle-slider {
            background: #2271b1;
        }
        .azb-toggle-input:checked + .azb-toggle-slider:before {
            transform: translateX(24px);
        }
        .azb-toggle-text {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .azb-toggle-hint {
            font-size: 13px;
            color: #646970;
            font-weight: normal;
        }
        .azb-features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .azb-feature-card {
            padding: 24px;
            background: #f6f7f7;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s;
        }
        .azb-feature-card:hover {
            border-color: #2271b1;
            box-shadow: 0 4px 12px rgba(34, 113, 177, 0.1);
        }
        .azb-feature-icon {
            font-size: 40px;
            margin-bottom: 16px;
        }
        .azb-feature-content h3 {
            margin: 0 0 8px;
            font-size: 16px;
            font-weight: 600;
        }
        .azb-feature-content p {
            margin: 0 0 16px;
            font-size: 13px;
            color: #646970;
            line-height: 1.6;
        }
        .azb-toggle-inline {
            margin-top: 12px;
        }
        .azb-feature-badge {
            display: inline-block;
            padding: 6px 12px;
            background: #2271b1;
            color: white;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 12px;
        }
        .azb-feature-section {
            background: #f9f9f9;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
        }
        .azb-feature-header {
            display: flex;
            align-items: center;
            gap: 16px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            margin-bottom: 20px;
        }
        .azb-feature-header .azb-feature-icon {
            font-size: 32px;
            flex-shrink: 0;
        }
        .azb-feature-header h3 {
            margin: 0 0 4px;
            font-size: 18px;
            font-weight: 600;
            color: #1d2327;
        }
        .azb-feature-header p {
            margin: 0;
            font-size: 13px;
            color: #646970;
        }
        .azb-feature-header .azb-toggle-label {
            margin-left: auto;
        }
        .azb-feature-options {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }
        .azb-checkbox-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .azb-checkbox-group h4 {
            margin: 0 0 8px;
            font-size: 14px;
            font-weight: 600;
            color: #1d2327;
        }
        .azb-checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .azb-checkbox-label:hover {
            border-color: #2271b1;
            background: #f6f7f7;
        }
        .azb-checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .azb-checkbox-label span {
            font-size: 14px;
            color: #1d2327;
        }
        .azb-color-input-small {
            width: 45px;
            height: 45px;
            border: 2px solid #8c8f94;
            border-radius: 6px;
            cursor: pointer;
        }
        .azb-color-text-small {
            padding: 6px 10px;
            border: 1px solid #8c8f94;
            border-radius: 4px;
            font-family: monospace;
            font-size: 13px;
            background: #f6f7f7;
            width: 90px;
        }
        .azb-info-box {
            display: flex;
            gap: 16px;
            padding: 20px;
            background: #e7f5fe;
            border-left: 4px solid #2271b1;
            border-radius: 4px;
            margin-top: 24px;
        }
        .azb-info-icon {
            font-size: 24px;
        }
        .azb-info-box strong {
            display: block;
            margin-bottom: 8px;
            color: #1d2327;
        }
        .azb-info-box p {
            margin: 4px 0;
            font-size: 13px;
            color: #646970;
        }
        .azb-save-btn {
            font-size: 16px !important;
            padding: 12px 32px !important;
            height: auto !important;
            margin-top: 20px !important;
        }
        @media (max-width: 768px) {
            .azb-settings-grid,
            .azb-color-grid,
            .azb-features-grid {
                grid-template-columns: 1fr;
            }
            .azb-nav-tabs {
                flex-wrap: wrap;
            }
        }
    </style>

    <script>
        // Sync color picker with text input
        document.querySelectorAll('.azb-color-input').forEach(input => {
            input.addEventListener('input', function() {
                this.nextElementSibling.value = this.value;
            });
        });
    </script>
    <?php
}

/**
 * Enqueue Google Fonts
 */
add_action('wp_enqueue_scripts', function () {
    $fonts_to_load = [];
    $font_h1 = azb_get_option('font_h1', 'Playfair Display');
    $font_h2 = azb_get_option('font_h2', 'Montserrat');
    $font_h3 = azb_get_option('font_h3', 'Montserrat');
    $font_p = azb_get_option('font_p', 'Inter');
    $font_button = azb_get_option('font_button', 'Montserrat');
    $font_link = azb_get_option('font_link', 'Inter');

    $fonts_to_load = array_unique([$font_h1, $font_h2, $font_h3, $font_p, $font_button, $font_link]);
    
    if (!empty($fonts_to_load)) {
        $font_families = array_map(function($font) {
            return str_replace(' ', '+', $font) . ':400,500,600,700,900';
        }, $fonts_to_load);
        
        $google_fonts_url = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $font_families) . '&display=swap';
        wp_enqueue_style('azb-google-fonts', $google_fonts_url, [], null);
    }

    // Apply custom CSS
    $custom_css = azb_get_option('custom_css', '');
    $force_fonts = azb_get_option('force_fonts', '');
    
    $inline_css = '';
    
    if ($force_fonts === '1') {
        $inline_css .= ":root {
            --azb-font-h1: '{$font_h1}', sans-serif;
            --azb-font-h2: '{$font_h2}', sans-serif;
            --azb-font-h3: '{$font_h3}', sans-serif;
            --azb-font-p: '{$font_p}', sans-serif;
            --azb-font-button: '{$font_button}', sans-serif;
            --azb-font-link: '{$font_link}', sans-serif;
        }
        h1 { font-family: var(--azb-font-h1) !important; }
        h2 { font-family: var(--azb-font-h2) !important; }
        h3, h4, h5, h6 { font-family: var(--azb-font-h3) !important; }
        p, body { font-family: var(--azb-font-p) !important; }
        button, .button, .btn, a.button { font-family: var(--azb-font-button) !important; }
        a { font-family: var(--azb-font-link) !important; }";
    }
    
    if (!empty($custom_css)) {
        $inline_css .= "\n" . $custom_css;
    }
    
    if (!empty($inline_css)) {
        wp_add_inline_style('azb-widgets', $inline_css);
    }
}, 25);

/**
 * Apply color CSS variables
 */
add_action('wp_head', function () {
    $primary = azb_get_option('primary_color', '#C2A878');
    $secondary = azb_get_option('secondary_color', '#7A9E7E');
    $accent = azb_get_option('accent_color', '#D1603D');
    
    echo "<style>:root {
        --azb-accent: {$primary};
        --azb-green: {$secondary};
        --azb-accent-alt: {$accent};
    }</style>";
}, 100);
