POS PHARMACY + GROCERY (STRICT MODE) - FULL PACKAGE
Generated: 2026-01-05 04:11

REQUIREMENTS:
- Windows 10/11
- XAMPP (Apache + MySQL) with PHP 8+
- Browser (Edge/Chrome)

INSTALL (OFFLINE):
1) Extract ZIP
2) Copy folder "pos" into: C:\xampp\htdocs\pos
3) Start Apache + MySQL in XAMPP Control Panel
4) Import: database/database.sql in phpMyAdmin
5) Run seed (sets passwords): http://localhost/pos/install/seed.php
6) Login: http://localhost/pos/public/login.php

DEFAULT USERS:
- admin / admin123
- cashier / cashier123
- pharma / pharma123
- inventory / inventory123

BACKUP (AUTO DAILY):
- See backup\backup_pos.bat + scheduler_instructions.txt
- Optionally sync C:\POS_BACKUP to Google Drive (Drive for Desktop)

NOTE:
This is a working starter with:
- login + roles
- product + batch stock-in
- POS cart + FEFO batch deduction
- pharmacist approval gate for RX/reg items
- expiry & low stock dashboard
- audit logs
