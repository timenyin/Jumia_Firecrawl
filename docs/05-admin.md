# 05 - Admin System

## Purpose
The administrative dashboard allows platform owners to manage users, monitor system health, and oversee subscriptions.

## Capabilities
*   **User Management:** View all registered users, assign roles (user/admin/manager), and delete users.
*   **Logs Monitoring:** View `scrape_logs` to ensure the Firecrawl API is performing optimally and track errors.
*   **Subscription Management:** View active subscriptions, upgrade/downgrade users, and handle billing states.

## Security
*   Admin endpoints MUST strictly verify the user's role via the session before returning data.
