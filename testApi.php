<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\dto\NewsDto;
$news = [];
$sources = [
    'риа' => 'https://ria.ru/export/rss2/index.xml',
    'тасс' => 'https://tass.ru/rss/v2.xml',
    'лента' => 'https://lenta.ru/rss'
];

foreach ($sources as $sourceName => $url) {
    $rss = simplexml_load_file($url);

    if ($rss === false) {
        echo "❌ Не удалось загрузить: $sourceName\n";
        continue;
    }

$i = 1;
foreach ($rss->channel->item as $item) {
    if ($i > 5) break;

    $title = (string) $item->title ?? 'Без заголовка';
    $pubDate = (string) $item->pubDate ?? 'Дата не указана';
    $description = strip_tags((string) $item->description ?? 'Описание отсутствует.');
    $link = (string) $item->link ?? '#';

    $shortDescription = substr($description, 0, 200) . (strlen($description) > 200 ? '...' : '');

    $news[] = new NewsDto($pubDate, $shortDescription, $link, $title, $description, "лента");

    $i++;
}

echo count($news);

foreach ($news as $new) {
    echo "{$new->getSource()}\n";
    echo "{$new->getTitle()}\n";
}