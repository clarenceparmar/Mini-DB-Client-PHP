# 🧩 Mini DB Client (MySQL)

A **tiny single-file PHP tool** to connect to a MySQL database, run raw SQL queries, view results, and export data as CSV — all from your browser.

> ⚠️ **For local development and debugging only.**  
> Do **NOT** expose this script on public networks without adding proper security measures.

---

## ✨ Features

- 🗃 **Single-file app:** `db_client.php`
- 🔌 Connect to any MySQL/MariaDB database
- 💾 Connection info stored in PHP session for convenience
- 🧠 Run raw SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, etc.)
- 📊 View `SELECT` results in a responsive HTML table
- ⬇️ Download query results as **CSV** (with UTF-8 BOM for Excel)
- ⚡ Lightweight, dependency-free — just PHP + PDO
- 💡 Built for developers who want a **faster alternative to phpMyAdmin**

---

## ⚠️ Security Warning

This script executes **raw SQL** and stores **database credentials** in PHP sessions for convenience.

> 🔒 **DO NOT DEPLOY PUBLICLY**  
> Use only on:
> - Local development machines
> - Isolated environments (Docker, localhost, VPN, etc.)

If you plan to use this longer-term, consider:
- Adding password protection or authentication
- Running behind HTTPS
- Enabling CSRF protection
- Restricting it to **read-only** queries

---

## 🧰 Requirements

- **PHP 7.4+** (PHP 8+ recommended)
- **PDO extension** with MySQL driver (`pdo_mysql`)
- A running **MySQL** or **MariaDB** server accessible from your environment

---

## 🚀 Quick Start (Local)

1. Save the file as **`db_client.php`** in a folder (e.g. `mini-db-client/`)

2. Start PHP’s built-in server:
   ```bash
   php -S localhost:8000
Open your browser at:

bash
Copy code
http://localhost:8000/db_client.php
Fill in:

Host, Port

Database name

Username & Password
Then click “Test / Save Connection”

If connected successfully:

Enter your SQL in the text area

Click Execute to view results

Or click Download CSV to export data

🧩 Example Usage
Select rows
sql
Copy code
SELECT * FROM users LIMIT 100;
Update data
sql
Copy code
UPDATE accounts SET balance = 0 WHERE user_id = 1;
Export query results
Run any SELECT query → click Download CSV

🧠 Notes & Behavior
Connection credentials are stored in PHP session (not written to disk)

All SELECT results are fetched fully and displayed

Download CSV includes a UTF-8 BOM for Excel compatibility

Non-SELECT queries return the number of affected rows

The interface is intentionally minimal — focused on speed and simplicity

🩺 Troubleshooting
Issue	Possible Fix
PDOException on connection	Check MySQL host/port, credentials, or that MySQL is running
No results displayed	Ensure it’s a SELECT query and not too large
Memory exhaustion	Add a LIMIT clause or modify the script for pagination
CSV not downloading	Verify it’s a SELECT query; others are not exported

🧱 Suggested Improvements
If you want to enhance this tool:

🔐 Add simple login authentication

🌐 Serve behind HTTPS or reverse proxy

🚫 Add query whitelist / read-only mode

⚙️ Integrate CodeMirror or Monaco for syntax highlighting

📑 Add pagination or streaming for large datasets

🧾 Include SQLite or PostgreSQL support

🛠️ Development / Contributing
This project is intentionally minimal — perfect for learning, debugging, or quick database exploration.

How to contribute:
Fork this repository

Create a feature branch

Make and test your changes locally

Open a Pull Request with a clear description

📜 License
MIT License
Use freely for local development and testing.
Please ensure you secure or isolate this tool if deployed on any shared or production system.

👤 Author
Clarence Parmar
🛠 Built as a lightweight, single-file alternative to heavy database management tools.

"Sometimes all you need is one page to get things done."
