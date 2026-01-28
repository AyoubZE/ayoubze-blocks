<?php
/**
 * Team Archive Template
 * Displays all team members with category filter and pagination
 */
get_header();

$dir = is_rtl() ? 'rtl' : 'ltr';
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$team_cat = isset($_GET['team_cat']) ? intval($_GET['team_cat']) : 0;

$tax_query = [];
if ($team_cat > 0) {
    $tax_query[] = [
        'taxonomy' => 'bh_team_cat',
        'field' => 'term_id',
        'terms' => [$team_cat]
    ];
}

$args = [
    'post_type' => 'bh_team',
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
    'tax_query' => $tax_query,
];

$query = new WP_Query($args);
$categories = get_terms(['taxonomy' => 'bh_team_cat', 'hide_empty' => true]);
?>

<style>
.azb-archive-team {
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
    min-width: 250px;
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
.azb-team-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}
.azb-team-card {
    background: #fff;
    border-radius: 16px;
    padding: 32px 24px;
    text-align: center;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}
.azb-team-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}
.azb-team-card-image {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto 20px;
    border: 4px solid #f0f0f0;
    transition: border-color 0.3s;
}
.azb-team-card:hover .azb-team-card-image {
    border-color: var(--azb-accent, #C2A878);
}
.azb-team-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.azb-team-card-name {
    font-size: 22px;
    font-weight: 900;
    margin: 0 0 8px;
    color: #2b1f10;
}
.azb-team-card-role {
    font-size: 16px;
    font-weight: 700;
    color: var(--azb-accent, #C2A878);
    margin: 0 0 12px;
}
.azb-team-card-bio {
    font-size: 14px;
    line-height: 1.6;
    color: #666;
    margin-bottom: 16px;
}
.azb-team-card-link {
    display: inline-block;
    color: var(--azb-accent-alt, #D1603D);
    font-weight: 700;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s;
}
.azb-team-card-link:hover {
    gap: 4px;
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
    .azb-team-grid { grid-template-columns: 1fr; }
}
</style>

<div class="azb-archive-team">
    <div class="azb-archive-header">
        <h1 class="azb-archive-title"><?php echo $dir === 'rtl' ? 'فريقنا' : 'Our Team'; ?></h1>
        <p class="azb-archive-description">
            <?php echo $dir === 'rtl' ? 'تعرف على أعضاء فريقنا المتميز' : 'Meet our amazing team members'; ?>
        </p>
    </div>

    <?php if ($categories && !is_wp_error($categories)): ?>
    <form method="get" class="azb-archive-filters">
        <div class="azb-filter-group">
            <label class="azb-filter-label"><?php echo $dir === 'rtl' ? 'القسم' : 'Department'; ?></label>
            <select name="team_cat" class="azb-filter-select">
                <option value="0"><?php echo $dir === 'rtl' ? 'جميع الأقسام' : 'All Departments'; ?></option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->term_id); ?>" <?php selected($team_cat, $cat->term_id); ?>>
                        <?php echo esc_html($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="azb-filter-btn"><?php echo $dir === 'rtl' ? 'تطبيق' : 'Apply'; ?></button>
    </form>
    <?php endif; ?>

    <?php if ($query->have_posts()): ?>
        <div class="azb-team-grid">
            <?php while ($query->have_posts()): $query->the_post();
                $role = get_post_meta(get_the_ID(), '_azb_role', true);
            ?>
                <div class="azb-team-card">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="azb-team-card-image">
                            <?php the_post_thumbnail('medium'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <h2 class="azb-team-card-name"><?php the_title(); ?></h2>
                    
                    <?php if ($role): ?>
                        <div class="azb-team-card-role"><?php echo esc_html($role); ?></div>
                    <?php endif; ?>
                    
                    <div class="azb-team-card-bio">
                        <?php echo wp_trim_words(get_the_excerpt(), 15); ?>
                    </div>
                    
                    <a href="<?php the_permalink(); ?>" class="azb-team-card-link">
                        <?php echo $dir === 'rtl' ? 'عرض الملف ←' : 'View Profile →'; ?>
                    </a>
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
            <div class="azb-empty-icon">👥</div>
            <div class="azb-empty-text">
                <?php echo $dir === 'rtl' ? 'لا يوجد أعضاء فريق لعرضهم' : 'No team members found'; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
