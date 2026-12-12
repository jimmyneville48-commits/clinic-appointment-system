# Database design

Entity-relationship diagram of the Clinic Appointment System.

```mermaid
erDiagram
    USERS ||--o| DOCTORS : "can be"
    SPECIALTIES ||--o{ DOCTORS : "groups"
    DOCTORS ||--o{ AVAILABILITIES : "defines"
    DOCTORS ||--o{ APPOINTMENTS : "receives"
    USERS ||--o{ APPOINTMENTS : "books as patient"
    APPOINTMENTS ||--o| CONSULTATIONS : "results in"

    USERS {
        bigint id PK
        string name
        string email
        string password
        string phone
        string role "admin, doctor or patient"
    }

    SPECIALTIES {
        bigint id PK
        string name
    }

    DOCTORS {
        bigint id PK
        bigint user_id FK
        bigint specialty_id FK
        int consultation_duration "minutes"
    }

    AVAILABILITIES {
        bigint id PK
        bigint doctor_id FK
        int day_of_week
        time start_time
        time end_time
    }

    APPOINTMENTS {
        bigint id PK
        bigint patient_id FK
        bigint doctor_id FK
        date appointment_date
        time appointment_time
        string status "pending, confirmed, cancelled or completed"
        string reason
    }

    CONSULTATIONS {
        bigint id PK
        bigint appointment_id FK
        text report
        text prescription
    }
```