
# ECLO Fashion – Inventory and Order Management System

A web-based Inventory and Order Management System for **ECLO Fashion**, a small fashion design and tailoring business in Horana, Sri Lanka. It replaces paper order slips and manual month-end tallies with one simple system for designs, orders, stock and monthly reports, built for a two-person team (Owner/Designer and Helper).

## Features
- **Design & product management:** unique Dress Code, material checklist, automatic production cost.
- **Order management:** create orders, track status (Pending → Shipped → Delivered), search and filter.
- **Inventory management:** stock by size and colour, automatic deduction, low-stock alerts.
- **Dashboard & reports:** stock and order overview, monthly summary report.
- **Courier tracking:** tracking reference and optional courier sync toggle.

## Tech Stack
- **Backend:** Laravel 13 (PHP)
- **Database:** SQLite
- **Frontend:** Blade templates, Bootstrap 5
- **Tools:** Git/GitHub, JIRA, Figma, VS Code, Composer

## Team – Group 28 (EER4189_2025)
| Name | Index No. |
|---|---|
| W.M.P.T.B Marambe | 721420286 |
| T.A.N.S. Karunathilaka | 323597788 |
| L.G.P Chamuditha | 423597594 |
| E.D.M Perera | 521437395 |

Supervisor: Dr. K.V.J. Padmini

## Getting Started
```bash
git clone <repository-url>
cd ECLO-system
composer install
npm install && npm run build
cp .env.example .env
php artisan key:generate
touch database/database.sqlite      # on Windows: type nul > database\database.sqlite
php artisan migrate --seed
php artisan serve
```
Open http://127.0.0.1:8000 in your browser.

## Branching
- `main` – stable code
- `develop` – integration branch
- `feature/*` – one branch per module, merged into `develop` through a Pull Request
