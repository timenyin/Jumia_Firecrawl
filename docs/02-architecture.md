---

# 📄 UPDATED: `02-architecture.md` (ADD VISUAL CONTEXT)

```md
# System Architecture

## System Flow Diagram



---

## Flow

[ Firecrawl API ]
↓
[ PHP Scraper Service ]
↓
[ Data Processing Layer ]
↓
[ MySQL Database ]
↓
[ GraphQL API ]
↓
[ Frontend Dashboard ]

---

## Layer Breakdown

### Scraper Layer

- Handles Firecrawl API calls
- Retrieves raw data

### Processing Layer

- Cleans + structures JSON

### Database Layer

- Stores normalized data

### API Layer

- GraphQL interface

### Frontend Layer

- Tailwind dashboard UI
