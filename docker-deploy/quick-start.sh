#!/bin/bash
# ========================================
# LyCol Docker Quick Start Script
# ========================================
# This script provides quick commands for common Docker operations

set -e

DOCKER_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(dirname "$DOCKER_DIR")"

echo "=================================================="
echo "  LyCol Docker Deployment - Quick Start"
echo "=================================================="
echo ""

# Function to display menu
show_menu() {
    echo "Select an option:"
    echo ""
    echo "1) Start services (Local MariaDB)"
    echo "2) Start services (Remote MariaDB)"
    echo "3) Stop services"
    echo "4) View logs"
    echo "5) Access database CLI"
    echo "6) Backup database"
    echo "7) Restore database"
    echo "8) Health check"
    echo "9) View status"
    echo "10) Clean up (remove containers)"
    echo ""
    echo "0) Exit"
    echo ""
}

# Function implementations
start_local() {
    echo "🚀 Starting LyCol with local MariaDB..."
    cd "$DOCKER_DIR"
    docker-compose up -d
    echo "✓ Services started!"
    echo "  Web: http://localhost"
    echo "  Database: localhost:3309"
    echo "  User: lycol_user / Password: Bateau123"
}

start_remote() {
    echo "🚀 Starting LyCol with remote MariaDB..."
    echo "Note: Update .env with your remote database credentials first"
    cd "$DOCKER_DIR"
    docker-compose -f docker-compose.remote-db.yml up -d
    echo "✓ Services started!"
    echo "  Web: http://localhost"
    echo "  Database: Configured via .env (REMOTE_DB_HOST)"
}

stop_services() {
    echo "⏸️  Stopping services..."
    cd "$DOCKER_DIR"
    docker-compose down
    echo "✓ Services stopped"
}

view_logs() {
    echo "📋 Select service:"
    echo "1) All"
    echo "2) PHP"
    echo "3) Nginx"
    echo "4) MariaDB"
    echo "5) Redis"
    read -p "Choice: " svc_choice
    
    cd "$DOCKER_DIR"
    case $svc_choice in
        1) docker-compose logs -f ;;
        2) docker-compose logs -f php ;;
        3) docker-compose logs -f nginx ;;
        4) docker-compose logs -f mariadb ;;
        5) docker-compose logs -f redis ;;
        *) echo "Invalid choice" ;;
    esac
}

access_database() {
    echo "📊 Accessing MariaDB CLI..."
    cd "$DOCKER_DIR"
    docker-compose exec mariadb mysql -u lycol_user -pBateau123 lycol_db
}

backup_database() {
    echo "💾 Backing up database..."
    BACKUP_FILE="$DOCKER_DIR/backups/lycol_backup_$(date +%Y%m%d_%H%M%S).sql"
    mkdir -p "$DOCKER_DIR/backups"
    cd "$DOCKER_DIR"
    docker-compose exec -T mariadb mysqldump -u lycol_user -pBateau123 lycol_db > "$BACKUP_FILE"
    echo "✓ Backup created: $BACKUP_FILE"
    ls -lh "$BACKUP_FILE"
}

restore_database() {
    echo "📂 Select backup file to restore:"
    cd "$DOCKER_DIR"
    
    # List available backups
    if [ -z "$(find . -maxdepth 3 -name "*.sql" -type f 2>/dev/null | head -1)" ]; then
        echo "No backup files found"
        return
    fi
    
    select backup in $(find . -maxdepth 3 -name "*.sql" -type f 2>/dev/null | sort -r); do
        if [ -n "$backup" ]; then
            echo "Restoring from: $backup"
            read -p "Are you sure? (yes/no): " confirm
            if [ "$confirm" = "yes" ]; then
                docker-compose exec -T mariadb mysql -u lycol_user -pBateau123 lycol_db < "$backup"
                echo "✓ Restore completed"
            else
                echo "Restore cancelled"
            fi
            break
        fi
    done
}

health_check() {
    echo "🏥 Health Check:"
    cd "$DOCKER_DIR"
    
    echo ""
    echo "Services Status:"
    docker-compose ps
    
    echo ""
    echo "Web Server Health:"
    curl -s http://localhost/health || echo "❌ Not responding"
    
    echo ""
    echo "Database Connection:"
    docker-compose exec -T mariadb mysqladmin ping -u lycol_user -pBateau123 || echo "❌ Database not responding"
    
    echo ""
    echo "Redis Connection:"
    docker-compose exec -T redis redis-cli ping || echo "❌ Redis not responding"
}

view_status() {
    echo "📊 Container Status:"
    cd "$DOCKER_DIR"
    docker-compose ps
    
    echo ""
    echo "📈 Resource Usage:"
    docker stats --no-stream
}

cleanup() {
    echo "🧹 WARNING: This will remove all containers!"
    read -p "Are you sure? (yes/no): " confirm
    if [ "$confirm" = "yes" ]; then
        cd "$DOCKER_DIR"
        docker-compose down -v
        echo "✓ Cleanup completed"
    else
        echo "Cleanup cancelled"
    fi
}

# Main loop
while true; do
    show_menu
    read -p "Enter your choice: " choice
    
    case $choice in
        1) start_local ;;
        2) start_remote ;;
        3) stop_services ;;
        4) view_logs ;;
        5) access_database ;;
        6) backup_database ;;
        7) restore_database ;;
        8) health_check ;;
        9) view_status ;;
        10) cleanup ;;
        0) echo "Goodbye!"; exit 0 ;;
        *) echo "Invalid choice. Please try again." ;;
    esac
    
    echo ""
    echo "Press Enter to continue..."
    read
    clear
done
