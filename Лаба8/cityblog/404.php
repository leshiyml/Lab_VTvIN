<?php get_header(); ?>

  <main class="container content">
    <div class="left">
      <div class="post" style="text-align: center; padding: 40px 20px;">
        <h2 style="font-size: 36px; margin-bottom: 15px;">Ошибка 404</h2>
        <p style="margin-bottom: 20px;">К сожалению, такой страницы или маршрута не существует.</p>
        <a href="<?php echo home_url('/'); ?>" style="display: inline-block; background: #e67e22; color: white; padding: 10px 20px; text-decoration: none; border-radius: 4px;">Вернуться на главную</a>
      </div>
    </div>

    <?php get_sidebar(); ?>
  </main>

<?php get_footer(); ?>
