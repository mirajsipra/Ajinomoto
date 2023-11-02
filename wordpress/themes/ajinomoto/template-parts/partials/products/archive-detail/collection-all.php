<?php
$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'tax_query' => array(
        'relation' => 'OR',
    ),
);
$taxonomies = get_object_taxonomies('product');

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


$products = new WP_Query($args);
$totalProducts = $products->found_posts;
if ($products->have_posts()):

?>
<section class="collections-all">
  <div class="container">
    <div class="collections-all__top-row mb-4 mb-md-2">
      <div class="products-count">
        <p><?php echo $totalProducts . __(' Products', 'ajinomoto')  ?> </p>
      </div>
      <div class="filter-close-button">
        <a href="?clear_filters=1" class="btn btn-reset"><?php echo __('Clear All Filters X', 'ajinomoto'); ?></a>
      </div>
    </div>
    <div class="row gx-3">
    <?php while ($products->have_posts()): $products->the_post() ?>
        <div class="col-xxl-3 col-lg-4 col-6">
            <div class="product-card">
                <a href="<?php the_permalink(); ?>" class="product-card__inner">
                    <?php if (has_post_thumbnail()): ?>
                    <div class="product-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square image-ratio--contain">
                           <?php 
                            $gallery = get_field('description_gallery', get_the_ID());
                             echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full product-thumbnail--1']);
                            ?>
                        </div>
                        <?php
                            if (!empty($gallery)) {
                              $firstImage = wp_get_attachment_image($gallery[0], 'full', false, ['class' => 'full product-thumbnail--2']);
                              echo $firstImage;
                            }
                        ?>
                    </div>
                    <?php endif; ?>
                    <div class="product-meta text-center">
                        <h5><?php the_title(); ?></h5>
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
<section class="collections-all">
  <div class="container">
    <div class="collections-all__top-row mb-4 mb-md-2">
        <div class="products-count">
            <p><?php echo $totalProducts . __(' Products', 'ajinomoto') ?> </p>
        </div>
        <div class="filter-close-button">
            <a href="?clear_filters=1" class="btn btn-reset"><?php echo __('Clear All Filters X', 'ajinomoto'); ?></a>
        </div>
    </div>
    <div class="row gx-3">
     <p class="text-center mt-3"><?php echo __(' No products found.', 'ajinomoto'); ?></p>
    </div>
  </div>
</section>

<?php
endif;

wp_reset_postdata();
?>
