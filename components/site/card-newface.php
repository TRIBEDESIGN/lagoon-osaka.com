<?php
// 新人カード（TOP・新人情報で共通）　使う変数：$g（lg_newfaces() の要素）
?>
<article class="nfc">
  <a class="nfc__ph" href="#" data-login="locked"><img src="<?php echo lg_img($path, $g['img']); ?>" alt="<?php echo lg_h($g['name']); ?>" width="218" height="287" loading="lazy"></a>
  <div class="nfc__body">
    <p class="nfc__joined">JOINED <?php echo $g['joined']; ?></p>
    <h3 class="nfc__name"><?php echo lg_h($g['name']); ?><small>(<?php echo lg_h($g['age']); ?>)</small></h3>
    <p class="nfc__size"><?php echo lg_h(lg_size($g)); ?></p>
    <div class="tags"><span><?php echo lg_h($g['tag1']); ?></span><span><?php echo lg_h($g['tag2']); ?></span></div>
    <p class="nfc__desc"><?php echo lg_h(lg_plain(isset($g['description']) ? $g['description'] : '')); ?></p>
    <p class="nfc__fee">指名料<b>¥<?php echo number_format((int) $g['reserve']); ?></b></p>
  </div>
</article>
