<?php
$path = './';
$title = 'アクセス';
$templete = 'access';
$pageEn = 'Access';
require $path . 'components/site/functions.php';
include $path . 'components/site/header.php';

// 待ち合わせエリア（地図・交通は従来の内容のまま）
$areas = [
    [
        'area' => '梅田エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d820.0456054348641!2d135.50344557926294!3d34.700578551350695!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e6ebace0b3b5%3A0x34dfac9283d58405!2z44CSNTMwLTAwNTYg5aSn6Ziq5bqc5aSn6Ziq5biC5YyX5Yy65YWO5oiR6YeO55S6!5e0!3m2!1sja!2sjp!4v1671789639336!5m2!1sja!2sjp',
        'access' => '交通：JR大阪駅・各線梅田駅下車 泉の広場M14番出口よりお電話下さい。',
    ],
    [
        'area' => '日本橋エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1640.7580250300157!2d135.50623460832972!3d34.6669230011548!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e7154cfc3f41%3A0x5c0cee8404463fb7!2z44CSNTQyLTAwNzMg5aSn6Ziq5bqc5aSn6Ziq5biC5Lit5aSu5Yy65pel5pys5qmL77yR5LiB55uu!5e0!3m2!1sja!2sjp!4v1671789727730!5m2!1sja!2sjp',
        'access' => '交通：地下鉄：千日前線・堺筋線日本橋駅下車8番出口よりお電話下さい。',
    ],
    [
        'area' => '難波エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1640.7976369776825!2d135.49830745832966!3d34.66492280120831!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e76cd845fd17%3A0xf0f4e0209c70d597!2z44CSNTU2LTAwMTEg5aSn6Ziq5bqc5aSn6Ziq5biC5rWq6YCf5Yy66Zuj5rOi5Lit77yR5LiB55uu!5e0!3m2!1sja!2sjp!4v1671789694148!5m2!1sja!2sjp',
        'access' => '交通：【地下鉄御堂筋線・難波駅7番出口】 【地下鉄四ッ橋線・難波駅31番出口】よりお電話下さい。',
    ],
    [
        'area' => '天王寺エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.1677244707253!2d135.50789406587458!3d34.65046689341346!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000ddf5cac0be5d%3A0xfd66a3c67e686556!2z44CSNTQzLTAwNjMg5aSn6Ziq5bqc5aSn6Ziq5biC5aSp546L5a-65Yy66Iy26Ie85bGx55S6!5e0!3m2!1sja!2sjp!4v1671789812149!5m2!1sja!2sjp',
        'access' => '交通：地下鉄：御堂筋線・谷町線「天王寺駅」あべちか6番出口よりお電話下さい。',
    ],
    [
        'area' => '京橋エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1640.1118604621392!2d135.5284511583298!3d34.69953675028395!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e12bd28a6a85%3A0x739e5c081154a63b!2z44CSNTM0LTAwMjQg5aSn6Ziq5bqc5aSn6Ziq5biC6YO95bO25Yy65p2x6YeO55Sw55S677yU5LiB55uu!5e0!3m2!1sja!2sjp!4v1671789781714!5m2!1sja!2sjp',
        'access' => '交通：【地下鉄：JR環状線・京橋駅北口】 【地下鉄鶴見緑地線・京橋駅3番出口京阪・京橋駅中央出口】 よりお電話下さい。',
    ],
    [
        'area' => '谷九エリア',
        'map' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1640.796286378259!2d135.51232085832973!3d34.66499100120647!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6000e74502132af5%3A0xe84975309801134d!2z44CSNTQzLTAwNzEg5aSn6Ziq5bqc5aSn6Ziq5biC5aSp546L5a-65Yy655Sf546J55S6!5e0!3m2!1sja!2sjp!4v1671789902501!5m2!1sja!2sjp',
        'access' => '交通：【大阪メトロ谷町線・谷町九丁目駅3番出口】よりお電話下さい。',
    ],
];
?>
<main class="sub">
  <?php include $path . 'components/site/page-head.php'; ?>

  <section class="sec">
    <div class="wrap">
      <div class="acc__intro" data-reveal>
        <div>
          <h3 class="acc__h">お客様へ</h3>
          <p>当店をご利用の際は下記のマップをご覧ください。わからないことがございましたらお気軽にお電話下さいませ。<br>キャスト・スタッフ一同お客様のご来店を心よりお待ち申し上げております。</p>
        </div>
        <a class="acc__tel" href="tel:0120-947-854"><small>TEL / 24時間営業</small><b>0120-947-854</b></a>
      </div>

      <nav class="acc__jump no-bar" aria-label="エリアを選択">
        <?php foreach ($areas as $i => $a): ?>
        <a href="#area<?php echo $i + 1; ?>"><?php echo lg_h($a['area']); ?></a>
        <?php endforeach; ?>
      </nav>

      <div class="acc__list">
        <?php foreach ($areas as $i => $a): ?>
        <article class="acc__item" id="area<?php echo $i + 1; ?>" data-reveal>
          <div class="acc__map"><iframe src="<?php echo lg_h($a['map']); ?>" title="<?php echo lg_h($a['area']); ?>の地図" width="560" height="390" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
          <div class="acc__body">
            <p class="acc__no">AREA <?php echo sprintf('%02d', $i + 1); ?></p>
            <h3 class="acc__name"><?php echo lg_h($a['area']); ?></h3>
            <p class="acc__text"><?php echo lg_h($a['access']); ?></p>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
</main>
<?php include $path . 'components/site/footer.php'; ?>
