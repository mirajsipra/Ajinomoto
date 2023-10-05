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

<div class="hero-about">
    <div class="container">
        <div class="hero-about__text-content">
            <h1>Who is <br> Ajinomoto?</h1>
            <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat. Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula, a fringilla tellus dictum vel. Aliquam erat volutpat. </p>
        </div>
    </div>
    <div class="hero-about__bg">
        <div class="image-wrapper">
            <div class="image-ratio image-ratio--16-9">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-about-bg.png" alt="">
            </div>
        </div>
    </div>
</div>
<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>