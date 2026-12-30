# TOMS | Traffic Offence Management System

A PHP/MySQL web application for managing traffic offences, driver and vehicle information, and fine records across four role-specific portals. This repository is a portfolio adaptation of the original Smart Traffic Fine Management System.

## Web application modules

| Role | Workflows in the supplied source |
| --- | --- |
| Traffic Police Admin | Dashboard, officer and driver records, offence tickets, paid and pending fine views |
| Traffic Police Officer | Report an offence, look up driver history and vehicle/revenue licence information, view reported offences |
| Motor Traffic Department | Register drivers and manage driver records |
| Vehicle Driver | Review offence tickets, view pending/paid fines, profile and payment interface |

The code contains SMS notifications/verification and payment gateway integration. The live services are disabled by default in this portfolio copy and are not demonstrated or validated against a live provider.

## Technical stack

- PHP (server-rendered pages), MySQL/MariaDB and mysqli
- HTML, CSS, JavaScript, Bootstrap, jQuery, DataTables and Chart.js
- Composer dependency: PHPMailer

## Application architecture

```mermaid
flowchart TD
  A[Admin portal] --> E[PHP application]
  B[Traffic officer portal] --> E
  C[Motor traffic portal] --> E
  D[Driver portal] --> E
  E --> F[(MySQL / MariaDB)]
  E -. optional .-> G[SMS / Payment services]
```

## Source layout

- `admin/`, `tpo/`, `mtd/`, `user/` — role-specific pages and actions
- `assets/` — styling, JavaScript and bundled frontend libraries
- `database/schema.sql` — schema-only export (eight tables; no operational records)
- `connection.php` — environment-based database configuration

## Local setup

1. Install PHP with mysqli and cURL extensions, Apache or a compatible local web server, MySQL/MariaDB and Composer.
2. Run `composer install` in the project directory.
3. Create a fresh local database named `toms_db` and import `database/schema.sql`.
4. Set the database environment variables listed in `.env.example` in your local web server environment; the application does not automatically load a dotenv file.
5. Serve the project from the local web server. The schema deliberately contains no seed users or fine catalog. Provision synthetic test data through an authorized development procedure before attempting login.

Do not configure real payment or SMS credentials for a portfolio demonstration.

## Security and project status

This is legacy source for review and learning, not a production-ready traffic enforcement system. It contains legacy MD5 password handling and direct SQL queries, and requires authentication, authorization, input validation, session and payment-flow hardening. No live data, database dumps, account passwords, screenshots or API credentials are included. TLS certificate verification is enabled for SMS requests. PHP runtime and database end-to-end testing were not performed during this import.

## Attribution

Based on [Smart Traffic Fine Management System](https://github.com/samithawijesekara/2.2-Project-Smart-Traffic-Fine-Management-System). The source archive credits the original contributors:

- [Lakshitha Dhyan](https://github.com/Lakshitha99)
- [Chathura Ranasinghe](https://github.com/chathuralalinda)
- [Dasuni Udugama](https://github.com/DasuniMaheshika)
- [Samitha Wijesekara](https://github.com/samithawijesekara)

The adapted source includes changes to offence reporting, ticket management, notifications and payments relative to the upstream repository. Original authorship and third-party library notices remain with their respective contributors. Published with the repository owner's confirmed permission; no new license is asserted.

Portfolio: [Chadrack Irabaruta](https://github.com/chadrackirabaruta).
