<?php
function get_derniers_articles() {
    $articles = [
        [
            "id" => 1,
            "titre" => "Apprendre PHP",
            "categorie" => "Développement"
        ],
        [
            "id" => 2,
            "titre" => "Design UI/UX",
            "categorie" => "Design"
        ]
    ];

    return $articles;
}


function get_categories() {

    $categories = [
        [
            "id" => 1,
            "libelle" => "Développement"
        ],
        [
            "id" => 2,
            "libelle" => "Design UI/UX"
        ]
    ];

    return $categories;
}

?>