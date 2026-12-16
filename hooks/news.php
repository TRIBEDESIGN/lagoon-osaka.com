<?php
// 新着情報（TOPページ用）
// ・ここに書いたお知らせと、新人の入店情報（hooks/girl.php の newface から自動生成）を
//   更新日時の新しい順に並べて表示します
// ・date は「YYYY-MM-DD HH:MM」形式。お知らせを更新したら日時も更新してください
// ・category: event / newface / info
$news = [
    [
        'date' => '2026-11-24 12:00',
        'category' => 'event',
        'title' => '【大還元祭】開催中！全コース料金4,000円割引',
        'link' => 'event.php',
    ],
    [
        'date' => '2026-11-18 12:00',
        'category' => 'event',
        'title' => '【新人割】NEWマークの女の子限定 全コース2,000円OFF',
        'link' => 'event.php',
    ],
];

// TOPの新着情報に表示する件数・そのうち新人入店のお知らせの件数
$newsLimit = 4;
$newsNewfaceLimit = 2;

$newsCategories = [
    'event' => 'EVENT',
    'newface' => 'NEW FACE',
    'info' => 'INFO',
];
