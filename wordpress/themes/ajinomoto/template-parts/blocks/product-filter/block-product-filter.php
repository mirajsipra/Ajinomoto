<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    $hide_filter = get_field('hide_filter');
  
  ?>

<?php if ($heading = get_field('heading')) : ?>
<section class="main-title">
    <div class="container">
        <div class="title-block text-center mx-auto">
            <h2><?php echo $heading; ?></h2>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if(!$hide_filter): ?>
<section class="filters-tab">
    <form method="get" action="<?php the_permalink(); ?>" id="recipe-filter-form">
    <div class="container">
        <ul class="nav nav-tabs" id="filtersTab" role="tablist">
        <?php

        $taxonomies = get_object_taxonomies('product');
        $default_taxonomy = $taxonomies[0]; 

        // Loop through the taxonomies to create tabs
        foreach ($taxonomies as $taxonomy) {
            $taxonomy_object = get_taxonomy($taxonomy);
            $taxonomy_name = $taxonomy_object->name;
            $taxonomy_label = $taxonomy_object->label;
            $active_class = ($taxonomy === $default_taxonomy) ? 'active' : '';
            ?>
            <li class="nav-item" role="presentation">
            <button class="nav-link <?php echo esc_attr($active_class); ?>"
                id="filtersTab_<?php echo esc_attr($taxonomy_name); ?>"
                data-bs-toggle="tab"
                data-bs-target="#filtersTabPane_<?php echo esc_attr($taxonomy_name); ?>"
                type="button" role="tab"
                aria-controls="filtersTabPane_<?php echo esc_attr($taxonomy_name); ?>"
                aria-selected="<?php echo esc_attr($active_class === 'active' ? 'true' : 'false'); ?>">
                <?php echo __('Filter By ', 'ajinomoto') . esc_html($taxonomy_label); ?>
            </button>
            </li>
            <?php
        }
        ?>
        </ul>
    </div>
    <div class="tab-content" id="filtersTabContent">
        <?php
    
        foreach ($taxonomies as $taxonomy) :
        $taxonomy_object = get_taxonomy($taxonomy);
        $taxonomy_name = $taxonomy_object->name;
        $active_class = ($taxonomy === $default_taxonomy) ? 'show active' : '';
        ?>
        <div class="tab-pane fade filters-tab--<?php echo esc_attr($taxonomy_name); ?> <?php echo esc_attr($active_class); ?>"
            id="filtersTabPane_<?php echo esc_attr($taxonomy_name); ?>"
            role="tabpanel"
            aria-labelledby="filtersTab_<?php echo esc_attr($taxonomy_name); ?>"
            tabindex="0">
            <div class="filters-tab__content">
            <div class="filter-blocks">
                <?php
                // Get terms for the current taxonomy
                $terms = get_terms(array('taxonomy' => $taxonomy_name, 'hide_empty' => false));
                // Loop through the terms to create filter blocks
                foreach ($terms as $term) :
                $term_name = esc_html($term->name);
                $term_slug = esc_attr($term->slug);
                $image_url = get_field('term_image', $term);
                $term_img = wp_get_attachment_image( $image_url );
                
                // Check if the term is selected in the form submission
                $checked = isset($_GET[$taxonomy_name]) && in_array($term->slug, (array)$_GET[$taxonomy_name]) ? 'checked' : '';

                // Output the filter block HTML
                echo '<input class="d-none" id="' . esc_attr($term->slug) . '" type="checkbox" name="' . esc_attr($taxonomy_name) . '[]" value="' . esc_attr($term->slug) . '" ' . $checked . ' onchange="submitForm()">';
                ?>
                
                <div class="filter-block">
                    <label for="<?php echo esc_attr($term->slug); ?>" class="filter-block__inner">
                        <div class="image-wrapper">
                            <div class="image-ratio image-ratio--square">
                            <?php echo $term_img; ?>
                            </div>
                        </div>
                        <div class="filter-meta">
                            <h6><?php echo esc_html($term_name); ?></h6>
                        </div>
                    </label>
                </div> 
                <?php 
                endforeach; 
                ?>
            </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    </form>
</section>

<?php endif; ?>

<!-- Collection All -->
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


$recipes = new WP_Query($args);
$totalProducts = $recipes->found_posts;
if ($recipes->have_posts()):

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
    <?php while ($recipes->have_posts()): $recipes->the_post() ?>
        <div class="col-xxl-3 col-lg-4 col-6">
            <div class="product-card">
                <a href="<?php the_permalink(); ?>" class="product-card__inner">
                    <?php if (has_post_thumbnail()): ?>
                    <div class="product-thumbnail bg-light">
                        <div class="image-ratio image-ratio--square image-ratio--contain">
                           <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                        </div>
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

<script type="text/javascript">
    function submitForm() {
        const form = document.getElementById("recipe-filter-form");
        const selectedFilters = {};

        // Loop through the checkboxes and collect selected values
        form.querySelectorAll('input[type="checkbox"]:checked').forEach((checkbox) => {
            const name = checkbox.getAttribute("name");
            const value = checkbox.getAttribute("value");

            if (!selectedFilters[name]) {
                selectedFilters[name] = [];
            }

            selectedFilters[name].push(value);
        });

        // Build the URL with selected checkboxes
        const queryParams = new URLSearchParams();
        for (const key in selectedFilters) {
            queryParams.set(key, selectedFilters[key].join(","));
        }

        const currentUrl = new URL(window.location);
        currentUrl.search = queryParams.toString();
        window.history.pushState({}, '', currentUrl);

        // Submit the form
        form.submit();
    }
</script>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>