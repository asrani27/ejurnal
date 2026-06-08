# DATABASE DESIGN E-JOURNAL

## Teknologi

- MySQL 8+
- InnoDB
- UTF8MB4
- Soft Delete pada tabel utama
- Foreign Key Constraint aktif

---

# ROLE SYSTEM

Sistem memiliki 4 role:

| ID  | Role     |
| --- | -------- |
| 1   | Admin    |
| 2   | Author   |
| 3   | Editor   |
| 4   | Reviewer |

---

# TABLE: roles

| Field      | Type               |
| ---------- | ------------------ |
| id         | bigint unsigned PK |
| name       | varchar(50)        |
| created_at | timestamp          |
| updated_at | timestamp          |

---

# TABLE: users

Laravel Authentication Table

| Field             | Type                  |
| ----------------- | --------------------- |
| id                | bigint unsigned PK    |
| role_id           | bigint unsigned FK    |
| name              | varchar(255)          |
| email             | varchar(255) unique   |
| password          | varchar(255)          |
| email_verified_at | timestamp nullable    |
| is_active         | boolean default true  |
| last_login_at     | datetime nullable     |
| remember_token    | varchar(100) nullable |
| created_at        | timestamp             |
| updated_at        | timestamp             |
| deleted_at        | timestamp nullable    |

## Relation

users.role_id -> roles.id

---

# TABLE: user_profiles

Menyimpan data profil akademik pengguna.

| Field               | Type                     |
| ------------------- | ------------------------ |
| id                  | bigint unsigned PK       |
| user_id             | bigint unsigned FK       |
| institution         | varchar(255) nullable    |
| department          | varchar(255) nullable    |
| academic_role       | varchar(100) nullable    |
| phone               | varchar(50) nullable     |
| biography           | longText nullable        |
| photo               | varchar(255) nullable    |
| header_image        | varchar(255) nullable    |
| language            | varchar(50) default 'id' |
| notification_email  | boolean default true     |
| notification_push   | boolean default true     |
| notification_weekly | boolean default false    |
| created_at          | timestamp                |
| updated_at          | timestamp                |

## Relation

user_profiles.user_id -> users.id

---

# TABLE: categories

Kategori jurnal.

| Field       | Type                 |
| ----------- | -------------------- |
| id          | bigint unsigned PK   |
| name        | varchar(150)         |
| slug        | varchar(150) unique  |
| description | text nullable        |
| status      | boolean default true |
| created_at  | timestamp            |
| updated_at  | timestamp            |
| deleted_at  | timestamp nullable   |

---

# TABLE: manuscripts

Tabel utama jurnal/manuskrip.

| Field            | Type                                                                                           |
| ---------------- | ---------------------------------------------------------------------------------------------- |
| id               | bigint unsigned PK                                                                             |
| manuscript_no    | varchar(50) unique                                                                             |
| author_id        | bigint unsigned FK                                                                             |
| category_id      | bigint unsigned FK                                                                             |
| editor_id        | bigint unsigned FK nullable                                                                    |
| title            | varchar(255)                                                                                   |
| abstract         | longText                                                                                       |
| submission_date  | date nullable                                                                                  |
| review_type      | enum('single_blind','double_blind')                                                            |
| open_access      | boolean default true                                                                           |
| plagiarism_score | decimal(5,2) nullable                                                                          |
| citation_score   | decimal(5,2) nullable                                                                          |
| status           | enum('draft','submitted','under_review','revision_required','approved','rejected','published') |
| published_at     | datetime nullable                                                                              |
| created_at       | timestamp                                                                                      |
| updated_at       | timestamp                                                                                      |
| deleted_at       | timestamp nullable                                                                             |

## Relation

author_id -> users.id

editor_id -> users.id

category_id -> categories.id

---

# TABLE: manuscript_authors

Multi author.

