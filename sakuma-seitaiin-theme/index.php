<?php get_header(); ?>

<!-- Main Content Fallback -->
<main class="container">
  <h1>Welcome to Sakuma Seitaiin</h1>
  <p>This is the default index template via WordPress theme.</p>
  
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article>
        <h2><?php the_title(); ?></h2>
        <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>

</main>

<?php get_footer(); ?>
