<?php

class Header_Nav_Menu extends Walker_Nav_Menu {
    private $parent_url = '';
    private $parent_title = '';
    private $submenu_item_count = 0;

    // Add custom CSS classes to the sub-menu ul element
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);

        $nav_title = strtolower($this->parent_title);

        $output .= "\n$indent<div class=\"dropdown-menu mega-menu mega-menu--{$nav_title} bg-light\"><div class=\"container\"><div class=\"row gy-4 gx-3 g-lg-4\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        if ($depth === 0) {
            // Top-level menu item
            $this->parent_url = esc_attr($item->url);
            $this->parent_title = esc_attr($item->title);
            $output .= '<li class="nav-item dropdown position-static">';
            $output .= '<a class="nav-link dropdown-toggle" href="' . esc_attr($item->url) . '" type="button" data-bs-toggle="dropdown" aria-expanded="false">' . esc_html($item->title) . '</a>';
        } else {
            // Sub-menu item
            $this->submenu_item_count++;
            $item_image = get_field('menu_item_image', $item);
            $image_id = wp_get_attachment_image($item_image, 'full', false, array('class' => 'full'));
            $image_url = preg_replace('/(width|height)=\"\d*\"\s/', '', $image_id);

            $output .= '<div class="col-lg-2 col-6">';

            if ($image_url) {
                $output .= '<a href="' . esc_attr($item->url) . '" class="mega-menu__card d-block h-auto">';
                $output .= '<div class="mega-menu__card__inner bg-white mb-3">';
                $output .= '<div class="image-ratio image-ratio--square">';
                $output .= $image_url;
                $output .= '</div>';
                $output .= '</div>';
            }

            $output .= '<p class="pt-1">' . esc_html($item->title) . '</p>';
            $output .= '</a>';
            $output .= '</div>';
        }
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</li>';
        }
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        if ($depth === 0) {
            $output .= '</div>';
            
            if ($this->submenu_item_count > 4 ) {
                $output .= <<<HTML
                <div class="btn-wrapper text-center text-lg-start mt-5">
                    <a href="{$this->parent_url}" class="btn btn-secondary">
                        View All {$this->parent_title}
                    </a>
                </div>
               HTML;
            }
            
            $output .= '</div></div>';
            $this->submenu_item_count = 0;
        }
    }
    
}

