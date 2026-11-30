<?php // サイト共通フッター（リニューアル版）（$navItems / $recruitItems は components/site/header.php で定義） ?>
<footer class="ft">
  <div class="wrap">
    <div class="grid12 ft__grid">
      <div class="ft__brand">
        <img src="<?php echo $path; ?>assets/img/logo-stack.png" alt="La Goon ～出逢って5秒で恋する予感～" width="270" height="69" loading="lazy">
        <p>大阪・素人専門ホテルヘルス&amp;デリバリーヘルス ラ・グーン</p>
        <a class="ft__tel" href="tel:0120-947-854"><b>0120-947-854</b><small>24時間営業 ／ 梅田・日本橋・難波・天王寺・京橋・谷九</small></a>
      </div>
      <div class="ft__col ft__nav">
        <h4>MENU</h4>
        <ul>
          <?php foreach ($navItems as $n): ?>
          <li><a href="<?php echo $n['href']; ?>"><?php echo $n['ja']; ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="ft__col ft__rec">
        <h4>RECRUIT</h4>
        <?php foreach ($recruitItems as $r): ?>
        <a href="<?php echo $r['href']; ?>" target="_blank" rel="noopener"><?php echo $r['ja']; ?></a>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="ft__bottom">
      <div class="ft__banners">
        <a rel="nofollow noopener" href="https://mens-qzin.jp/" target="_blank"><img src="https://mens-qzin.jp/assets/img/entry/pc/link/mens200_40.png" width="200" height="40" alt="稼げる男性高収入求人・アルバイトはメンズバニラ" loading="lazy"></a>
        <a rel="nofollow noopener" href="https://kansai.qzin.jp/lagoonk/?v=official" target="_blank"><img src="https://ad.qzin.jp/img/vanilla468-60.gif" width="468" height="60" alt="ラグーンで稼ぐならバニラ求人" loading="lazy"></a>
      </div>
      <p class="ft__copy">© La Goon All Rights Reserved.</p>
    </div>
  </div>
</footer>

<!-- SP固定ナビ：電話・本日出勤・女の子・メニュー -->
<nav class="spnav" aria-label="スマートフォン用ナビゲーション">
  <a class="is-tel" href="tel:0120-947-854"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>電話する</a>
  <a href="<?php echo $path; ?>schedule.php"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg>本日出勤</a>
  <a href="<?php echo $path; ?>girl.php"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>女の子</a>
  <button type="button" data-menu-open aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>メニュー</button>
</nav>

</body>

</html>
