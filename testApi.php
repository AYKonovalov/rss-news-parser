<?php
require_once __DIR__ . '/vendor/autoload.php';
use App\dto\NewsDto;
$news = [];
$res_url = 'https://ria.ru/export/rss2/index.xml';
$rss = simplexml_load_file($res_url);
if ($rss === false) {
    echo "лента не загурзилась";
}
$i = 1;
foreach ($rss->channel->item as $item) {
    if ($i > 5) {
        break;
    }
    $title = (string) $item->title ?? "без заголовка";
    $pubDate = (string) $item->pubDate ?? 'Дата не указана';
    $description = strip_tags((string) $item->description ?? 'Описание отсутствует.');
    $link = (string) $item->link ?? '-';
    $shortDescription = substr($description, 0, 200) . (strlen($description) > 200 ? '...' : '');
    $news[] = new NewsDto($pubDate, $shortDescription, $link, $title, $description, "риа");

    $i++;
}

$rssUrl = 'https://tass.ru/rss/v2.xml';
$rss = simplexml_load_file($rssUrl);

if ($rss === false) {
    echo "❌ Не удалось загрузить RSS-ленту ТАСС.\n";
    exit;
}



$i = 1;
foreach ($rss->channel->item as $item) {
    if ($i > 5) break;

    $title = (string) $item->title ?? 'Без заголовка';
    $pubDate = (string) $item->pubDate ?? 'Дата не указана';
    $description = strip_tags((string) $item->description ?? 'Описание отсутствует.');
    $link = (string) $item->link ?? '#';

    $shortDescription = substr($description, 0, 200) . (strlen($description) > 200 ? '...' : '');

    $news[] = new NewsDto($pubDate, $shortDescription, $link, $title, $description, "тасс");

    $i++;
}
$rssUrl = 'https://lenta.ru/rss';
$rss = simplexml_load_file($rssUrl);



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