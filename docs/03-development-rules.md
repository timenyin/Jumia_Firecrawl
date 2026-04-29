# Development Rules (STRICT)

## General Rules

- Every file has ONE responsibility
- No duplicate logic
- No hardcoded API keys
- Always use .env for secrets

## Code Rules

- Services → API communication only
- Scripts → execution logic
- Config → environment + DB setup

## Data Rules

- All scraped data must be structured
- No raw HTML stored in database
- All outputs must be JSON format

## API Rules

- GraphQL must be the only data access layer
- No direct DB access from frontend

## UI Rules

- UI must not contain business logic
- UI only consumes API

## Security Rules

- API keys must NEVER be exposed
- No secrets in frontend
