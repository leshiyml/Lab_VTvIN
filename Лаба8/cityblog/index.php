<?php get_header(); ?>

  <main class="container content">
    <div class="left">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <div class="post">
          <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail('large'); ?>
          <?php endif; ?>
          <h2><a href="<?php the_permalink(); ?>" style="text-decoration: none; color: inherit;"><?php the_title(); ?></a></h2>
          <?php the_content(); ?>
        </div>
      <?php endwhile; else : ?>
        <div class="post">
          <h2>Записей пока нет</h2>
          <p>Добавьте первую статью в панели управления WordPress.</p>
        </div>
      <?php endif; ?>
    </div>

    <?php get_sidebar(); ?>
  </main>

<?php get_footer(); ?>
