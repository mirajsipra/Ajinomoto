<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
?>

<section class="collections">
    <div class="container">
    <?php

    if ($heading = get_field('heading')) {
      echo '<div class="title-block"><h2>' . $heading . '</h2></div>';
    }

    // Category Swiper
    $types = get_field('types');
    if (!empty($types)):
    ?>

    <div class="collections-swiper">
        <div class="swiper-init swiper">
            <div class="swiper-wrapper">

            <?php
            foreach ($types as $type) {
              $term_id = $type['type'];
              $badge = $type['badge'];
              $term = get_term($term_id);
              $image = get_field('term_image', $term);
              $term_link = get_term_link( $term );

            if (!empty($term)) {
            echo '<div class="swiper-slide"><div class="collection-card has-badge"><a href="' . esc_url($term_link) . '" class="collection-card__inner d-block">';
                
              if ($badge) {
                echo '<span class="badge">' . $badge . '</span>';
              }

              if ($image) {
                echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                echo '</div></div>';
              }

              if ($term->name) {
                echo '<div class="text-wrapper mt-md-3 pt-2"><p>View All ' . esc_html($term->name) . '</p></div>';
              }

            echo '</a></div></div>';
            }
            }
            foreach ($types as $type) {
                $term_id = $type['type'];
                $badge = $type['badge'];
                $term = get_term($term_id);
                $image = get_field('term_image', $term);
                $term_link = get_term_link( $term );
  
              if (!empty($term)) {
              echo '<div class="swiper-slide"><div class="collection-card has-badge"><a href="' . esc_url($term_link) . '" class="collection-card__inner d-block">';
                  
                if ($badge) {
                  echo '<span class="badge">' . $badge . '</span>';
                }
  
                if ($image) {
                  echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                  echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']);
                  echo '</div></div>';
                }
  
                if ($term->name) {
                  echo '<div class="text-wrapper mt-md-3 pt-2"><p>View All ' . esc_html($term->name) . '</p></div>';
                }
  
              echo '</a></div></div>';
              }
              }
            ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>