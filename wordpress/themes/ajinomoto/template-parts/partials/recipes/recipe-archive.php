<?

$group_archive = get_field('group_recipe_archive', 'option');

// Hero
get_template_part(
  'template-parts/partials/recipes/archive-detail/archive', 'hero',
  ['content' => $group_archive['hero']]
);

get_template_part(
  'template-parts/partials/recipes/archive-detail/recipe', 'filter',
);

get_template_part(
  'template-parts/partials/recipes/archive-detail/recipe', 'post',
);


// Content Wiith Image
get_template_part(
  'template-parts/partials/recipes/archive-detail/collection', 'banner',
  ['content' => $group_archive['content_with_image']]
);




?>

