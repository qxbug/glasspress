<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<?php if (is_home() && !is_paged()) : ?>
  <section class="hero glass">
    <h1><?php bloginfo('name'); ?></h1>
    <?php $desc = get_bloginfo('description'); if ($desc) : ?>
      <p><?php echo esc_html($desc); ?></p>
    <?php endif; ?>
  </section>
<?php endif; ?>

<div class="layout">
  <div>
    <?php if (have_posts()) : ?>
      <div class="post-grid">
        <?php while (have_posts()) : the_post(); ?>
          <article class="post-card glass">
            <?php
            $cats = get_the_category();
            if ($cats) : ?>
              <span><a class="cat-tag" href="<?php echo esc_url(get_category_link($cats[0]->term_id)); ?>"><?php echo esc_html($cats[0]->name); ?></a></span>
            <?php endif; ?>

            <?php if (has_post_thumbnail()) : ?>
              <a class="thumb" href="<?php the_permalink(); ?>"><?php the_post_thumbnail('medium_large'); ?></a>
            <?php endif; ?>

            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <div class="post-meta"><?php echo esc_html(get_the_date()); ?> · <?php the_author(); ?></div>
            <p class="excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
            <a class="read-more" href="<?php the_permalink(); ?>">继续阅读 →</a>
          </article>
        <?php endwhile; ?>
      </div>

      <nav class="pagination">
        <?php echo paginate_links(array('mid_size' => 1, 'prev_text' => '← 上一页', 'next_text' => '下一页 →')); ?>
      </nav>
    <?php else : ?>
      <div class="empty-card glass">
        <h1>还没有文章</h1>
        <p>去后台写第一篇吧。</p>
      </div>
    <?php endif; ?>
  </div>

  <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
