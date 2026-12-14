<?php

require_once "fonctions.php";

$projects = getProjects();
$completed = countCompletedProjects();
$ongoing = countOngoingProjects();

require_once "index-template.php";
