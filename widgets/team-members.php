<?php
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/_helpers.php';

class AZB_Team_Members extends \Elementor\Widget_Base {
  use AZB_Widget_Helpers;

  public function get_name(){ return 'azb_team_members'; }
  public function get_title(){ return 'AyoubZE: Team Members (CPT)'; }
  public function get_icon(){ return 'eicon-person'; }
  public function get_categories(){ return ['ayoubze-blocks']; }

  protected function _register_controls(){
    $this->start_controls_section('c', ['label'=>'Content','tab'=>\Elementor\Controls_Manager::TAB_CONTENT]);
    $this->add_control('category_id',[
      'label'=>'Team Category',
      'type'=>\Elementor\Controls_Manager::SELECT2,
      'options'=>$this->azb_terms_options('bh_team_cat'),
      'default'=>''
    ]);
    $this->add_control('count',[
      'label'=>'Count',
      'type'=>\Elementor\Controls_Manager::NUMBER,
      'min'=>1,'max'=>30,'step'=>1,'default'=>1
    ]);
    $this->add_control('layout',[
      'label'=>'Layout',
      'type'=>\Elementor\Controls_Manager::SELECT,
      'options'=>['single'=>'Single','grid3'=>'Grid (3)'],
      'default'=>'single'
    ]);
    $this->end_controls_section();

    $this->azb_add_card_style_controls('{{WRAPPER}} .azb-teamCard');
    $this->azb_add_typo_controls('{{WRAPPER}} .azb-team-name','{{WRAPPER}} .azb-sub',null);

    $this->start_controls_section('s_role', ['label'=>'Role','tab'=>\Elementor\Controls_Manager::TAB_STYLE]);
    $this->add_control('role_color',[
      'label'=>'Role Color',
      'type'=>\Elementor\Controls_Manager::COLOR,
      'selectors'=>['{{WRAPPER}} .azb-team-role'=>'color: {{VALUE}};']
    ]);
    $this->add_group_control(\Elementor\Group_Control_Typography::get_type(), [
      'name'=>'role_typo',
      'selector'=>'{{WRAPPER}} .azb-team-role'
    ]);
    $this->end_controls_section();
    $this->azb_register_query_controls();
  }

  protected function render(){
    $s = $this->get_settings_for_display();
    $dir_class = $this->azb_dir_class();
    $dir = azb_dir();
    $count = max(1, (int)((isset($s['count']) ? $s['count'] : 1)));

    $tax_query = [];
    if(!empty($s['category_id'])){
      $tax_query[] = ['taxonomy'=>'bh_team_cat','field'=>'term_id','terms'=>[(int)$s['category_id']]];
    }

    $args = [
      'post_type'=>'bh_team',
      'posts_per_page'=>$count,
      'post_status'=>'publish',
      'tax_query'=>$tax_query,
      'order' => isset($s['order']) ? $s['order'] : 'DESC',
    ];
    $q = new \WP_Query($args);
    if(!$q->have_posts()) return;

    $layout = (isset($s['layout']) ? $s['layout'] : 'single');
    $grid_class = ($layout==='grid3') ? 'azb-grid azb-cards-3' : '';
    ?>
    <div class="azb-wrap <?php echo esc_attr($dir_class); ?>" dir="<?php echo esc_attr($dir); ?>">
      <div class="<?php echo esc_attr($grid_class); ?>">
        <?php while($q->have_posts()): $q->the_post();
          $name = get_the_title();
          $role = get_post_meta(get_the_ID(), '_azb_role', true);
          $bio = get_the_excerpt() ?: $this->azb_words(get_the_content(), 24);
          $img = get_the_post_thumbnail_url(get_the_ID(), 'large');
        ?>
          <div class="azb-card azb-teamCard azb-pad azb-team">
            <?php if($img): ?><img src="<?php echo esc_url($img); ?>" alt=""><?php endif; ?>
            <div class="azb-team-name"><?php echo esc_html($name); ?></div>
            <?php if($role): ?><div class="azb-team-role"><?php echo esc_html($role); ?></div><?php endif; ?>
            <p class="azb-sub"><?php echo esc_html($bio); ?></p>
          </div>
        <?php endwhile; ?>
      </div>
    </div>
    <?php
    wp_reset_postdata();
  }
}
