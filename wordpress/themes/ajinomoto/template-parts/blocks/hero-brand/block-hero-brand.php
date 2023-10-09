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
<section class="hero-brand">
    <div class="hero-brand-wrapper">
        <div class="hero-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-page.png" alt="">
        </div>
        <div class="hero-caption">
            <div class="container">
                <div class="content-block text-white">
                    <h1>Ajinomoto® Frozen Food</h1>
                    <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat.</p>
                    <div class="btn-wrapper">
                        <a href="#" class="btn btn-white">Get in Touch</a>
                        <a href="#" class="btn btn-outline-white">View Products</a>
                    </div>
                </div>
            </div>
        </div>
</section>
<?php
endif;
require get_template_directory() . '/inc/block-end.php';
?>