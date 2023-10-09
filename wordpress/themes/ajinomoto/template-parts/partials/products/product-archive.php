<?php
$group_archive = get_field('group_product_archive', 'option');

// Hero
get_template_part(
  'template-parts/partials/products/archive-detail/archive', 'hero',
  ['content' => $group_archive['hero']]
);

// Product Filter
get_template_part(
  'template-parts/partials/products/archive-detail/archive-filter'
);

// Collection All
get_template_part('template-parts/partials/products/archive-detail/collection', 'all'); 


// Collection Banner
get_template_part(
  'template-parts/partials/products/archive-detail/collection', 'banner',
  ['content' => $group_archive['collection_content']]
);
?>


