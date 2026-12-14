<?php
function getBooks() {
    $fichier = __DIR__ . "/data/livres.json";

    if(!file_exists($fichier)) {
        return [];
    }

    $contenu = file_get_contents($fichier);

    $books = json_decode($contenu, true);

    return is_array($books) ? $books : [];
}

function countBooks() {
    return count(getBooks()) ;
}


function availableBooks() {
    $books = getBooks();
    $disponible = [];
    foreach ($books as $book) {
        if($book["disponible"]===true) {
            $disponible[] = $book;
        }
    }
    return $disponible;
}

function booksWithDateFilter($annee) {
    $books = getBooks();
    $more = [];
    foreach ($books as $book) {
        if ($book["annee"]> $annee) {
            $more[] = $book;
        }
    }
    return $more;
}

function booksWithCategoryFilter($categorie){
    $books = getBooks();
    $cat = 0;
    foreach ($books as $book) {
        if($book["categorie"] === $categorie){
            $cat = $cat +1;
        }
    }
    return $cat;
}



function countAvailableBooks() {
    return count(availableBooks());
}

function getCategories() {
    $books = getBooks();
    $categories = [];

    foreach ($books as $book) {
        if (!empty($book["categorie"])) {
            $categories[] = $book["categorie"];
        }
    }

    return array_values(array_unique($categories));
}