<?php
// サイト共通ヘッダー（リニューアル版）
$navItems = [
    ['href' => $path, 'ja' => 'トップ', 'en' => 'TOP', 'key' => 'top'],
    ['href' => $path . 'girl.php', 'ja' => '女の子一覧', 'en' => "GIRL'S", 'key' => 'girl'],
    ['href' => $path . 'schedule.php', 'ja' => '出勤情報', 'en' => 'SCHEDULE', 'key' => 'schedule'],
    ['href' => $path . 'newface.php', 'ja' => '新人情報', 'en' => 'NEW FACE', 'key' => 'newface'],
    ['href' => $path . 'diary.php', 'ja' => '写メ日記', 'en' => 'PHOTO DIARY', 'key' => 'diary'],
    ['href' => $path . 'event.php', 'ja' => 'イベント', 'en' => 'EVENT', 'key' => 'event'],
    ['href' => $path . 'access.php', 'ja' => 'アクセス', 'en' => 'ACCESS', 'key' => 'access'],
    ['href' => $path . 'system.php', 'ja' => 'システム', 'en' => 'SYSTEM', 'key' => 'system'],
];
$recruitItems = [
    ['href' => $path . 'recruit/', 'ja' => '女性求人サイト'],
    ['href' => $path . 'staff-recruit/', 'ja' => 'スタッフ求人サイト'],
];
$cssVer = @filemtime(__DIR__ . '/../../assets/css/site.css');
$jsVer = @filemtime(__DIR__ . '/../../assets/js/site.js');
// canonical：TOPは「/」、下層は「/ファイル名」
$canonical = $templete === 'top' ? '/' : '/' . basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="ja">

<head>
  <meta name="google-site-verification" content="" />
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $title; ?> | La Goon ～出会って5秒で恋する予感～の公式WEBサイト</title>

  <!-- SEO設定 -->
  <meta name="description" content="大阪・素人専門ホテルヘルス&デリバリーヘルス　ラ・グーン" />
  <link rel="canonical" href="<?php echo $canonical; ?>" />
  <meta property="og:locale" content="ja_JP" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="La Goon" />
  <meta property="og:description" content="大阪・素人専門ホテルヘルス&デリバリーヘルス　ラ・グーン" />
  <meta property="og:url" content="<?php echo $canonical; ?>" />
  <meta property="og:site_name" content="La Goon" />
  <meta property="og:image" content="<?php echo $path; ?>assets/img/OGP.png" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:image:type" content="image/png" />
  <meta name="twitter:card" content="summary_large_image" />
  <link rel="icon" href="<?php echo $path; ?>assets/img/favicon.png" />
  <script>document.documentElement.classList.add('js');</script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500;600&family=Noto+Sans+JP:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo $path; ?>assets/css/site.css?v=<?php echo $cssVer; ?>">

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-PB3WM1L4E8"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-PB3WM1L4E8');
  </script>
  <script src="<?php echo $path; ?>assets/js/site.js?v=<?php echo $jsVer; ?>" defer></script>
</head>

