# Docker Deployment Configuration for LyCol

Complete Docker Compose setup for LyCol educational management system with professional production-ready configurations.

## Quick Start

### Local Deployment (MariaDB in Docker)

```bash
cd docker-deploy
docker-compose up -d
# Access at: http://localhost
```

### Remote Deployment (External MariaDB)

```bash
cd docker-deploy
# Edit .env with your remote database credentials
nano .env
docker-compose -f docker-compose.remote-db.yml up -d
```

## Files Overview

### Docker Compose Files

#### `docker-compose.yml`
- **Purpose**: Local deployment with internal MariaDB
- **Services**: 
  - **php** (8.2-fpm): PHP-FPM with CodeIgniter 4 support
  - **nginx** (1.25): Web server and reverse proxy
  - **mariadb** (11.0): Database server on port 3309
  - **redis** (7): Cache and session storage
- **Best For**: Development, testing, local deployments
- **Database**: Internal container with persistent volume

#### `docker-compose.remote-db.yml`
- **Purpose**: Deployment with external MariaDB server
- **Services**:
  - **php** (8.2-fpm): PHP-FPM configured for remote DB
  - **nginx** (1.25): Web server
  - **redis** (7): Local cache/sessions
- **Best For**: Production, multi-server setups, using managed database services
- **Database**: Connect via environment variables to external server

### PHP Configuration

#### `php/Dockerfile`
- Alpine-based PHP 8.2-FPM image (smaller, faster)
- Pre-installed extensions: MySQLi, PDO, Redis, GD, mbstring, bcmath, intl, etc.
- Non-root user `appuser` for security
- Composer pre-installed for dependency management
- Health check configured

#### `php/php.ini`
- Production-ready PHP settings
- Error logging to file (not to stdout)
- Session storage in Redis for horizontal scaling
- Opcache enabled for performance
- Upload limits: 100MB files
- Memory limit: 256MB
- Execution timeout: 120 seconds
- Security: Disabled dangerous functions (exec, system, shell_exec, etc.)

#### `php/www.conf`
- PHP-FPM worker pool configuration
- Dynamic process manager: scales 5-20 spare processes
- Request timeout: 120 seconds
- Slow request logging enabled
- Environment variables for database/Redis/PHP configuration

### Web Server Configuration

#### `nginx/nginx.conf`
- Main Nginx configuration file
- Gzip compression enabled for all text content
- Security headers configured (X-Frame-Options, CSP, etc.)
- Performance optimizations (sendfile, tcp_nodelay, keepalive)
- SSL ready (configuration included but commented)
- Upstream PHP backend connection pooling

#### `nginx/conf.d/lycol.conf`
- LyCol application server configuration
- Upstream PHP-FPM backend with connection pooling
- Rewrite rules for CodeIgniter 4 front controller routing
- Static file caching (30 days for CSS/JS/images)
- Security: Blocks access to sensitive files (\.env, config.php, etc.)
- CSRF protection compatible
- Error pages handling
- Health check endpoint at `/health`
- SSL configuration available (commented)

### Database Configuration

#### `mariadb.conf`
- UTF-8MB4 character set for multi-language support
- InnoDB storage engine with optimized buffer pool (256MB)
- Binary logging enabled for backup/replication
- Slow query logging (2+ second queries)
- Connection pool: 1000 max connections
- Performance tuning for educational management system
- Query cache disabled (optimal for MariaDB 10.5+)

#### `scripts/init.sql`
- Database initialization script (runs on first container start)
- Creates base tables: users, roles, permissions, academic_years
- Sets up default roles: admin, director, teacher, student, parent, accountant, librarian
- Configures initial privileges for lycol_user
- Character set and collation configuration

### Environment & Deployment

#### `.env.docker`
- Template environment variables for all services
- Database configuration (hostname, port, credentials)
- Redis configuration with authentication
- Session and CSRF settings
- Security encryption key
- Email configuration (SMTP)
- Performance tuning parameters
- Upload restrictions and API settings

