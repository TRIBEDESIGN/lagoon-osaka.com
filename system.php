<?php
$path = './';
$title = 'コースシステム';
$templete = 'system';
$pageEn = 'System';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// 料金（従来の内容のまま）
$courses = [['60', '22,000'], ['80', '26,000'], ['100', '30,000'], ['120', '34,000']];
$fees = [['入会金', '1,000'], ['パネル指名料', '1,000'], ['本指名料', '2,000'], ['特別指名料', '1,000〜5,000']];
$options = [
    ['パンスト破り', '1,000'], ['パンスト素股', '1,000'], ['ピンクローター', '1,000'],
    ['生パンティ', '1,500'], ['即尺', '3,000'], ['顔射', '3,000'],
    ['電マ', '3,000'], ['オナニー鑑賞', '3,000'], ['バイブレーター', '5,000'],
];
$rules = [
    '18歳未満の方（高校生の方）',
    '本番行為の強要・交渉・行為・要求、又はそれに準ずる発言。<br>サービス内容以外の強要。',
    '違法ドラッグまたは薬物乱用者<br>※発覚した場合は行政指導により所轄警察署に通報します。',
    'スカウト行為や発言等（罰金100万円）',
    'コンパニオンへの暴力行為、又は嫌がる行為。',
    'カメラや携帯電話やレコードなどの機器で撮影・録音・盗聴される方（罰金100万円～）',
    '不衛生な場所及びお風呂、シャワーをご利用出来ない部屋でのご利用。',
    'コンパニオンへのストーカー行為、それに準ずる行為。',
    '当店を媒介しないコンパニオンへの勧誘、お誘いをされた場合。',
    'お客様の所有するプレイ道具等を使用する行為。',
    '性病の方もしくはその疑いのある方。',
    'ご利用時間終了になってもコンパニオンを拘束、及びそれに準ずる行為。',
    '泥酔者・暴力団関係者またはそれに準ずる方。',
    '過度の指入れなど乱暴な扱いをされる方、女性が怖がるような暴言を吐かれる方。',
];
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <!-- コース料金：大きく横並び -->
      <div class="sys__block" data-reveal>
        <h3 class="sys__h"><span>COURSE</span>コース料金</h3>
        <dl class="sys__course">
          <?php foreach ($courses as $c): ?>
          <div><dt><?php echo $c[0]; ?><small>min</small></dt><dd><?php echo $c[1]; ?><small>円</small></dd></div>
          <?php endforeach; ?>
        </dl>
      </div>

      <div class="sys__cols">
        <div class="sys__block" data-reveal>
          <h3 class="sys__h"><span>FEE</span>入会金・指名料</h3>
          <dl class="sys__table">
            <?php foreach ($fees as $f): ?>
            <div><dt><?php echo $f[0]; ?></dt><dd><?php echo $f[1]; ?><small>円</small></dd></div>
            <?php endforeach; ?>
          </dl>
          <div class="sys__card">
            <p>対応カード</p>
            <img src="<?php echo $path; ?>assets/img/card.png" alt="対応カード" width="264" height="28" loading="lazy">
          </div>
        </div>
        <div class="sys__block" data-reveal style="--d:.06s">
          <h3 class="sys__h"><span>OPTION</span>オプション料金</h3>
          <dl class="sys__table sys__table--2col">
            <?php foreach ($options as $o): ?>
            <div><dt><?php echo $o[0]; ?></dt><dd><?php echo $o[1]; ?><small>円</small></dd></div>
            <?php endforeach; ?>
          </dl>
        </div>
      </div>

      <!-- ご利用をお断りする方（従来の文言のまま） -->
      <div class="sys__rules" data-reveal>
        <h3 class="sys__h"><span>NOTICE</span>以下に該当する方のご利用は固くお断りいたします。</h3>
        <p>当店は無店舗型風俗特殊営業届け出済み店です。<br>お客様に安心してご利用頂けるよう親切かつ健全、安全な営業を心がけております。<br>従って以下の注意項目、禁止事項をお守り頂けないお客様のご利用はご遠慮願います。</p>
        <ul>
          <?php foreach ($rules as $r): ?>
          <li><?php echo $r; ?></li>
          <?php endforeach; ?>
        </ul>
        <p>上記項目をお守り頂けない方は公的機関に通報連絡致します。<br>ご利用頂けない方の今後のご利用はお断りさせて頂きます。</p>
      </div>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
