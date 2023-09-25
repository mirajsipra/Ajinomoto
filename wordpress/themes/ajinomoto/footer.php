<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ajinomoto
 */

?>

    </main>
    <footer class="site-footer">
  <div class="container">
    <div class="row">
      <div class="col-xl-9 col-12">
        <div class="row">
          <div class="col col-12">
            <div class="site-footer__logo mb-4 pb-3 mb-xl-0 pb-xl-0">
              <img src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-logo.png" alt="Footer Logo">
            </div>
          </div>
          <div class="col col-lg-3 col-6">
            <div class="site-footer__links">
              <h6>Brands</h6>
              <ul class="list-reset">
                <li><a href="#">Ajinomoto® Frozen Food</a></li>
                <li><a href="#">Hondashi®</a></li>
                <li><a href="#">AJI-NO-MOTO® MSG</a></li>
                <li><a href="#">Hi-me®</a></li>
              </ul>
            </div>
          </div>
          <div class="col col-6 col-lg-3 order-1 order-lg-0">
            <div class="site-footer__links">
              <h6>Products</h6>
              <ul class="list-reset">
                <li><a href="#">Dumplings</a></li>
                <li><a href="#">Rice</a></li>
                <li><a href="#">Noodles</a></li>
                <li><a href="#">Seasoning & Sauce</a></li>
                <li><a href="#">Umami Seasoning</a></li>
                <li><a href="#">Asian Style Chicken</a></li>
              </ul>
            </div>
          </div>
          <div class="col col-lg-3 col-6">
            <div class="site-footer__links">
              <h6>Food Service</h6>
              <ul class="list-reset">
                <li><a href="#">Recipes</a></li>
              </ul>
            </div>
          </div>
          <div class="col col-lg-3 col-6">
            <div class="site-footer__links">
              <h6>About Us</h6>
              <ul class="list-reset">
                <li><a href="#">Events & News</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Contact Us</a></li>
              </ul>
              <p>Ajinomoto Foods <br>
                North America</p>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-3 col-12">
        <div class="site-footer__newsletter mt-3 mt-xl-0">
          <h6 class="h6-lg">Subscribe to our newsletter</h6>
          <p>Aliquam lacinia est ultrices, ultricies magna maximus, tincidunt lectus. In viverra erat ligula</p>
          <div class="newsletter-block">
            <form>
              <div class="input-group">
                <input type="text" class="form-control" placeholder="Email address">
                <button class="btn btn-reset submit-btn" type="button">
                  <svg xmlns="http://www.w3.org/2000/svg" width="28.471" height="23.618" viewBox="0 0 28.471 23.618">
                    <path id="Send"
                      d="M28.327.1a.447.447,0,0,0-.46-.062L.246,12.1a.39.39,0,0,0-.008.722l5.456,2.314c.143.066,11.389-5.5,11.389-5.5l-6.9,7.264a.791.791,0,0,0-.217.545v5.388a.791.791,0,0,0,1.355.554L14.933,19.7l5.7,2.709a.451.451,0,0,0,.353.006.41.41,0,0,0,.236-.247L28.452.52A.385.385,0,0,0,28.327.1Z"
                      fill="currentColor" />
                  </svg>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <div class="site-footer__bottom text-lg-center">
      <div class="social-links">
        <ul class="list-reset d-flex justify-content-lg-center">
          <li>
            <a href="#">
              <svg id="Social_Network_Facebook" data-name="Social Network/Facebook" xmlns="http://www.w3.org/2000/svg"
                width="29.761" height="29.761" viewBox="0 0 29.761 29.761">
                <rect id="Area" width="29.761" height="29.761" transform="translate(0 0)" fill="none" />
                <path id="Facebook"
                  d="M14.88,29.761H2.976A2.979,2.979,0,0,1,0,26.784V2.976A2.979,2.979,0,0,1,2.976,0H26.785a2.979,2.979,0,0,1,2.976,2.976V26.784a2.979,2.979,0,0,1-2.976,2.976H19.344v-11.2h3.814l.612-4.2H19.344v-1.8c0-1.731.559-2.405,1.993-2.405h2.472V6.135l-.047-.006a21.783,21.783,0,0,0-3.041-.177,5.835,5.835,0,0,0-4.279,1.472A6.362,6.362,0,0,0,14.88,12.1v2.257H10.417v4.2H14.88v11.2Z"
                  fill="currentColor" />
              </svg>
            </a>
          </li>
          <li>
            <a href="#">
              <svg id="Social_Network_Instagram" data-name="Social Network/Instagram" xmlns="http://www.w3.org/2000/svg"
                width="29.782" height="29.782" viewBox="0 0 29.782 29.782">
                <rect id="Area" width="29.761" height="29.761" fill="none" />
                <path id="Instagram"
                  d="M20.848,0a8.935,8.935,0,0,1,8.935,8.935V20.848a8.935,8.935,0,0,1-8.935,8.935H8.935A8.935,8.935,0,0,1,0,20.848V8.935A8.935,8.935,0,0,1,8.935,0ZM14.891,7.446a7.446,7.446,0,1,0,7.446,7.446A7.453,7.453,0,0,0,14.891,7.446Zm8.935-2.978a1.6,1.6,0,0,0-1.489,1.489,1.489,1.489,0,1,0,2.978,0A1.6,1.6,0,0,0,23.826,4.467Zm-8.935,5.956a4.467,4.467,0,1,0,4.467,4.467A4.467,4.467,0,0,0,14.891,10.424Z"
                  fill="currentColor" fill-rule="evenodd" />
              </svg>
            </a>
          </li>
        </ul>
      </div>
      <div class="policy-links mt-lg-4">
        <ul class="list-reset d-flex flex-wrap justify-content-lg-center">
          <li><a href="#">Ajinomoto Group</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Privacy Policy</a></li>
          <li><a href="#">Terms and Conditions</a></li>
          <li><a href="#">CA TSCA Notice</a></li>
        </ul>
      </div>
      <div class="copyrights mt-2">
        <p> <?php the_field('copyright_text', 'option'); ?></p>
      </div>
    </div>
  </div>
</footer>

   

  <?php wp_footer(); ?>
  <?php the_field('code_before_body_ending_tag', 'option'); ?>


</body>
</html>
