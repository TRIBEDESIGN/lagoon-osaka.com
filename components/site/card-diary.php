<?php
// 写メ日記カード（TOP・写メ日記で共通）
// 使う変数：$d（lg_diaries() の要素）、$i（並び順）
//          $diaryFull … true：本文を全文表示（写メ日記ページ）／false：カード全体が写メ日記ページへのリンク（TOP）
// 会員限定（secret）の写メは、従来どおりクリックでログインモーダルを表示
$diaryDate = preg_replace('/(\d+)年(\d+)月(\d+)日/u', '$1.$2.$3', $d['date']);
$diaryFull = !empty($diaryFull);
$lock = $d['secret'] ? ' data-login="locked"' : '';
?>
<?php if ($diaryFull): ?>
<article class="dc dc--full" data-reveal style="--d:<?php echo ($i % 3) * 0.05; ?>s">
  <?php if ($d['secret']): ?><a class="dc__ph" href="#" data-login="locked"><?php else: ?><div class="dc__ph"><?php endif; ?>
    <img src="<?php echo lg_img($path, $d['img']); ?>" alt="<?php echo lg_h($d['name']); ?>の写メ日記" loading="lazy">
    <?php if ($d['secret']): ?><span class="dc__lock">会員限定</span><?php endif; ?>
  <?php echo $d['secret'] ? '</a>' : '</div>'; ?>
  <div class="dc__body">
    <p class="dc__meta"><b><?php echo lg_h($d['name']); ?></b><span><?php echo lg_h($diaryDate); ?></span></p>
    <p class="dc__full"><?php echo $d['html']; ?></p>
  </div>
</article>
<?php else: ?>
<a class="dc" href="<?php echo $path; ?>diary.php"<?php echo $lock; ?> data-reveal style="--d:<?php echo ($i % 4) * 0.05; ?>s">
  <div class="dc__ph">
    <img src="<?php echo lg_img($path, $d['img']); ?>" alt="<?php echo lg_h($d['name']); ?>の写メ日記" loading="lazy">
    <?php if ($d['secret']): ?><span class="dc__lock">会員限定</span><?php endif; ?>
  </div>
  <div class="dc__body">
    <p class="dc__meta"><b><?php echo lg_h($d['name']); ?></b><span><?php echo lg_h($diaryDate); ?></span></p>
    <h3 class="dc__title"><?php echo lg_h($d['title']); ?></h3>
    <p class="dc__text"><?php echo lg_h($d['text']); ?></p>
  </div>
</a>
<?php endif; ?>
