# LyCol Docker Deployment Guide

## Overview

This guide provides instructions for deploying the LyCol educational management system using Docker Compose. Two configurations are available:

1. **Local Deployment** (`docker-compose.yml`) - MariaDB database runs inside Docker
2. **Remote Deployment** (`docker-compose.remote-db.yml`) - Uses external MariaDB database

## Project Structure

```
docker-deploy/
├── docker-compose.yml                 # Local MariaDB configuration
├── docker-compose.remote-db.yml       # Remote MariaDB configuration
├── .env.docker                         # Environment variables template
├── mariadb.conf                        # MariaDB server configuration
├── nginx/
│   ├── nginx.conf                     # Nginx main configuration
│   ├── conf.d/
│   │   └── lycol.conf                # LyCol server block configuration
│   └── ssl/                           # SSL certificates (optional)
├── php/
│   ├── Dockerfile                     # PHP-FPM image definition
│   ├── php.ini                        # PHP configuration
│   └── www.conf                       # PHP-FPM worker pool configuration
└── scripts/
    └── init.sql                       # Database initialization script
```

## Prerequisites

- Docker Engine 20.10+
- Docker Compose 2.0+
- At least 4GB available RAM
- 5GB free disk space (for database volume)

## Installation

### Step 1: Clone/Download Project Files

```bash
cd /path/to/LyCol_Professional_Env_Final_20250913_231500
ls -la docker-deploy/
```

### Step 2: Configuration

#### For Local Deployment (MariaDB in Docker)

```bash
cd docker-deploy

# Copy environment template
cp .env.docker .env

# Edit .env if needed (database credentials, timezone, etc.)
nano .env
```

#### For Remote Deployment (External MariaDB)

```bash
cd docker-deploy

# Copy environment template
cp .env.docker .env

# Edit .env with remote database credentials
nano .env

# Key variables to update:
# - database.default.hostname=your.remote.db.host
# - database.default.port=3306
# - database.default.username=your_db_user
# - database.default.password=your_db_password
```

### Step 3: Create Local Environment File in Project Root

```bash
cd .. # Navigate to project root
cp docker-deploy/.env.docker .env

# Update database credentials in .env if using remote DB
nano .env
```

## Starting the Application

### Local Deployment (with MariaDB in Docker)

```bash
cd docker-deploy

# Start all services (build on first run)
docker-compose up -d

# Check services status
docker-compose ps

# View logs
docker-compose logs -f

# View PHP logs
docker-compose logs -f php

# View Nginx logs
docker-compose logs -f nginx

# View MariaDB logs
docker-compose logs -f mariadb
```

### Remote Deployment (external MariaDB)

```bash
cd docker-deploy

# Start services (without MariaDB)
docker-compose -f docker-compose.remote-db.yml up -d

# Check services status
docker-compose -f docker-compose.remote-db.yml ps

# View logs
docker-compose -f docker-compose.remote-db.yml logs -f
```

## Accessing the Application

### Local Access

- **Web Application**: http://localhost
- **Direct access**: http://localhost:80
- **Database (MariaDB)**: localhost:3309
  - User: `lycol_user`
  - Password: `Bateau123`
  - Database: `lycol_db`

### With Custom Domain

Edit `/etc/hosts` (on your host machine):

```bash
sudo nano /etc/hosts

# Add:
127.0.0.1 lycol.local
```

Then access at: `http://lycol.local`

## Database Management

### Accessing MariaDB CLI

#### Local Deployment

```bash
docker-compose exec mariadb mysql -u lycol_user -pBateau123 lycol_db

# Or with root
docker-compose exec mariadb mysql -u root -proot_lycol_2026 lycol_db
```

#### Remote Deployment

```bash
# Access your external database directly using your credentials
mysql -h your.remote.db.host -u your_user -p your_password -P 3306 your_database
```

### Database Backup

```bash
# Local backup
docker-compose exec mariadb mysqldump -u lycol_user -pBateau123 lycol_db > backup_$(date +%Y%m%d_%H%M%S).sql

# Remote backup (from host)
mysqldump -h your.remote.db.host -u your_user -p your_password your_database > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Restore Database

```bash
# For local MariaDB
docker-compose exec -T mariadb mysql -u lycol_user -pBateau123 lycol_db < backup_20260511_010035.sql

