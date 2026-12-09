<?php
if (!defined('ABSPATH')) { exit; }
if (post_password_required()) { return; }
?>
<section class="comments glass">
  <?php if (have_comments()) : ?>
    <h3><?php echo esc_html(get_comments_number()); ?> 条评论</h3>
    <ol class="comment-list">
      <?php
      wp_list_comments(array(
          'style'       => 'ol',
          'short_ping'  => true,
          'avatar_size' => 0,
      ));
      ?>
    </ol>
    <?php the_comments_pagination(array('prev_text' => '← 更早', 'next_text' => '更新 →')); ?>
  <?php endif; ?>

  <?php
  comment_form(array(
      'title_reply'  => '留下评论',
      'label_submit' => '发表评论',
  ));
  ?>
</section>
