# To-do List API

A simple REST API for managing users and to-do lists. Users can register, log in (JWT authentication), create and organize to-do lists with items, share lists with other users (or with everyone), and receive notifications when lists they're connected to are created, updated, completed, or deleted.

The full API is described by the OpenAPI 3.0 spec in `openapi.json` and exposed in the **API Reference** tab of these docs. This README is only a brief overview — it does not list every endpoint.

## What the API does

- **Users** — register, log in, log out, refresh tokens, and manage profiles. Admin-protected routes require a valid JWT.
- **To-do lists & items** — create, read, update, and delete to-do lists and the tasks inside them.
- **Sharing** — share a to-do list with a specific user, or with everyone using a special public user.
- **Notifications** — receive notifications about list activity and mark them as read.

All protected routes use JWT bearer authentication.

## Database diagram

```mermaid
erDiagram
    USERS ||--o{ TODO_LISTS : owns
    TODO_LISTS ||--o{ TODO_ITEMS : contains
    USERS ||--o{ TODO_SHARES : receives
    TODO_LISTS ||--o{ TODO_SHARES : shared_through
    USERS ||--o{ NOTIFICATIONS : receives
    TODO_LISTS ||--o{ NOTIFICATIONS : generates

    USERS {
        string id PK
        string name
        string email
        string password
        datetime created_at
        datetime updated_at
    }

    TODO_LISTS {
        bigint id PK
        string owner_id FK
        string title
        datetime created_at
        datetime updated_at
    }

    TODO_ITEMS {
        bigint id PK
        bigint todo_list_id FK
        string title
        text description
        boolean completed
        datetime created_at
        datetime updated_at
    }

    TODO_SHARES {
        bigint id PK
        bigint todo_list_id FK
        string shared_with_id FK
        datetime created_at
    }

    NOTIFICATIONS {
        bigint id PK
        string user_id FK
        bigint todo_list_id FK
        string type
        string title
        text message
        boolean is_read
        datetime created_at
        datetime read_at
    }
```

## Running the docs site locally

This documentation site is built with [Mintlify](https://mintlify.com). To run it locally:

1. Install the Mintlify CLI:
   ```bash
   npm install -g mintlify
   ```
2. Start the local dev server from the `docs` folder:
   ```bash
   mintlify dev
   ```

The site will be available at `http://localhost:3000` (or the port shown in your terminal).
