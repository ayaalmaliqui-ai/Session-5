<?php
function getItems()
{
    $file = __DIR__ . "/data/items.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);

    $items = json_decode($content, true);

    if (!is_array($items)) {
        return [];
    }

    return $items;
}

function countItems()
{
    $items = getItems();

    return count($items);
}

function getLostItems()
{
    $items = getItems();

    $lost = [];

    foreach ($items as $item) {
        if ($item["status"] == "lost") {
            $lost[] = $item;
        }
    }

    return $lost;
}

function getFoundItems()
{
    $items = getItems();

    $found = [];

    foreach ($items as $item) {
        if ($item["status"] == "found") {
            $found[] = $item;
        }
    }

    return $found;
}

function countByStatus($status)
{
    $items = getItems();
    $total = 0;

    foreach ($items as $item) {
        if ($item["status"] == $status) {
            $total++;
        }
    }

    return $total;
}

?>
