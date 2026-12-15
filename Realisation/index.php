<?php

require_once "functions.php";
$items = getItems();

$total_items = countItems();

$lost_items = countByStatus("lost");

$found_items = countByStatus("found");

$lost_list = getLostItems();

$found_list = getFoundItems();

require_once "index-template.php";

?>
