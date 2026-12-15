<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Lost & Found - Objets perdus et trouvés</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="header">

        <div class="logo">
            <a href="#">
                Lost<span>&Found</span>
            </a>
        </div>

        <nav class="navigation">
            <a href="#">Accueil</a>
            <a href="#about">A propos</a>
            <a href="#items">Objets trouvés</a>
            <a href="#items">Objets perdus</a>
            <a href="#contact">Contact</a>
            <a href="#" class="login-button">Se Connecter</a>
        </nav>

    </header>

    <main class="container">

        <article class="article">

            <div class="date">
                05/10/2026
            </div>

            <h1>
                Retrouvez vos objets perdus
                plus facilement
            </h1>

            <p>
                Lost & Found est une plateforme qui permet aux utilisateurs
                de signaler des objets perdus ou trouvés afin de faciliter
                leur retour à leur propriétaire.
            </p>

            <p>
                Vous avez perdu votre téléphone, votre sac, vos clés ou
                un autre objet ? Recherchez parmi les annonces publiées
                ou créez une nouvelle déclaration.
            </p>

            <div class="action-buttons">

                <a href="#" class="lost-button">
                    Signaler un objet perdu
                </a>

                <a href="#" class="found-button">
                    Signaler un objet trouvé
                </a>

            </div>

            <img
                src="images/lostandfound.png"
                alt="Objets perdus et trouvés"
                class="article-image"
            >

            <h2>
                Rechercher un objet
            </h2>

            <p>
                Utilisez la recherche pour trouver un objet qui
                correspond à votre description.
            </p>

            <form class="search-form">

                <input
                    type="text"
                    placeholder="Ex : téléphone, sac, clés..."
                >

                <select>
                    <option value="">Toutes les catégories</option>
                    <option value="telephone">Téléphone</option>
                    <option value="sac">Sac</option>
                    <option value="cles">Clés</option>
                    <option value="portefeuille">Portefeuille</option>
                    <option value="autre">Autre</option>
                </select>

                <button type="submit">
                    Rechercher
                </button>

            </form>

            <h2 id="items">
                Objets récemment signalés
            </h2>

            <div class="items">

                <?php foreach ($items as $item): ?>

                    <div class="item-card">

                        <img
                            src="<?= ($item['image']) ?>"
                            alt="<?= ($item['title']) ?>"
                        >

                        <div class="item-content">

                            <span class="status <?= ($item['status']) ?>">
                                <?= ($item['status_label']) ?>
                            </span>

                            <h3>
                                <?= ($item['title']) ?>
                            </h3>

                            <p>
                                <?= ($item['description']) ?>
                            </p>

                            <p class="location">
                                📍 <?= ($item['location']) ?>
                            </p>

                            <a href="#" class="details">
                                Voir les détails →
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

            <h2>
                Comment ça marche ?
            </h2>

            <div class="steps">

                <div class="step">

                    <span>01</span>

                    <h3>Signaler</h3>

                    <p>
                        Décrivez l'objet que vous avez perdu
                        ou trouvé.
                    </p>

                </div>

                <div class="step">

                    <span>02</span>

                    <h3>Rechercher</h3>

                    <p>
                        Consultez les annonces et recherchez
                        votre objet.
                    </p>

                </div>

                <div class="step">

                    <span>03</span>

                    <h3>Récupérer</h3>

                    <p>
                        Contactez la personne et récupérez
                        votre objet.
                    </p>

                </div>

            </div>

        </article>

        <aside class="sidebar">

            <section class="profile" id="about">

                <div class="profile-icon">
                    🔎
                </div>

                <h3>
                    Lost & Found
                </h3>

                <p>
                    Une plateforme simple pour signaler,
                    rechercher et retrouver les objets perdus.
                </p>

            </section>

            <section class="sidebar-section">

                <h3>
                    Recherche rapide
                </h3>

                <form>

                    <input
                        type="text"
                        placeholder="Rechercher..."
                    >

                    <button type="submit">
                        Rechercher
                    </button>

                </form>

            </section>

            <section class="sidebar-section">

                <h3>
                    Catégories
                </h3>

                <ul class="categories">
                    <li>Téléphones</li>
                    <li>Sacs</li>
                    <li>Clés</li>
                    <li>Portefeuilles</li>
                    <li>Documents</li>
                    <li>Autres objets</li>
                </ul>

            </section>
            <section class="sidebar-section statistics">

                <h3>
                    Notre plateforme
                </h3>

                <p>
                    <strong><?= $found_items ?></strong>
                    objets trouvés
                </p>

                <p>
                    <strong><?= $lost_items ?></strong>
                    objets perdus
                </p>

                <p>
                    <strong><?= $total_items ?></strong>
                    annonces publiées
                </p>

            </section>

            <section class="sidebar-section">

                <div class="sidebar-tags">

                    <h3>Tags</h3>

                    <span>Téléphone</span>
                    <span>Sac</span>
                    <span>Clés</span>
                    <span>Documents</span>
                    <span>Campus</span>

                </div>

            </section>

        </aside>

    </main>

    <footer class="footer" id="contact">

        <div class="footer-content">

            <div>

                <h3>
                    Lost & Found
                </h3>

                <p>
                    Une plateforme destinée à faciliter
                    la recherche et la récupération des
                    objets perdus.
                </p>

            </div>

            <div>

                <h3>
                    Navigation
                </h3>

                <p>Accueil</p>
                <p>A propos</p>
                <p>Objets perdus</p>
                <p>Objets trouvés</p>
                <p>Contact</p>

            </div>

            <div>

                <h3>
                    Contact
                </h3>

                <p>Nom : Aya El Maliqui</p>
                <p>Email : Ayaelmaliqui@gmail.com</p>
                <p>Téléphone : +212 6 00 00 00 00</p>
                <p>Maroc</p>

            </div>

        </div>

        <div class="copyright">

            © 2026 Lost & Found —
            Tous droits réservés.

        </div>

    </footer>

</body>
</html>
