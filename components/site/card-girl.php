<?php
// 女の子カード（TOP・出勤情報・女の子一覧で共通）
// 使う変数：$g（女の子データ）、$i（並び順：表示アニメーションの遅延用）
//          $cardTime（true で出勤時間を表示）、$cardCols（1行の列数：遅延の計算用）
//          $cardAttrs（li に付ける追加属性。出勤情報の曜日切り替え用）
$cardCols = isset($cardCols) ? $cardCols : 5;
?>
<li class="card"<?php echo isset($cardAttrs) ? $cardAttrs : ''; ?> data-reveal style="--d:<?php echo ($i % $cardCols) * 0.05; ?>s">
  <a href="#" data-login="locked">
    <div class="card__ph">
      <img src="<?php echo lg_img($path, $g['img']); ?>" alt="<?php echo lg_h($g['name']); ?>" width="218" height="287" loading="lazy">
      <?php if ($g['newface']): ?><span class="card__new">NEW</span><?php endif; ?>
    </div>
    <?php if (!empty($cardTime)): ?><p class="card__time"><?php echo lg_h($g['time']); ?></p><?php endif; ?>
    <h3 class="card__name"><?php echo lg_h($g['name']); ?><small>(<?php echo lg_h($g['age']); ?>)</small></h3>
    <p class="card__size"><?php echo lg_h(lg_size($g)); ?></p>
    <div class="tags"><span><?php echo lg_h($g['tag1']); ?></span><span><?php echo lg_h($g['tag2']); ?></span></div>
    <?php if (empty($cardTime)): ?><p class="card__fee">指名料 <b>¥<?php echo number_format((int) $g['reserve']); ?></b></p><?php endif; ?>
  </a>
</li>
