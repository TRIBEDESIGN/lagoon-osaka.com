<?php
$path = './';
$title = '新人情報';
$templete = 'newface';
$pageEn = 'New Face';
$pageLead = '業界未経験の素人の女の子が続々入店中。';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

$newfaces = lg_newfaces($girls);
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <div class="nf__grid">
        <?php foreach ($newfaces as $g) include $path . 'components/site/card-newface.php'; ?>
      </div>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