<body class="lg">
  <header class="hd" id="hd">
    <div class="wrap">
      <h1 class="hd__seo">大阪・素人専門ホテルヘルス&amp;デリバリーヘルス　ラ・グーン</h1>
      <div class="hd__bar">
        <a class="hd__logo" href="<?php echo $path; ?>"><img src="<?php echo $path; ?>assets/img/logo-stack.png" alt="La Goon ～出逢って5秒で恋する予感～" width="270" height="69"></a>
        <nav class="hd__nav" aria-label="グローバルナビゲーション">
          <ul>
            <?php foreach ($navItems as $n): ?>
            <li><a href="<?php echo $n['href']; ?>"<?php if ($templete === $n['key']) echo ' aria-current="page"'; ?>><?php echo $n['ja']; ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
        <a class="hd__tel" href="tel:0120-947-854"><b>0120-947-854</b><small>24時間営業</small></a>
        <div class="hd__acts">
          <a class="btn btn--line" href="#" data-login="login">会員ログイン</a>
          <a class="btn btn--pink" href="#" data-login="register">新規登録</a>
        </div>
        <button class="hd__menu" type="button" data-menu-open aria-label="メニュー" aria-expanded="false"><span></span><span></span><span></span></button>
      </div>
    </div>
  </header>

  <div class="drawer" data-menu role="dialog" aria-label="メニュー">
    <button class="drawer__close" type="button" data-menu-close aria-label="閉じる">×</button>
    <ul>
      <?php foreach ($navItems as $n): ?>
      <li><a href="<?php echo $n['href']; ?>"><?php echo $n['ja']; ?><small><?php echo $n['en']; ?></small></a></li>
      <?php endforeach; ?>
    </ul>
    <div class="drawer__acts"><a class="btn btn--line" href="#" data-login="login">会員ログイン</a><a class="btn btn--pink" href="#" data-login="register">新規登録</a></div>
    <div class="drawer__rec">
      <?php foreach ($recruitItems as $r): ?>
      <a href="<?php echo $r['href']; ?>" target="_blank" rel="noopener"><?php echo $r['ja']; ?> ↗</a>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- 会員ログイン／新規登録／パスワード再設定
       data-login="login|register|forgot|locked" で開く画面を切り替え（locked は会員限定コンテンツからの誘導）
       送信処理（サーバー側）は従来どおり未実装。入力チェック後は失敗メッセージを表示する -->
  <div class="lg-modal" data-login-modal role="dialog" aria-modal="true" aria-labelledby="lgTitle" hidden>
    <div class="lg-modal__box">
      <button class="lg-modal__close" type="button" data-login-close aria-label="閉じる"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg></button>

      <div class="lg-modal__head">
        <img src="<?php echo $path; ?>assets/img/logo-stack.png" alt="La Goon" width="270" height="69">
        <p class="lg-modal__en">MEMBER'S</p>
        <h2 class="lg-modal__title" id="lgTitle">会員様ログイン</h2>
      </div>

      <!-- 会員限定コンテンツからの誘導 -->
      <p class="lg-modal__lock" data-lm-lock hidden><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><rect x="5" y="11" width="14" height="9" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M8 11V8a4 4 0 0 1 8 0v3" fill="none" stroke="currentColor" stroke-width="1.6"/></svg>写真・プロフィールの閲覧は会員様限定です。ログインまたは無料の会員登録をお願いします。</p>

      <div class="lg-modal__tabs" role="tablist" data-lm-tabs>
        <button type="button" role="tab" id="lmTabLogin" aria-controls="lmLogin" data-lm-tab="login">ログイン</button>
        <button type="button" role="tab" id="lmTabRegister" aria-controls="lmRegister" data-lm-tab="register">新規会員登録<small>無料</small></button>
      </div>

      <!-- ログイン -->
      <form class="lm-form" id="lmLogin" role="tabpanel" aria-labelledby="lmTabLogin" data-lm-view="login" novalidate>
        <div class="lm-field">
          <label for="lgId">メールアドレス または 会員ID</label>
          <input id="lgId" type="text" name="email" autocomplete="username" required data-msg="メールアドレスまたは会員IDを入力してください">
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <div class="lm-field">
          <label for="lgPw">パスワード</label>
          <div class="lm-pw">
            <input id="lgPw" type="password" name="password" autocomplete="current-password" required data-msg="パスワードを入力してください">
            <button type="button" class="lm-pw__toggle" data-lm-pw aria-label="パスワードを表示" aria-pressed="false">表示</button>
          </div>
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <div class="lm-row">
          <label class="lm-check"><input type="checkbox" name="remember" checked><span>ログイン状態を保持する</span></label>
          <a href="#" data-lm-go="forgot">パスワードをお忘れの方</a>
        </div>
        <p class="lm-notice" data-lm-notice role="alert" hidden></p>
        <button class="lm-submit" type="submit"><span>ログイン</span></button>
        <p class="lm-switch">アカウントをお持ちでない方は <a href="#" data-lm-go="register">新規会員登録（無料）</a></p>
      </form>

      <!-- 新規会員登録 -->
      <form class="lm-form" id="lmRegister" role="tabpanel" aria-labelledby="lmTabRegister" data-lm-view="register" novalidate hidden>
        <div class="lm-field">
          <label for="lgRegName">ニックネーム</label>
          <input id="lgRegName" type="text" name="nickname" autocomplete="nickname" maxlength="20" required data-msg="ニックネームを入力してください">
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <div class="lm-field">
          <label for="lgRegMail">メールアドレス</label>
          <input id="lgRegMail" type="email" name="email" autocomplete="email" inputmode="email" required data-msg="メールアドレスを入力してください">
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <div class="lm-field">
          <label for="lgRegPw">パスワード<small>半角英数字8文字以上</small></label>
          <div class="lm-pw">
            <input id="lgRegPw" type="password" name="password" autocomplete="new-password" minlength="8" required data-msg="パスワードを入力してください">
            <button type="button" class="lm-pw__toggle" data-lm-pw aria-label="パスワードを表示" aria-pressed="false">表示</button>
          </div>
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <p class="lm-notice" data-lm-notice role="alert" hidden></p>
        <button class="lm-submit" type="submit"><span>無料で会員登録する</span></button>
        <p class="lm-switch">すでに会員の方は <a href="#" data-lm-go="login">ログイン</a></p>
      </form>

      <!-- パスワード再設定 -->
      <form class="lm-form" data-lm-view="forgot" novalidate hidden>
        <p class="lm-desc">ご登録のメールアドレスを入力してください。<br>パスワード再設定用のURLをお送りします。</p>
        <div class="lm-field">
          <label for="lgForgot">メールアドレス</label>
          <input id="lgForgot" type="email" name="email" autocomplete="email" inputmode="email" required data-msg="メールアドレスを入力してください">
          <p class="lm-field__err" aria-live="polite"></p>
        </div>
        <p class="lm-notice" data-lm-notice role="alert" hidden></p>
        <button class="lm-submit" type="submit"><span>再設定メールを送信</span></button>
        <p class="lm-switch"><a href="#" data-lm-go="login">← ログイン画面に戻る</a></p>
      </form>

    </div>
  </div>
