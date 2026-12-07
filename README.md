# Encyclopédie Kingdom Hearts

Chronique de l'ère χ : les événements de Kingdom Hearts χ, Unchained χ, Union χ et Dark Road, dans l'ordre de l'histoire.

- `backend/` : API Symfony 7.4 (Doctrine ORM, PostgreSQL 16).
- `frontend/` : React 19 + TypeScript (Vite).
- `compose.yaml` : environnement de développement Docker.

## Lancer en local

```
docker compose up
```

| Service  | URL                                   |
| -------- | ------------------------------------- |
| Front    | http://localhost:5173                 |
| API      | http://localhost:8000/api/events      |
| Postgres | `localhost:5433` (app / app, base kh) |

Au premier démarrage, le conteneur `backend` installe les dépendances, joue les migrations puis importe `backend/data/*.json` si la base est vide. Le front proxifie `/api` vers le backend : pas de CORS à gérer.

Commandes utiles :

```
docker compose exec backend php bin/console app:import-data            # réimporte les JSON (écrase la base)
docker compose exec backend php bin/console doctrine:migrations:diff   # génère une migration après une modification d'entité
docker compose down -v                                                 # tout arrêter et vider la base
```

## API

Lecture seule, en JSON. Les formats reprennent ceux des anciens fichiers `data/*.json`.

| Route              | Contenu                                                                   |
| ------------------ | ------------------------------------------------------------------------- |
| `GET /api/games`   | Jeux, dans l'ordre d'affichage.                                           |
| `GET /api/eras`    | Époques, dans l'ordre chronologique.                                      |
| `GET /api/events`  | Événements triés par époque puis par `order` (ordre de l'histoire).       |
| `GET /api/sources` | Sources citées (`id`, `label`, `url`).                                    |

## Modèle de données

Tables : `game`, `era`, `event`, `event_game`, `source`, `event_source`.

- `event.sort_order` (exposé en `order`) : entier espacé de 10 pour insérer facilement.
- `event_game` et `event_source` portent une `position` : l'ordre des jeux d'un événement compte (le premier donne sa couleur au point de la chronique).
- `event.characters` est une liste JSON de noms ; `game.sources` une liste JSON de liens.

Les fichiers `backend/data/*.json` restent la source d'import ; l'interface d'administration écrira directement en base.
