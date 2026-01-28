<?php
/**
 * Event Category Template
 * Displays events from a specific category
 */
get_header();

$term = get_queried_object();
$dir = is_rtl() ? 'rtl' : 'ltr';
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

$args = [
    'post_type' => 'bh_event',
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
    'tax_query' => [[
        'taxonomy' => 'bh_event_cat',
        'field' => 'term_id',
        'terms' => [$term->term_id]
    ]],
    'meta_key' => '_azb_event_date',
    'orderby' => 'meta_value',
    'meta_type' => 'DATE',
    'order' => 'ASC',
];

$query = new WP_Query($args);
?>

<style>
.azb-taxonomy-page {
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 20px;
    direction: <?php echo esc_attr($dir); ?>;
}
.azb-taxonomy-header {
    text-align: center;
    margin-bottom: 50px;
    padding-bottom: 30px;
    border-bottom: 2px solid #f0f0f0;
}
.azb-taxonomy-badge {
    display: inline-block;
    padding: 8px 20px;
    background: var(--azb-accent, #C2A878);
    color: #fff;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 16px;
}
.azb-taxonomy-title {
    font-size: 48px;
    font-weight: 900;
    margin: 0 0 16px;
    color: #2b1f10;
}
.azb-taxonomy-description {
    font-size: 18px;
    color: #666;
    max-width: 700px;
    margin: 0 auto 20px;
    line-height: 1.6;
}
.azb-taxonomy-count {
    font-size: 15px;
    color: #999;
    font-weight: 600;
}
.azb-back-link {
    display: inline-block;
    margin-bottom: 30px;
    color: var(--azb-accent, #C2A878);
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s;
}
.azb-back-link:hover {
    gap: 8px;
}
</style>

<div class="azb-taxonomy-page">
    <a href="<?php echo get_post_type_archive_link('bh_event'); ?>" class="azb-back-link">
        <?php echo $dir === 'rtl' ? '→ جميع الفعاليات' : '← All Events'; ?>
    </a>
    
    <div class="azb-taxonomy-header">
        <span class="azb-taxonomy-badge"><?php echo $dir === 'rtl' ? 'تصنيف' : 'Category'; ?></span>
        <h1 class="azb-taxonomy-title"><?php echo esc_html($term->name); ?></h1>
        <?php if ($term->description): ?>
            <p class="azb-taxonomy-description"><?php echo esc_html($term->description); ?></p>
        <?php endif; ?>
        <div class="azb-taxonomy-count">
            <?php 
            $count = $term->count;
            if ($dir === 'rtl') {
                echo $count . ' فعالية';
            } else {
                echo $count . ' ' . ($count === 1 ? 'Event' : 'Events');
            }
            ?>
        </div>
    </div>

    <?php if ($query->have_posts()): ?>
        <div class="azb-events-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:30px;margin-bottom:50px;">
            <?php while ($query->have_posts()): $query->the_post();
                $event_date = get_post_meta(get_the_ID(), '_azb_event_date', true);
            ?>
                <div class="azb-event-card" style="background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:all 0.3s;">
                    <?php if (has_post_thumbnail()): ?>
                        <div style="height:220px;overflow:hidden;position:relative;">
                            <?php the_post_thumbnail('medium_large', ['style' => 'width:100%;height:100%;object-fit:cover;']); ?>
                            <?php if ($event_date): ?>
                                <div style="position:absolute;top:16px;<?php echo $dir === 'rtl' ? 'right' : 'left'; ?>:16px;background:linear-gradient(135deg,var(--azb-accent,#C2A878),var(--azb-green,#7A9E7E));color:#fff;padding:12px 16px;border-radius:12px;font-weight:900;box-shadow:0 4px 12px rgba(0,0,0,0.2);">
                                    <?php echo esc_html(date_i18n('d M Y', strtotime($event_date))); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div style="padding:24px;">
                        <h2 style="font-size:22px;font-weight:900;margin:0 0 12px;line-height:1.3;">
                            <a href="<?php the_permalink(); ?>" style="color:#2b1f10;text-decoration:none;">
                                <?php the_title(); ?>
                            </a>
                        </h2>
                        
                        <div style="font-size:15px;line-height:1.6;color:#666;margin-bottom:16px;">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" style="display:inline-block;color:var(--azb-accent-alt,#D1603D);font-weight:700;text-decoration:none;">
                            <?php echo $dir === 'rtl' ? 'اقرأ المزيد ←' : 'Read More →'; ?>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php
        $big = 999999999;
        echo '<div class="azb-pagination" style="display:flex;gap:10px;justify-content:center;margin-top:50px;">';
        echo paginate_links([
            'base' => str_replace($big, '%#%', esc_url(get_pagenum_link($big))),
            'format' => '?paged=%#%',
            'current' => max(1, $paged),
            'total' => $query->max_num_pages,
            'prev_text' => $dir === 'rtl' ? '→' : '←',
            'next_text' => $dir === 'rtl' ? '←' : '→',
        ]);
        echo '</div>';
        ?>
    <?php else: ?>
        <div style="text-align:center;padding:80px 20px;">
            <div style="font-size:80px;color:#ddd;margin-bottom:20px;">📅</div>
            <div style="font-size:20px;color:#999;font-weight:600;">
                <?php echo $dir === 'rtl' ? 'لا توجد فعاليات في هذا التصنيف' : 'No events in this category'; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
