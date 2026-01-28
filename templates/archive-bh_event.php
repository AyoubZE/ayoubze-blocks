<?php
/**
 * Events Archive Template
 * Displays all events with filters and pagination
 */
get_header();

$dir = is_rtl() ? 'rtl' : 'ltr';
$paged = get_query_var('paged') ? get_query_var('paged') : 1;

// Get filter parameters
$event_status = isset($_GET['event_status']) ? sanitize_text_field($_GET['event_status']) : 'upcoming';
$event_cat = isset($_GET['event_cat']) ? intval($_GET['event_cat']) : 0;

$today = date('Y-m-d');
$tax_query = [];

if ($event_cat > 0) {
    $tax_query[] = [
        'taxonomy' => 'bh_event_cat',
        'field' => 'term_id',
        'terms' => [$event_cat]
    ];
}

// Query dated events
$args_dated = [
    'post_type' => 'bh_event',
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
    'tax_query' => $tax_query,
    'meta_query' => [
        ['key' => '_azb_event_date', 'compare' => 'EXISTS']
    ],
    'meta_key' => '_azb_event_date',
    'orderby' => 'meta_value',
    'meta_type' => 'DATE',
    'order' => ($event_status === 'upcoming') ? 'ASC' : 'DESC',
];

if ($event_status === 'upcoming') {
    $args_dated['meta_query'][] = [
        'key' => '_azb_event_date',
        'value' => $today,
        'compare' => '>=',
        'type' => 'DATE',
    ];
} elseif ($event_status === 'past') {
    $args_dated['meta_query'][] = [
        'key' => '_azb_event_date',
        'value' => $today,
        'compare' => '<',
        'type' => 'DATE',
    ];
}

$query = new WP_Query($args_dated);
$categories = get_terms(['taxonomy' => 'bh_event_cat', 'hide_empty' => true]);
?>

