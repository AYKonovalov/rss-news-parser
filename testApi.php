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
        $link = (string) $item->link ?? '#';

        // Получаем описание с проверкой
        $description = trim(strip_tags((string) $item->description ?? ''));

        // Если описание пустое - пробуем другие теги
        if (empty($description)) {
            $content = $item->children('http://purl.org/rss/1.0/modules/content/');
            $description = trim(strip_tags((string) $content->encoded ?? ''));
        }

        if (empty($description)) {
            $yandex = $item->children('http://news.yandex.ru');
            $description = trim(strip_tags((string) $yandex->fullText ?? ''));
        }

        // Если описание всё ещё пустое - используем заголовок
        if (empty($description) || strlen($description) < 10) {
            $description = $title . ' (подробнее по ссылке)';
        }

        $shortDescription = mb_substr($description, 0, 200, 'UTF-8') .
            (mb_strlen($description) > 200 ? '...' : '');

        $news[] = new NewsDto($pubDate, $shortDescription, $link, $title, $description, $sourceName);
        $i++;
    }
}

echo "\n" . str_repeat('=', 70) . "\n";
echo "  ВСЕГО НОВОСТЕЙ: " . count($news) . "\n";
echo str_repeat('=', 70) . "\n\n";

foreach ($news as $index => $new) {
    $num = $index + 1;
    echo str_repeat('=', 70) . "\n";
    echo "[{$num}] " . strtoupper($new->getSource()) . " | " . $new->getTitle() . "\n";
    echo str_repeat('-', 70) . "\n";
    echo "📅 Дата: " . $new->getPubDate() . "\n";
    echo "🔗 Ссылка: " . $new->getLink() . "\n";
    echo "📝 Описание:\n";
    echo wordwrap($new->getDescription(), 80, "\n") . "\n"; // Перенос по 80 символов для читаемости
    echo str_repeat('=', 70) . "\n\n";
}