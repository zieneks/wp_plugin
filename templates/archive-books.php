<?php
get_header();
echo '<div class="books-archive">';
if (have_posts()) : while (have_posts()) : the_post(); ?>
    <div class="book-item">
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <p><?php the_field('author'); ?> (<?php the_field('year'); ?>)</p>
    </div>
<?php endwhile; endif;
echo '</div>';
get_footer();
