# 🏡 Livora — Roommate, Maid & Cook Finder Platform

> A full-stack PHP + MySQL web application for finding roommates, hiring maids, and discovering expert home cooks across India.

---

## 📁 Project Structure

```
livora/
├── index.php                   ← Homepage
├── login.php                   ← Login page
├── register.php                ← Registration page
├── livora_setup.sql            ← Database setup (run this first!)
│
├── includes/
│   ├── db.php                  ← MySQL connection
│   ├── header.php              ← Global navbar header
│   └── footer.php              ← Global footer + scripts
│
├── pages/
│   ├── dashboard.php           ← User dashboard (protected)
│   ├── roommate.php            ← Roommate listings + filters
│   ├── maid.php                ← Maid services listing
│   ├── cook.php                ← Cook services listing
│   ├── contact.php             ← Contact/booking form + chat
│   ├── messages.php            ← Inbox & full chat UI
│   └── profile.php             ← User profile editor
│
├── backend/
│   ├── register_process.php    ← Registration handler
│   ├── login_process.php       ← Login handler
│   ├── logout.php              ← Session destroyer
│   ├── add_listing.php         ← Add room/service form page
│   ├── save_listing.php        ← Save new listing to DB
│   ├── edit_listing.php        ← Edit existing listing
│   ├── delete_listing.php      ← Delete listing (ownership check)
│   ├── send_booking.php        ← AJAX booking request handler
│   ├── send_message.php        ← AJAX chat message sender
│   └── update_profile.php      ← Profile update handler
│
└── assets/
    ├── css/
    │   └── style.css           ← Main stylesheet (700+ lines)
    └── js/
        └── main.js             ← JavaScript (validation, AJAX, counters)
```

---

## 🚀 Setup Instructions

### Prerequisites
- PHP 8.0+ with `mysqli` extension
- MySQL 5.7+ or MariaDB 10.3+
- Apache / Nginx / PHP built-in server

### Step 1 — Import Database

```bash
# Option A: Command line
mysql -u root -p < livora_setup.sql

# Option B: phpMyAdmin
# Open phpMyAdmin → Import → select livora_setup.sql → Go
```

### Step 2 — Configure Database

Edit `includes/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_mysql_user');   // ← change this
define('DB_PASS', 'your_password');      // ← change this
define('DB_NAME', 'livora');
```

### Step 3 — Start the Server

```bash
# PHP built-in server (for development)
cd livora
php -S localhost:8080

# Apache: place livora/ inside htdocs/ or /var/www/html/
# Then visit: http://localhost/livora
```

### Step 4 — Open in Browser

```
http://localhost:8080
```

---

## 🔑 Demo Credentials

| Email | Password | Role |
|---|---|---|
| admin@livora.com | password | User |
| priya@livora.com | password | Maid |
| ravi@livora.com  | password | Cook |
| anjali@livora.com| password | User |

---

## ✅ Features Implemented

### Core
- [x] User registration with 3 roles: User, Maid, Cook
- [x] Secure login with `password_hash()` + `password_verify()`
- [x] Session management + logout
- [x] Remember-me cookie (30 days)
- [x] Role-based UI (different options per role)

### Pages
- [x] Homepage with hero, stats counter, service cards, testimonials
- [x] Register / Login pages with form validation
- [x] Dashboard with stats, listings table, booking inbox
- [x] Roommate listings page with sidebar filters
- [x] Maid services page with filters
- [x] Cook services page with filters
- [x] Contact & Booking page with embedded chat
- [x] User Profile page with password change
- [x] Full Messages / Inbox page

### CRUD
- [x] Add room listing
- [x] Add maid/cook service listing
- [x] Edit any listing (ownership verified)
- [x] Delete listing (ownership verified)
- [x] Search/filter by city, budget, room type, gender

### Advanced
- [x] Recommendation engine (shows listings from same city)
- [x] AJAX booking request (no page reload)
- [x] Real-time-style chat (AJAX send + append)
- [x] Full messaging inbox with conversation list
- [x] Password strength meter
- [x] AOS scroll animations throughout
- [x] Animated counter on homepage stats

### Security
- [x] `password_hash(PASSWORD_BCRYPT)` for all passwords
- [x] `$conn->prepare()` prepared statements everywhere
- [x] `filter_input()` + `htmlspecialchars()` on all inputs/outputs
- [x] `session_regenerate_id(true)` on login (prevent fixation)
- [x] Ownership check before edit/delete
- [x] Role-based access control

---

## 🎨 Design

- **Fonts:** Playfair Display (headings) + DM Sans (body)
- **Primary Color:** `#E85D26` (warm orange)
- **Dark Color:** `#1A1A2E` (deep navy)
- **Framework:** Bootstrap 5.3
- **Icons:** Bootstrap Icons
- **Animations:** AOS.js

---

## 💡 Python Data Analysis (Optional Extension)

To analyse Livora data with Python, install dependencies and run:

```python
# Install: pip install pandas matplotlib seaborn mysql-connector-python

import pandas as pd
import matplotlib.pyplot as plt
import mysql.connector

conn = mysql.connector.connect(
    host='localhost', user='root', password='', database='livora'
)

# 1. Most popular cities for room listings
df_rooms = pd.read_sql("SELECT city, COUNT(*) AS count FROM roommates GROUP BY city ORDER BY count DESC", conn)
df_rooms.plot.bar(x='city', y='count', title='Roommate Listings by City', color='#E85D26')
plt.tight_layout()
plt.savefig('room_listings_by_city.png')

# 2. Average service price by type and city
df_svc = pd.read_sql("SELECT type, city, AVG(price) AS avg_price FROM services GROUP BY type, city", conn)
pivot = df_svc.pivot(index='city', columns='type', values='avg_price')
pivot.plot.bar(title='Avg Service Price by City', figsize=(12,5))
plt.tight_layout()
plt.savefig('service_prices.png')

# 3. User role distribution
df_users = pd.read_sql("SELECT role, COUNT(*) AS count FROM users GROUP BY role", conn)
df_users.plot.pie(y='count', labels=df_users['role'], autopct='%1.0f%%', title='User Roles')
plt.tight_layout()
plt.savefig('user_roles.png')

conn.close()
print("Analysis complete — charts saved!")
```

---

## 🛠 Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML5, CSS3, Bootstrap 5, JavaScript ES6 |
| Backend | PHP 8 |
| Database | MySQL (mysqli, prepared statements) |
| Animations | AOS.js, CSS keyframes |
| Icons | Bootstrap Icons |
| Fonts | Google Fonts |

---

## 📌 College Project Notes

This project demonstrates:
1. **MVC-like separation** — includes/, pages/, backend/
2. **Security best practices** — hashing, prepared statements, sanitization
3. **AJAX without frameworks** — native `fetch()` API
4. **Responsive design** — Bootstrap grid + custom CSS
5. **Database design** — normalized tables with foreign keys
6. **Session management** — login/logout/remember-me
7. **CRUD operations** — full create/read/update/delete cycle
8. **Role-based access** — User vs Maid vs Cook views

---

*Built with ❤️ as a startup prototype — Livora 2025*
