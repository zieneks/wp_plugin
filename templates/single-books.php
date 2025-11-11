<?php get_header(); ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm p-4">
        <h1 class="card-title text-center mb-4"><?php the_title(); ?></h1>

        <ul class="list-group list-group-flush mb-4">
          <li class="list-group-item"><strong>Autor:</strong> <?php the_field('author'); ?></li>
          <li class="list-group-item"><strong>Rok wydania:</strong> <?php the_field('year'); ?></li>
          <li class="list-group-item"><strong>Gatunek:</strong> <?php the_field('genre'); ?></li>
        </ul>

        <div class="card-text content">
          <?php the_content(); ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php get_footer(); ?>