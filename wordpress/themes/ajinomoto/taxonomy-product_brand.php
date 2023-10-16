<?php
get_header();

$term = get_queried_object();
$args = array(
    'post_type' => 'product',
    'tax_query' => array(
        array(
            'taxonomy' => 'product_brand', 
            'field'    => 'id', 
            'terms'    => $term->term_id,
        ),
    ),
);

$query = new WP_Query($args); 

?>
<section class="main-title">
    <div class="container">
        <div class="title-block text-center mx-auto">
            <h2><?php echo $term->name; ?></h2>
        </div>
    </div>
</section>

<?php if ($query->have_posts()) :  ?>
<section class="collections-all">
  <div class="container">
    <div class="row gx-3">

        <?php while ($query->have_posts()) : $query->the_post(); ?>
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

<?php else : ?>
<section class="collections-all">
  <div class="container">
    <div class="row gx-3">
       <p class="text-center"><?php echo __(' No products found.', 'ajinomoto'); ?></p>
    </div>
  </div>
</section>

<?php
  endif;

    // Restore the global post data
  wp_reset_postdata();

  get_footer();
?>
