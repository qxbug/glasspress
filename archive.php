<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<section class="hero glass">
  <h1><?php the_archive_title(); ?></h1>
  <?php $desc = get_the_archive_description(); if ($desc) : ?>
    <p><?php echo wp_kses_post($desc); ?></p>
  <?php endif; ?>
</section>

<div class="layout">
  <div>
    <?php if (have_posts()) : ?>
      <div class="post-grid">
        <?php while (have_posts()) : the_post(); ?>
          <article class="post-card glass">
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
        <h1>这里还没有文章</h1>
        <p>换个分类看看，或者用搜索找一下。</p>
      </div>
    <?php endif; ?>
  </div>

  <?php get_sidebar(); ?>
</div>

<?php get_footer(); ?>
