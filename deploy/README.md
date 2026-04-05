# Deploy artifacts

- **`nginx-laravel.conf.example`** — Nginx site config; copy to the server and adjust `server_name`, `root`, and PHP-FPM socket (`php8.4-fpm.sock`).
- **`deploy.sh`** — Run on the server after `git pull` (Composer, npm build, migrate, Laravel caches).
- **`../scripts/install-server-debian.sh`** — Optional: install Nginx, **PHP 8.4**, Composer, Node on **Debian 12** via deb.sury.org (`sudo bash scripts/install-server-debian.sh` from repo root).
- **`github-actions-deploy.example.yml`** — Copy to `.github/workflows/` and configure secrets for SSH deploy.

Full checklist: [docs/deployment-lightsail.md](../docs/deployment-lightsail.md).
