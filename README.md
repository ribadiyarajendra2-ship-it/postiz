# India Pincode Directory

A PIN code search website for India (same idea as pincode.net.in) built with plain PHP + MySQL.
Search by 6-digit PIN code, by post office name, or by State / District / Post Office dropdowns.
Data source: the official All India Pincode Directory from India Post (data.gov.in) — 157,000+ post offices, 36 states, 737 districts.

---

## 1. Run on your PC (local test)

1. Double-click **start-server.bat**
2. Your browser opens http://127.0.0.1:8088/
3. When finished, double-click **stop-server.bat**

Admin panel: http://127.0.0.1:8088/admin/
 - Username: `admin`
 - Password: `admin123` (please change it after login: Dashboard -> Change Password)

## 2. Upload to your hosting (cPanel)

**Step 1 - Create the database**
1. In cPanel open **MySQL Databases**
2. Create a new database, a new user, and attach the user to the database with **ALL PRIVILEGES**.
3. Note: database name, user name and password.

**Step 2 - Import the data**
1. Open **phpMyAdmin**, select your new database.
2. Click **Import** and choose the file `data/pincode_db.sql` (about 21 MB).
3. Click Go and wait until it finishes.

**Step 3 - Edit the config file**
Open `config.php` and change these lines to your hosting details:

```php
define('DB_HOST', 'localhost');   // your hosting database host
define('DB_PORT', 3306);          // usually 3306 on hosting
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'your_db_name');

define('SITE_NAME', 'India Pincode Directory'); // your site name
define('SITE_URL', 'https://yourdomain.com');   // no slash at the end
```

**Step 4 - Upload the website files**
Upload everything EXCEPT these folders (they are only for local testing):

- `server/` (do not upload)
- `data/` (do not upload)
- `tools/` (do not upload)
- `test-screens/` (do not upload, if present)

So upload: all `.php` files, `.htaccess`, `robots.txt`, `assets/` folder, `includes/` folder, `admin/` folder.

**Step 5 - First login**
1. Open `https://yourdomain.com/admin/`
2. Login with `admin` / `admin123`
3. Immediately click **Change Password** and set your own password.

## 3. Editing data

Use the admin panel (`yoursite.com/admin`):
- Search any post office by name / PIN code / district
- Edit or delete any post office
- Add a new post office

## 4. Ads (AdSense)

Ad spaces are marked in the code with a comment:

```html
<!-- AD SPACE: paste your AdSense code between these comments on the live site -->
```

They are in `index.php`, `states.php`, `state.php`, `district.php`, `pincode.php`, `office.php`, and `includes/footer.php`.
Paste your AdSense unit code in place of the `ad-box` line inside each comment block.

## 5. Pretty URLs

SEO-friendly links (`/state/maharashtra`, `/pincode/440001`, ...) work through `.htaccess`.
This needs Apache or LiteSpeed hosting (standard cPanel). If your host does not enable `mod_rewrite`,
the site still works with the normal links (`state.php?slug=maharashtra`).

## 6. How the website is organised

| File / Folder | Purpose |
|---|---|
| `config.php` | Database settings + common helper functions |
| `index.php` | Homepage (PIN code search + dropdown search + state list) |
| `states.php` | All states list |
| `state.php` | Districts of one state |
| `district.php` | Post offices of one district (paginated + filter box) |
| `pincode.php` | All post offices under one PIN code |
| `office.php` | One post office detail page |
| `search.php` | Post office name search |
| `ajax.php` | Dropdown loading (State -> District -> Office) |
| `router.php` | Local testing only, routes pretty URLs for the built-in PHP server |
| `.htaccess` | Pretty URLs on hosting |
| `admin/` | Login, dashboard, add/edit/delete post offices |
| `assets/` | CSS + JavaScript |
| `data/pincode.csv` | Original official data file (for reference / re-import) |
| `data/pincode_db.sql` | Full database dump for importing into hosting |
| `tools/import.php` | Re-import the CSV into a fresh database |
| `tools/create-admin.php` | Create the admin login user from the command line |
