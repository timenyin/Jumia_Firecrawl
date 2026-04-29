# Agent Rules (AI / Automation Behavior)

## Purpose

Define how automated systems (agents/scripts) behave in this project.

## Rules

1. Always request structured output
2. Always validate data before storing
3. Never assume data format
4. Always log errors

## Scraping Behavior

- Start with known URL
- Use interaction when needed
- Extract only required fields:
  - name
  - price
  - url

## Prompt Rules

Every scraping prompt MUST include:

"Return structured JSON with fields: name, price, url"

## Failure Handling

If scraping fails:

- Retry once
- Log error
- Skip entry
