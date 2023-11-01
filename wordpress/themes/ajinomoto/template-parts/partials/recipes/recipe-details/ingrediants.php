<?php
$ingredients = get_field('ingredients', get_the_ID());

if (!empty($ingredients)) :
  $title = $ingredients['title'];
  $description = $ingredients['description'];
  $product = $ingredients['product'];
  $background = $ingredients['background'];
?>
<script src="https://cdn.rawgit.com/richtr/NoSleep.js/v0.7.1/dist/NoSleep.min.js"></script>

<section class="ingredients">
  <?php if ($background) : ?>
  <div class="ingredients-bg">
    <?php echo wp_get_attachment_image($background, 'full', false, ['class' => 'full']); ?>
  </div>
  <?php endif; ?>

  <div class="ingredients__content">
    <div class="container">
      <div class="row">
        <?php if ($title) : ?>
        <div class="col-lg-4">
          <div class="title-block text-white">
            <h2><?php echo $title ?></h2>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($description) : ?>
        <div class="col-lg-4">
          <div class="ingredients-description text-white"><?php echo $description ?></div>
          <div class="cook-mode d-md-none">
              <div class="form-check">
                <input id="cookmode" type="checkbox">
                <label for=""><?php echo __('Cook Mode', 'ajinomoto'); ?></label>
              </div>
          </div>
        </div>
        <?php endif; ?>
        <?php if ($product) : ?>
        <div class="col-lg-4">
          <div class="ingredients-product">
            <?php if (has_post_thumbnail($product)) : ?>
            <div class="image-wrapper">
              <div class="image-ratio image-ratio--square image-ratio--contain">
                <?php echo wp_get_attachment_image(get_post_thumbnail_id($product), 'full', false, ['class' => 'full']); ?>
              </div>
            </div>
            <?php endif; ?>
            <div class="product-title">
              <h5><?php echo get_the_title($product) ?></h5>
            </div>
            <div class="btn-wrapper">
              <a href="<?php echo get_permalink($product) ?>" class="btn btn-black"><?php echo __('View Prodcut', 'ajinomoto'); ?></a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>
<script>
document.addEventListener("DOMContentLoaded", function () {
  const cookModeCheckbox = document.getElementById("cookmode");
  const noSleep = new NoSleep();

  cookModeCheckbox.addEventListener("change", function () {
    if (this.checked) {
      noSleep.enable(); /
    } else {
      noSleep.disable(); 
    }
  });
});
</script>