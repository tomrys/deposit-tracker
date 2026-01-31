# Deposit Tracker (Kaucjomierz) ♻️

A mobile-friendly, Progressive Web App (PWA) for tracking bottle and can deposits. Keep track of expenses, returns, and inventory to ensure you don't lose money on recyclables.

![App Screenshot](assets/glass_full.png)
*(Replace with an actual screenshot)*

## Features 🚀

*   **Financial Dashboard:** Track Total Paid, Total Returned, and current Inventory Value.
*   **Balance Check:** Automatically calculates if you are missing bottles (Loss) or have found extras (Surplus).
*   **Charts:** Visual history of spending vs. returns over the last 30 days.
*   **Multi-Type Support:** Track Glass Bottles, Plastic Bottles, and Metal Cans with specific icons.
*   **Visual Inventory:** See at a glance which bottles are Full 🟡 or Empty ⚪.
*   **PWA Support:** Install on Android/iOS home screens for a native app experience.
*   **Multi-language:** English 🇬🇧 and Polish 🇵🇱 support.
*   **Bulk Actions:** Log, Return, or Delete items in bulk.

## Prerequisites 📋

*   **Web Server:** Apache or Nginx
*   **PHP:** 7.4 or higher (with `pdo_mysql` extension)
*   **Database:** MySQL or MariaDB

## Installation 🛠️

### 1. Clone the repository
```bash
git clone https://github.com/your-username/deposit-tracker.git
cd deposit-tracker
```

### 2. Configure Database
1.  Create a MySQL database (e.g., `deposit_tracker`).
2.  Import the provided SQL file:
    ```bash
    mysql -u root -p deposit_tracker < database.sql
    ```

### 3. Configure Application
1.  Copy the sample config:
    ```bash
    cp config.sample.php config.php
    ```
2.  Edit `config.php`:
    *   Update database credentials (`$username`, `$password`, `$dbname`).
    *   **IMPORTANT:** Change `APP_PASSWORD` to a secure password.

## Web Server Configuration 🌐

### Apache
The project includes an `.htaccess` file. Ensure `mod_rewrite` is enabled and `AllowOverride All` is set in your Apache config.

```apache
<VirtualHost *:80>
    ServerName deposit.local
    DocumentRoot /var/www/deposit-tracker

    <Directory /var/www/deposit-tracker>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### Nginx
Nginx does not use `.htaccess`. Use this configuration block to secure sensitive files:

```nginx
server {
    listen 80;
    server_name deposit.local;
    root /var/www/deposit-tracker;
    index index.php index.html;

    location / {
        try_files $uri $uri/ =404;
    }

    # Protect sensitive files
    location ~ ^/(config\.php|database\.sql|\.git) {
        deny all;
        return 404;
    }

    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock; # Adjust version as needed
    }

    # Disable logging for assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|json)$ {
        expires max;
        log_not_found off;
    }
}
```

## Usage 📱

1.  Open the site in your browser.
2.  Log in using the password set in `config.php`.
3.  **To install on Mobile:**
    *   **Android (Chrome):** Menu > "Add to Home Screen".
    *   **iOS (Safari):** Share Button > "Add to Home Screen".

## License 📄

MIT License. Feel free to modify and distribute.
