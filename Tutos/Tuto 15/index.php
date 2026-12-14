<?php 
require_once 'fonctions.php';
$books = booksWithDateFilter(2010);

$availableCount = countAvailableBooks();

$categories = getCategories();


require_once 'index-template.php';