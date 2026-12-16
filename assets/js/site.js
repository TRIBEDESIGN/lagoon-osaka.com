/* ==========================================================
   La Goon リニューアル版 サイト共通スクリプト（依存ライブラリなし）
   - 固定ヘッダーの縮小 / スクロール表示 / イベントスライダー
   - 横スクロールの前後ボタン / メニュー / 会員ログインモーダル
   ========================================================== */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var behavior = reduceMotion ? 'auto' : 'smooth';
  function each(list, fn) { Array.prototype.forEach.call(list, fn); }
  function pad(n) { return (n < 10 ? '0' : '') + n; }

  // スクロールでヘッダーをコンパクトに
  function stickyHeader() {
    var el = document.getElementById('hd');
    if (!el) return;
    var on = false;
    function check() {
      var v = window.scrollY > 80;
      if (v !== on) { on = v; el.classList.toggle('is-compact', v); }
    }
    window.addEventListener('scroll', check, { passive: true });
    check();
  }

  // スクロール連動の控えめな表示アニメーション
  function reveal() {
    var els = document.querySelectorAll('[data-reveal]');
    if (reduceMotion || !('IntersectionObserver' in window)) {
      each(els, function (e) { e.classList.add('is-in'); });
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    each(els, function (e) { io.observe(e); });
  }

  /* イベントスライダー：中央に1枚、左右に前後のバナーを覗かせる無限ループ
     PHP側で [複製][本体][複製] の3セットを出力し、端に来たら本体の同じ位置へ瞬時に戻す */
  function eventSlider() {
    var root = document.getElementById('evSlider');
    if (!root) return;
    var viewport = root.querySelector('.ev__viewport');
    var track = root.querySelector('[data-track]');
    var slides = track.children;
    var bgs = root.querySelectorAll('.mv__bg img');
    var count = root.querySelector('[data-count]');
    var ctrl = root.querySelector('.ev__ctrl');
    var n = parseInt(root.getAttribute('data-count-real'), 10) || slides.length;
    var looped = slides.length >= n * 3;
    var idx = looped ? n : 0;
    var timer = null, offset = 0;

    if (reduceMotion) track.classList.add('is-jumping');

    function real() { return ((idx % n) + n) % n; }
    function position() {
      var s = slides[idx];
      offset = s.offsetLeft - (viewport.clientWidth - s.offsetWidth) / 2;
      track.style.transform = 'translate3d(' + (-offset) + 'px,0,0)';
    }
    function paint() {
      each(slides, function (s, i) { s.classList.toggle('is-active', i === idx); });
      each(bgs, function (b, i) { b.classList.toggle('is-active', i === real()); });
      if (count) count.textContent = pad(real() + 1) + ' / ' + pad(n);
    }
    // アニメーションなしで位置を合わせる
    function jump(i) {
      track.classList.add('is-jumping');
      idx = i; paint(); position();
      void track.offsetWidth; // 再描画を確定させてからトランジションを戻す
      if (!reduceMotion) track.classList.remove('is-jumping');
    }
    function go(i) {
      // 連続操作で複製側に残っている場合は、先に本体側へ戻してから移動
      var delta = i - idx;
      normalize();
      idx = Math.max(0, Math.min(slides.length - 1, idx + delta));
      paint(); position();
      if (reduceMotion) normalize();
    }
    // 複製側に入ったら本体の同じバナーへ戻す
    function normalize() {
      if (!looped) return;
      if (idx < n) jump(idx + n);
      else if (idx >= n * 2) jump(idx - n);
    }
    track.addEventListener('transitionend', function (e) {
      if (e.target === track && e.propertyName === 'transform') normalize();
    });

    if (n < 2) { if (ctrl) ctrl.hidden = true; paint(); position(); window.addEventListener('resize', position); return; }

    // ドラッグ・スワイプ
    var startX = 0, dx = 0, dragging = false, moved = false;
    viewport.addEventListener('pointerdown', function (e) {
      if (e.pointerType === 'mouse' && e.button !== 0) return;
      dragging = true; moved = false; startX = e.clientX; dx = 0;
      track.classList.add('is-dragging');
      stop();
    });
    window.addEventListener('pointermove', function (e) {
      if (!dragging) return;
      dx = e.clientX - startX;
      if (Math.abs(dx) > 6) moved = true;
      track.style.transform = 'translate3d(' + (-offset + dx) + 'px,0,0)';
    });
    function endDrag() {
      if (!dragging) return;
      dragging = false;
      track.classList.remove('is-dragging');
      var th = Math.min(80, slides[idx].offsetWidth * 0.15);
      if (dx < -th) go(idx + 1);
      else if (dx > th) go(idx - 1);
      else position();
      start();
    }
    window.addEventListener('pointerup', endDrag);
    window.addEventListener('pointercancel', endDrag);

    // ドラッグ直後のクリックは無効。左右のバナーをクリックしたらそのバナーへ移動
    track.addEventListener('click', function (e) {
      var s = e.target.closest('.ev__slide');
      if (!s) return;
      if (moved) { e.preventDefault(); moved = false; return; }
      var i = Array.prototype.indexOf.call(slides, s);
      if (i !== idx) { e.preventDefault(); stop(); go(i); start(); }
    });

    function start() {
      if (reduceMotion || timer || root.matches(':hover') || root.contains(document.activeElement)) return;
      timer = setInterval(function () { go(idx + 1); }, 5000);
    }
    function stop() { clearInterval(timer); timer = null; }
    root.querySelector('[data-prev]').addEventListener('click', function () { stop(); go(idx - 1); start(); });
    root.querySelector('[data-next]').addEventListener('click', function () { stop(); go(idx + 1); start(); });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });
    window.addEventListener('resize', function () { jump(idx); });

    jump(idx);
    start();
  }

  // 横スクロール列の前後ボタン
  function hscroll(track, prev, next) {
    if (!track) return;
    function step(dir) {
      var item = track.children[0];
      var w = item ? item.getBoundingClientRect().width + 20 : 300;
      track.scrollBy({ left: dir * w * Math.max(1, Math.floor(track.clientWidth / w)), behavior: behavior });
    }
    function upd() {
      if (prev) prev.disabled = track.scrollLeft < 4;
      if (next) next.disabled = track.scrollLeft + track.clientWidth > track.scrollWidth - 4;
    }
    if (prev) prev.addEventListener('click', function () { step(-1); });
    if (next) next.addEventListener('click', function () { step(1); });
    track.addEventListener('scroll', upd, { passive: true });
    window.addEventListener('resize', upd);
    upd();
  }

  // メニュー開閉
  function menu() {
    var m = document.querySelector('[data-menu]');
    if (!m) return;
    var openers = document.querySelectorAll('[data-menu-open]');
    function set(v) {
      m.classList.toggle('is-open', v);
      document.documentElement.classList.toggle('is-locked', v);
      each(openers, function (b) { b.setAttribute('aria-expanded', v ? 'true' : 'false'); });
      if (v) { var f = m.querySelector('a,button'); if (f) f.focus(); }
    }
    each(openers, function (b) { b.addEventListener('click', function () { set(!m.classList.contains('is-open')); }); });
    each(m.querySelectorAll('[data-menu-close], a'), function (b) { b.addEventListener('click', function () { set(false); }); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
  }

  // 会員ログインモーダル（従来の .login と同等：写真・会員限定写メ・ログイン/新規登録で表示）
  // 画面：login（ログイン）/ register（新規登録）/ forgot（パスワード再設定）/ locked（会員限定コンテンツから）
  // サーバー側の処理は未実装のため、入力チェック後に案内メッセージを表示する
  function loginModal() {
    var m = document.querySelector('[data-login-modal]');
    if (!m) return;
    var title = m.querySelector('#lgTitle');
    var lock = m.querySelector('[data-lm-lock]');
    var tabs = m.querySelector('[data-lm-tabs]');
    var tabBtns = m.querySelectorAll('[data-lm-tab]');
    var views = m.querySelectorAll('[data-lm-view]');
    var titles = { login: '会員様ログイン', register: '新規会員登録', forgot: 'パスワードの再設定' };
    var opener = null, closeTimer = null;
    var mailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    // 送信後のメッセージ（ok: true は完了表示、それ以外はエラー表示）
    var results = {
      login: { text: 'ログインに失敗しました。メールアドレス（会員ID）またはパスワードが正しくありません。' },
      register: { ok: true, text: '会員登録が完了しました。ご入力のメールアドレスに確認メールを送信しました。メールが届かない場合は、再度お試しください。' },
      forgot: { text: '送信に失敗しました。ご登録のメールアドレスをご確認ください。' }
    };

    function view(name) {
      each(views, function (v) { v.hidden = v.getAttribute('data-lm-view') !== name; });
      each(tabBtns, function (b) {
        var on = b.getAttribute('data-lm-tab') === name;
        b.setAttribute('aria-selected', on ? 'true' : 'false');
        b.tabIndex = on ? 0 : -1;
      });
      tabs.hidden = name === 'forgot';
      title.textContent = titles[name];
    }
    function focusFirst() {
      var f = m.querySelector('[data-lm-view]:not([hidden]) input');
      if (f) f.focus();
    }
    function open(mode) {
      clearTimeout(closeTimer);
      lock.hidden = mode !== 'locked';
      view(mode === 'register' || mode === 'forgot' ? mode : 'login');
      m.hidden = false;
      void m.offsetWidth; // 表示してからトランジション開始
      m.classList.add('is-open');
      document.documentElement.classList.add('is-locked');
      focusFirst();
    }
    function close() {
      if (m.hidden) return;
      m.classList.remove('is-open');
      document.documentElement.classList.remove('is-locked');
      closeTimer = setTimeout(function () { m.hidden = true; }, reduceMotion ? 0 : 300);
      if (opener && opener.focus) opener.focus();
    }

    // 入力チェック（1項目）
    function check(input) {
      var err = input.closest('.lm-field').querySelector('.lm-field__err');
      var msg = '';
      var v = input.value.trim();
      if (!v) msg = input.getAttribute('data-msg');
      else if (input.type === 'email' && !mailRe.test(input.value.trim())) msg = 'メールアドレスの形式が正しくありません';
      else if (input.minLength > 0 && input.value.length < input.minLength) msg = input.minLength + '文字以上で入力してください';
      input.setAttribute('aria-invalid', msg ? 'true' : 'false');
      if (err) err.textContent = msg;
      return !msg;
    }

    each(views, function (form) {
      var notice = form.querySelector('[data-lm-notice]');
      var submit = form.querySelector('.lm-submit');
      var fields = form.querySelectorAll('[required]');
      // 一度エラーになった項目は入力中に再チェック
      each(fields, function (f) {
        f.addEventListener('input', function () {
          if (f.getAttribute('aria-invalid') === 'true') check(f);
        });
      });
      form.addEventListener('submit', function (e) {
        e.preventDefault();
        notice.hidden = true;
        var firstNg = null;
        each(fields, function (f) { if (!check(f) && !firstNg) firstNg = f; });
        if (firstNg) { firstNg.focus(); return; }
        submit.classList.add('is-loading');
        setTimeout(function () {
          submit.classList.remove('is-loading');
          var r = results[form.getAttribute('data-lm-view')];
          notice.textContent = r.text;
          notice.classList.toggle('is-ok', !!r.ok);
          notice.setAttribute('role', r.ok ? 'status' : 'alert');
          notice.hidden = false;
          // ログイン失敗時はパスワードを空にして再入力へ
          var pw = form.querySelector('input[type="password"], input[name="password"]');
          if (form.getAttribute('data-lm-view') === 'login' && pw) { pw.value = ''; pw.focus(); }
        }, 900);
      });
    });

    // パスワード表示切替
    each(m.querySelectorAll('[data-lm-pw]'), function (b) {
      b.addEventListener('click', function () {
        var input = b.previousElementSibling;
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        b.textContent = show ? '隠す' : '表示';
        b.setAttribute('aria-pressed', show ? 'true' : 'false');
        b.setAttribute('aria-label', show ? 'パスワードを隠す' : 'パスワードを表示');
      });
    });

    // タブ（左右キーでも切替）
    each(tabBtns, function (b) { b.addEventListener('click', function () { view(b.getAttribute('data-lm-tab')); }); });
    tabs.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      var next = document.activeElement === tabBtns[0] ? tabBtns[1] : tabBtns[0];
      next.focus(); view(next.getAttribute('data-lm-tab'));
    });

    document.addEventListener('click', function (e) {
      var go = e.target.closest('[data-lm-go]');
      if (go) { e.preventDefault(); view(go.getAttribute('data-lm-go')); focusFirst(); return; }
      var t = e.target.closest('[data-login]');
      if (t) {
        e.preventDefault();
        var menuEl = document.querySelector('[data-menu].is-open');
        if (menuEl) menuEl.classList.remove('is-open');
        opener = t;
        open(t.getAttribute('data-login') || 'login');
        return;
      }
      if (e.target === m || e.target.closest('[data-login-close]')) close();
    });
    document.addEventListener('keydown', function (e) {
      if (m.hidden) return;
      if (e.key === 'Escape') { close(); return; }
      // モーダル内でフォーカスを循環させる
      if (e.key === 'Tab') {
        var list = Array.prototype.filter.call(m.querySelectorAll('a[href],button,input'), function (el) { return el.offsetParent !== null; });
        if (!list.length) return;
        var first = list[0], last = list[list.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
      }
    });
  }

  // 出勤情報：日付タブで表示する女の子を切り替え（data-days に出勤曜日キー）
  function dayTabs() {
    var tabs = document.querySelector('[data-days-tabs]');
    var list = document.querySelector('[data-days-list]');
    if (!tabs || !list) return;
    var buttons = tabs.querySelectorAll('[data-day]');
    var cards = list.querySelectorAll('[data-days]');
    var empty = document.querySelector('[data-days-empty]');
    function show(btn) {
      var day = btn.getAttribute('data-day');
      var n = 0;
      each(buttons, function (b) { b.setAttribute('aria-selected', b === btn ? 'true' : 'false'); });
      each(cards, function (c) {
        var on = (' ' + c.getAttribute('data-days') + ' ').indexOf(' ' + day + ' ') > -1;
        c.hidden = !on;
        if (on) { n++; c.classList.add('is-in'); }
      });
      if (empty) empty.hidden = n > 0;
    }
    each(buttons, function (b) { b.addEventListener('click', function () { show(b); }); });
    // 左右キーでタブ移動
    tabs.addEventListener('keydown', function (e) {
      if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
      var arr = Array.prototype.slice.call(buttons);
      var i = arr.indexOf(document.activeElement);
      if (i < 0) return;
      var next = arr[(i + (e.key === 'ArrowRight' ? 1 : -1) + arr.length) % arr.length];
      next.focus(); show(next);
    });
    var cur = tabs.querySelector('[aria-selected="true"]') || buttons[0];
    if (cur) show(cur);
  }

  function init() {
    dayTabs();
    stickyHeader();
    eventSlider();
    var arrows = document.getElementById('nfArrows');
    if (arrows) hscroll(document.getElementById('nfTrack'), arrows.querySelector('[data-prev]'), arrows.querySelector('[data-next]'));
    menu();
    loginModal();
    reveal();
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
