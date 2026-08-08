<div align="center">

# 🏨 Harbor & Key — Docker Infrastructure

**Multi-Container Web System with Microservices**
*Final Performance Task*

</div>

---

## 📖 Overview

This repository holds the **Docker infrastructure** that powers the Harbor & Key hotel booking platform — a system split into two independent applications sharing one set of containers:

- 🏨 **System 1 — Main System** — full CRUD hotel booking app
- 🧩 **System 2 — Microservice** — employee API consumed by System 1

Both apps run behind a single Nginx container using two separate server blocks, share one PHP-FPM container, and read/write to their own dedicated MySQL databases.

## 🏗️ Architecture

| System | Port | Container(s) | Purpose |
|---|:---:|---|---|
| 🏨 **System 1** — Main System | `80` | `nginx` + `php` | Full CRUD for hotel bookings |
| 🧩 **System 2** — Microservice | `81` | `nginx` + `php` | Returns employee JSON, consumed by System 1's dropdown |

**How the pieces fit together:**

```
                    ┌─────────────────────────┐
                    │         nginx            │
                    │  :80  → main_system/     │
                    │  :81  → microservice/    │
                    └────────────┬─────────────┘
                                 │
                          ┌──────┴──────┐
                          │     php     │  (shared PHP-FPM)
                          └──────┬──────┘
                                 │
                    ┌────────────┴────────────┐
                    │          mysql            │
                    │  hotel_db │ employee_db   │
                    └────────────────────────────┘
```

One `nginx` container listens on **both 80 and 81**, using two separate `server` blocks defined in `nginx/conf.d/default.conf` — one rooted at `/var/www/main_system`, the other at `/var/www/microservice`. Both blocks hand off `.php` requests to the same shared `php` (PHP-FPM) container, keeping the two systems on genuinely different ports while reusing one app server.

**🔗 Integration point:** `main_system/fetch_api.php` calls `http://nginx:81/api.php` — reaching the microservice by its Docker service name — and returns the employee list used by the "Assigned staff" dropdown on `create.php` and `update.php`.

## 🧱 Services

| Service | Image | Port(s) | Notes |
|---|---|:---:|---|
| `nginx` | `nginx:alpine` | `80`, `81`, `443` | Two server blocks, one container |
| `php` | Custom build on `devilbox/php-fpm:8.2-work` | internal | Adds `mysqli` / `pdo_mysql` extensions |
| `mysql` | `mysql:8.0` | `3306` | Holds `hotel_db` + `employee_db` |
| `phpmyadmin` | `phpmyadmin/phpmyadmin` | `8080` | Database management UI |
| `workspace` | `devilbox/php-fpm:8.2-work` | internal | Dev shell, mounted at `/shared/httpd` |
| `redis` | `redis:alpine` | `6379` | Available for caching |

> **Note on service count:** the task brief mentions *seven* services but only lists five in its table. This build uses **one** `nginx` container with two server blocks (rather than two separate nginx containers) to satisfy the "different ports" requirement — six services total including Redis. If your instructor specifically wants two separate nginx containers to hit seven, duplicate the `nginx` service block, split `default.conf` into two vhost files (one per container), and give the second container its own `container_name` and volume mounts.

## 🚀 Getting Started

```powershell
docker-compose up -d --build
```

Once everything is up, here's where to find it:

| Service | URL | Credentials |
|---|---|---|
| 🏨 Main System | [http://localhost](http://localhost) | — |
| 🧩 Microservice | [http://localhost:81](http://localhost:81) | — |
| 🗄️ phpMyAdmin | [http://localhost:8080](http://localhost:8080) | `root` / `root_password` |
| 🐬 MySQL (external tools) | `localhost:3306` | `appuser` / `apppassword` |

The `mysql/init/init.sql` script auto-creates `hotel_db` and `employee_db` with sample data the **first time** the `mysql` container's volume is empty. To reset the database, delete the contents of `mysql/data/` and restart.

## 📁 Folder Structure

```
Casipong_DockerCodebase/
├── docker-compose.yml
├── .gitignore
├── nginx/
│   ├── conf.d/
│   │   └── default.conf     # two server blocks: :80 and :81
│   └── ssl/                  # optional certs
├── php/
│   ├── Dockerfile
│   └── conf.d/
│       └── php.ini
├── mysql/
│   ├── init/
│   │   └── init.sql          # hotel_db + employee_db schema & seed data
│   └── data/                 # mysql volume (gitignored)
├── redis/
│   └── data/                 # redis volume (gitignored)
├── workspace/
├── main_system/               # 🏨 System 1 — Port 80
│   ├── index.html
│   ├── style.css
│   ├── script.js
│   ├── db_config.php
│   ├── create.php
│   ├── read.php
│   ├── update.php
│   ├── delete.php
│   └── fetch_api.php          # → calls the microservice API
└── microservice/               # 🧩 System 2 — Port 81
    ├── index.php
    ├── db_config.php
    ├── api.php                 # → returns employee JSON
    └── get_employees.php
```

## 🔗 Related Repositories

This codebase is split into **three public repos** per the submission requirements:

| Repo | Contents |
|---|---|
| 🏗️ **[Casipong_DockerCodebase](https://github.com/casipong8964/Casipong_DockerCodebase)** *(this repo)* | `docker-compose.yml`, `nginx/`, `php/`, `mysql/`, `redis/`, `workspace/` |
| 🏨 **[Casipong_System1](https://github.com/casipong8964/Casipong_System1)** | Contents of `main_system/` |
| 🧩 **[Casipong_System2](https://github.com/casipong8964/Casipong_System2)** | Contents of `microservice/` |

## ✅ Submission Checklist

- [x] Repo 1 — `Casipong_System1` (public)
- [x] Repo 2 — `Casipong_System2` (public)
- [x] Repo 3 — `Casipong_DockerCodebase` (public, this repo)
- [ ] 15–25 min narrated screen recording of the dev process (uploaded to Google Drive, public link)

---

<div align="center">

**Author:** Jave Casipong ([@casipong8964](https://github.com/casipong8964))

</div>
