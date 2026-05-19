# Stack Docker Complete - Apache + PHP + MariaDB 11 + phpMyAdmin

## Services
- Apache: port 8080
- PHP-FPM: service interne
- MariaDB 11: port 3309
- phpMyAdmin: port 8081

## Pre-requis
- Docker et Docker Compose installes
- Dump SQL complet present dans `initdb/01-lycol-full.sql`

## Demarrage
```bash
cd deployment_stack_apache_php_mariadb11_20260513
docker compose up -d --build
```

## Verification rapide
```bash
curl -I http://localhost:8080/
curl -I http://localhost:8080/admin/dashboard
curl -I http://localhost:8080/auth/login
```

## Arret
```bash
docker compose down
```

## Reinitialiser la base avec reimport complet
```bash
docker compose down -v
docker compose up -d --build
```

## Acces
- Application: http://localhost:8080
- Dashboard: http://localhost:8080/admin/dashboard
- Login: http://localhost:8080/auth/login
- phpMyAdmin: http://localhost:8081

## Base de donnees depuis host
- Host: 127.0.0.1
- Port: 3309
- Database: lycol_db
- User: lycol_user
- Password: Bateau123
