<?php get_header(); ?>
<section class="hero-brand">
    <div class="hero-brand-wrapper">
        <div class="hero-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/brand-page.png" alt="">
        </div>
        <div class="hero-caption">
            <div class="container">
                <div class="content-block text-white">
                    <h1><?php single_term_title(); ?></h1>
                    
                    <div class="btn-wrapper">
                        <a href="#" class="btn btn-white">Get in Touch</a>
                        <a href="#" class="btn btn-outline-white">View Products</a>
                    </div>
                </div>
            </div>
        </div>
</section>
<section class="blog">
    <div class="container">
        <div class="title-block text-center mx-auto">
            <h2>
                <?php single_cat_title(); ?>
            </h2>
        </div>

        <?php
        echo '<div class="blog--isotope-wrapper">';

        // Post
        if (have_posts()):
            echo '<div class="blog-wrapper"><div class="grid">';
            while (have_posts()):
                the_post();

                echo '<div class="grid-item"><div class="blog-card"><div class="blog-card__inner">';

                // Feature Image
                if (has_post_thumbnail()) {
                    echo '<a href="' . get_the_permalink() . '">';
                    echo '<div class="image-wrapper"><div class="image-ratio image-ratio--square">';
                    echo wp_get_attachment_image(get_post_thumbnail_id(), 'full', '');
                    echo '</div></div>';
                    echo '</a>';
                  }

                // Card Meta
                echo '<div class="blog-card__meta">';
                echo '<h4 class="my-lg-4 py-lg-2 my-3 py-0"><a href="' . get_the_permalink() . '">' . get_the_title() . '</a></h4>';
                echo '<p">' . get_the_excerpt() . '</p>';

                // Button
                echo '<div class="btn-wrapper mt-lg-4 pt-lg-2 mt-4 pt-0">';
                echo '<a href="' . get_the_permalink() . '" class="btn btn-outline-secondary">' . __('Read More', 'ajinomoto') . '</a>';
                echo '</div>';
                echo '</div>';

                echo '</div></div></div>';


            endwhile;
            echo '</div></div>';
        else:
            ?>
            <p><?php _e('Sorry, no posts matched your criteria.'); ?></p>
        <?php endif;
        echo '</div>';
        ?>
    </div>
</section>

<?php
get_footer();