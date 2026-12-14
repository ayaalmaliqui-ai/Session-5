<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma bibliothèque</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <main class="container">
        <header>
            <div class="header-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     xmlns="http://www.w3.org/2000/svg">

                    <path d="M12 7C9 4 5 4 2 5V19C5 18 9 18 12 21C15 18 19 18 22 19V5C19 4 15 4 12 7Z"
                          stroke="currentColor"
                          stroke-width="1.5"
                          stroke-linejoin="round"/>

                    <path d="M12 7V21"
                          stroke="currentColor"
                          stroke-width="1.5"/>

                </svg>

            </div>

            <div>
                <h1>Ma bibliothèque</h1>
                <p>Liste des livres publiés après 2010</p>
            </div>

        </header>

        <section class="statistics">
            <div class="stat-card">

                <div class="stat-icon">

                    <svg viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">

                        <path d="M5 12L10 17L20 7"
                              stroke="currentColor"
                              stroke-width="2"
                              stroke-linecap="round"
                              stroke-linejoin="round"/>

                    </svg>

                </div>

                <div class="stat-info">

                    <p>Livres disponibles</p>

                    <h2><?= $availableCount ?></h2>

                </div>

            </div>
            <div class="stat-card">

                <div class="stat-icon">

                    <svg viewBox="0 0 24 24" fill="none"
                         xmlns="http://www.w3.org/2000/svg">

                        <path d="M4 5H10V11H4V5Z"
                              stroke="currentColor"
                              stroke-width="1.8"/>

                        <path d="M14 5H20V11H14V5Z"
                              stroke="currentColor"
                              stroke-width="1.8"/>

                        <path d="M4 15H10V21H4V15Z"
                              stroke="currentColor"
                              stroke-width="1.8"/>

                        <path d="M14 15H20V21H14V15Z"
                              stroke="currentColor"
                              stroke-width="1.8"/>

                    </svg>

                </div>

                <div class="stat-info">

                    <p>Catégories</p>

                    <h2><?= count($categories) ?></h2>

                </div>

            </div>

        </section>

        <section class="categories-section">

            <h3>Catégories disponibles</h3>

            <div class="categories-list">

                <?php foreach ($categories as $categorie): ?>

                    <span class="category-badge">
                        <?= htmlspecialchars($categorie) ?>
                    </span>

                <?php endforeach; ?>

            </div>

        </section>

        <section class="books-list">

            <?php foreach ($books as $book): ?>

                <div class="book">

                    <div class="book-icon">

                        <svg viewBox="0 0 24 24" fill="currentColor"
                             xmlns="http://www.w3.org/2000/svg">

                            <path d="M12 6.5C9.5 4.5 5.5 4.5 2 5.5V19C5.5 18 9.5 18 12 20.5C14.5 18 18.5 18 22 19V5.5C18.5 4.5 14.5 4.5 12 6.5Z"/>

                            <path d="M12 6.5V20.5"
                                  stroke="white"
                                  stroke-width="1.2"/>

                        </svg>

                    </div>

                    <div class="book-info">

                        <h2>
                            <?=($book['titre']) ?>
                        </h2>

                        <p>

                            <?=($book['auteur']) ?>

                            <span class="dot"></span>

                            <?=($book['categorie']) ?>

                        </p>

                    </div>

                    <div class="book-status">

                        <?php if ($book['disponible']): ?>

                            <span class="available">

                                <span class="status-dot"></span>

                                Disponible

                            </span>

                        <?php else: ?>

                            <span class="borrowed">

                                <span class="status-dot"></span>

                                Emprunté

                            </span>

                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </section>

    </main>

</body>

</html>
