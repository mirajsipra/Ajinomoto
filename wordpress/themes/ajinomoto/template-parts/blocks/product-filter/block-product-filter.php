<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
  $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';
    $hide_filter = get_field('hide_filter');
  
  ?>

<?php if ($heading = get_field('heading')) : ?>
<section class="main-title">
    <div class="container">
        <div class="title-block text-center mx-auto">
            <h2><?php echo $heading; ?></h2>
        </div>
    </div>
</section>
<?php endif; 

// Product Filter
if (!$hide_filter) {
  get_template_part(
    'template-parts/partials/products/archive-detail/archive-filter'
  );
}
  
// Collection All
get_template_part('template-parts/partials/products/archive-detail/collection', 'all'); 


endif;
require get_template_directory() . '/inc/block-end.php';
?>