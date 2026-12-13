# Encyclopédie Kingdom Hearts

L'histoire de Kingdom Hearts racontée partie par partie (« chroniques »), dans l'ordre où elle se déroule. Seule la chronique de l'ère χ (χ, Unchained χ, Union χ, Dark Road) est rédigée pour l'instant ; les autres apparaissent sur l'accueil comme « à venir ».

- `backend/` : API Symfony 7.4 (Doctrine ORM, PostgreSQL 16).
- `frontend/` : React 19 + TypeScript (Vite, React Router).
- `compose.yaml` : environnement de développement Docker.

## Lancer en local

```
docker compose up
```

| Service  | URL                                   |
| -------- | ------------------------------------- |
| Front    | http://localhost:5173                 |
| API      | http://localhost:8000/api/chronicles  |
| Postgres | `localhost:5433` (app / app, base kh) |

Au premier démarrage, le conteneur `backend` génère son `APP_SECRET` (dans `backend/.env.dev.local`, non versionné), installe les dépendances, joue les migrations puis importe `backend/data/*.json` si la base est vide. Le front proxifie `/api` vers le backend : pas de CORS à gérer.

Commandes utiles :

```
docker compose exec backend php bin/console app:import-data            # réimporte les JSON (écrase la base)
docker compose exec backend php bin/console doctrine:migrations:diff   # génère une migration après une modification d'entité
docker compose down -v                                                 # tout arrêter et vider la base
```

## Pages

| URL                     | Page                                                                    |
| ----------------------- | ----------------------------------------------------------------------- |
| `/`                     | Accueil : toutes les chroniques sur une frise, dans l'ordre de l'histoire. |
| `/chroniques/:id`       | Une chronique publiée : carte par jeu, filtres, événements par époque. |
| `/chroniques/:id#event` | Idem, avec l'événement mis en évidence.                                 |

## API

Lecture seule, en JSON.

| Route                       | Contenu                                                                                    |
| --------------------------- | ------------------------------------------------------------------------------------------ |
| `GET /api/chronicles`       | Toutes les chroniques (avec nombre d'époques, d'événements et jeux concernés) et les jeux. |
| `GET /api/chronicles/{id}`  | Une chronique publiée avec ses jeux, époques, événements et sources. 404 sinon.            |
| `GET /api/games`            | Tous les jeux, dans l'ordre d'affichage.                                                   |
| `GET /api/eras`             | Toutes les époques, dans l'ordre chronologique.                                            |
| `GET /api/events`           | Tous les événements, triés par époque puis par `order`.                                    |
| `GET /api/sources`          | Toutes les sources citées (`id`, `label`, `url`).                                          |

## Modèle de données

Tables : `chronicle`, `era`, `event`, `event_game`, `game`, `source`, `event_source`.

- Une `chronicle` regroupe des époques (`era.chronicle_id`). Tant que `published` est faux, elle est listée sur l'accueil sans page.
- `event.sort_order` (exposé en `order`) : entier espacé de 10 pour insérer facilement.
- `event_game` et `event_source` portent une `position` : l'ordre des jeux d'un événement compte (le premier donne sa couleur au point de la chronique).
- `event.characters` est une liste JSON de noms ; `game.sources` une liste JSON de liens.

Les fichiers `backend/data/*.json` restent la source d'import (`chronicles.json`, `games.json`, `events.json`, `sources.json` ; chaque époque d'`events.json` indique sa `chronicle`). L'interface d'administration écrira directement en base.

## Polices

- **Titres** : [Kingdom Hearts](https://www.dafont.com/kingdom-hearts.font), par Eliot Truelove (donationware), dans `frontend/src/assets/fonts/`. Elle n'a ni accents, ni χ, ni la plupart des signes de ponctuation : le composant `KhText` affiche les titres sans accents (é → e) et χ devient X ; le texte d'origine reste accessible aux lecteurs d'écran. La ponctuation absente est prise dans Georgia. Les titres d'événements, qui sont des phrases, n'utilisent pas cette police.
- **Tout le reste** (texte courant, titres d'événements, filtres, compteurs) : [Yomogi](https://fonts.google.com/specimen/Yomogi), par Satsuyako (Google Fonts, SIL Open Font License), proche de la police des sous-titres de films japonais, avec les accents en plus. Elle n'a qu'une graisse : le gras synthétique est désactivé.
