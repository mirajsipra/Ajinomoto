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
$term_name = $term->name;
$term_description = $term->description;
?>

<?php if ($term_banner = get_field('banner_image', $term)) : ?>
<!-- Banner With Image -->
<section class="hero-brand">
    <div class="hero-brand-wrapper">
        <div class="hero-image">
            <?php echo wp_get_attachment_image($term_banner, 'full', false, ['class'=> 'full']) ; ?>
        </div>
        <?php if ($term_name || $term_description): ?>
        <div class="hero-caption">
            <div class="container">
                <div class="content-block text-white">
                    <h1><?php echo $term_name; ?></h1>
                    <p><?php echo $term_description; ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
</section>
<?php else : ?>
<!-- Simple Title -->
<section class="main-title">
    <div class="container">
        <?php if ($term_name || $term_description): ?>
            <div class="title-block text-center mx-auto">
              <h2><?php echo $term_name; ?></h2>
              <!-- Descrripton -->
              <?php if ($term_description) : ?>
                <p class="mt-3 mt-lg-4"><?php echo $term_description; ?></p>
              <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>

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
                           <?php 
                             $gallery = get_field('description_gallery', get_the_ID());
                             echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', false, ['class' => 'full product-thumbnail--1']);
                            ?>
                        </div>
                        <?php
                            if (!empty($gallery)) {
                              $firstImage = wp_get_attachment_image($gallery[0], 'full', false, ['class' => 'full product-thumbnail--2']);
                              echo $firstImage;
                            }
                        ?>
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
