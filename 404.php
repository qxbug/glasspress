<?php if (!defined('ABSPATH')) { exit; } ?>
<?php get_header(); ?>

<div class="empty-card glass">
  <h1>404 · 页面不见了</h1>
  <p>你要找的页面可能被移动或删除了。</p>
  <p><a href="<?php echo esc_url(home_url('/')); ?>">← 回到首页</a></p>
  <div style="max-width:420px;margin:22px auto 0;"><?php get_search_form(); ?></div>
</div>

<?php get_footer(); ?>
