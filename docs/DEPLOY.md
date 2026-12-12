# Εγκατάσταση σε Plesk (AlmaLinux) — ΟΔΗΓΙΕΣ, δεν έχει εκτελεστεί τίποτα

Κάθε βήμα που αγγίζει τον server ή τη βάση γίνεται **μόνο μετά από δική σου έγκριση**, μία εντολή τη φορά.

1. Plesk → Websites & Domains → Add Domain. PHP 8.3 (PHP-FPM by Apache/nginx), ενεργοποίηση SSL (Let's Encrypt).
2. Plesk → Databases → Add Database: `pontos`, χρήστης `pontos` (ισχυρός κωδικός).
3. Document root: `httpdocs/public` (Hosting Settings → Document root).
4. Ανέβασμα κώδικα: Plesk Git (repo `sagramores/pontus-historical-map`) ή SSH:
   ```bash
   cd /var/www/vhosts/<domain>/httpdocs
   git clone https://github.com/sagramores/pontus-historical-map.git .
   composer install --no-dev --optimize-autoloader
   cp .env.example .env && php artisan key:generate
   ```
5. Στο `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`, στοιχεία DB, `MAIL_*` (SMTP) για τα email επιβεβαίωσης, `SESSION_SECURE_COOKIE=true`.
6. ```bash
   php artisan migrate --force
   php artisan db:seed --class=ReferenceSeeder --force   # άδειες + περιοχές + 3 λογαριασμοί ανάπτυξης
   ```
   Στη συνέχεια **άλλαξε ή διέγραψε** τους λογαριασμούς `*@example.test` και δημιούργησε τον πραγματικό διαχειριστή (`php artisan tinker`).
7. ```bash
   php artisan config:cache && php artisan route:cache && php artisan view:cache
   chmod -R ug+rwX storage bootstrap/cache
   ```
8. Plesk → Scheduled Tasks: `php artisan schedule:run` ανά λεπτό (για μελλοντικές εργασίες) και αντίγραφα ασφαλείας βάσης (Plesk Backup Manager).
