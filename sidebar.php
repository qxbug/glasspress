<?php if (!defined('ABSPATH')) { exit; } ?>
<aside class="sidebar">
  <?php if (is_active_sidebar('sidebar-1')) : ?>
    <?php dynamic_sidebar('sidebar-1'); ?>
  <?php else : ?>
    <section class="widget glass">
      <h3>搜索</h3>
      <?php get_search_form(); ?>
    </section>
    <section class="widget glass">
      <h3>最新文章</h3>
      <ul>
        <?php wp_get_archives(array('type' => 'postbypost', 'limit' => 6)); ?>
      </ul>
    </section>
    <section class="widget glass">
      <h3>分类</h3>
      <ul>
        <?php wp_list_categories(array('title_li' => '', 'show_count' => true)); ?>
      </ul>
    </section>
  <?php endif; ?>
</aside>
