<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Related_Content_Widget extends \Elementor\Widget_Base {
    use AZB_Widget_Helpers;

    public function get_name() { return 'azb_related_content'; }
    public function get_title() { return 'AyoubZE: Related Content'; }
    public function get_icon() { return 'eicon-post-list'; }
    public function get_categories() { return ['ayoubze-blocks']; }

    protected function _register_controls() {
        $this->start_controls_section('section_query', [
            'label' => 'Query',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_control('posts_per_page', [
            'label' => 'Posts Per Page',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 3,
        ]);

        $this->add_control('relation_type', [
            'label' => 'Related By',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'category' => 'Category',
                'tag' => 'Tag',
                'author' => 'Author',
            ],
            'default' => 'category',
        ]);
        
        $this->add_control('orderby', [
            'label' => 'Order By',
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => [
                'date' => 'Date',
                'rand' => 'Random',
                'title' => 'Title',
            ],
            'default' => 'rand', // Random is better for "related" usually
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_layout', [
            'label' => 'Layout',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);

        $this->add_responsive_control('columns', [
            'label' => 'Columns',
            'type' => \Elementor\Controls_Manager::SELECT,
            'default' => '3',
            'options' => [
                '1' => '1',
                '2' => '2',
                '3' => '3',
                '4' => '4',
            ],
            'selectors' => [
                '{{WRAPPER}} .azb-related-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
            ],
        ]);
        
        $this->add_responsive_control('gap', [
            'label' => 'Gap',
            'type' => \Elementor\Controls_Manager::SLIDER,
            'default' => ['size' => 20],
            'selectors' => [
                '{{WRAPPER}} .azb-related-grid' => 'gap: {{SIZE}}px;',
            ],
        ]);

        $this->end_controls_section();

        $this->start_controls_section('section_elements', [
            'label' => 'Elements',
            'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
        ]);
        
        $this->add_control('show_thumb', [
            'label' => 'Show Thumbnail',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
        ]);
        
        $this->add_control('show_date', [
            'label' => 'Show Date',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
        ]);
        
        $this->add_control('show_author', [
            'label' => 'Show Author',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => '',
            'return_value' => 'yes',
        ]);
        
        $this->add_control('show_excerpt', [
            'label' => 'Show Excerpt',
            'type' => \Elementor\Controls_Manager::SWITCHER,
            'default' => 'yes',
            'return_value' => 'yes',
        ]);

        $this->end_controls_section();

        // Style Tab
        $this->azb_add_card_style_controls('{{WRAPPER}} .azb-related-item');
        $this->azb_add_typo_controls('{{WRAPPER}} .azb-related-title', '{{WRAPPER}} .azb-related-excerpt');

    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        if ( \Elementor\Plugin::$instance->editor->is_edit_mode() && !is_singular() ) {
             // Editor preview dummy
             echo '<div class="azb-related-grid" style="display:grid;grid-template-columns:repeat(3,1fr);gap:20px">';
             for($i=0;$i<3;$i++) {
                 echo '<div class="azb-related-item" style="background:#f0f0f0;height:200px;display:flex;align-items:center;justify-content:center;color:#999">Related Content Placeholder</div>';
             }
             echo '</div>';
             return;
        }

        $current_id = get_the_ID();
        $post_type = get_post_type();
        
        $args = [
            'post_type' => $post_type,
            'posts_per_page' => $settings['posts_per_page'],
            'post__not_in' => [$current_id],
            'orderby' => $settings['orderby']
        ];
        
        if ($settings['relation_type'] === 'category') {
            $terms = get_the_category($current_id);
            // Fallback for custom taxonomies if no standard category
            if (!$terms && $post_type !== 'post') {
                 $taxonomies = get_object_taxonomies($post_type);
                 if (!empty($taxonomies)) {
                     $terms = get_the_terms($current_id, $taxonomies[0]);
                 }
            }
            if ($terms && !is_wp_error($terms)) {
                $ids = wp_list_pluck($terms, 'term_id');
                $tax = isset($terms[0]->taxonomy) ? $terms[0]->taxonomy : 'category';
                $args['tax_query'] = [[
                    'taxonomy' => $tax,
                    'field' => 'term_id',
                    'terms' => $ids
                ]];
            }
        } elseif ($settings['relation_type'] === 'tag') {
             $tags = get_the_tags($current_id);
             if ($tags && !is_wp_error($tags)) {
                 $ids = wp_list_pluck($tags, 'term_id');
                 $args['tax_query'] = [[
                    'taxonomy' => 'post_tag',
                    'field' => 'term_id',
                    'terms' => $ids
                ]];
             }
        } elseif ($settings['relation_type'] === 'author') {
            $args['author'] = get_post_field('post_author', $current_id);
        }

        $query = new \WP_Query($args);

        if (!$query->have_posts()) {
            if (\Elementor\Plugin::$instance->editor->is_edit_mode()) {
                echo 'No related posts found.';
            }
            return;
        }

        echo '<div class="azb-related-grid" style="display:grid;transition:all 0.3s">';
        
        while ($query->have_posts()) {
            $query->the_post();
            ?>
            <div class="azb-related-item" style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.05);transition:transform 0.3s">
                <?php if($settings['show_thumb'] === 'yes' && has_post_thumbnail()): ?>
                    <div class="azb-related-thumb" style="height:180px;overflow:hidden">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium', ['style'=>'width:100%;height:100%;object-fit:cover;transition:transform 0.5s']); ?>
                        </a>
                    </div>
                <?php endif; ?>
                <div class="azb-related-content" style="padding:20px">
                    <h4 class="azb-related-title" style="margin:0 0 10px;font-size:18px"><a href="<?php the_permalink(); ?>" style="text-decoration:none;color:inherit"><?php the_title(); ?></a></h4>
                    
                    <?php if($settings['show_date'] === 'yes' || $settings['show_author'] === 'yes'): ?>
                        <div class="azb-related-meta" style="font-size:13px;color:#999;margin-bottom:10px;display:flex;gap:10px">
                            <?php if($settings['show_date'] === 'yes'): ?>
                                <span><?php echo get_the_date(); ?></span>
                            <?php endif; ?>
                            <?php if($settings['show_author'] === 'yes'): ?>
                                <span><?php the_author(); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if($settings['show_excerpt'] === 'yes'): ?>
                        <div class="azb-related-excerpt" style="font-size:14px;color:#666;line-height:1.6">
                            <?php echo wp_trim_words(get_the_excerpt(), 12); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
        
        echo '</div>';
        wp_reset_postdata();
    }
}
