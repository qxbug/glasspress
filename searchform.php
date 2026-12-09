<?php if (!defined('ABSPATH')) { exit; } ?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
  <input type="search" name="s" placeholder="搜索…" value="<?php echo esc_attr(get_search_query()); ?>" aria-label="搜索">
  <button type="submit">搜索</button>
</form>
