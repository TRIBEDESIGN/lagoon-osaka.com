<?php
session_start();

$path = './';
$title = '写メ日記';
$templete = 'diary';
$pageEn = 'Photo Diary';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// 並び順・投稿日時はTOPと共通（セッションで3時間ごとにシャッフル）。従来どおり1ページ9件
$allDiaries = lg_diaries($diarys);
$pg = lg_paginate(count($allDiaries), 9);
$pageDiaries = array_slice($allDiaries, $pg['offset'], 9);
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <div class="diary__grid diary__grid--page">
        <?php $diaryFull = true; foreach ($pageDiaries as $i => $d) include $path . 'components/site/card-diary.php'; ?>
      </div>
      <?php $pgPrev = '前のページ'; $pgNext = '次のページ'; include $path . 'components/site/pagination.php'; ?>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