# For remote database
mysql -h your.remote.db.host -u your_user -p your_database < backup_20260511_010035.sql
```

## Redis Management

### Access Redis CLI

```bash
docker-compose exec redis redis-cli
# Password: lycol_redis_secure_2026

# Authenticate
auth lycol_redis_secure_2026

# Test
ping
```

### Redis Commands

```bash
# Inside redis-cli:
FLUSHDB              # Clear current database
FLUSHALL             # Clear all databases
INFO                 # Server information
DBSIZE               # Number of keys
KEYS *               # List all keys
```

## Scaling & Performance

### Adjust PHP-FPM Workers

Edit `php/www.conf`:

```ini
pm.max_children = 100      # Increase for higher traffic
pm.start_servers = 20
pm.min_spare_servers = 10
pm.max_spare_servers = 40
```

Then rebuild:

```bash
docker-compose up -d --build php
```

### Adjust MariaDB Buffer Pool

Edit `mariadb.conf`:

```ini
innodb_buffer_pool_size = 512M    # Increase for large datasets
```

Then restart:

```bash
docker-compose restart mariadb
```

## Monitoring

### View Container Logs

```bash
# All containers
docker-compose logs

# Specific service
docker-compose logs -f php
docker-compose logs -f nginx
docker-compose logs -f mariadb
docker-compose logs -f redis

# Last 100 lines
docker-compose logs --tail=100 php
```

### View Container Stats

```bash
docker stats lycol_php lycol_nginx lycol_mariadb lycol_redis
```

### Health Status

```bash
# Check if services are healthy
docker-compose ps

# Manual health test
curl http://localhost/health
```

## Stopping & Cleanup

```bash
# Stop all services (data preserved)
docker-compose down

# Stop and remove volumes (WARNING: deletes database)
docker-compose down -v

# Remove unused images/volumes
docker system prune
```

## Troubleshooting

### MariaDB Connection Error

```bash
# Check if service is running
docker-compose ps mariadb

# View logs
docker-compose logs mariadb

# Verify connectivity
docker-compose exec php nc -zv mariadb 3306
```

### PHP-FPM Not Starting

```bash
# View PHP logs
docker-compose logs php

# Verify PHP module compilation
docker-compose exec php php -m
```

### Nginx Cannot Connect to PHP-FPM

```bash
# Check PHP-FPM socket/port
docker-compose exec php netstat -tlnp | grep 9000

# Restart PHP-FPM
docker-compose restart php
```

### Permission Issues on Files

```bash
# Fix ownership
docker-compose exec php chown -R appuser:appgroup /var/www/html

# Fix permissions
docker-compose exec php chmod -R 755 /var/www/html/writable
```

### Slow Query Performance

1. Enable slow query log (already configured in `mariadb.conf`)
2. Check logs:
   ```bash
   docker-compose exec mariadb tail -f /var/log/mysql/slow_queries.log
   ```
3. Optimize queries or add database indexes

## Production Considerations

### Security Best Practices

1. **Change Default Credentials**: Update passwords in `.env` and docker-compose files
2. **Enable HTTPS**: Generate SSL certificates and update nginx configuration
3. **Restrict Access**: Configure firewall rules (only allow ports 80/443)
4. **Database Backups**: Implement automated backup strategy
5. **Keep Images Updated**: Regularly pull latest security patches

### Environment Variables to Update in Production

```bash
# .env or docker-compose file
MYSQL_ROOT_PASSWORD=very_secure_password_here
MYSQL_PASSWORD=another_secure_password_here
encryption.key=generate_new_hex_key_here
REDIS_PASSWORD=redis_secure_password_here
```

### SSL/HTTPS Setup

1. Place certificates in `nginx/ssl/`:
   ```bash
   - nginx/ssl/cert.pem
   - nginx/ssl/key.pem
   ```

2. Uncomment HTTPS section in `nginx/conf.d/lycol.conf`
3. Restart nginx:
   ```bash
   docker-compose restart nginx
   ```

### Database Replication/Backups

- Configure automated backups using `mysqldump` in a cron job
- Or use Docker volume snapshots for point-in-time recovery

## Support & Updates

For issues or updates, refer to:
- Docker Documentation: https://docs.docker.com
- CodeIgniter 4: https://codeigniter.com
- MariaDB: https://mariadb.com/kb/en/documentation/

---

**Last Updated**: 2026-05-11
**Version**: 1.0