| Field            | Type                     |
| ---------------- | ------------------------ |
| id               | bigint unsigned PK       |
| manuscript_id    | bigint unsigned FK       |
| user_id          | bigint unsigned nullable |
| name             | varchar(255)             |
| email            | varchar(255)             |
| institution      | varchar(255) nullable    |
| is_corresponding | boolean default false    |
| author_order     | integer default 1        |
| created_at       | timestamp                |
| updated_at       | timestamp                |

## Relation

manuscript_id -> manuscripts.id

user_id -> users.id

---

# TABLE: manuscript_keywords

Keyword jurnal.

| Field         | Type               |
| ------------- | ------------------ |
| id            | bigint unsigned PK |
| manuscript_id | bigint unsigned FK |
| keyword       | varchar(100)       |
| created_at    | timestamp          |
| updated_at    | timestamp          |

## Relation

manuscript_id -> manuscripts.id

---

# TABLE: manuscript_files

Versi file jurnal.

| Field         | Type               |
| ------------- | ------------------ |
| id            | bigint unsigned PK |
| manuscript_id | bigint unsigned FK |
| file_name     | varchar(255)       |
| original_name | varchar(255)       |
| file_path     | varchar(255)       |
| file_type     | varchar(20)        |
| file_size     | bigint             |
| version       | integer default 1  |
| uploaded_by   | bigint unsigned FK |
| created_at    | timestamp          |
| updated_at    | timestamp          |

## Relation

manuscript_id -> manuscripts.id

uploaded_by -> users.id

---

# TABLE: manuscript_reviews

Review editor/reviewer.

| Field         | Type                                                          |
| ------------- | ------------------------------------------------------------- |
| id            | bigint unsigned PK                                            |
| manuscript_id | bigint unsigned FK                                            |
| reviewer_id   | bigint unsigned FK                                            |
| score         | decimal(5,2) nullable                                         |
| decision      | enum('approved','minor_revision','major_revision','rejected') |
| comments      | longText                                                      |
| reviewed_at   | datetime nullable                                             |
| created_at    | timestamp                                                     |
| updated_at    | timestamp                                                     |

## Relation

manuscript_id -> manuscripts.id

reviewer_id -> users.id

---

# TABLE: manuscript_notes

Catatan editor.

| Field             | Type                 |
| ----------------- | -------------------- |
| id                | bigint unsigned PK   |
| manuscript_id     | bigint unsigned FK   |
| user_id           | bigint unsigned FK   |
| note              | longText             |
| is_visible_author | boolean default true |
| created_at        | timestamp            |
| updated_at        | timestamp            |

## Relation

manuscript_id -> manuscripts.id

user_id -> users.id

---

# TABLE: manuscript_status_histories

Tracking perubahan status.

| Field         | Type                 |
| ------------- | -------------------- |
| id            | bigint unsigned PK   |
| manuscript_id | bigint unsigned FK   |
| old_status    | varchar(50) nullable |
| new_status    | varchar(50)          |
| remarks       | text nullable        |
| changed_by    | bigint unsigned FK   |
| created_at    | timestamp            |

## Relation

manuscript_id -> manuscripts.id

changed_by -> users.id

---

# TABLE: manuscript_assignments

Penugasan editor dan reviewer.

| Field         | Type                                               |
| ------------- | -------------------------------------------------- |
| id            | bigint unsigned PK                                 |
| manuscript_id | bigint unsigned FK                                 |
| editor_id     | bigint unsigned FK nullable                        |
| reviewer_id   | bigint unsigned FK nullable                        |
| assigned_by   | bigint unsigned FK                                 |
| assigned_at   | datetime                                           |
| status        | enum('assigned','accepted','declined','completed') |
| created_at    | timestamp                                          |
| updated_at    | timestamp                                          |

## Relation

manuscript_id -> manuscripts.id

editor_id -> users.id

reviewer_id -> users.id

assigned_by -> users.id

---

# TABLE: notifications

Notifikasi sistem.

