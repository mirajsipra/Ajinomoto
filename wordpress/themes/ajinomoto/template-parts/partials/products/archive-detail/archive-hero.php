<?php extract($args['content']); ?>

<?php if ($type === 'banner'): ?>
<section class="hero-brand">
    <div class="hero-brand-wrapper">
        <?php
        if ($banner_image) {
            echo '<div class="hero-image">' . wp_get_attachment_image($banner_image, 'full', false, ['class' => 'full']) . '</div>';
        }

        if ($title || $description || $button) {
            echo '<div class="hero-caption"><div class="container"><div class="content-block text-white">';
            if ($title) {
                echo '<h2>' . $title . '</h2>';
            }
            if ($description) {
                echo '<p>' . $description . '</p>';
            }
            if ($button) {
                echo '<div class="btn-wrapper">';
                $target = ($button['target']) ? 'target="_blank"' : '';
                echo '<a href="' . $button['url'] . '" class="btn btn-white" ' . $target . '>' . $button['title'] . '</a>';
                echo '</div>';
            }
            echo '</div></div></div>';
        }

        ?>
    </div>
</section>

<?php elseif ($type === 'simple'): ?>
    <!-- Code for the simple type -->
    <section class="main-title">
        <div class="container">
            <?php if ($title): ?>
                <div class="title-block text-center mx-auto">
                    <h2>
                        <?php echo $title; ?>
                    </h2>
                </div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>