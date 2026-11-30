<?php
// リニューアル版サイト共通のデータ取得・表示ヘルパー
// 既存の hooks（girl.php / diary.php）をそのまま利用し、データ構造は変更しない

require_once __DIR__ . '/../../hooks/girl.php';
require_once __DIR__ . '/../../hooks/diary.php';
require_once __DIR__ . '/../../hooks/news.php';
require_once __DIR__ . '/../../hooks/events.php';

// 曜日キー（hooks/girl.php の sun〜sat）と表示名
$lgDays = ['sun' => '日', 'mon' => '月', 'tue' => '火', 'wed' => '水', 'thu' => '木', 'fri' => '金', 'sat' => '土'];

// 今日から7日分（出勤情報の日付タブ用）
function lg_week()
{
    global $lgDays;
    $week = [];
    for ($i = 0; $i < 7; $i++) {
        $ts = strtotime("+{$i} day", strtotime('today'));
        $key = strtolower(date('D', $ts));
        $week[] = ['key' => $key, 'md' => date('n/j', $ts), 'dow' => $lgDays[$key], 'today' => $i === 0];
    }
    return $week;
}

// 女の子の出勤曜日キーの配列
function lg_work_days($g)
{
    global $lgDays;
    $days = [];
    foreach (array_keys($lgDays) as $k) {
        if (!empty($g[$k])) {
            $days[] = $k;
        }
    }
    return $days;
}

// ページ送り（?page=N）
function lg_paginate($total, $perPage)
{
    $pages = max(1, (int) ceil($total / $perPage));
    $current = isset($_GET['page']) ? (int) $_GET['page'] : 1;
    $current = max(1, min($current, $pages));
    return ['current' => $current, 'pages' => $pages, 'offset' => ($current - 1) * $perPage];
}

function lg_h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// <br>等を含む既存テキストを1行のプレーンテキストに
function lg_plain($s)
{
    return trim(preg_replace('/\s+/u', ' ', strip_tags(str_replace(['<br>', '<br/>', '<br />'], ' ', (string) $s))));
}

// T/B/W/H 表記（既存データに "T164" のように T 付きの値が混在するため除去）
function lg_size($g)
{
    return 'T' . ltrim($g['tall'], 'T') . ' B' . $g['bust'] . ' W' . $g['waist'] . ' H' . $g['height'];
}

// 画像パス。拡張子なしの名前は .png（女の子・日記画像の従来仕様）、拡張子付きはそのまま使う
function lg_img($path, $name)
{
    $file = pathinfo($name, PATHINFO_EXTENSION) === '' ? $name . '.png' : $name;
    return $path . 'assets/img/' . rawurlencode($file);
}

// 本日の出勤：components/girls_card.php と同じく今日の曜日フラグで絞り込み
function lg_today_girls($girls, $limit = 0)
{
    $today = strtolower(date('D'));
    $list = array_values(array_filter($girls, function ($g) use ($today) {
        return isset($g[$today]) && $g[$today] === true;
    }));
    return $limit ? array_slice($list, 0, $limit) : $list;
}

// 新人：入店日は従来どおりデータに持たず、直近の日付を自動で割り当てる
// ※従来はアクセスごとにランダムだったが、新着情報と日付が食い違わないよう
//   「女の子ごとに固定の日数前（0〜34日前）」にして、同じ日なら何度表示しても同じ日付にする
//   新着情報に並べるため、入店日の新しい順で返す
function lg_newfaces($girls)
{
    $todayTs = strtotime('today');
    $list = [];
    foreach ($girls as $g) {
        if (!empty($g['newface'])) {
            $daysAgo = crc32((isset($g['id']) ? $g['id'] : '') . $g['name']) % 35;
            $ts = $todayTs - $daysAgo * 86400 + 11 * 3600; // 11:00 更新扱い
            $g['joinedTs'] = $ts;
            $g['joined'] = date('Y.m.d', $ts);
            $list[] = $g;
        }
    }
    usort($list, function ($a, $b) {
        return $b['joinedTs'] - $a['joinedTs'];
    });
    return $list;
}

// 新着情報：hooks/news.php のお知らせ＋新人入店のお知らせを更新日時の新しい順に
function lg_build_news($news, $newfaces, $limit, $newfaceLimit)
{
    $items = [];
    foreach ($news as $n) {
        $n['ts'] = strtotime($n['date']);
        $items[] = $n;
    }
    foreach (array_slice($newfaces, 0, $newfaceLimit) as $g) {
        $items[] = [
            'ts' => $g['joinedTs'],
            'category' => 'newface',
            'title' => '新人「' . $g['name'] . '」ちゃん（' . $g['age'] . '）が入店しました',
            'link' => 'newface.php',
        ];
    }
    usort($items, function ($a, $b) {
        return $b['ts'] - $a['ts'];
    });
    return array_slice($items, 0, $limit);
}

// 写メ日記：components/diary.php と同じセッションキーで順番・日時を共有（3時間ごとにシャッフル）
// $limit = 0 で全件
function lg_diaries($diarys, $limit = 0)
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $cacheTime = isset($_SESSION['diary_order_time']) ? $_SESSION['diary_order_time'] : 0;
    if (!isset($_SESSION['diary_order']) || time() - $cacheTime > 10800) {
        shuffle($diarys);
        $_SESSION['diary_order'] = $diarys;
        $_SESSION['diary_order_time'] = time();
    }
    $order = $_SESSION['diary_order'];

    if (!isset($_SESSION['diarys_dates'])) {
        $t = time();
        $dates = [];
        foreach ($order as $i => $d) {
            if ($i > 0) {
                $t -= rand(1800, 7200);
            }
            $dates[] = date('Y年m月d日 H:i', $t);
        }
        $_SESSION['diarys_dates'] = $dates;
    }
    $dates = $_SESSION['diarys_dates'];

    $list = [];
    foreach (($limit ? array_slice($order, 0, $limit) : $order) as $i => $d) {
        $text = isset($d['diary-text']) ? $d['diary-text'] : '';
        $lines = preg_split('/<br\s*\/?>/i', $text);
        $list[] = [
            'name' => $d['name'],
            'img' => $d['diary-img'],
            'secret' => $d['diary-img'] === 'secret',
            'date' => isset($dates[$i]) ? $dates[$i] : '',
            // 既存データにタイトル項目がないため本文1行目をタイトルとして使用
            'title' => mb_strimwidth(lg_plain($lines[0]), 0, 48, '…', 'UTF-8'),
            'text' => lg_plain($text),
            // 改行を保った本文（写メ日記ページ用。<br>以外はエスケープ）
            'html' => implode('<br>', array_map('lg_h', array_map('trim', $lines))),
        ];
    }
    return $list;
}
