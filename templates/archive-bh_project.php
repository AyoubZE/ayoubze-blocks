<?php
/**
 * Projects Archive Template
 * Displays all projects with category filter and pagination
 */
get_header();

$dir = is_rtl() ? 'rtl' : 'ltr';
$paged = get_query_var('paged') ? get_query_var('paged') : 1;
$project_cat = isset($_GET['project_cat']) ? intval($_GET['project_cat']) : 0;

$tax_query = [];
if ($project_cat > 0) {
    $tax_query[] = [
        'taxonomy' => 'bh_project_cat',
        'field' => 'term_id',
        'terms' => [$project_cat]
    ];
}

$args = [
    'post_type' => 'bh_project',
    'posts_per_page' => 12,
    'paged' => $paged,
    'post_status' => 'publish',
    'tax_query' => $tax_query,
];

$query = new WP_Query($args);
$categories = get_terms(['taxonomy' => 'bh_project_cat', 'hide_empty' => true]);
?>

<style>
.azb-archive-projects {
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
    border-color: var(--azb-green, #7A9E7E);
}
.azb-filter-btn {
    padding: 12px 30px;
    background: var(--azb-green, #7A9E7E);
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
    box-shadow: 0 4px 12px rgba(122, 158, 126, 0.3);
}
.azb-projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}
.azb-project-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    transition: all 0.3s;
}
.azb-project-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.12);
}
.azb-project-card-image {
    height: 240px;
    overflow: hidden;
}
.azb-project-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    transition: transform 0.5s;
}
.azb-project-card:hover .azb-project-card-image img {
    transform: scale(1.05);
}
.azb-project-card-body {
    padding: 24px;
}
.azb-project-card-category {
    display: inline-block;
    padding: 4px 12px;
    background: rgba(122, 158, 126, 0.1);
    color: var(--azb-green, #7A9E7E);
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    margin-bottom: 12px;
}
.azb-project-card-title {
    font-size: 22px;
    font-weight: 900;
    margin: 0 0 12px;
    line-height: 1.3;
}
.azb-project-card-title a {
    color: #2b1f10;
    text-decoration: none;
}
.azb-project-card-title a:hover {
    color: var(--azb-green, #7A9E7E);
}
.azb-project-card-subtitle {
    font-size: 15px;
    line-height: 1.6;
    color: #666;
    margin-bottom: 16px;
}
.azb-project-card-link {
    display: inline-block;
    color: var(--azb-green, #7A9E7E);
    font-weight: 700;
    text-decoration: none;
    transition: all 0.3s;
}
.azb-project-card-link:hover {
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
    border-color: var(--azb-green, #7A9E7E);
    background: var(--azb-green, #7A9E7E);
    color: #fff;
}
.azb-pagination .current {
    background: var(--azb-green, #7A9E7E);
    border-color: var(--azb-green, #7A9E7E);
    color: #fff;
}
@media (max-width: 768px) {
    .azb-archive-title { font-size: 36px; }
    .azb-archive-filters { flex-direction: column; }
    .azb-filter-select { width: 100%; }
    .azb-projects-grid { grid-template-columns: 1fr; }
}
</style>

<div class="azb-archive-projects">
    <div class="azb-archive-header">
        <h1 class="azb-archive-title"><?php echo $dir === 'rtl' ? 'المشاريع' : 'Projects'; ?></h1>
        <p class="azb-archive-description">
            <?php echo $dir === 'rtl' ? 'استكشف مشاريعنا وإنجازاتنا' : 'Explore our projects and achievements'; ?>
        </p>
    </div>

    <?php if ($categories && !is_wp_error($categories)): ?>
    <form method="get" class="azb-archive-filters">
        <div class="azb-filter-group">
            <label class="azb-filter-label"><?php echo $dir === 'rtl' ? 'التصنيف' : 'Category'; ?></label>
            <select name="project_cat" class="azb-filter-select">
                <option value="0"><?php echo $dir === 'rtl' ? 'جميع التصنيفات' : 'All Categories'; ?></option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo esc_attr($cat->term_id); ?>" <?php selected($project_cat, $cat->term_id); ?>>
                        <?php echo esc_html($cat->name); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <button type="submit" class="azb-filter-btn"><?php echo $dir === 'rtl' ? 'تطبيق' : 'Apply'; ?></button>
    </form>
    <?php endif; ?>

    <?php if ($query->have_posts()): ?>
        <div class="azb-projects-grid">
            <?php while ($query->have_posts()): $query->the_post();
                $subtitle = get_post_meta(get_the_ID(), '_azb_subtitle', true);
                $project_cats = get_the_terms(get_the_ID(), 'bh_project_cat');
            ?>
                <div class="azb-project-card">
                    <?php if (has_post_thumbnail()): ?>
                        <div class="azb-project-card-image">
                            <?php the_post_thumbnail('medium_large'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="azb-project-card-body">
                        <?php if ($project_cats && !is_wp_error($project_cats)): ?>
                            <span class="azb-project-card-category"><?php echo esc_html($project_cats[0]->name); ?></span>
                        <?php endif; ?>
                        
                        <h2 class="azb-project-card-title">
                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                        </h2>
                        
                        <?php if ($subtitle): ?>
                            <div class="azb-project-card-subtitle">
                                <?php echo esc_html($subtitle); ?>
                            </div>
                        <?php else: ?>
                            <div class="azb-project-card-subtitle">
                                <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                            </div>
                        <?php endif; ?>
                        
                        <a href="<?php the_permalink(); ?>" class="azb-project-card-link">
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
            <div class="azb-empty-icon">📁</div>
            <div class="azb-empty-text">
                <?php echo $dir === 'rtl' ? 'لا توجد مشاريع لعرضها' : 'No projects found'; ?>
            </div>
        </div>
    <?php endif; ?>
    
    <?php wp_reset_postdata(); ?>
</div>

<?php get_footer(); ?>
