# LyCol Complete Docker Stack

This stack starts the full application with a preloaded MariaDB dataset.

## Included
- CodeIgniter app on port 8080
- MariaDB on host port 3309
- phpMyAdmin on port 8081
- Full SQL data preload from `initdb/01-lycol-full.sql`

## Start
```bash
cd deployment_stack_complete_20260513
docker compose up -d --build
```

## Stop
```bash
docker compose down
```

## Reset DB volume and reload data
```bash
docker compose down -v
docker compose up -d --build
```

## URLs
- App: http://localhost:8080
- Dashboard: http://localhost:8080/admin/dashboard
- Login route: http://localhost:8080/auth/login
- phpMyAdmin: http://localhost:8081

## DB access from host
- Host: 127.0.0.1
- Port: 3309
- Database: lycol_db
- User: lycol_user
- Password: Bateau123

## Notes
- `docker compose down -v` deletes DB data volume and re-imports SQL on next start.
- Keep `.env` in project root aligned with DB host/port when running outside Docker app container.
