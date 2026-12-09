<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<div class="layout">
  <div>
    <?php while (have_posts()) : the_post(); ?>
      <article class="article glass">
        <?php
        $cats = get_the_category();
        if ($cats) : ?>
          <span><a class="cat-tag" href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"><?php echo esc_html($cats[0]->name); ?></a></span>
        <?php endif; ?>
        <h1><?php the_title(); ?></h1>
        <div class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php the_author(); ?></div>
        <div class="entry-content">
          <?php the_content(); ?>
          <?php wp_link_pages(array('before' => '<p>页：', 'after' => '</p>')); ?>
        </div>
      </article>

      <nav class="post-nav">
        <?php previous_post_link('%link', '← 上一篇'); ?>
        <?php next_post_link('%link', '下一篇 →'); ?>
      </nav>
      <style>.post-nav a{background:var(--glass-bg);border:1px solid var(--glass-border);border-radius:999px;-webkit-backdrop-filter:blur(18px);backdrop-filter:blur(18px)}</style>

      <?php if (comments_open() || get_comments_number()) { comments_template(); } ?>
    <?php endwhile; ?>
  </div>

  <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