| Field      | Type                  |
| ---------- | --------------------- |
| id         | bigint unsigned PK    |
| user_id    | bigint unsigned FK    |
| title      | varchar(255)          |
| message    | text                  |
| url        | varchar(255) nullable |
| is_read    | boolean default false |
| read_at    | datetime nullable     |
| created_at | timestamp             |
| updated_at | timestamp             |

## Relation

user_id -> users.id

---

# TABLE: activity_logs

Audit log sistem.

| Field       | Type                        |
| ----------- | --------------------------- |
| id          | bigint unsigned PK          |
| user_id     | bigint unsigned nullable FK |
| module      | varchar(100)                |
| activity    | varchar(255)                |
| description | text nullable               |
| ip_address  | varchar(50) nullable        |
| user_agent  | text nullable               |
| created_at  | timestamp                   |

## Relation

user_id -> users.id

---

# TABLE: settings

Konfigurasi aplikasi.

| Field            | Type                  |
| ---------------- | --------------------- |
| id               | bigint unsigned PK    |
| app_name         | varchar(255)          |
| app_email        | varchar(255) nullable |
| app_phone        | varchar(50) nullable  |
| app_address      | text nullable         |
| logo             | varchar(255) nullable |
| favicon          | varchar(255) nullable |
| maintenance_mode | boolean default false |
| created_at       | timestamp             |
| updated_at       | timestamp             |

---

# DASHBOARD ADMIN

Menampilkan data dari:

- users
- manuscripts
- manuscript_reviews
- manuscript_status_histories
- activity_logs

Widget:

- Total User
- Total Manuscript
- Pending Approval
- Active Journal
- Log Aktivitas

---

# DASHBOARD AUTHOR

Menampilkan:

- Total Journal
- Draft
- Under Review
- Approved
- Rejected
- Published

Data berasal dari tabel manuscripts.

---

# DASHBOARD EDITOR

Menampilkan:

- Assigned Manuscripts
- Pending Review
- Revision Required
- Approved Manuscripts
- Productivity Metrics

Data berasal dari:

- manuscript_assignments
- manuscript_reviews
- manuscripts

---

# MODEL RELATION

Role
hasMany(User)

User
belongsTo(Role)
hasOne(UserProfile)
hasMany(Manuscript)
hasMany(Notification)
hasMany(ActivityLog)

Category
hasMany(Manuscript)

Manuscript
belongsTo(User,'author_id')
belongsTo(User,'editor_id')
belongsTo(Category)
hasMany(ManuscriptAuthor)
hasMany(ManuscriptKeyword)
hasMany(ManuscriptFile)
hasMany(ManuscriptReview)
hasMany(ManuscriptNote)
hasMany(ManuscriptAssignment)
hasMany(ManuscriptStatusHistory)

---

# SEEDER

RoleSeeder

Insert:

- Admin
- Author
- Editor
- Reviewer

AdminSeeder

Create:

Email:
[admin@ejournal.com](mailto:admin@ejournal.com)

Password:
password

Role:
Admin

CategorySeeder

Insert:

- Teknologi Informasi
- Pendidikan
- Kesehatan
- Ekonomi
- Hukum
- Sosial
- Humaniora
- Teknik
- Pertanian
- Kedokteran

---

# STORAGE

Gunakan storage:

storage/app/public/manuscripts

Struktur:

manuscripts/
├── draft/
├── submitted/
├── revision/
├── approved/
└── published/

---

# INDEX DATABASE

Buat index pada:

users.email

manuscripts.manuscript_no

manuscripts.status

manuscripts.author_id

manuscripts.editor_id

manuscript_reviews.reviewer_id

notifications.user_id

activity_logs.user_id

---

# REQUIREMENT CLINE

Generate:

- Migration
- Model
- Factory
- Seeder
- Policy
- Form Request
- Resource Controller
- Route Resource
- Dashboard Statistic Query
- Soft Delete Support
- Activity Log Observer
- Notification Service
- Repository Pattern
- Service Layer Pattern

Frontend:
gunakan file master yang ada di folder layouts
