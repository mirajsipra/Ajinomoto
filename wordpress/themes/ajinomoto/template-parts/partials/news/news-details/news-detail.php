<section class="news-articles">
  <div class="container">
    <div class="news-articles__wrapper">
      <div class="articles-title">
        <h2><?php the_title(); ?></h2>
      </div>
      <div class="article-meta">
        <p><?php echo get_the_date('m/j/y '); ?> </p> 

        <?php
        $categories = get_the_category();
        if ($categories) {
          foreach ($categories as $category) {
            echo '&nbsp;<a class="category-detail" href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
          }
        }
        ?>
      </div>

      <?php if (has_post_thumbnail()): ?>
        <div class="article-featured-image">
          <div class="image-ratio image-ratio--square">
           <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
         </div>
        </div>
      <?php endif; ?>

      <?php if ($description = get_field('description_description')) : ?>
      <div class="rte generic-content">
        <?php echo $description ?>
      </div>
      <?php endif; ?>

    </div>
  </div>
</section>
