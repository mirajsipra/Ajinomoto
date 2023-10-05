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

<section class="customer-care page-product-detail">
  <div class="container">
    <div class="customer-care__text-content">
      <div class="title-block">
        <h2>Customer Care</h2>
      </div>
      <div class="content-block">
        <p>
          For questions, suggestions, compliments and concerns regarding our products:<br>
          <span class="font-bold text-decoration-underline">Customer Feedback Form</span><br><br>
          Business Opportunities/Inquiries: <span class="font-bold text-decoration-underline"><a
              href="mailto:customercare@ajinomotofoods.com"> customercare@ajinomotofoods.com</a></span>
          <br><br>
          Ajinomoto Works for Life: We care about our environment.<br class="d-lg-block d-none">
          For Environmental questions or concerns, please email:<br> <span class="font-bold text-decoration-underline">
            <a href="mailto:environment@ajinomotofoods.com">environment@ajinomotofoods.com</a></span>
        </p>
      </div>
    </div>
  </div>
  <div class="customer-care__image">
    <div class="image-ratio image-ratio--square">
      <img src="<?php echo get_template_directory_uri(); ?>/assets/img/customer-care.png" alt="">
    </div>
  </div>
</section>

<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>