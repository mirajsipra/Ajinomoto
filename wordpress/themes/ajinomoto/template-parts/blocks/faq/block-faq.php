<?php
$blockRootClasses = 'block-accordion default-block-spacing ';

if (!empty($block['align'])) {
    $blockRootClasses .= ' align' . $block['align'];
}

require get_template_directory() . '/inc/block-start.php';
if (!$block_disabled && empty($block['data']['block_preview_img'])):

  if (!empty($block['data']['block_preview_img']))
    echo '<img src="' . get_template_directory_uri() . '/assets/img/block-preview/' . $block['data']['block_preview_img'] . '" alt="">';

    $parent_accordion_id = "accordionPoint--{$id}";
?>

<section class="faq-accordion">
    <div class="container">
        <div class="faq-accordion__blocks">
        <?php 
        $faqs = get_field('faqs'); 
        $counter = 1;
        $row_index = 1;

        if ($faqs) :
          foreach ($faqs as $faq) :
          $accordion_id = "faqAccordion-{$row_index}";

        ?>
            <div class="faq-accordion__blocks--inner">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="title-block mb-lg-0 mb-3">
                            <h3 class="font-retail font-medium"><?php echo esc_html($faq['heading']); ?></h3>
                        </div>

                        <?php 
                        if ($counter > 1 && $left_image = get_field('image_left')) {
                          echo '<div class="faq__pattern--left">';
                          echo wp_get_attachment_image($left_image, 'full', false, ['class' => 'full']);
                          echo '</div>';
                        }
                        ?>

                    </div>
                    <div class="col-lg-7">
                      <div class="accordion-faq-block">
                        <div class="accordion accordion-flush" id="<?php echo $accordion_id; ?>">
                        <?php 
                        $faq_items = $faq['faq_item'];

                        if ($faq_items) :
                            $active = false; 
                            
                            foreach ($faq_items as $faq_item) :
                                
                            if ($faq_item['active']) {
                                $active = true; 
                            }
                        ?>
                        <div class="accordion-item">
                            <div class="accordion-header" id="faqaccordion-<?php echo $counter; ?>">
                                <button class="accordion-button <?php echo $active ? '': 'collapsed'; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $counter; ?>" aria-expanded="<?php echo $active ? 'true' : 'false'; ?>" aria-controls="collapse-<?php echo $counter; ?>">
                                    <h4><?php echo esc_html($faq_item['question']); ?></h4>
                                </button>
                            </div>
                            <div id="collapse-<?php echo $counter; ?>" class="accordion-collapse collapse <?php echo $active ? 'show' : ''; ?>" aria-labelledby="faqaccordion-<?php echo $counter; ?>" data-bs-parent="#<?php echo $accordion_id; ?>">
                                <div class="accordion-body">
                                    <p><?php echo esc_html($faq_item['answer']); ?></p>
                                </div>
                            </div>
                        </div>
                        <?php
                            $counter++;
                            $active = false; 
                            endforeach;
                        endif;
                        ?>
                        </div>
                      </div>
                    </div>
                </div>
            </div>

        <?php
         $row_index++;
        endforeach;
        endif;
        ?>

        </div>
    </div>
    <?php 
    if ($image_right = get_field('image_right')) {
      echo '<div class="faq__pattern--right">';
      echo wp_get_attachment_image($image_right, 'full', false, ['class' => 'full']);
      echo '</div>';
    }
    ?>

</section>



<?php
 endif;
 require get_template_directory() . '/inc/block-end.php';
?>