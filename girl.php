<?php
$path = './';
$title = '女の子一覧';
$templete = 'girl';
$pageEn = "Girl's";
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// ページネーション（従来どおり1ページ16人・?page=N）
$pg = lg_paginate(count($girls), 16);
$displayGirls = array_slice($girls, $pg['offset'], 16);
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <p class="count"><b><?php echo count($girls); ?></b>名在籍<?php if ($pg['pages'] > 1): ?>　<span><?php echo $pg['current']; ?> / <?php echo $pg['pages']; ?> ページ</span><?php endif; ?></p>
      <ul class="cards">
        <?php $cardTime = false; foreach ($displayGirls as $i => $g) include $path . 'components/site/card-girl.php'; ?>
      </ul>
      <?php $pgPrev = '前の女の子へ'; $pgNext = '次の女の子へ'; include $path . 'components/site/pagination.php'; ?>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
