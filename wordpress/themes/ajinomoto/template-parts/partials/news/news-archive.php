
<?php

$group_archive = get_field('group_post_archive', 'option');

// Hero
get_template_part(
  'template-parts/partials/news/archive-detail/archive', 'post',
  ['content' => $group_archive['archive_content']]
);


// Content Wiith Image
get_template_part(
  'template-parts/partials/news/archive-detail/collection', 'banner',
  ['content' => $group_archive['content_with_image']]
);


?>
