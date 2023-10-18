<?php 
global $wp;
$current_url = home_url( add_query_arg( array(), $wp->request ) );
$hide_filter = get_field('group_product_archive_hide_filter', 'option');
if(!$hide_filter) :
?>

<section class="filters-tab">
<form method="get" action="<?php echo $current_url; ?>" id="product-filter-form">
  <div class="container">
    <ul class="nav nav-tabs" id="filtersTab" role="tablist">
      <?php

      $taxonomies = get_object_taxonomies('product');
      $default_taxonomy = $taxonomies[0]; 
      $active_tab = isset($_GET['active_tab']) ? $_GET['active_tab'] : $default_taxonomy;
      // Loop through the taxonomies to create tabs
      foreach ($taxonomies as $taxonomy) {
        $taxonomy_object = get_taxonomy($taxonomy);
        $taxonomy_name = $taxonomy_object->name;
        $taxonomy_label = $taxonomy_object->label;
        $active_class = ($taxonomy === $active_tab) ? 'active' : '';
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
      $active_class = ($taxonomy === $active_tab) ? 'show active' : '';
      ?>
      <div class="tab-pane fade filters-tab--<?php echo esc_attr($taxonomy_name) . ' ' . esc_attr($active_class) ?>"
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


<script type="text/javascript">
    function submitForm() {
        const form = document.getElementById("product-filter-form");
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

    // JavaScript to store the active tab in local storage
    document.addEventListener("DOMContentLoaded", function () {
        const tabs = document.querySelectorAll(".nav-link");
        tabs.forEach((tab) => {
            tab.addEventListener("click", function () {
                // Get the taxonomy from the clicked tab
                const activeTab = tab.getAttribute("data-bs-target").replace("#filtersTabPane_", "");

                // Store the active tab in local storage
                localStorage.setItem("active_tab", activeTab);
            });
        });

        // Retrieve and set the active tab from local storage
        const storedActiveTab = localStorage.getItem("active_tab");
        if (storedActiveTab) {
            document.querySelector(`#filtersTab_${storedActiveTab}`).click();
        }
        
    });
</script>
<?php endif; ?>

