<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Blog</title>
</head>
<body>
    <h1>Bienvenue sur mon Blog</h1>
    <h2>Nos articles</h2>

    <?php foreach ($articles as $article): ?>
        <div>
            <h3>
                <?= htmlspecialchars($article["titre"]) ?>
            </h3>

            <p>
                <?= htmlspecialchars($article["categorie"]) ?>
            </p>
        </div>

    <?php endforeach; ?>
    <h2>Nos catégories</h2>
    <?php foreach ($categories as $categorie): ?>
        <p>
            <?= htmlspecialchars($categorie["libelle"]) ?>
        </p>
    <?php endforeach; ?>

</body>
</html>