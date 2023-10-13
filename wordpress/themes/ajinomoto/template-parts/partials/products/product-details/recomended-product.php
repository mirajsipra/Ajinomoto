<?php
extract($args['content']);

$post_id = get_the_ID();

$product_type = 'product_type'; 
$product_brand = 'product_brand'; 

$product_type_terms = get_terms( array(
  'taxonomy'   => $product_type,
  'hide_empty' => false,
  'fields' => 'slugs',
) );

$product_brand_terms = get_terms( array(
  'taxonomy'   => $product_brand,
  'hide_empty' => false,
  'fields' => 'slugs',
) );


if (empty($product_brand_terms || $product_type_terms )) {
  return;
}

$related_args = [
  'post__not_in' => [$post_id],
  'posts_per_page' => -1,
  'post_type' => 'product',
  'tax_query' => [
    'relation' => 'OR',
    [
      'taxonomy' => $product_type,
      'field' => 'slug',
      'terms' => $product_type_terms,
    ],
    [
      'taxonomy' => $product_brand,
      'field' => 'slug',
      'terms' => $product_brand_terms,
    ],
  ],
];

$related_posts = new WP_Query($related_args);

if (!$related_posts->have_posts()) {
  return;
}

if (!$hide_related_products) :
?>

<section class="recommended-products">
  <div class="container-xl position-relative p-0">
    <?php
    // Description
    if ($heading || $button) {
      echo '<div class="container absolute-center"><div class="row"><div class="col-lg-3"><div class="content-block">';
      if ($heading) {
        echo '<h2 class="font-retail">' . $heading . '</h2>';
      }
      if ($button) {
        $target = ($button['target']) ? 'target="blank"' : '';
        echo '<div class="btn-wrapper d-none d-lg-block"><a href="' . $button['url'] . '" class="btn btn-outline-black" ' . $target . '>' . $button['title'] . '</a></div>';
      }
      echo '</div></div></div></div>';
    }
    ?>
    <div class="row g-0">
      <div class="col-lg-9 ms-auto">
        <div class="recommended-products__slider">
          <div class="swiper swiper-init">
            <div class="swiper-wrapper">
              <?php while ($related_posts->have_posts()) : $related_posts->the_post(); ?>
                <div class="swiper-slide">
                  <div class="recommended-products--card">
                    <div class="recommended-products--card--inner">
                      <?php if (has_post_thumbnail()) : ?>
                        <div class="image-wrapper">
                          <div class="image-ratio image-ratio--square image-ratio--contain">
                            <?php echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full']); ?>
                          </div>
                        </div>
                      <?php endif; ?>
                      <div class="product-meta">
                        <h5 class="pb-lg-4 pb-3"><?php the_title(); ?></h5>
                        <div class="btn-wrapper mt-auto">
                          <a href="<?php the_permalink(); ?>" class="btn btn-black"><?php echo __('View Product', 'ajinomoto'); ?></a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <?php
    if ($button) {
      $target = ($button['target']) ? 'target="blank"' : '';
      echo '<div class="container d-lg-none"><div class="btn-wrapper mt-4 pt-3"><a href="' . $button['url'] . '" class="btn btn-outline-black" ' . $target . '>' . $button['title'] . '</a></div></div>';
    }
    ?>
  </div>
</section>
<?php endif; ?>
