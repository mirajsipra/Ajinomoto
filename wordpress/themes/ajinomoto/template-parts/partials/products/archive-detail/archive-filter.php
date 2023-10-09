<?php 
$hide_filter = get_field('group_product_archive_hide_filter', 'option');

if(!$hide_filter) :


?>

<section class="filters-tab">
  <div class="container">
  <form method="get" action="<?php echo esc_url(home_url('/products')); ?>" id="recipe-filter-form">
    <ul class="nav nav-tabs" id="filtersTab" role="tablist">
      <?php
      // Get taxonomies associated with the 'recipe' post type
      $taxonomies = get_object_taxonomies('product');

      // Set a default taxonomy for the active tab
      $default_taxonomy = $taxonomies[0]; // You can change this to another taxonomy if needed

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
            <?php echo esc_html($taxonomy_label); ?>
          </button>
        </li>
        <?php
      }
      ?>
    </ul>
  </div>
  <div class="tab-content" id="filtersTabContent">
    <?php
    // Loop through the taxonomies to create tab content
    foreach ($taxonomies as $taxonomy) {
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
            foreach ($terms as $term) {
              $term_name = esc_html($term->name);
              $term_slug = esc_attr($term->slug);
              $image_url = get_field('term_image', $term);

              // Check if the term is selected in the form submission
              $checked = isset($_GET[$taxonomy_name]) && in_array($term->slug, (array)$_GET[$taxonomy_name]) ? 'checked' : '';

              // Output the filter block HTML
              ?>
            <input type="radio" name="<?php echo esc_attr($taxonomy_name); ?>" value="<?php echo esc_attr($term->slug); ?>" <?php echo esc_attr($checked); ?>> <?php echo esc_html($term->name); ?>
            <div class="filter-block">
                <a href="#" class="filter-block__inner">
                    <div class="image-wrapper">
                        <div class="image-ratio image-ratio--square">
                            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($term_name); ?>">
                        </div>
                    </div>
                    <div class="filter-meta">
                        <h6><?php echo esc_html($term_name); ?></h6>
                    </div>
                </a>
            </div> 
              <?php
            }
            ?>
          </div>
        </div>
      </div>
      <?php
    }
    ?>
  </div>
</form>
</section>

<div id="recipe-results"></div>

<?php endif; ?>



<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    jQuery(document).ready(function ($) {
    jQuery('#recipe-filter-form').on('submit', function (e) {
        e.preventDefault();
        
        var filterData = {
            action: 'filter_recipes',
            type_rec: jQuery('#recipe_type').val(),
            size_rec: jQuery('#recipe_size').val()
        };

        jQuery.ajax({
            type: 'POST',
            url: '<?php //echo admin_url('admin-ajax.php'); ?>',
            data: filterData,
            success: function (response) {
                jQuery('#recipe-results').html(response);
            }
        });
    });
});

</script> 


<!-- <script type="text/javascript">
    jQuery(document).ready(function ($) {
  // Function to update results
  function updateResults() {
    // Get selected taxonomy values
    var selectedValues = {};
    jQuery('input[name^="taxonomy"]').each(function () {
      var taxonomyName = jQuery(this).attr('name');
      selectedValues[taxonomyName] = [];
      jQuery('input[name="' + taxonomyName + '"]:checked').each(function () {
        selectedValues[taxonomyName].push(jQuery(this).val());
      });
    });

    // Prepare data for AJAX request
    var filterData = {
      action: 'filter_recipes',
      selectedValues: selectedValues,
    };

    // Perform the AJAX request
    jQuery.ajax({
      type: 'POST',
      url: '<?php echo admin_url('admin-ajax.php'); ?>',
      data: filterData,
      success: function (response) {
        jQuery('#recipe-results').html(response);
        
        // Update the URL with query parameters
       
      },
    });
  }

  // Event listener for checkbox clicks
  jQuery('input[type="radio"]').on('change', function () {
    updateResults();
});

  // Initialize results on page load
  updateResults();
});
</script> -->