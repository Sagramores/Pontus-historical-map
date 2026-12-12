# Ψηφιακός Χάρτης του Πόντου

Εκπαιδευτική βάση δεδομένων για τον Ποντιακό Ελληνισμό: χορούς, φορεσιές, τόπους, πρόσωπα, μουσική, μαρτυρίες, media και ιστορικά γεγονότα, με υποχρεωτική πηγή, άδεια χρήσης και ιστορικό αλλαγών. Αρχιτεκτονική: [`docs/ARCHITECTURE.md`](docs/ARCHITECTURE.md).

## Τοπική εκτέλεση
```bash
composer install
cp .env.example .env && php artisan key:generate
# τοπικά με SQLite: DB_CONNECTION=sqlite στο .env, και
touch database/database.sqlite
php artisan migrate:fresh --seed
php artisan serve
php artisan test
```
Λογαριασμοί ανάπτυξης (μόνο τοπικά, **όχι στην παραγωγή**): `admin@` / `curator@` / `researcher@example.test`, κωδικός `change-me-please`.

## Δοκιμαστικά δεδομένα
`DemoSeeder` φορτώνει ~26 εγγραφές (`is_demo=true`) με συνοψίσεις **με δικά μας λόγια** από δημόσιες πηγές (Wikipedia, pontosworld.com, e-ptolemeos.gr). Δεν έχουν επιστημονικό έλεγχο· κάθε εγγραφή έχει πεδίο πηγής. Δεν εκτελούνται στο production (`app()->isProduction()`).
Διαγραφή τους: `php artisan tinker --execute="App\Models\Record::where('is_demo',true)->forceDelete();"`

## Προσθήκη νέου τύπου/πεδίου
Επεξεργάσου μόνο το `config/record_types.php` και τα `lang/*/field.php`· φόρμες, επικύρωση, φίλτρα και εισαγωγή (`d_<πεδίο>`) ενημερώνονται αυτόματα.

## API (ανοιχτά δεδομένα)
`GET /api/v1/records` (GeoJSON, φίλτρα: `type[]`, `subtype[]`, `region`, `license`, `source`, `researcher`, `year_from`, `year_to`, `q`) · `/api/v1/records.csv` · `/api/v1/records/{uuid}` · `/api/v1/meta` · permalink `/r/{uuid}`.
Αναμένεται σε επόμενη φάση: Wikidata sync, spatial index, χρονολογική μπάρα, επικάλυψη παλιών χαρτών.

## Νομικά
Οι άδειες και τα δικαιώματα κάθε υλικού ελέγχονται από τον υπεύθυνο του έργου. Η πολιτική απορρήτου (`/privacy`) είναι πρόχειρο κείμενο.
