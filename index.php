<?php
session_start();

$path = './';
$title = 'La Goon';
$templete = 'top';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// イベントバナーは hooks/events.php で管理（イベントページと共通）

$todayGirls = lg_today_girls($girls, 10);
$newfaces = lg_newfaces($girls);
$diaryList = lg_diaries($diarys, 8);
$newsList = lg_build_news($news, $newfaces, $newsLimit, $newsNewfaceLimit);

// スライダーは左右に前後のバナーを見せる無限ループ。そのため2枚以上のときは前後に複製を並べる
$evCount = count($events);
$evCopies = $evCount > 1 ? 3 : 1;
?>

<main class="top">

  <!-- MAIN VISUAL：中央に大きく、左右に前後のバナーが見えるスライダー。背景は表示中バナーのぼかし -->
  <section class="mv" aria-label="イベント">
    <div class="mv__stage" id="evSlider" data-count-real="<?php echo $evCount; ?>">
      <div class="mv__bg" aria-hidden="true">
        <?php foreach ($events as $i => $ev): ?>
        <img src="<?php echo lg_img($path, $ev['img']); ?>" alt=""<?php if ($i === 0) echo ' class="is-active"'; ?>>
        <?php endforeach; ?>
      </div>
      <div class="ev__viewport" data-reveal>
        <div class="ev__track" data-track>
          <?php for ($c = 0; $c < $evCopies; $c++): ?>
          <?php foreach ($events as $i => $ev): $isClone = $evCopies > 1 && $c !== 1; ?>
          <div class="ev__slide"<?php if ($isClone) echo ' aria-hidden="true"'; ?>>
            <a href="<?php echo $path; ?>event.php"<?php if ($isClone) echo ' tabindex="-1"'; ?>>
              <div class="ev__img"><img src="<?php echo lg_img($path, $ev['img']); ?>" alt="<?php echo $isClone ? '' : lg_h($ev['alt']); ?>" width="1600" height="900"></div>
            </a>
          </div>
          <?php endforeach; ?>
          <?php endfor; ?>
        </div>
      </div>
      <div class="mv__inner">
        <div class="ev__bar">
          <h2 class="ev__label">EVENT</h2>
          <span class="ev__count" data-count></span>
          <div class="ev__ctrl"><button type="button" data-prev aria-label="前のイベント">←</button><button type="button" data-next aria-label="次のイベント">→</button></div>
        </div>
      </div>
    </div>
  </section>

  <!-- LATEST NEWS -->
  <section class="news" id="news">
    <div class="wrap grid12 news__grid">
      <div class="sh" data-reveal>
        <div class="sh__title"><h2 class="sh__en">Latest<br>News</h2><span class="sh__ja">新着情報</span></div>
      </div>
      <ul class="news__list" data-reveal style="--d:.08s">
        <?php foreach ($newsList as $n): ?>
        <li class="news__item">
          <a href="<?php echo $path . $n['link']; ?>">
            <time class="news__date" datetime="<?php echo date('c', $n['ts']); ?>"><?php echo date('Y.m.d H:i', $n['ts']); ?></time>
            <span class="news__cat is-<?php echo lg_h($n['category']); ?>"><?php echo $newsCategories[$n['category']]; ?></span>
            <span class="news__title"><?php echo lg_h($n['title']); ?></span>
            <span class="news__arrow">→</span>
          </a>
        </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- TODAY'S SCHEDULE：均等グリッド（PC5列 / 4列 / TB3列 / SP2列） -->
  <section class="sched" id="schedule">
    <div class="wrap">
      <div class="sh" data-reveal>
        <div class="sh__title"><h2 class="sh__en">Today's Schedule</h2><span class="sh__ja">本日の出勤</span></div>
        <div class="sh__meta">
          <div class="sched__date"><b><?php echo date('n/j'); ?></b><span><?php echo strtoupper(date('D')); ?></span></div>
        </div>
      </div>
      <?php if ($todayGirls): ?>
      <ul class="cards">
        <?php $cardTime = true; foreach ($todayGirls as $i => $g) include $path . 'components/site/card-girl.php'; ?>
      </ul>
      <?php else: ?>
      <p class="empty">本日の出勤情報は準備中です。お電話でお問い合わせください。</p>
      <?php endif; ?>
      <div class="sched__foot"><a class="btn btn--pink btn--wide" href="<?php echo $path; ?>schedule.php">出勤情報をすべて見る</a></div>
    </div>
  </section>

  <!-- NEW FACE：面の色を変え、横長カード＋紹介文で出勤と差別化 -->
  <section class="nf" id="newface">
    <div class="wrap nf__head">
      <div class="sh" data-reveal>
        <div class="sh__title">
          <h2 class="sh__en">New Face</h2><span class="sh__ja">新人情報</span>
          <p class="nf__lead">業界未経験の素人の女の子が続々入店中。</p>
        </div>
      </div>
      <div class="arrows" id="nfArrows"><button type="button" data-prev aria-label="前へ">←</button><button type="button" data-next aria-label="次へ">→</button></div>
    </div>
    <div class="nf__track no-bar" id="nfTrack">
      <?php foreach ($newfaces as $g) include $path . 'components/site/card-newface.php'; ?>
    </div>
    <div class="wrap nf__foot"><a class="more" href="<?php echo $path; ?>newface.php">View all <small>新人一覧</small></a></div>
  </section>

  <!-- PHOTO DIARY：4列グリッド（SPは横スクロール） -->
  <section class="diary" id="diary">
    <div class="wrap">
      <div class="sh" data-reveal>
        <div class="sh__title"><h2 class="sh__en">Photo Diary</h2><span class="sh__ja">写メ日記</span></div>
        <a class="more" href="<?php echo $path; ?>diary.php">View all <small>写メ日記一覧</small></a>
      </div>
      <div class="diary__grid no-bar">
        <?php foreach ($diaryList as $i => $d) include $path . 'components/site/card-diary.php'; ?>
      </div>
    </div>
  </section>

</main>

<?php include $path . 'components/site/footer.php'; ?>
