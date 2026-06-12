<?php
$args = array(
    'post_type' => 'recipe',
    'posts_per_page' => -1,
    'tax_query' => array(
        'relation' => 'AND',
    ),
);
$taxonomies = get_object_taxonomies('recipe');

// Initialize a variable to keep track of the selected filters
$selectedFilters = array();

foreach ($taxonomies as $taxonomy) {
    $taxonomy_name = $taxonomy;

    if (isset($_GET[$taxonomy_name]) && is_array($_GET[$taxonomy_name])) {
        // Handle an array of values for the same taxonomy
        $terms = $_GET[$taxonomy_name];

        if (!empty($terms)) {
            $args['tax_query'][] = array(
                'taxonomy' => $taxonomy_name,
                'field' => 'slug',
                'terms' => $terms,
                'operator' => 'IN',
            );

            // Store the selected filter values
            $selectedFilters[$taxonomy_name] = $terms;

            if (isset($_GET['clear_filters'])) {
                $clearUrl = remove_query_arg(array_keys($_GET), get_permalink());
                wp_redirect($clearUrl);
                exit();
            }
        }
    }
}


$recipes = new WP_Query($args);
$totalProducts = $recipes->found_posts;
if ($recipes->have_posts()):

?>

<section class="recipe-all">
  <div class="container">
    <div class="recipe-all__top-row mb-3 mb-md-2">
      <div class="products-count">
      <p><?php echo $totalProducts . __(' Recipes', 'ajinomoto') ?> </p>
      </div>
      <div class="filter-close-button">
      <a href="?clear_filters=1" class="btn btn-reset"><?php echo __('Clear All Filters X', 'ajinomoto'); ?></a>
      </div>
    </div>
    <div class="row gx-3">
    <?php while ($recipes->have_posts()): $recipes->the_post() ?>
        <div class="col-lg-3 col-6">
            <div class="recipe-card">
                <a href="<?php the_permalink(); ?>" class="recipe-card__inner">
                <?php if (has_post_thumbnail()): ?>
                    <div class="recipe-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square">
                        <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="recipe-meta">
                        <h4><?php the_title(); ?></h4>
                        <?php
                        if ($serving_size= get_field('description_serving_size')) {
                          echo '<h6>' . __('Serving Size: ', 'ajinimoto') . $serving_size . '</h6>';
                        }
                        if ($pre_time= get_field('description_pre_time')) {
                          echo '<h6>' . __('Pre Time: ', 'ajinimoto') . $pre_time . '</h6>';
                        }
                        ?>
                    </div>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
  </div>
</section>

<?php
else: ?>
<section class="recipe-all">
  <div class="container">
    <div class="recipe-all__top-row mb-3 mb-md-2">
        <div class="products-count">
            <p><?php echo $totalProducts . __(' Recipes', 'ajinomoto') ?> </p>
        </div>
        <div class="filter-close-button">
            <a href="?clear_filters=1" class="btn btn-reset"><?php echo __('Clear All Filters X', 'ajinomoto'); ?></a>
        </div>
    </div>
    <div class="row gx-3">
       <p class="text-center"><?php echo __('No recipes found.', 'ajinomoto'); ?></p>
    </div>
  </div>
</section>

<?php
endif;

wp_reset_postdata();
?>
