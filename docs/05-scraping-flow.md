# Scraping Flow

## Step 1: Initialize Session

- Call Firecrawl /scrape endpoint
- Get scrapeId

## Step 2: Interact

- Send prompt:
  "Search for products and return JSON"

## Step 3: Extract Data

Expected format:

[
{
"name": "Product Name",
"price": "₦100,000",
"url": "https://..."
}
]

## Step 4: Validate Data

- Ensure fields exist
- Remove invalid entries

## Step 5: Store Data

- Insert into database

## Rules

- Never store raw markdown
- Always normalize data
