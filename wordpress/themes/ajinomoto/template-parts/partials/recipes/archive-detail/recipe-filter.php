<section class="recipe-filter">
<form method="get" action="<?php echo esc_url(home_url('/recipes')); ?>" id="recipe-filter-form">
  <div class="container">
    <div class="row align-items-lg-center">
      <div class="col-lg-3">
        <div class="recipe-filter-wrapper">
          <button class="btn btn-reset font-bold" type="button" data-bs-toggle="collapse"
            data-bs-target="#filterCollapse" aria-expanded="false" aria-controls="filterCollapse">
            <?php echo __('FILTER BY', 'ajinomoto'); ?>
          </button>
        </div>
      </div>
      <div class="col-lg-9">
      <div class="row">
        <?php

        $taxonomies = get_object_taxonomies('recipe');
        $default_taxonomy = $taxonomies[0]; 

        foreach ($taxonomies as $taxonomy) {
          $taxonomy_object = get_taxonomy($taxonomy);
          $taxonomy_name = $taxonomy_object->name;
          $taxonomy_label = $taxonomy_object->label;
          $active_class = ($taxonomy === $default_taxonomy) ? 'active' : '';

           
              ?>
        
          <div class="col-lg-3">
            <div class="filter-category-title d-none d-lg-block d-none">
              <p class="copy-md">
              <?php echo esc_attr($taxonomy_label); ?>
              </p>
            </div>
          </div>
       <?php } ?>
        </div>
      </div>
    </div>
  </div>
  <div class="filter-collapse collapse" id="filterCollapse">
    <div class="container">
      <div class="card card-body">
        <div class="row">
          <div class="col-lg-3"></div>
          <div class="col-lg-9">
            <div class="row">
              <?php 
              foreach ($taxonomies as $taxonomy) {
                $taxonomy_object = get_taxonomy($taxonomy);
                $taxonomy_name = $taxonomy_object->name;
                $taxonomy_label = $taxonomy_object->label;
                $active_class = ($taxonomy === $default_taxonomy) ? 'show active' : '';
                ?>
              <div class="col-lg-3 col-6">
                <div class="recipe-filter-options">
                  <div class="filter-category-title d-lg-none">
                    <p class="copy-md">
                      <?php echo $taxonomy_label; ?>
                    </p>
                  </div>
                  <?php
            // Get terms for the current taxonomy
            $terms = get_terms(array('taxonomy' => $taxonomy_name, 'hide_empty' => false));
            $counter = 1;
            // Loop through the terms to create filter blocks
            foreach ($terms as $term) :
              $term_name = esc_html($term->name);
              $term_slug = esc_attr($term->slug);
              $image_url = get_field('term_image', $term);
              $term_img = wp_get_attachment_image( $image_url );
             
              // Check if the term is selected in the form submission
              $checked = isset($_GET[$taxonomy_name]) && in_array($term->slug, (array)$_GET[$taxonomy_name]) ? 'checked' : '';

              // Output the filter block HTML
              echo '<div class="form-check">';
              echo '<input class="form-check-input" type="checkbox" name="' . esc_attr($taxonomy_name) . '[]" value="' . esc_attr($term->slug) . '" ' . $checked . ' onchange="submitForm()" id="' . esc_attr($taxonomy_name) . '-' . $counter . '">';
              echo '<label class="form-check-label" for="' . esc_attr($taxonomy_name) . '-' . $counter . '">' . $term_name . '</label>';
              ?>
                   
                  </div>
              <?php 
              $counter++;
            endforeach;
               ?>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
    <div class="filter-collapse collapse" id="filterCollapse">
      <div class="container">
        <div class="card card-body">
          <div class="row">
            <div class="col-lg-3"></div>
            <div class="col-lg-9">
              <div class="row">
                <?php
                foreach ($taxonomies as $taxonomy):
                  $taxonomy_object = get_taxonomy($taxonomy);
                  $taxonomy_name = $taxonomy_object->name;
                  $active_class = ($taxonomy === $default_taxonomy) ? 'show active' : '';
                ?>
                  <div class="col-lg-3 col-6">
                    <div class="recipe-filter-options">
                      <div class="filter-category-title d-lg-none">
                        <p class="copy-md">
                          <?php echo $taxonomy_name; ?>
                        </p>
                      </div>
                      <?php
                      // Get terms for the current taxonomy
                      $terms = get_terms(array('taxonomy' => $taxonomy_name, 'hide_empty' => false));
                      $counter = 1;
                      // Loop through the terms to create filter blocks
                      foreach ($terms as $term):
                        $term_name = esc_html($term->name);
                        $term_slug = esc_attr($term->slug);
                        $image_url = get_field('term_image', $term);
                        $term_img = wp_get_attachment_image($image_url);

                        // Check if the term is selected in the form submission
                        $checked = isset($_GET[$taxonomy_name]) && in_array($term->slug, (array) $_GET[$taxonomy_name]) ? 'checked' : '';

                        // Output the filter block HTML
                        echo '<div class="form-check">';
                        echo '<input class="form-check-input" type="checkbox" name="' . esc_attr($taxonomy_name) . '[]" value="' . esc_attr($term->slug) . '" ' . $checked . ' onchange="submitForm()" id="' . esc_attr($taxonomy_name) . '-' . $counter . '">';
                        echo '<label class="form-check-label" for="' . esc_attr($taxonomy_name) . '-' . $counter . '">' . $term_name . '</label>';
                        ?>

                      </div>
                      <?php
                      $counter++;
                      endforeach;
                      ?>
                  </div>
                </div>

              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    </div>
  </form>
</section>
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