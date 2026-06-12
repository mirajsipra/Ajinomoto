
<?php extract($args['content']);  ?>

<section class="blog">
  <div class="container">
    <?php 

    // Title
    if ($title) {
      echo '<div class="title-block text-center mx-auto"><h2>' . $title . '</h2></div>';
    }
    
    echo '<div class="blog--isotope-wrapper">';

    // Filter
    if (!$hide_filter) {
      $categories = get_categories(array('hide_empty' => 1));
      echo '<div class="blog-filter"><ul class="filters-list p-0 d-flex justify-content-center">';
      echo '<li><a href="#" class="btn btn-filter active" data-filter="*">View all</a></li>';
      foreach ($categories as $category) {
        echo '<li><a href="javascript:void(0)" class="btn btn-filter" data-filter=".' . $category->slug . '">' . $category->name . '</a></li>';
      }
      echo '</ul></div>';
    }

    // Post
    if (have_posts()):
    echo '<div class="blog-wrapper"><div class="grid">';
        while (have_posts()):
            the_post();

            $categories = wp_get_post_categories(get_the_ID());
            $cats_name = [];
            $cats_slug = [];

            foreach ($categories as $category) {
              $cat = get_category($category);
              $cats_name[] = '<a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';
              $cats_slug[] = $cat->slug;
            }

            echo '<div class="grid-item ' . implode(" ", $cats_slug) . '"><div class="blog-card"><div class="blog-card__inner">';

             // Feature Image
            if (has_post_thumbnail()) {
              echo '<a href="' . get_the_permalink() . '">';
              echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
              echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', '');
              echo '</div></div>';
              echo '</a>';
            }

            // Card Meta
            echo '<div class="blog-card__meta">';
            echo '<span>' . get_the_date('m/j/y ') . implode(", ", $cats_name) .' </span>';
            echo '<h4 class="my-lg-4 py-lg-2 my-3 py-0"><a href="' . get_the_permalink() . '">' . get_the_title() . '</a></h4>';
            echo '<p">' . get_the_excerpt() . '</p>';

            // Button
            echo '<div class="btn-wrapper mt-lg-4 pt-lg-2 mt-4 pt-0">';
            echo '<a href="' . get_the_permalink() . '" class="btn btn-outline-secondary">' . __('Read More', 'ajinomoto') . '</a>';
            echo '</div>';
            echo '</div>';

            echo '</div></div></div>';


        endwhile;
    echo '</div></div>';
    
    endif;
    echo '</div>';
    ?>

    <!-- <div class="blog-pagination d-none d-lg-block">
        <div class="blog-pagination__prev">
          <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
            <g id="Group_232" data-name="Group 232" transform="translate(-1026 -5456)">
              <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none" stroke="currentColor"
                stroke-width="1">
                <circle cx="43" cy="43" r="43" stroke="none" />
                <circle cx="43" cy="43" r="42.5" fill="none" />
              </g>
              <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                <path id="Border-2" data-name="Border"
                  d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                  transform="translate(25.439) rotate(90)" fill="currentColor" />
              </g>
            </g>
          </svg>
        </div>
        <div class="blog-pagination__next">
          <svg xmlns="http://www.w3.org/2000/svg" width="86" height="86" viewBox="0 0 86 86">
            <g id="Group_233" data-name="Group 233" transform="translate(-1026 -5456)">
              <g id="Ellipse_4" data-name="Ellipse 4" transform="translate(1026 5456)" fill="none" stroke="currentColor"
                stroke-width="1">
                <circle cx="43" cy="43" r="43" stroke="none" />
                <circle cx="43" cy="43" r="42.5" fill="none" />
              </g>
              <g id="Border" transform="translate(1076.25 5486.281) rotate(90)">
                <path id="Border-2" data-name="Border"
                  d="M14.5,12.719,1.826,25.439,0,23.607,10.929,12.69.029,1.8,1.826,0Z"
                  transform="translate(0 14.5) rotate(-90)" fill="currentColor" />
              </g>
            </g>
          </svg>
        </div>
    </div>  -->

  </div>
</section>