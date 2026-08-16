# ToDo API







## Database diagram

```mermaid

erDiagram

    USERS {
        uuid id PK
        string name
        string email UK
        string password
        timestamp created_at
        timestamp updated_at
    }

    TODO_LISTS {
        bigint id PK
        uuid owner_id FK
        string title
        timestamp created_at
        timestamp updated_at
    }

    TODO_ITEMS {
        bigint id PK
        bigint todo_list_id FK
        string title
        text description
        boolean completed
        timestamp created_at
        timestamp updated_at
    }

    TODO_SHARES {
        bigint id PK
        bigint todo_list_id FK
        uuid shared_with_id FK
        timestamp created_at
    }

    NOTIFICATIONS {
        bigint id PK
        uuid user_id FK
        bigint todo_list_id FK
        string type
        string title
        text message
        boolean is_read
        timestamp created_at
        timestamp read_at
    }

    USERS ||--o{ TODO_LISTS : owns

    TODO_LISTS ||--o{ TODO_ITEMS : contains

    USERS ||--o{ TODO_SHARES : receives

    TODO_LISTS ||--o{ TODO_SHARES : shared_through

    USERS ||--o{ NOTIFICATIONS : receives

    TODO_LISTS ||--o{ NOTIFICATIONS : generates

```