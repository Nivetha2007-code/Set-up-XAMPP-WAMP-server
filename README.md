# Setting up XAMPP on Windows

## Versions
- XAMPP: REPLACE
- PHP: REPLACE (shown on `hello.php`)
- Apache / MySQL (MariaDB): REPLACE

## Steps
1. Downloaded XAMPP only from the official site: https://www.apachefriends.org
2. Installed it with the default options (folder `C:\xampp`).
3. Opened the **XAMPP Control Panel** and clicked **Start** next to **Apache** and **MySQL**. Both turned green.
4. Opened http://localhost/dashboard in the browser.
5. Copied [htdocs-project](htdocs-project) into `C:\xampp\htdocs\` and opened http://localhost/htdocs-project/hello.php
6. Opened http://localhost/phpmyadmin and created a database named `my_first_db` (utf8mb4_general_ci).

## Screenshots
**Control Panel with Apache and MySQL running (proves the servers started)**

![Control panel](screenshots/1-control-panel.png)

**localhost/dashboard (proves Apache serves pages)**

![Dashboard](screenshots/2-dashboard.png)

**hello.php (proves PHP runs on the server)**

![Hello](screenshots/3-hello-php.png)

**phpMyAdmin with my database**

![phpMyAdmin](screenshots/4-phpmyadmin-database.png)

## Problems I faced
REPLACE: the problem and how you fixed it (or "None"). Common one: Apache will not start because port 80 is used by another program. Fix: stop that program or change the Apache port.

## What I learned
REPLACE: 2 or 3 lines in your own words. For example: PHP runs on the server and sends only HTML to the browser.
