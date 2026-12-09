<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<div class="layout">
  <div>
    <?php while (have_posts()) : the_post(); ?>
      <article class="article glass">
        <h1><?php the_title(); ?></h1>
        <div class="entry-content">
          <?php the_content(); ?>
          <?php wp_link_pages(array('before' => '<p>页：', 'after' => '</p>')); ?>
        </div>
      </article>
      <?php if (comments_open() || get_comments_number()) { comments_template(); } ?>
    <?php endwhile; ?>
  </div>

  <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
