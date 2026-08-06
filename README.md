# Harbor & Key — Multi-Container Web System with Microservices

Final Performance Task: a Dockerized multi-container app with two integrated systems.

## Architecture

| System | Port | Container(s) | Purpose |
|---|---|---|---|
| **System 1 — Main System** (Harbor & Key Hotel Booking) | 80 | `nginx` + `php` | Full CRUD for hotel bookings |
| **System 2 — Microservice** (Employee API) | 81 | `nginx` + `php` | Returns employee JSON, consumed by System 1's dropdown |

One `nginx` container listens on both **80** and **81** with two separate
`server` blocks (`nginx/conf.d/default.conf`) — one rooted at
`/var/www/main_system`, the other at `/var/www/microservice`. Both blocks
hand `.php` requests to the same shared `php` (PHP-FPM) container. This
keeps the two systems on genuinely different ports while reusing one
app server, per the task's port-mapping table.

**Integration point:** `main_system/fetch_api.php` calls
`http://nginx:81/api.php` (the microservice, reached by its docker
service name) and returns the employee list used by the "Assigned staff"
dropdown on `create.php` and `update.php`.

### Services in `docker-compose.yml`

- `nginx` — nginx:alpine — ports 80, 81, 443
- `php` — custom build on `devilbox/php-fpm:8.2-work` (adds `mysqli`/`pdo_mysql`)
- `mysql` — mysql:8.0 — ports 3306, holds `hotel_db` + `employee_db`
- `phpmyadmin` — port 8080
- `workspace` — devilbox/php-fpm:8.2-work, dev shell mounted at `/shared/httpd`
- `redis` — redis:alpine — port 6379, available for caching

> Note: the task brief mentions "seven services" but only lists five in
> its table; this build uses one `nginx` container with two server
> blocks (rather than two separate nginx containers) to satisfy the
> "different ports" requirement, for six services total including
> redis. If your instructor specifically wants two separate nginx
> containers to hit seven, duplicate the `nginx` service block, split
> `default.conf` into two vhost files (one per container), and give
> the second container its own `container_name` and volume mounts.

## Running it

```bash
docker-compose up -d --build
```

- Main System: http://localhost
- Microservice: http://localhost:81
- phpMyAdmin: http://localhost:8080 (user: `root`, pass: `root_password`)
- MySQL: `localhost:3306` (user: `appuser`, pass: `apppassword`)

The `mysql/init/init.sql` script auto-creates `hotel_db` and
`employee_db` with sample data the first time the `mysql` container's
volume is empty (delete `mysql/data/` contents to reset).

## Folder structure

```
docker-compose.yml
nginx/conf.d/default.conf   # two server blocks: :80 and :81
nginx/ssl/                  # optional certs
php/Dockerfile
php/conf.d/php.ini
mysql/init/init.sql          # hotel_db + employee_db schema & seed data
mysql/data/                  # mysql volume (gitignored)
redis/data/                  # redis volume (gitignored)
workspace/
main_system/                 # System 1 — Port 80
  index.html
  style.css
  script.js
  db_config.php
  create.php
  read.php
  update.php
  delete.php
  fetch_api.php              # <- calls the microservice API
microservice/                # System 2 — Port 81
  index.php
  db_config.php
  api.php                    # <- returns employee JSON
  get_employees.php
```

## Submission checklist (per task instructions)

Split this codebase into **three public GitHub repos** before submitting:

1. `YourLastName_System1` — contents of `main_system/`
2. `YourLastName_System2` — contents of `microservice/`
3. `YourLastName_DockerCodebase` — everything else (`docker-compose.yml`,
   `nginx/`, `php/`, `mysql/`, `redis/`, `workspace/`) — this repo should
   `git clone` (or reference) the other two into `main_system/` and
   `microservice/` so `docker-compose up` still works standalone.

Plus:
- [ ] 15–25 min narrated screen recording of your dev process, uploaded to Google Drive (public link)
- [ ] Repo 1 link (public)
- [ ] Repo 2 link (public)
- [ ] Repo 3 link (public)
