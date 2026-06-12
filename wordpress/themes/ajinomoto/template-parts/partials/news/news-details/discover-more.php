<?php  
extract($args['content']);

$post_id = get_the_ID();
$ags = [
  'category__in' => wp_get_post_categories($post_id),
  'post__not_in' => [$post_id],
  'posts_per_page' => -1,
];

$related_posts = new WP_Query($ags);

if (!$related_posts->have_posts()) {
  return;
}

if (!$hide_section) :
?>

<section class="product-how-to-use bg-charcoal">
    <?php 
    // Heading
    if ($title) {
      echo '<div class="container"><div class="title-block text-center mx-auto">';
      echo '<h2>' . $title . '</h2>';
      echo '</div></div>';
    }
    ?>

  <div class="product-swiper">
    <div class="swiper product-usage-swiper">
      <div class="container swiper-button-wrapper">
        <div class="swiper-button-next">
          <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'next1'); ?>
        </div>
        <div class="swiper-button-prev">
        <?php get_template_part('/template-parts/svgs/svg-icon-swiper', 'prev1'); ?>
        </div>
      </div>
      <div class="swiper-wrapper">
        <?php
        while ($related_posts->have_posts()) : $related_posts->the_post();
        $categories = wp_get_post_categories(get_the_ID());
          $cats_name = [];
          foreach ($categories as $category) {
            $cat = get_category($category);
            $cats_name[] = '<a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';   
          }
        ?>
        <div class="swiper-slide">
          <div class="product-use__card">
          <a href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) : ?>
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class'=> 'full']); ?>
              </div>
            </div>
            </a>
            <?php endif; ?>
            <div class="content-block">
            <h6 class="h6-6"><?php echo get_the_date('m/j/y') . ' ' . implode(", ", $cats_name); ?></h6>
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <p><?php the_excerpt(); ?></p>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php
        while ($related_posts->have_posts()) : $related_posts->the_post();
        $categories = wp_get_post_categories(get_the_ID());
          $cats_name = [];
          foreach ($categories as $category) {
            $cat = get_category($category);
            $cats_name[] = '<a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';   
          }
        ?>
        <div class="swiper-slide">
          <div class="product-use__card">
          <a href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) : ?>
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class'=> 'full']); ?>
              </div>
            </div>
            </a>
            <?php endif; ?>
            <div class="content-block">
            <h6 class="h6-6"><?php echo get_the_date('m/j/y') . ' ' . implode(", ", $cats_name); ?></h6>
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <p><?php the_excerpt(); ?></p>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
        <?php
        while ($related_posts->have_posts()) : $related_posts->the_post();
        $categories = wp_get_post_categories(get_the_ID());
          $cats_name = [];
          foreach ($categories as $category) {
            $cat = get_category($category);
            $cats_name[] = '<a href="' . esc_url(get_category_link($cat)) . '">' . esc_html($cat->name) . '</a>';   
          }
        ?>
        <div class="swiper-slide">
          <div class="product-use__card">
          <a href="<?php the_permalink(); ?>">
          <?php if (has_post_thumbnail()) : ?>
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square">
                <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class'=> 'full']); ?>
              </div>
            </div>
            </a>
            <?php endif; ?>
            <div class="content-block">
            <h6 class="h6-6"><?php echo get_the_date('m/j/y') . ' ' . implode(", ", $cats_name); ?></h6>
              <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
              <p><?php the_excerpt(); ?></p>
            </div>
          </div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>

  <?php if (!$hide_pattern) : ?>
  <div class="product-bottom-image">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/spoon-img.png" alt="">
    </div>
  </div>
  <?php endif; ?>
</section>

<?php endif; ?>