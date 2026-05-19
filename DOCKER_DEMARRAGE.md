# Demarrage Docker du projet LyCol

## Services fournis

- app: PHP 8.2 + Apache (CodeIgniter public/)
- db: MariaDB 10.11
- phpmyadmin: interface web de gestion base

## Ports

- Application: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- MariaDB host: 127.0.0.1:3309

## Lancer

Depuis la racine du projet:

docker compose up -d --build

## Verifier

docker compose ps
docker compose logs -f app

## Arreter

docker compose down

## Reinitialiser completement (base incluse)

docker compose down -v

Puis relancer:

docker compose up -d --build

## Notes importantes

- Le dump SQL est injecte automatiquement au premier demarrage de db via:
  backups/full_backup_20260509_232044/lycol_db_20260509_232044.sql
- L import automatique ne se fait qu a l initialisation du volume db_data.
- Si vous voulez reimporter le dump, faites: docker compose down -v puis up.
