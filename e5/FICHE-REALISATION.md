# 🎓 Fiche de réalisation — BiblioTech

> Cette fiche prépare la ligne « BiblioTech » de votre **tableau de synthèse** (épreuve E5,
> rubrique *Réalisation en cours de formation*) et les pages correspondantes de votre portfolio.
> Ne cochez une compétence que si vous pouvez **montrer** ce que vous avez fait.

| | |
|---|---|
| **Intitulé** | BiblioTech — évolution d'une application web de médiathèque (Laravel) |
| **Contexte** | Situation professionnelle en formation, BTS SIO 2ᵉ année, option SLAM |
| **Période** | du 28/11/2026 au 28/11/2026 |
| **Dépôt** | https://github.com/chahinebelmahjoubpro-png/chahine_Laravel |
| **Application en ligne** | À renseigner après déploiement |
| **Technologies** | PHP 8.4, Laravel 13, MySQL 8.4, Blade/Bootstrap, Sanctum, PHPUnit, GitHub Actions, Codespaces |

## Ce que j'ai réalisé

J’ai repris l’application BiblioTech de la médiathèque afin de faire évoluer son catalogue,
son espace de gestion et son expérience utilisateur. J’ai réalisé les pages publiques, la
gestion des auteurs et des catégories, les rôles, les emprunts et une API REST sécurisée.
J’ai également modernisé l’interface graphique avec un gabarit responsive et des composants
visuels cohérents. La difficulté principale a été de conserver toutes les fonctionnalités
existantes tout en ajoutant les nouvelles règles métier. Je l’ai résolue en m’appuyant sur
les tests fournis, en ajoutant mes propres tests de non-régression et en vérifiant chaque
évolution avec la suite Laravel. J’ai enfin réalisé l’audit de sécurité, corrigé les affichages
risqués et mis à jour les dépendances vulnérables.

## Compétences du tableau de synthèse

| Compétence | Ce que je peux montrer | Séances | ☑ |
|---|---|---|---|
| **Gérer le patrimoine informatique** — *mettre en place et vérifier les niveaux d'habilitation associés à un service* | rôles adhérent / bibliothécaire / admin, middleware, 403 | 5, 7 | ☑ |
| **Gérer le patrimoine informatique** — *gérer des sauvegardes* | migrations réversibles, reprise des données auteurs | 2 | ☑ |
| **Répondre aux incidents et aux demandes d'assistance et d'évolution** — *traiter des demandes concernant les applications* | chaque séance part d'une demande de la médiathèque ; faille XSS vérifiée | 1 à 8 | ☑ |
| **Développer la présence en ligne de l'organisation** — *participer à l'évolution d'un site Web exploitant les données de l'organisation* | catalogue, catégories, auteurs, API pour l'application mobile | 1, 2, 7 | ☑ |
| **Travailler en mode projet** — *planifier les activités ; évaluer les indicateurs de suivi* | `PROGRESSION.md`, historique Git, tests verts par séance | 1 à 8 | ☑ |
| **Mettre à disposition des utilisateurs un service informatique** — *réaliser les tests d'intégration et d'acceptation ; déployer un service* | tests automatisés, CI, procédure de recette | 8 | ☑ |
| **Organiser son développement professionnel** — *mettre en œuvre des outils et stratégies de veille* | documentation Laravel 13, OWASP, `composer audit` | 8 | ☑ |

## Preuves à joindre au portfolio

- [ ] Capture : la liste de gestion et le formulaire avec erreurs de validation
- [ ] Capture : l'onglet **Actions** avec les séances au vert
- [ ] Extrait de code commenté : la migration de reprise des auteurs **ou** le service d'emprunt
- [ ] Capture : la faille XSS avant / après, et le test qui la verrouille
- [ ] Une requête et sa réponse JSON de l'API (avec le code HTTP)
