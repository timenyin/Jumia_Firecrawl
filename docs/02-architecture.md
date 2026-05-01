# 02 - Architecture

## Tech Stack
*   **Backend:** PHP (REST APIs only, no HTML rendering in backend)
*   **Frontend:** Vanilla JS, HTML, Tailwind CSS (Clean, minimal, monospace-inspired)
*   **Database:** MySQL (PDO, secure schema)
*   **Scraping:** Firecrawl API (v2)

## Project Structure
```text
Fireflow/
├── .env
├── .gitignore
├── index.php
├── auth/          # Authentication flows
├── dashboard/     # User dashboard views
├── admin/         # Admin management views
├── api/           # Backend REST endpoints (JSON only)
├── messaging/     # Notification dispatchers (SMS, Email)
├── jobs/          # CRON scripts for background tracking
├── config/        # Environment and DB config
├── src/           # Core PHP services & classes
├── database/      # SQL schemas
└── docs/          # Project documentation
```

## Separation of Concerns (STRICT)
*   **API:** Must only return JSON. No HTML.
*   **Frontend:** Handles UI and routing. Consumes APIs.
*   **Services:** Business logic resides in `src/` (AuthService, ProductService).
*   **Jobs:** Pure CLI/CRON execution for scheduled tasks.
