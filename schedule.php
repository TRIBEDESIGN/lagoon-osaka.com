<?php
$path = './';
$title = '出勤情報';
$templete = 'schedule';
$pageEn = 'Schedule';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// 今日から7日分のタブ。女の子は1回だけ出力し、曜日の切り替えは data-days で行う
// （JSが無効でも今日の出勤は表示されるよう、今日以外は hidden で出力）
$week = lg_week();
$todayKey = $week[0]['key'];
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <div class="days no-bar" role="tablist" aria-label="日付を選択" data-days-tabs>
        <?php foreach ($week as $d): ?>
        <button type="button" role="tab" class="days__tab<?php if ($d['key'] === 'sat') echo ' is-sat'; elseif ($d['key'] === 'sun') echo ' is-sun'; ?>" data-day="<?php echo $d['key']; ?>" aria-selected="<?php echo $d['today'] ? 'true' : 'false'; ?>">
          <b><?php echo $d['md']; ?></b><span><?php echo $d['today'] ? '本日' : $d['dow']; ?></span>
        </button>
        <?php endforeach; ?>
      </div>

      <ul class="cards" data-days-list>
        <?php
        $cardTime = true;
        foreach ($girls as $i => $g) {
            $days = lg_work_days($g);
            if (!$days) continue;
            $cardAttrs = ' data-days="' . implode(' ', $days) . '"' . (in_array($todayKey, $days, true) ? '' : ' hidden');
            include $path . 'components/site/card-girl.php';
        }
        $cardAttrs = '';
        ?>
      </ul>
      <p class="empty" data-days-empty hidden>この日の出勤情報は準備中です。お電話でお問い合わせください。</p>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
