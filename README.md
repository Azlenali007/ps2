# PS2 Gaming Portal - Production PHP & MySQL Web Application

A complete, production-ready PlayStation 2 gaming portal and browser-based emulator platform built with native PHP 8.2+, MySQL / MariaDB, Tailwind CSS, Vanilla JavaScript, and the Play! PS2 Emulator WebAssembly build. Designed for cPanel Linux hosting.

## Features

- **Public Game Library**: Browse PS2 games by category (Action, Adventure, Racing, RPG, Sports, Fighting, etc.), search titles, filter by release year, and sort by popularity or release date.
- **Play! WebAssembly Emulator Integration**: Play supported PS2 ISO games directly in the browser with full-screen mode, virtual gamepad, and keyboard bindings.
- **User-Specific Save System**: 3 save-state slots per user and game, server-side save storage, backup, and restore capabilities.
- **Secure ISO Storage & Streaming**: Protected ISO storage outside `public_html` with authenticated PHP streaming supporting HTTP Range requests.
- **Separate Admin Dashboard**: Complete management system for games, ISO uploads, categories, users, emulator settings, save backups, storage, analytics (Chart.js), and security audit logs.
- **cPanel Installation Wizard**: Step-by-step setup checking PHP version, required extensions (PDO, Mbstring, OpenSSL, GD, Fileinfo), writable storage permissions, and MySQL connection.

---

## cPanel Deployment Instructions

1. **Upload Files**: Upload the entire project root to your cPanel hosting account (typically inside `public_html/` or a subdomain folder).
2. **Create MySQL Database**:
   - In cPanel, go to **MySQL® Database Wizard**.
   - Create a database (e.g., `yourusername_ps2portal`) and a database user with a strong password.
   - Assign all privileges to the user.
3. **Run Installation Wizard**:
   - Navigate to your website URL in your browser: `https://yourdomain.com/install/`
   - Follow the automated 13-step installer:
     - Check PHP requirements & extensions.
     - Configure writable storage paths (`storage/`, `storage/games/iso/`, `storage/saves/`, etc.).
     - Enter MySQL database credentials.
     - Test connection and automatically import `database/install.sql`.
     - Create your secure administrator account.
     - Lock installation upon successful completion.
4. **Permissions**: Ensure `storage/` directory and its subfolders have `755` or `775` permissions so PHP can save uploaded covers, screenshots, ISOs, and user save states.

---

## Tech Stack

- **Backend**: PHP 8.2+, PDO MySQL, Native Sessions, CSRF Token Validation
- **Frontend**: Tailwind CSS, Vanilla JavaScript, Chart.js, SweetAlert2, Lucide Icons
- **Emulator**: Play! PS2 Emulator (WebAssembly / WASM build)
- **Database**: MySQL 8+ / MariaDB with full foreign keys and indexes
