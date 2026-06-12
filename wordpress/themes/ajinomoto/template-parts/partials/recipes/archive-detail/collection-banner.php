<?php extract($args['content']); ?>

<section class='collections-banner'>
  <div class='container'>
    <div class='content-block'>
      <?php

      if ($title) {
        echo '<h2 class="h1" style="color:' . $description_color . '">' . $title . '</h2>';
      }

      if ($description) {
        echo '<p style="color:' . $description_color . '">' . $description . '</p>';
      }

      if ($button) {
        $target = ($button['target']) ? 'target="_blank"' : '';

        echo '<div class="btn-wrapper mt-lg-5 pt-lg-1 mt-4 pt-2">';
        echo '<a href="' . $button['url'] . '" class="btn ' . $button_color . ' d-lg-inline-block d-none" ' . $target . '>' . $button['title'] . '</a>';
        echo '<a href="' . $button['url'] . '" class="btn ' . $button_color . ' d-lg-none" ' . $target . '>' . $button['title'] . '</a>';
        echo '</div>';
      }

      ?>

    </div>
  </div>

  <div class='collections-banner__bg'>
    <?php

    if ($image) {
      echo wp_get_attachment_image($image, 'full', false, ['class' => 'full d-none d-md-block']);
    }

    if ($mobile_image) {
      echo wp_get_attachment_image($mobile_image, 'full', false, ['class' => 'full d-md-none']);
    }

    ?>

  </div>
</section>

