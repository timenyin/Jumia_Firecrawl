# Database Schema

## Overview

This database stores structured product data scraped from external sources.

---

## Visual Schema Diagram

---

## Table: products

| Field      | Type        | Description        |
| ---------- | ----------- | ------------------ |
| id         | INT         | Primary key (auto) |
| name       | TEXT        | Product name       |
| price      | VARCHAR(50) | Product price      |
| url        | TEXT        | Product link       |
| created_at | TIMESTAMP   | Insert timestamp   |

---

## Data Flow (Visual Logic)

```text
Scraper → Clean Data → Validate → Insert → Database
```
