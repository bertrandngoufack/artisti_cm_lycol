<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Accueil' ?> - LyCol</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@0.9.4/css/bulma.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .hero.is-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .hero .subtitle strong {
            color: #fff;
        }
        .card {
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .section-title {
            margin-bottom: 1rem;
        }
        .intro-box {
            background: #f8faff;
            border-left: 4px solid #3273dc;
            padding: 1.25rem;
            border-radius: 8px;
        }
        .module-card .card-content {
            min-height: 260px;
        }
        .module-card ul {
            margin: 0;
            padding-left: 1.2rem;
        }
        .module-card li {
            margin-bottom: 0.4rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar is-primary" role="navigation" aria-label="main navigation">
        <div class="navbar-brand">
            <a class="navbar-item" href="/">
                <strong>LyCol</strong>
            </a>
            <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="navbarMenu">
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
                <span aria-hidden="true"></span>
            </a>
        </div>
        <div id="navbarMenu" class="navbar-menu">
            <div class="navbar-start">
                <a class="navbar-item" href="/">Accueil</a>
                <a class="navbar-item" href="/about">À propos</a>
                <a class="navbar-item" href="/contact">Contact</a>
            </div>
            <div class="navbar-end">
                <div class="navbar-item">
                    <div class="buttons">
                        <a class="button is-light" href="/auth/login">
                            <span class="icon">
                                <i class="fas fa-sign-in-alt"></i>
                            </span>
                            <span>Connexion</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero is-primary is-medium">
        <div class="hero-body">
            <div class="container">
                <div class="columns is-vcentered">
                    <div class="column is-6">
                        <h1 class="title is-1 has-text-white">
                            LyCol
                        </h1>
                        <h2 class="subtitle is-3 has-text-white">
                            Système de Gestion Scolaire Intégré
                        </h2>
                        <p class="has-text-white is-size-5">
                            LyCol, c'est <strong>douze (12) ans d'expérience</strong> dans la gestion des établissements secondaires et primaires, avec plusieurs clients satisfaits sur toute l'étendue du territoire camerounais.
                        </p>
                        <p class="has-text-white is-size-6 mt-3">
                            Solution adaptée à tout système éducatif: Maternelle, Primaire, Secondaire, Universitaire et Centre de formation professionnel.
                        </p>
                        <div class="buttons is-centered">
                            <a class="button is-white is-large" href="/auth/login">
                                <span class="icon">
                                    <i class="fas fa-sign-in-alt"></i>
                                </span>
                                <span>Accéder au système</span>
                            </a>
                        </div>
                    </div>
                    <div class="column is-6">
                        <div class="has-text-centered">
                            <i class="fas fa-graduation-cap feature-icon has-text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="section">
        <div class="container">
            <div class="intro-box mb-6">
                <h2 class="title is-4 section-title">LyCol en bref</h2>
                <p>
                    LyCol est une solution conçue pour tous types d'écoles, quelle que soit leur taille.
                    Elle centralise la gestion administrative, académique, financière et sécuritaire pour offrir le même niveau de performance à chaque établissement.
                </p>
            </div>

            <div class="has-text-centered mb-6">
                <h2 class="title is-2">Les Modules Intégrés</h2>
                <p class="subtitle is-4">Une couverture fonctionnelle complète pour votre établissement</p>
            </div>
            
            <div class="columns is-multiline">
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                                <i class="fas fa-money-bill-wave feature-icon has-text-primary"></i>
                                <h3 class="title is-4">Economat</h3>
                            </div>
                            <ul>
                                <li>Inscription, pensions et tranches</li>
                                <li>Budget, recettes et dépenses</li>
                                <li>Bus scolaire, carte d'accès, etc.</li>
                                <li>Salaire du personnel et bulletin</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                            <i class="fas fa-users feature-icon has-text-primary"></i>
                            <h3 class="title is-4">Scolarité</h3>
                            </div>
                            <ul>
                                <li>Suivi académique des élèves</li>
                                <li>Heures d'absence</li>
                                <li>Conseil de discipline et sanctions</li>
                                <li>Edition des fiches et listes</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                            <i class="fas fa-book feature-icon has-text-primary"></i>
                            <h3 class="title is-4">Études</h3>
                            </div>
                            <ul>
                                <li>Classes, matières, cycles et séries</li>
                                <li>Répartition des matières par classe</li>
                                <li>Disponibilité des enseignants</li>
                                <li>Emploi du temps automatique</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                            <i class="fas fa-chart-line feature-icon has-text-primary"></i>
                            <h3 class="title is-4">Examens</h3>
                            </div>
                            <ul>
                                <li>Saisie des notes, bulletins et relevés</li>
                                <li>Saisie des notes à partir du téléphone</li>
                                <li>Conseil de classe automatique</li>
                                <li>Stages et soutenances</li>
                                <li>Génération des anonymats</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                                <i class="fas fa-chart-bar feature-icon has-text-primary"></i>
                                <h3 class="title is-4">Statistiques</h3>
                            </div>
                            <ul>
                                <li>Procès verbaux des examens</li>
                                <li>Fiches statistiques des notes</li>
                                <li>Fiches statistiques des moyennes</li>
                                <li>Taux de réussite, meilleurs élèves</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                                <i class="fas fa-book-reader feature-icon has-text-primary"></i>
                                <h3 class="title is-4">Bibliothèque</h3>
                            </div>
                            <ul>
                                <li>Enregistrement des livres</li>
                                <li>Liste des abonnés</li>
                                <li>Emprunt/Retour des livres</li>
                                <li>Historique des mouvements et liste noire</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                                <i class="fas fa-comments feature-icon has-text-primary"></i>
                                <h3 class="title is-4">Messagerie</h3>
                            </div>
                            <ul>
                                <li>Envoie de SMS et email</li>
                                <li>Envoie des bulletins par email</li>
                                <li>Messages prédéfinis</li>
                                <li>Gestion des souscripteurs</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="column is-6">
                    <div class="card module-card">
                        <div class="card-content">
                            <div class="has-text-centered">
                                <i class="fas fa-shield-alt feature-icon has-text-primary"></i>
                                <h3 class="title is-4">Sécurité</h3>
                            </div>
                            <ul>
                                <li>Gestion des comptes et profils des utilisateurs</li>
                                <li>Contrôle des droits d'accès</li>
                                <li>Accès limité des enseignants à leur classe et à leur matière</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="content has-text-centered">
            <p>
                <strong>LyCol</strong> - Système de Gestion Scolaire Intégré
            </p>
            <p>
                <a href="/privacy">Confidentialité</a> | 
                <a href="/terms">Conditions d'utilisation</a> | 
                <a href="/help">Aide</a>
            </p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', () => {
            const burger = document.querySelector('.navbar-burger');
            const menu = document.querySelector('.navbar-menu');
            
            burger.addEventListener('click', () => {
                burger.classList.toggle('is-active');
                menu.classList.toggle('is-active');
            });
        });
    </script>
</body>
</html>