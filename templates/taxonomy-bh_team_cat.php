<?php
/**
 * Team Category Template
 */
get_header();
$term = get_queried_object();
$dir = is_rtl() ? 'rtl' : 'ltr';
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$query = new WP_Query([
    'post_type' => 'bh_team',
    'posts_per_page' => 12,
    'paged' => $paged,
    'tax_query' => [['taxonomy' => 'bh_team_cat', 'field' => 'term_id', 'terms' => [$term->term_id]]]
]);
?>
<style>
.azb-taxonomy-page{max-width:1400px;margin:0 auto;padding:60px 20px;direction:<?php echo esc_attr($dir);?>}
.azb-taxonomy-header{text-align:center;margin-bottom:50px;padding-bottom:30px;border-bottom:2px solid #f0f0f0}
.azb-taxonomy-badge{display:inline-block;padding:8px 20px;background:var(--azb-accent,#C2A878);color:#fff;border-radius:30px;font-size:14px;font-weight:700;text-transform:uppercase;margin-bottom:16px}
.azb-taxonomy-title{font-size:48px;font-weight:900;margin:0 0 16px;color:#2b1f10}
.azb-back-link{display:inline-block;margin-bottom:30px;color:var(--azb-accent,#C2A878);text-decoration:none;font-weight:700}
@media(max-width:768px){.azb-taxonomy-title{font-size:32px}}
</style>

<div class="azb-taxonomy-page">
    <a href="<?php echo get_post_type_archive_link('bh_team');?>" class="azb-back-link">
        <?php echo $dir==='rtl'?'→ جميع أعضاء الفريق':'← All Team Members';?>
    </a>
    
    <div class="azb-taxonomy-header">
        <span class="azb-taxonomy-badge"><?php echo $dir==='rtl'?'قسم':'Department';?></span>
        <h1 class="azb-taxonomy-title"><?php echo esc_html($term->name);?></h1>
        <?php if($term->description):?>
            <p style="font-size:18px;color:#666;max-width:700px;margin:0 auto 20px"><?php echo esc_html($term->description);?></p>
        <?php endif;?>
        <div style="font-size:15px;color:#999;font-weight:600">
            <?php echo $term->count.' '.($dir==='rtl'?'عضو':($term->count===1?'Member':'Members'));?>
        </div>
    </div>

    <?php if($query->have_posts()):?>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:30px;margin-bottom:50px">
            <?php while($query->have_posts()):$query->the_post();
                $role=get_post_meta(get_the_ID(),'_azb_role',true);?>
                <div style="background:#fff;border-radius:16px;padding:32px 24px;text-align:center;box-shadow:0 4px 20px rgba(0,0,0,0.08)">
                    <?php if(has_post_thumbnail()):?>
                        <div style="width:140px;height:140px;border-radius:50%;overflow:hidden;margin:0 auto 20px;border:4px solid #f0f0f0">
                            <?php the_post_thumbnail('medium',['style'=>'width:100%;height:100%;object-fit:cover']);?>
                        </div>
                    <?php endif;?>
                    <h2 style="font-size:22px;font-weight:900;margin:0 0 8px"><?php the_title();?></h2>
                    <?php if($role):?>
                        <div style="font-size:16px;font-weight:700;color:var(--azb-accent,#C2A878);margin:0 0 12px"><?php echo esc_html($role);?></div>
                    <?php endif;?>
                    <div style="font-size:14px;color:#666;margin-bottom:16px"><?php echo wp_trim_words(get_the_excerpt(),15);?></div>
                    <a href="<?php the_permalink();?>" style="color:var(--azb-accent-alt,#D1603D);font-weight:700;text-decoration:none;font-size:14px">
                        <?php echo $dir==='rtl'?'عرض الملف ←':'View Profile →';?>
                    </a>
                </div>
            <?php endwhile;?>
        </div>
        <?php
        $big=999999999;
        echo '<div style="display:flex;gap:10px;justify-content:center">';
        echo paginate_links(['base'=>str_replace($big,'%#%',esc_url(get_pagenum_link($big))),'format'=>'?paged=%#%','current'=>max(1,$paged),'total'=>$query->max_num_pages,'prev_text'=>$dir==='rtl'?'→':'←','next_text'=>$dir==='rtl'?'←':'→']);
        echo '</div>';
        ?>
    <?php else:?>
        <div style="text-align:center;padding:80px 20px">
            <div style="font-size:80px;color:#ddd">👥</div>
            <div style="font-size:20px;color:#999;font-weight:600">
                <?php echo $dir==='rtl'?'لا يوجد أعضاء في هذا القسم':'No members in this department';?>
            </div>
        </div>
    <?php endif;wp_reset_postdata();?>
</div>
<?php get_footer();?>
