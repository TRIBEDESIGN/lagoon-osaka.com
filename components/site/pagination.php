<?php
// ページ送り　使う変数：$pg（lg_paginate() の戻り値）、$pgPrev / $pgNext（ボタン文言）
if ($pg['pages'] > 1): ?>
<nav class="pager" aria-label="ページ送り">
  <?php if ($pg['current'] > 1): ?>
  <a class="pager__step" href="?page=<?php echo $pg['current'] - 1; ?>">← <?php echo $pgPrev; ?></a>
  <?php endif; ?>
  <ol class="pager__nums">
    <?php for ($p = 1; $p <= $pg['pages']; $p++): ?>
    <li><a href="?page=<?php echo $p; ?>"<?php if ($p === $pg['current']) echo ' aria-current="page"'; ?>><?php echo $p; ?></a></li>
    <?php endfor; ?>
  </ol>
  <?php if ($pg['current'] < $pg['pages']): ?>
  <a class="pager__step" href="?page=<?php echo $pg['current'] + 1; ?>"><?php echo $pgNext; ?> →</a>
  <?php endif; ?>
</nav>
<?php endif; ?>
