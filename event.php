<?php
$path = './';
$title = 'イベント';
$templete = 'event';
$pageEn = 'Event';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <div class="evlist">
        <?php foreach ($events as $i => $ev): ?>
        <article class="evitem" data-reveal>
          <div class="evitem__img"><img src="<?php echo lg_img($path, $ev['img']); ?>" alt="<?php echo lg_h($ev['alt']); ?>" width="1600" height="900"<?php if ($i > 0) echo ' loading="lazy"'; ?>></div>
          <div class="evitem__body">
            <p class="evitem__no">EVENT <?php echo sprintf('%02d', $i + 1); ?></p>
            <h3 class="evitem__title"><?php echo lg_h($ev['title']); ?></h3>
            <p class="evitem__lead"><?php echo lg_h($ev['lead']); ?></p>
            <?php if (!empty($ev['sub'])): ?><p class="evitem__sub"><?php echo lg_h($ev['sub']); ?></p><?php endif; ?>
            <?php if (!empty($ev['body'])): ?><p class="evitem__text"><?php echo lg_h($ev['body']); ?></p><?php endif; ?>          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
