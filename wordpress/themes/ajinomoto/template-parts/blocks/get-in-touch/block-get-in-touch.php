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
<section class="get-in-touch">
  <div class="get-in-touch__inner">
    <div class="row g-0">
      <div class="col-lg-6">
        <div class="get-in-touch__image">
          <div class="image-ratio image-ratio--square">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/get-in-touch.png" alt="">
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="get-in-touch__info text-white">
          <h2>Get in touch</h2>
          <div class="contact-box">
            <p>866-536-8008<br>
              MON - FRI 7:00 am - 5:00 pm (PST)</p>
            <p>4200 Concours Street Suite #100<br>
              Ontario, CA 91764</p>
          </div>
          <div class="social-icons">
            <ul>
              <li>
                <a href="#">
                  <svg id="Social_Network_Facebook" data-name="Social Network/Facebook"
                    xmlns="http://www.w3.org/2000/svg" width="29.761" height="29.761" viewBox="0 0 29.761 29.761">
                    <rect id="Area" width="29.761" height="29.761" transform="translate(0 0)" fill="none" />
                    <path id="Facebook"
                      d="M14.88,29.761H2.976A2.979,2.979,0,0,1,0,26.784V2.976A2.979,2.979,0,0,1,2.976,0H26.785a2.979,2.979,0,0,1,2.976,2.976V26.784a2.979,2.979,0,0,1-2.976,2.976H19.344v-11.2h3.814l.612-4.2H19.344v-1.8c0-1.731.559-2.405,1.993-2.405h2.472V6.135l-.047-.006a21.783,21.783,0,0,0-3.041-.177,5.835,5.835,0,0,0-4.279,1.472A6.362,6.362,0,0,0,14.88,12.1v2.257H10.417v4.2H14.88v11.2Z"
                      fill="currentColor" />
                  </svg>
                </a>
              </li>
              <li>
                <a href="#">
                  <svg id="Social_Network_Instagram" data-name="Social Network/Instagram"
                    xmlns="http://www.w3.org/2000/svg" width="29.782" height="29.782" viewBox="0 0 29.782 29.782">
                    <rect id="Area" width="29.761" height="29.761" fill="none" />
                    <path id="Instagram"
                      d="M20.848,0a8.935,8.935,0,0,1,8.935,8.935V20.848a8.935,8.935,0,0,1-8.935,8.935H8.935A8.935,8.935,0,0,1,0,20.848V8.935A8.935,8.935,0,0,1,8.935,0ZM14.891,7.446a7.446,7.446,0,1,0,7.446,7.446A7.453,7.453,0,0,0,14.891,7.446Zm8.935-2.978a1.6,1.6,0,0,0-1.489,1.489,1.489,1.489,0,1,0,2.978,0A1.6,1.6,0,0,0,23.826,4.467Zm-8.935,5.956a4.467,4.467,0,1,0,4.467,4.467A4.467,4.467,0,0,0,14.891,10.424Z"
                      fill="currentColor" fill-rule="evenodd" />
                  </svg>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="get-in-touch__pattern">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/get-in-touch-pattern.png" alt="">
  </div>
</section>
<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>