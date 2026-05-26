# 🍽️ Restaurant POS System — Project Documentation

> **Version:** 1.0.0  
> **Platform:** Web-based (Laravel / PHP + MySQL)  
> **Authentication:** Role-based, with public QR menu access

---

## Table of Contents

1. [System Overview](#1-system-overview)
2. [User Roles & Access Control](#2-user-roles--access-control)
3. [Database Schema](#3-database-schema)
4. [Pages & Features per Role](#4-pages--features-per-role)
   - 4.1 [Customer (Public / QR Access)](#41-customer-public--qr-access)
   - 4.2 [Kasir (Cashier)](#42-kasir-cashier)
   - 4.3 [Chef](#43-chef)
   - 4.4 [Manager](#44-manager)
   - 4.5 [Admin](#45-admin)
   - 4.6 [Superadmin](#46-superadmin)
5. [Authentication Flow](#5-authentication-flow)
6. [QR Code & Table Detection Flow](#6-qr-code--table-detection-flow)
7. [Order Flow (Activity Diagram)](#7-order-flow-activity-diagram)
8. [Soft Delete & Restore Feature](#8-soft-delete--restore-feature)
9. [Dashboard Specifications](#9-dashboard-specifications)
10. [Report Specifications](#10-report-specifications)
11. [Route Protection Rules](#11-route-protection-rules)
12. [Module Summary Table](#12-module-summary-table)

---

## 1. System Overview

This is a web-based Point of Sale (POS) system for a restaurant. It supports:

- **QR Code-based ordering** — Customers scan a QR code on the table and are redirected directly to the menu page without needing to log in. The system automatically detects which table the customer is ordering from.
- **Role-based dashboards** — Different roles (Kasir, Chef, Manager, Admin, Superadmin) see different dashboards and have different access levels.
- **Soft delete with restore** — Records are never permanently deleted by default; they can be restored or permanently deleted later.
- **Activity logging** — All significant actions are logged for audit purposes (Superadmin only).
- **Shift tracking** — Kasir tracks cash in/out per shift.

---

## 2. User Roles & Access Control

| Role | Login Required | Notes |
|------|---------------|-------|
| **Customer** | ❌ No | Accessed via QR Code only. Redirected directly to menu. |
| **Kasir** | ✅ Yes | Processes orders, prints receipts, views daily report. |
| **Chef** | ✅ Yes | Views incoming orders and updates cooking status. |
| **Manager** | ✅ Yes | Views daily, weekly, monthly reports and transaction reports. |
| **Admin** | ✅ Yes | Full access except Superadmin-exclusive modules. Hidden from user list for Superadmin. |
| **Superadmin** | ✅ Yes | Full access including role management, activity log, web settings, and database backup. Hidden from the public user list. |

### Role Hierarchy

```
Superadmin  ← highest privilege (hidden from user list)
   └── Admin ← full access except superadmin modules (hidden from user list for superadmin)
       └── Manager ← reports access
           └── Kasir ← transaction processing
               └── Chef ← order queue view
                   └── Customer ← public, no login (QR only)
```

### Access Matrix

| Module | Customer | Kasir | Chef | Manager | Admin | Superadmin |
|--------|----------|-------|------|---------|-------|------------|
| Menu (QR) | ✅ | — | — | — | — | — |
| Order Queue | — | ✅ | ✅ | — | ✅ | ✅ |
| Proses Transaksi | — | ✅ | — | — | ✅ | ✅ |
| Cetak Struk | — | ✅ | — | — | ✅ | ✅ |
| Laporan Harian | — | ✅ | — | ✅ | ✅ | ✅ |
| Laporan Mingguan | — | — | — | ✅ | ✅ | ✅ |
| Laporan Bulanan | — | — | — | ✅ | ✅ | ✅ |
| Laporan Transaksi | — | — | — | ✅ | ✅ | ✅ |
| Manage Kategori | — | — | — | — | ✅ | ✅ |
| Manage Menu | — | — | — | — | ✅ | ✅ |
| Manage Meja | — | — | — | — | ✅ | ✅ |
| Manage Shift | — | — | — | — | ✅ | ✅ |
| Manage Users | — | — | — | — | ✅ | ✅ |
| Manage Pesanan | — | — | — | — | ✅ | ✅ |
| Manage Role & Akses | — | — | — | — | — | ✅ |
| Activity Log | — | — | — | — | — | ✅ |
| Web Settings | — | — | — | — | — | ✅ |
| Backup Database | — | — | — | — | — | ✅ |

---

## 3. Database Schema

### 3.1 Table: `users`

| Column | Type | Notes |
|--------|------|-------|
| `id_user` | int(11) PK | Primary key |
| `username` | varchar(255) | |
| `email` | varchar(255) | |
| `password` | varchar(80) | Hashed |
| `id_role` | int(11) FK | References `role.id_role` |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

> **Note:** Superadmin role users are hidden from the Users management page. Only visible in the Superadmin's own account settings.

---

### 3.2 Table: `role`

| Column | Type | Notes |
|--------|------|-------|
| `id_role` | int(11) PK | |
| `role` | varchar(50) | e.g. `superadmin`, `admin`, `manager`, `kasir`, `chef` |

---

### 3.3 Table: `aksess` (Role Permissions)

| Column | Type | Notes |
|--------|------|-------|
| `id_akses` | int(11) PK | |
| `id_role` | int(11) FK | References `role.id_role` |
| `modul` | varchar(255) | Module/page name |
| `allowed` | enum('0','1') | `1` = allowed, `0` = denied |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | |

---

### 3.4 Table: `kategori`

| Column | Type | Notes |
|--------|------|-------|
| `id_kategori` | int(11) PK | |
| `kategori` | varchar(50) | Category name (e.g., Makanan, Minuman) |

---

### 3.5 Table: `menu`

| Column | Type | Notes |
|--------|------|-------|
| `id_menu` | int(11) PK | |
| `nama_menu` | varchar(255) | |
| `id_kategori` | int(11) FK | References `kategori.id_kategori` |
| `foto` | varchar(255) | Image path |
| `harga` | int(11) | |
| `status` | enum('habis', 'tersedia') | |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

---

### 3.6 Table: `meja`

| Column | Type | Notes |
|--------|------|-------|
| `id_meja` | int(11) PK | |
| `nomor_meja` | int(11) | Table number |
| `qrcode_token` | varchar(255) | Unique token embedded in QR Code |
| `status` | enum('kosong', 'terisi') | |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

---

### 3.7 Table: `pesanan` (joined with `detail_pesanan`)

> These two tables are logically managed together through a unified Order Management page.

**`pesanan`**

| Column | Type | Notes |
|--------|------|-------|
| `id_pesanan` | int(11) PK | |
| `kode_struk` | varchar(255) | Receipt code |
| `id_meja` | int(11) FK | References `meja.id_meja` |
| `metode_pembayaran` | enum('cash', 'qris') | |
| `total_harga` | int(11) | |
| `pajak` | int(11) | |
| `total_bayar` | int(11) | |
| `id_user` | int(11) FK | Kasir who processed it |
| `created_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

**`detail_pesanan`**

| Column | Type | Notes |
|--------|------|-------|
| `id_detail` | int(11) PK | |
| `id_pesanan` | int(11) FK | References `pesanan.id_pesanan` |
| `id_menu` | int(11) FK | References `menu.id_menu` |
| `jumlah` | int(11) | Quantity |
| `harga_satuan` | int(11) | Unit price at time of order |
| `subtotal` | int(11) | |
| `catatan` | varchar(255) | Special notes from customer |
| `status` | enum('menunggu', 'dimasak', 'selesai') | |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

---

### 3.8 Table: `shift`

| Column | Type | Notes |
|--------|------|-------|
| `id_shift` | int(11) PK | |
| `id_user` | int(11) FK | Kasir on duty |
| `jam_mulai` | timestamp | Shift start |
| `jam_selesai` | timestamp | Shift end |
| `cash_masuk` | int(11) | Cash received |
| `qris_masuk` | int(11) | QRIS received |
| `total_masuk` | int(11) | Total income |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | Soft delete |

---

### 3.9 Table: `activity_log`

| Column | Type | Notes |
|--------|------|-------|
| `id_log` | int(11) PK | |
| `id_user` | int(11) FK | Who performed the action |
| `aktivitas` | varchar(255) | Short description |
| `detail_aktivitas` | varchar(255) | Detailed description |
| `ip_address` | varchar(255) | |
| `created_at` | timestamp | |
| `deleted_at` | timestamp | |

---

### 3.10 Table: `history_update`

| Column | Type | Notes |
|--------|------|-------|
| `id_update` | int(11) PK | |
| `table` | int(11) FK | Table name |
| `record_id` | int(11) | ID of the modified record |
| `data_lama` | varchar(255) | Previous data (JSON) |
| `data_baru` | varchar(255) | New data (JSON) |
| `created_at` | timestamp | |
| `updated_at` | timestamp | |
| `deleted_at` | timestamp | |

---

## 4. Pages & Features per Role

### 4.1 Customer (Public / QR Access)

> Customers do **not** log in. They access the system via QR Code scan only.

#### Pages

- **`/menu/{qrcode_token}`** — Public menu page
  - Displays all available menu items grouped by category
  - Items with status `habis` are shown as unavailable (greyed out)
  - Customer can select items, set quantity, add notes per item
  - Customer submits the order; the system records the `id_meja` automatically from the QR token
  - After submission, customer sees an order confirmation screen

#### Rules

- All other routes are locked from public access (middleware: `auth`)
- Attempting to access `/dashboard`, `/laporan`, or any other page without login redirects to `/login`

---

### 4.2 Kasir (Cashier)

#### Dashboard

- Shows **order history** — list of recent orders processed during the current shift
- Displays current shift status (start time, cash on hand)

#### Pages

| Page | Description |
|------|-------------|
| **Dashboard** | Order history for the current shift |
| **Antrian Pesanan** | Live incoming orders from customers, showing table number and items |
| **Proses Transaksi** | Validate and process payment (cash/QRIS), print receipt |
| **Laporan Harian** | Daily report — total transactions, cash income, QRIS income, comparison with cash on hand |
| **Shift** | Start/end shift, record opening cash |

#### Laporan Harian (Kasir)

- Displays: total orders, total revenue, breakdown by payment method (cash vs QRIS)
- **Cash reconciliation**: compare cash on hand entered at shift end vs total cash transactions
- Shows discrepancy (selisih) if any

---

### 4.3 Chef

#### Dashboard

- Shows **order queue** — all incoming `detail_pesanan` with status `menunggu` or `dimasak`
- Grouped by table number

#### Pages

| Page | Description |
|------|-------------|
| **Dashboard** | Active order queue with status controls |
| **Antrian Pesanan** | Same as dashboard; full list of orders to cook |

#### Order Status Flow (Chef)

```
menunggu  →  dimasak  →  selesai
```

- Chef clicks a button to update status from `menunggu` → `dimasak` when cooking starts
- Chef clicks again to mark `selesai` when the dish is ready

---

### 4.4 Manager

#### Dashboard

- Revenue graph (daily, weekly, monthly toggle)
- Summary cards: total revenue today, this week, this month

#### Pages

| Page | Description |
|------|-------------|
| **Dashboard** | Revenue graphs and summary |
| **Laporan Harian** | Daily transaction summary |
| **Laporan Mingguan** | Weekly revenue and order summary |
| **Laporan Bulanan** | Monthly revenue and order summary |
| **Laporan Transaksi** | Full transaction log with filters (date range, payment method, table) |

---

### 4.5 Admin

> Admin has full access to all management pages **except** Superadmin-exclusive modules (Role Management, Activity Log, Web Settings, Database Backup).

#### Dashboard

- Revenue graph (same as Manager)
- Summary cards: total revenue today, pending orders, active tables

#### Pages

| Page | Description |
|------|-------------|
| **Dashboard** | Revenue overview |
| **Manage Kategori** | CRUD for menu categories |
| **Manage Menu** | CRUD for menu items (name, price, photo, category, status) |
| **Manage Meja** | CRUD for tables (table number, QR token generation, status) |
| **Manage Shift** | View and manage shift records |
| **Manage Users** | CRUD for users (Superadmin role users hidden from this list) |
| **Manage Pesanan** | View and manage orders and order details |
| **Laporan Harian** | Daily report |
| **Laporan Mingguan** | Weekly report |
| **Laporan Bulanan** | Monthly report |
| **Laporan Transaksi** | Transaction log |
| **Antrian Pesanan** | View order queue |

---

### 4.6 Superadmin

> Superadmin has all Admin capabilities plus exclusive modules. The Superadmin account is **hidden** from the Users management page visible to Admins.

#### Dashboard

- Same revenue graph as Admin and Manager
- Additional system health overview (database size, recent activity log summary)

#### Exclusive Pages

| Page | Description |
|------|-------------|
| **Manage Role & Akses** | Assign and revoke module access per role |
| **Activity Log** | Full audit log of all user actions (who did what, when, from which IP) |
| **Web Settings** | Change restaurant name, logo, tax rate, currency, and other global settings |
| **Backup Database** | Trigger and download database backup |

#### All Admin Pages

Superadmin also has access to all pages listed under Admin.

---

## 5. Authentication Flow

```
User visits /login
     │
     ▼
Enter username/email + password
     │
     ▼
Authenticate against users table
     │
     ├── ❌ Fail → Show error, stay on /login
     │
     └── ✅ Success
              │
              ▼
         Check id_role
              │
              ├── Kasir    → /kasir/dashboard
              ├── Chef     → /chef/dashboard
              ├── Manager  → /manager/dashboard
              ├── Admin    → /admin/dashboard
              └── Superadmin → /superadmin/dashboard
```

- The `/login` page is **only** for authenticated roles (Kasir, Chef, Manager, Admin, Superadmin)
- Customers do **not** use the login page
- Sessions expire after a configurable idle period

---

## 6. QR Code & Table Detection Flow

```
Customer arrives at the restaurant
     │
     ▼
Customer finds their table (e.g., Table 5)
     │
     ▼
Customer scans QR Code on the table
     │
     ▼
Browser opens: /menu/{qrcode_token}
     │
     ▼
System looks up meja WHERE qrcode_token = {token}
     │
     ├── ❌ Token not found → Show error page
     │
     └── ✅ Token found
              │
              ▼
         Store id_meja in session/local state
         Display menu page (no login required)
              │
              ▼
         Customer selects items and submits order
              │
              ▼
         Order saved with id_meja automatically
         Meja status updated to 'terisi'
              │
              ▼
         Kasir & Chef receive notification of new order
         Kasir can see: "Order from Table 5"
```

### QR Token Rules

- Each `meja` has a unique `qrcode_token` stored in the database
- QR tokens are generated when a new table is created (Manage Meja page)
- Tokens can be regenerated by Admin/Superadmin (e.g., for security refresh)
- Regenerating a token invalidates the old QR code for that table

---

## 7. Order Flow (Activity Diagram)

```
[Customer]                [System]               [Kasir]            [Chef]
     │                       │                      │                  │
     ▼                       │                      │                  │
Datang ke restoran           │                      │                  │
     │                       │                      │                  │
     ▼                       │                      │                  │
Cari meja                    │                      │                  │
     │                       │                      │                  │
     ▼                       │                      │                  │
Scan QR di meja ───────────► Redirect ke            │                  │
                             halaman menu            │                  │
     │                       │                      │                  │
     ▼                       │                      │                  │
Pilih menu yang ───────────► Kirim pesanan ke ─────►                  │
ingin dipesan                kasir                  │                  │
                                                     ▼                  │
                                              Validasi &               │
                                              teruskan ke ────────────►│
                                              dapur                    │
                                                                        ▼
                                                                   Mulai memasak
                                                                   (status: dimasak)
                                                                        │
                                                                        ▼
                                                                   Selesai masak
                                                                   (status: selesai)
                                                     │                  │
                                                     ▼                  │
                                              Proses pembayaran         │
                                              (cash / QRIS)             │
                                                     │                  │
                                                     ▼                  │
                                              Cetak struk               │
                                                     │                  │
                                                     ▼                  │
                                              Meja status: 'kosong'     │
```

---

## 8. Soft Delete & Restore Feature

All major tables implement **soft delete** via the `deleted_at` column (Laravel's `SoftDeletes` trait or equivalent).

### Behavior

- **Default view**: All pages show only records where `deleted_at IS NULL`
- **Delete button**: Sets `deleted_at = NOW()` (soft delete) — record is hidden but not removed
- **Trash/Archive view**: A secondary tab or page shows soft-deleted records
- **Restore button**: Sets `deleted_at = NULL` — record returns to active list
- **Permanent Delete button**: Executes `DELETE FROM table WHERE id = ?` — irreversible

### Tables with Soft Delete

| Table | Soft Delete | Restore | Permanent Delete |
|-------|-------------|---------|-----------------|
| users | ✅ | ✅ | ✅ |
| menu | ✅ | ✅ | ✅ |
| kategori | ✅ (implicit) | ✅ | ✅ |
| meja | ✅ | ✅ | ✅ |
| pesanan | ✅ | ✅ | ✅ |
| detail_pesanan | ✅ | ✅ | ✅ |
| shift | ✅ | ✅ | ✅ |
| aksess | ✅ | ✅ | ✅ |

### UI Pattern for Trash

```
[Active Records Tab]    [Trash Tab]
────────────────────────────────────
Active Tab:
  Row: Name | Status | [Edit] [Delete]

Trash Tab:
  Row: Name | Deleted At | [Restore] [Permanent Delete]
```

### Update History

Every time a record is updated, a row is written to `history_update` storing:
- Which table and record was changed
- The old data (JSON snapshot)
- The new data (JSON snapshot)
- Timestamp

This allows Admin/Superadmin to audit changes even without viewing the Activity Log.

---

## 9. Dashboard Specifications

### Customer

- **No dashboard.** Customer is redirected directly to the menu page from QR scan. No login, no dashboard.

### Kasir

- **Order History Dashboard**
  - List of orders processed in the current shift
  - Columns: Order ID, Table, Items, Total, Payment Method, Time, Status
  - Summary at top: Total Orders Today, Total Revenue Today

### Chef

- **Order Queue Dashboard**
  - Live list of `detail_pesanan` with status `menunggu` or `dimasak`
  - Grouped by table number
  - Action buttons: `Mulai Masak` (→ dimasak), `Selesai` (→ selesai)
  - Auto-refresh every 30 seconds (or WebSocket-based push notification)

### Manager

- **Revenue Graph Dashboard**
  - Line/bar chart: Revenue over the last 7 days (default)
  - Toggle: Daily | Weekly | Monthly
  - Summary cards: Revenue Today, Revenue This Week, Revenue This Month, Total Orders Today

### Admin

- **Revenue Graph Dashboard**
  - Same as Manager revenue graph
  - Additional cards: Pending Orders, Active Tables, Total Menu Items
  - Quick links to management pages

### Superadmin

- **Revenue Graph Dashboard**
  - Same as Admin revenue graph
  - Additional system info: Last Backup Date, Activity Log (last 5 entries), Active Users Count

---

## 10. Report Specifications

### Laporan Harian (Kasir & above)

| Field | Description |
|-------|-------------|
| Tanggal | Selected date (default: today) |
| Total Transaksi | Number of completed orders |
| Total Pendapatan | Sum of `total_bayar` for the day |
| Cash Masuk | Sum of cash payments |
| QRIS Masuk | Sum of QRIS payments |
| Kas di Tangan | Cash entered by Kasir at shift end |
| Selisih | `Cash Masuk - Kas di Tangan` (should be 0) |

> For Kasir: Shows only their own shift data.  
> For Manager/Admin/Superadmin: Shows all Kasir data with filter by Kasir name.

### Laporan Mingguan (Manager & above)

- Revenue chart grouped by day for the selected week
- Table: Day | Total Orders | Total Revenue | Cash | QRIS
- Filter: date range picker (default: current week)

### Laporan Bulanan (Manager & above)

- Revenue chart grouped by week or day for the selected month
- Table: Week/Day | Total Orders | Total Revenue | Growth %
- Filter: month/year picker

### Laporan Transaksi (Manager & above)

- Full transaction log
- Columns: Kode Struk | Meja | Kasir | Items | Metode | Total | Pajak | Waktu
- Filters: Date range, Payment method, Table, Kasir
- Export: PDF / CSV

---

## 11. Route Protection Rules

### Middleware Groups

```
web (public)
  └── /menu/{qrcode_token}   ← No auth, customer access

auth (logged in)
  ├── /login                  ← Redirect to dashboard if already logged in
  ├── /kasir/*                ← Only role: kasir
  ├── /chef/*                 ← Only role: chef
  ├── /manager/*              ← Only role: manager
  ├── /admin/*                ← Only role: admin
  └── /superadmin/*           ← Only role: superadmin
```

### Rules

- If a customer tries to access any route other than `/menu/{token}`, they see `403 Forbidden` or are redirected to the QR landing page
- If a Kasir tries to access `/admin/*`, they are redirected to their own dashboard with an error message
- All role checks are enforced server-side (not just frontend)

---

## 12. Module Summary Table

| Module / Page | Route Example | Roles |
|--------------|---------------|-------|
| Menu (QR) | `/menu/{token}` | Public |
| Login | `/login` | All roles |
| Dashboard | `/{role}/dashboard` | All roles |
| Antrian Pesanan | `/{role}/antrian` | Kasir, Chef, Admin, Superadmin |
| Proses Transaksi | `/kasir/transaksi` | Kasir, Admin, Superadmin |
| Cetak Struk | `/kasir/struk/{id}` | Kasir, Admin, Superadmin |
| Laporan Harian | `/{role}/laporan/harian` | Kasir, Manager, Admin, Superadmin |
| Laporan Mingguan | `/{role}/laporan/mingguan` | Manager, Admin, Superadmin |
| Laporan Bulanan | `/{role}/laporan/bulanan` | Manager, Admin, Superadmin |
| Laporan Transaksi | `/{role}/laporan/transaksi` | Manager, Admin, Superadmin |
| Manage Kategori | `/admin/kategori` | Admin, Superadmin |
| Manage Menu | `/admin/menu` | Admin, Superadmin |
| Manage Meja | `/admin/meja` | Admin, Superadmin |
| Manage Shift | `/admin/shift` | Admin, Superadmin |
| Manage Users | `/admin/users` | Admin, Superadmin |
| Manage Pesanan | `/admin/pesanan` | Admin, Superadmin |
| Manage Role & Akses | `/superadmin/roles` | Superadmin only |
| Activity Log | `/superadmin/activity-log` | Superadmin only |
| Web Settings | `/superadmin/settings` | Superadmin only |
| Backup Database | `/superadmin/backup` | Superadmin only |

---

## Notes & Implementation Reminders

- **Superadmin & Admin are hidden** from the Users management page. Use a query scope: `whereNotIn('id_role', [superadmin_id])` when listing users in the Admin panel.
- **QR Code generation**: When a new `meja` is created, generate a UUID as `qrcode_token` and render it as a QR code image (use a library like `simplesoftwareio/simple-qrcode` for Laravel).
- **Table status auto-update**: When an order is placed via QR, set `meja.status = 'terisi'`. When Kasir completes and closes the transaction, set `meja.status = 'kosong'`.
- **Soft delete scopes**: All Eloquent models should use `SoftDeletes`. Trash views use `withTrashed()->whereNotNull('deleted_at')`.
- **History update trigger**: Use Eloquent model observers (`updating` event) to automatically write to `history_update` on every update.
- **Activity log trigger**: Use middleware or model observers to write to `activity_log` on create, update, delete, login, and logout events.
- **Cash reconciliation**: The Kasir's Laporan Harian should highlight in red if `Selisih != 0`.
- **Chef auto-refresh**: Use polling (setInterval every 30s) or WebSockets (Laravel Echo + Pusher) to push new orders to the Chef's dashboard in real-time.
