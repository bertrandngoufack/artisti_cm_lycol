# Acces et mots de passe - LyCol

Date: 2026-05-13
Environnement: local / docker compose

## Application
- Base URL: http://localhost:8080
- Dashboard: http://localhost:8080/admin/dashboard
- Login: http://localhost:8080/auth/login

## Comptes application (documentation projet)
- Admin username: admin
- Admin password: admin123
Source: ACCES_LYCOL.md et README_LYCOL.md

## Base de donnees (depuis .env)
- Host: 127.0.0.1
- Port: 3309
- Database: lycol_db
- User: lycol_user
- Password: Bateau123

## MariaDB root (docker compose stack)
- User: root
- Password: root_lycol_2026

## phpMyAdmin
- URL: http://localhost:8081
- Host DB: db (in container network) / 127.0.0.1:3309 (from host tools)
- User: lycol_user
- Password: Bateau123

## Fichiers de sauvegarde generes
- SQL complet: backups/generated/lycol_full_20260513_194219.sql
- Docker init SQL copy: deployment_stack_complete_20260513/initdb/01-lycol-full.sql

## Commandes utiles
```bash
# Run app directly
php spark serve --host 0.0.0.0 --port 8080

# Start complete docker stack
cd deployment_stack_complete_20260513
docker compose up -d --build
```

## Securite
- Ces credentials sont sensibles. Changer les mots de passe avant mise en production.
