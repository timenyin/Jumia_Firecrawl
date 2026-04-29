# API Structure (GraphQL)

## Query

products → returns all products

## Example

{
products {
id
name
price
url
}
}

## Rules

- API must be read-only initially
- No mutation until system is stable
