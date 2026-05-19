# Document complet des acces - LyCol

Date: 2026-05-13
Contexte: sauvegarde complete + stack Docker Compose (Apache + PHP + MariaDB 11 + phpMyAdmin)

## Application
- URL principale: http://localhost:8080
- Dashboard admin: http://localhost:8080/admin/dashboard
- Login: http://localhost:8080/auth/login

## Comptes application (documentation existante)
- Utilisateur admin: admin
- Mot de passe admin: admin123
- Sources: ACCES_LYCOL.md, README_LYCOL.md

## Base de donnees (depuis host)
- Host: 127.0.0.1
- Port: 3309
- Database: lycol_db
- User: lycol_user
- Password: Bateau123

## MariaDB 11 (dans la stack)
- Service: db
- Image: mariadb:11
- Port expose host: 3309 -> 3306
- Root user: root
- Root password: root_lycol_2026

## phpMyAdmin
- URL: http://localhost:8081
- User: lycol_user
- Password: Bateau123

## Sauvegardes generees
- Dump SQL complet (port 3309): backups/generated/lycol_full_mariadb3309_20260513_194959.sql
- Copie SQL pour init Docker: deployment_stack_apache_php_mariadb11_20260513/initdb/01-lycol-full.sql

## Stack Docker Compose complete
- Fichier compose: deployment_stack_apache_php_mariadb11_20260513/docker-compose.yml
- Apache conf: deployment_stack_apache_php_mariadb11_20260513/apache/lycol.conf
- Dockerfile Apache: deployment_stack_apache_php_mariadb11_20260513/apache/Dockerfile
- Dockerfile PHP-FPM: deployment_stack_apache_php_mariadb11_20260513/php/Dockerfile
- Guide start: deployment_stack_apache_php_mariadb11_20260513/README_START.md

## Commandes de demarrage
```bash
cd deployment_stack_apache_php_mariadb11_20260513
docker compose up -d --build
```

## Commandes d arret
```bash
docker compose down
```

## Reimport complet de la base
```bash
docker compose down -v
docker compose up -d --build
```

## Securite
- Ce document contient des secrets. Changer tous les mots de passe avant mise en production.
