<?php

function getProjects() {
    $file = __DIR__ . "/Data/projects.json";

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $projects = json_decode($content, true);

    return is_array($projects) ? $projects : [];
}

function countCompletedProjects() {
    $projects = getProjects();
    $completed = 0;

    foreach ($projects as $project) {
        if ($project["status"] === "Terminé") {
            $completed++;
        }
    }

    return $completed;
}

function countOngoingProjects() {
    $projects = getProjects();
    $ongoing = 0;

    foreach ($projects as $project) {
        if ($project["status"] === "En cours") {
            $ongoing++;
        }
    }

    return $ongoing;
}
