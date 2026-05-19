# Procedure de deploiement Linux (restauration complete)

## 1) Prerequis serveur

- Ubuntu/Debian recent
- Acces sudo
- Nginx ou Apache
- PHP 8.2+ (avec extensions: intl, mbstring, xml, zip, curl, gd, mysqli)
- MariaDB client/server
- Composer
- unzip

Installation rapide (Ubuntu/Debian):

sudo apt update
sudo apt install -y nginx mariadb-server mariadb-client unzip git curl
sudo apt install -y php php-cli php-fpm php-mysql php-intl php-mbstring php-xml php-zip php-curl php-gd
sudo apt install -y composer

## 2) Copier les artefacts de sauvegarde

Fichiers produits:
- backups/full_backup_20260509_232044/LyCol_Professional_Env_Final_20250913_231500_20260509_232044.zip
- backups/full_backup_20260509_232044/lycol_db_20260509_232044.sql
- backups/full_backup_20260509_232044/backup_manifest_20260509_232044.txt

Copie vers serveur (exemple):

scp backups/full_backup_20260509_232044/LyCol_Professional_Env_Final_20250913_231500_20260509_232044.zip user@serveur:/tmp/
scp backups/full_backup_20260509_232044/lycol_db_20260509_232044.sql user@serveur:/tmp/
scp backups/full_backup_20260509_232044/backup_manifest_20260509_232044.txt user@serveur:/tmp/

## 3) Verifier l integrite

Sur le serveur:

cd /tmp
sha256sum -c backup_manifest_20260509_232044.txt

Resultat attendu: OK pour le zip et le sql.

## 4) Restaurer le code applicatif

sudo mkdir -p /var/www/lycol
sudo unzip -o /tmp/LyCol_Professional_Env_Final_20250913_231500_20260509_232044.zip -d /var/www/lycol

Le projet sera dans:
- /var/www/lycol

Installer les dependances PHP:

cd /var/www/lycol
composer install --no-dev --optimize-autoloader

Permissions:

sudo chown -R www-data:www-data /var/www/lycol
sudo find /var/www/lycol -type d -exec chmod 755 {} \;
sudo find /var/www/lycol -type f -exec chmod 644 {} \;
sudo chmod -R 775 /var/www/lycol/writable

## 5) Restaurer la base de donnees

Creer la base et l utilisateur (adapter mot de passe):

mysql -u root -p
CREATE DATABASE lycol_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'lycol_user'@'localhost' IDENTIFIED BY 'Bateau123';
GRANT ALL PRIVILEGES ON lycol_db.* TO 'lycol_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

Importer le dump:

mysql -u lycol_user -p lycol_db < /tmp/lycol_db_20260509_232044.sql

## 6) Configurer l application

Le projet utilise la config base dans:
- app/Config/Database.php

Valeurs actuelles attendues:
- host: 127.0.0.1
- port: 3309
- user: lycol_user
- password: Bateau123
- database: lycol_db

Si votre serveur MariaDB ecoute sur 3306, modifier le port dans app/Config/Database.php.

## 7) Configurer Nginx (exemple)

Fichier: /etc/nginx/sites-available/lycol

server {
    listen 80;
    server_name _;

    root /var/www/lycol/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.ht {
        deny all;
    }
}

Activer le site:

sudo ln -s /etc/nginx/sites-available/lycol /etc/nginx/sites-enabled/lycol
sudo nginx -t
sudo systemctl reload nginx

## 8) Verification post-deploiement

- Ouvrir la page login
- Verifier le dashboard admin
- Verifier les modules:
  - /admin/securite/roles
  - /admin/examens/report-cards
  - /admin/economat/payments

Test rapide HTTP:

curl -I http://localhost/

## 9) Procedure de rollback rapide

- Conserver une copie de l ancien /var/www/lycol avant restauration
- Conserver l ancien dump SQL
- En cas d incident:
  - restaurer le dossier precedent
  - restaurer l ancien dump SQL
  - redemarrer php-fpm + nginx

sudo systemctl restart php8.2-fpm
sudo systemctl restart nginx