<style>
.azb-archive-events {
    max-width: 1400px;
    margin: 0 auto;
    padding: 60px 20px;
    direction: <?php echo esc_attr($dir); ?>;
}
.azb-archive-header {
    text-align: center;
    margin-bottom: 50px;
}
.azb-archive-title {
    font-size: 56px;
    font-weight: 900;
    margin: 0 0 16px;
    color: #2b1f10;
}
.azb-archive-description {
    font-size: 20px;
    color: #666;
    max-width: 700px;
    margin: 0 auto;
}
.azb-archive-filters {
    display: flex;
    gap: 20px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 40px;
    padding: 30px;
    background: #f9f9f9;
    border-radius: 16px;
}
.azb-filter-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.azb-filter-label {
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    color: #999;
    letter-spacing: 0.5px;
}
.azb-filter-select {
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    background: #fff;
    cursor: pointer;
    min-width: 200px;
    transition: all 0.3s;
}
.azb-filter-select:hover {
    border-color: var(--azb-accent, #C2A878);
}
.azb-filter-btn {
    padding: 12px 30px;
    background: var(--azb-accent, #C2A878);
    color: #fff;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    align-self: flex-end;
    transition: all 0.3s;
}
.azb-filter-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(194, 168, 120, 0.3);
}
.azb-events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}
.azb-event-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}
.azb-event-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}
.azb-event-card-image {
    height: 220px;
    overflow: hidden;
    position: relative;
}
.azb-event-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.azb-event-date-overlay {
    position: absolute;
    top: 16px;
    <?php echo $dir === 'rtl' ? 'right' : 'left'; ?>: 16px;
    background: linear-gradient(135deg, var(--azb-accent, #C2A878), var(--azb-green, #7A9E7E));
    color: #fff;
    padding: 12px 16px;
    border-radius: 12px;
    font-weight: 900;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
}
.azb-event-card-body {
    padding: 24px;
}
.azb-event-card-category {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(194, 168, 120, 0.1);
    color: var(--azb-accent, #C2A878);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.azb-event-card-title {
    font-size: 22px;
    font-weight: 900;
    margin: 0 0 12px;
    line-height: 1.3;
}
.azb-event-card-title a {
    color: #2b1f10;
    text-decoration: none;
}
.azb-event-card-title a:hover {
    color: var(--azb-accent, #C2A878);
}
.azb-event-card-excerpt {
    font-size: 15px;
    line-height: 1.6;
    color: #666;
    margin-bottom: 16px;
}
.azb-event-card-link {
    display: inline-block;
    color: var(--azb-accent-alt, #D1603D);
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
}
.azb-event-card-link:hover {
    gap: 8px;
}
.azb-empty-state {
    text-align: center;
    padding: 80px 20px;
}
.azb-empty-icon {
    font-size: 80px;
    color: #ddd;
    margin-bottom: 20px;
}
.azb-empty-text {
    font-size: 20px;
    color: #999;
    font-weight: 600;
}
.azb-pagination {
    display: flex;
    gap: 10px;
    justify-content: center;
    margin-top: 50px;
}
.azb-pagination a,
.azb-pagination span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 44px;
    height: 44px;
    padding: 0 16px;
    background: #fff;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    color: #333;
    text-decoration: none;
    font-weight: 700;
    transition: all 0.3s;
}
.azb-pagination a:hover {
    border-color: var(--azb-accent, #C2A878);
    background: var(--azb-accent, #C2A878);
    color: #fff;
}
.azb-pagination .current {
    background: var(--azb-accent, #C2A878);
    border-color: var(--azb-accent, #C2A878);
    color: #fff;
}
@media (max-width: 768px) {
    .azb-archive-title { font-size: 36px; }
    .azb-archive-filters { flex-direction: column; }
    .azb-filter-select { width: 100%; }
    .azb-events-grid { grid-template-columns: 1fr; }
}
</style>

<div class="azb-archive-events">
    <div class="azb-archive-header">
        <h1 class="azb-archive-title"><?php echo $dir === 'rtl' ? 'الفعاليات' : 'Events'; ?></h1>
        <p class="azb-archive-description">
            <?php echo $dir === 'rtl' ? 'تصفح جميع فعالياتنا وأحداثنا القادمة والسابقة' : 'Browse all our upcoming and past events'; ?>
        </p>
    </div>

    <form method="get" class="azb-archive-filters">
        <div class="azb-filter-group">
            <label class="azb-filter-label"><?php echo $dir === 'rtl' ? 'حالة الفعالية' : 'Event Status'; ?></label>
            <select name="event_status" class="azb-filter-select">
                <option value="upcoming" <?php selected($event_status, 'upcoming'); ?>><?php echo $dir === 'rtl' ? 'قادمة' : 'Upcoming'; ?></option>
                <option value="past" <?php selected($event_status, 'past'); ?>><?php echo $dir === 'rtl' ? 'سابقة' : 'Past'; ?></option>
                <option value="all" <?php selected($event_status, 'all'); ?>><?php echo $dir === 'rtl' ? 'الكل' : 'All'; ?></option>
            </select>
        </div>
        
        <?php if ($categories && !is_wp_error($categories)): ?>
        <div class="azb-filter-group">
            <label class="azb-filter-label"><?php echo $dir === 'rtl' ? 'التصنيف' : 'Category'; ?></label>
            <select name="event_cat" class="azb-filter-select">
                <option value="0"><?php echo $dir === 'rtl' ? 'جميع التصنيفات' : 'All Categories'; ?></option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->term_id); ?>" <?php selected($event_cat, $cat->term_id); ?>>
                        <?php echo esc_html($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>
        
        <button type="submit" class="azb-filter-btn"><?php echo $dir === 'rtl' ? 'تطبيق' : 'Apply'; ?></button>
    </form>

    <?php if ($query->have_posts()): ?>
        <div class="azb-events-grid">
            <?php while ($query->have_posts()): $query->the_post();
                $event_date = get_post_meta(get_the_ID(), '_azb_event_date', true);
                $event_cats = get_the_terms(get_the_ID(), 'bh_event_cat');
            ?>
                <div class="azb-event-card">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="azb-event-card-image">
                            <?php the_post_thumbnail('medium_large'); ?>
                            <?php if ($event_date): ?>
                                <div class="azb-event-date-overlay">
                                    <?php echo esc_html(date_i18n('d M Y', strtotime($event_date))); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="azb-event-card-body">
                        <?php if ($event_cats && !is_wp_error($event_cats)): ?>
                            <span class="azb-event-card-category"><?php echo esc_html($event_cats[0]->name); ?></span>
                        <?php endif; ?>
                        
                        <h2 class="azb-event-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <div class="azb-event-card-excerpt">
                            <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                        </div>
                        
                        <a href="<?php the_permalink(); ?>" class="azb-event-card-link">
                            <?php echo $dir === 'rtl' ? 'اقرأ المزيد ←' : 'Read More →'; ?>
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <?php
        // Pagination
        $big = 999999999;
        echo '<div class="azb-pagination">';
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
        <div class="azb-empty-state">
            <div class="azb-empty-icon">📅</div>
            <div class="azb-empty-text">
                <?php echo $dir === 'rtl' ? 'لا توجد فعاليات لعرضها' : 'No events found'; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
