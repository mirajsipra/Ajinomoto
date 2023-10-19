<?php

// Current year shortcode
function current_year_shortcode()
{
  return date('Y');
}
add_shortcode('current_year', 'current_year_shortcode');

// Copyright year shortcode
function copyright_year_shortcode()
{
  $development_date = (get_field('website_creation_date', 'option')) ? get_field('website_creation_date', 'option') : '2022';
  if ($development_date == date('Y')) {
    return $development_date;
  } else {
    return $development_date . ' - ' . date('Y');
  }
}
add_shortcode('copyright_year', 'copyright_year_shortcode');

// Button shortcode
function button_shortcode($atts, $content = null, $code = "")
{
  $a = shortcode_atts(array(
    'url' => '#',
    'class' => '',
  ), $atts);
  return '<p><a class="btn ' . $a['class'] . '" href="' . $a['url'] . '">' . $content . '</a></p>';
}
add_shortcode('button', 'button_shortcode');

// SUP / SUB Shortcode
function sup_shortcode($atts, $content = null, $code = "")
{
  $a = shortcode_atts(array(), $atts);
  return '<sup>' . $content . '</sup>';
}
add_shortcode('sup', 'sup_shortcode');

function sub_shortcode($atts, $content = null, $code = "")
{
  $a = shortcode_atts(array(), $atts);
  return '<sub>' . $content . '</sub>';
}
add_shortcode('sub', 'sub_shortcode');

function share_shortcode()
{
  ob_start();
?>
 <ul>
    <li>
      <a href="https://www.facebook.com/sharer/sharer.php?u=<?php the_permalink(); ?>" target="_blank">
        <?php get_template_part('/template-parts/svgs/svg-icon', 'facebook'); ?>
      </a>
    </li>
    <li>
      <a href="https://twitter.com/intent/tweet/?url=<?php the_permalink() ?>" target="_blank">
        <?php get_template_part('/template-parts/svgs/svg-icon', 'twitter'); ?>
      </a>
    </li>
    <li>
      <a href="https://www.instagram.com/share?url=<?php the_permalink(); ?>" target="_blank">
        <?php get_template_part('/template-parts/svgs/svg-icon', 'instagram'); ?>
      </a>
    </li>
  </ul>
<?php
  return ob_get_clean();
}
add_shortcode('ajinomo_share', 'share_shortcode');
