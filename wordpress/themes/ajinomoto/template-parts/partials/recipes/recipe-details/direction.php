<?php
$direction = get_field('direction', get_the_ID());

if (!empty($direction)) {
  $title = $direction['title'];
  $description = $direction['description'];
  $media_type = $direction['media_type'];
  $image = $direction['image'];
  $video_url = $direction['video'];
  $poster_image = $direction['poster_image'];
?>

<section class="direction">
  <div class="container">
    <div class="row g-0">
      <?php if ($title) : ?>
        <div class="col-lg-4">
          <div class="title-block">
            <h2><?php echo $title ?></h2>
          </div>
        </div>
      <?php endif; ?>

      <div class="col-lg-8">
        <div class="direction__content">
          <?php if ($video_url || $image) : ?>
            <div class="video-block">
              <div class="video-wrapper">
                <?php if ($media_type == 'video' && $video_url) : ?>
                  <div class="image-ratio image-ratio--16-9">
                    <video id="direction-video" width="320" height="240" poster="<?php echo $poster_image ?>" preload="auto" loop="loop">
                      <source src="<?php echo $video_url ?>" type="video/mp4">
                      <?php echo __('Your browser does not support the video tag.', 'ajinomoto'); ?>
                    </video>
                  </div>
                <?php elseif ($media_type == 'image' && $image) : ?>
                  <div class="image-ratio image-ratio--16-9">
                    <?php echo wp_get_attachment_image($image, 'full', false, ['class' => 'full']); ?>
                  </div>
                <?php endif; ?>

                <?php if ($media_type == 'video' && $video_url) : ?>
                  <div class="direction-video-cta">
                    <?php get_template_part('template-parts/svgs/svg-icon-play'); ?>
                    <?php get_template_part('template-parts/svgs/svg-icon-pause'); ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>

          <?php if ($description) : ?>
            <div class="content-block"><?php echo $description ?></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<?php }; ?>
