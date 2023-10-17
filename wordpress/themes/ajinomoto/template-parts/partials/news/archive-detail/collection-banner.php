<?php extract($args['content']); ?>

<section class="collections-banner">

  <?php

  // Description
  if ($title || $description || $button) {
    echo '<div class="container"><div class="content-block">';
    if ($title) {
      echo '<h2 class="h1" style="color:' . $color . '">' . $title . '</h2>';
    }

    if ($description) {
      echo '<p style="color:' . $color . '">' . $description . '</p>';
    }

    if ($button) {
      $target = ($button['target']) ? 'target="blank"' : '';
      echo '<div class="btn-wrapper mt-lg-5 pt-lg-1 mt-4 pt-2">';

      // For Desktop
      echo '<a href="' . $button['url'] . '" class="btn ' . $button_color . ' d-lg-inline-block d-none" ' . $target . '>' . $button['title'] . '</a>';
      // For Mobile 
      echo '<a href="' . $button['url'] . '" class="btn ' . $button_color . ' d-lg-none"' . $target . '>' . $button['title'] . '</a>';
      echo '</div>';
    }
    echo '</div></div>';
  }

  // Image
  if ($image || $mobile_image) {
    echo '<div class="collections-banner__bg">';
    // For Desktop
    echo wp_get_attachment_image($image, 'full', false, ['class' => 'full d-none d-md-block']);
    echo wp_get_attachment_image($mobile_image, 'full', false, ['class' => 'full d-md-none']);
    echo '</div>';
  }
  ?>

</section>