#### `DEPLOYMENT_GUIDE.md`
- Complete step-by-step deployment instructions
- Prerequisites and installation guide
- Database management (backup, restore, access)
- Monitoring and troubleshooting
- Production best practices
- Security hardening recommendations
- SSL/HTTPS setup
- Scaling considerations

## Key Features

### Security
- ✅ Non-root container users
- ✅ Disabled dangerous PHP functions
- ✅ SQL injection prevention (prepared statements)
- ✅ CSRF token validation
- ✅ Session security (HttpOnly, SameSite cookies)
- ✅ Environment variable isolation (no credentials in code)
- ✅ Security headers (X-Frame-Options, X-Content-Type-Options, etc.)

### Performance
- ✅ Redis caching layer
- ✅ PHP Opcache enabled
- ✅ Nginx gzip compression
- ✅ Static file caching (30 days)
- ✅ Connection pooling (PHP-FPM, Nginx-PHP)
- ✅ InnoDB optimized for InnoDB
- ✅ Dynamic PHP worker scaling (5-20 processes)

### Reliability
- ✅ Health checks on all services
- ✅ Auto-restart on failure (unless-stopped policy)
- ✅ Database persistent volume (survives container restart)
- ✅ Proper signal handling (graceful shutdown)
- ✅ Slow query logging for troubleshooting
- ✅ Error logging in all services

### Flexibility
- ✅ Environment variable override support
- ✅ Dual deployment modes (local DB / remote DB)
- ✅ Network isolation with dedicated bridge network
- ✅ Volume mounts for easy code updates (no rebuild needed)
- ✅ SSL/HTTPS ready
- ✅ Easy horizontal scaling

## Volume Management

### Persistent Volumes
- **mariadb_data**: Database files (only with docker-compose.yml)
- **redis_data**: Redis persistence (RDB snapshots)

### Bind Mounts
- **Project root** → `/var/www/html`: Application code (live updates)
- **nginx/ssl** → `/etc/nginx/ssl`: SSL certificates (optional)

## Network Configuration

- **Bridge Network**: `lycol_network` (local) or `lycol_network_remote` (remote)
- **Container Hostname**: Services use container names (e.g., `mariadb:3306` from PHP)
- **Port Mapping**:
  - HTTP: 80 → 80
  - HTTPS: 443 → 443 (optional)
  - MariaDB: 3309 → 3306
  - Redis: 6379 → 6379

## Credentials & Passwords

### Default Credentials (Change in Production!)

**MariaDB:**
- Root Password: `root_lycol_2026`
- User: `lycol_user`
- Password: `Bateau123`
- Database: `lycol_db`
- Port: `3309`

**Redis:**
- Password: `lycol_redis_secure_2026`
- Port: `6379`

**Application:**
- Update encryption key in `.env`
- Configure CSRF tokens
- Set secure session cookie

### Production Recommendations

1. Generate strong random passwords
2. Use environment variables for all secrets
3. Never commit passwords to version control
4. Use Docker secrets for sensitive data (Swarm/Kubernetes)
5. Rotate credentials regularly
6. Use SSL/TLS for all connections

## Troubleshooting

### Container won't start?
```bash
docker-compose logs service_name
```

### Database connection error?
```bash
docker-compose exec php mysql -h mariadb -u lycol_user -pBateau123 -e "SELECT 1"
```

### Nginx can't connect to PHP?
```bash
docker-compose restart php
```

### Storage space issues?
```bash
docker system prune -a --volumes
```

See `DEPLOYMENT_GUIDE.md` for comprehensive troubleshooting.

## Support

- **Docker Docs**: https://docs.docker.com
- **CodeIgniter 4**: https://codeigniter.com/user_guide/
- **MariaDB**: https://mariadb.com/kb/en/
- **Nginx**: https://nginx.org/en/docs/

---

**Created**: 2026-05-11
**Version**: 1.0 - Production Ready
