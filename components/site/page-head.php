<?php
// 下層ページの見出し（パンくず＋英字タイトル＋日本語）　使う変数：$pageEn, $title, $pageLead（任意）
?>
<div class="pagehead">
  <div class="wrap">
    <nav class="pagehead__crumb" aria-label="パンくずリスト">
      <ol>
        <li><a href="<?php echo $path; ?>">TOP</a></li>
        <li aria-current="page"><?php echo lg_h($title); ?></li>
      </ol>
    </nav>
    <div class="pagehead__title">
      <p class="pagehead__en" aria-hidden="true"><?php echo lg_h($pageEn); ?></p>
      <h2 class="pagehead__ja"><?php echo lg_h($title); ?></h2>
    </div>
    <?php if (!empty($pageLead)): ?><p class="pagehead__lead"><?php echo $pageLead; ?></p><?php endif; ?>
  </div>
</div>
