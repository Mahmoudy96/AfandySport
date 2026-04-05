#!/usr/bin/env bash
# Debian 12 (bookworm) + deb.sury.org: Nginx, PHP 8.4 FPM, extensions, Composer, Node 20 LTS.
# From project root on the server: sudo bash scripts/install-server-debian.sh
set -euo pipefail

export DEBIAN_FRONTEND=noninteractive

apt-get update -y
apt-get install -y ca-certificates curl gnupg lsb-release

# PHP packages from deb.sury.org (PHP 8.4 on Debian Bookworm)
curl -sSLo /tmp/php.gpg https://packages.sury.org/php/apt.gpg
install -d /etc/apt/keyrings
gpg --batch --dearmor -o /etc/apt/keyrings/php.gpg /tmp/php.gpg
echo "deb [signed-by=/etc/apt/keyrings/php.gpg] https://packages.sury.org/php/ $(lsb_release -sc) main" >/etc/apt/sources.list.d/php.list
apt-get update -y

apt-get install -y nginx \
  php8.4-fpm php8.4-cli php8.4-common \
  php8.4-pgsql php8.4-mbstring php8.4-xml php8.4-curl \
  php8.4-zip php8.4-bcmath php8.4-intl \
  git unzip

curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

curl -fsSL https://deb.nodesource.com/setup_20.x | bash -
apt-get install -y nodejs

systemctl enable --now nginx
systemctl enable --now php8.4-fpm

echo "Done. PHP: $(php -v | head -1). Configure Nginx and point fastcgi_pass to /run/php/php8.4-fpm.sock"
