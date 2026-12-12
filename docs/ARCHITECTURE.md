# Ψηφιακός Χάρτης του Πόντου — Αρχιτεκτονική

## Στοίβα
| Επίπεδο | Επιλογή |
|---|---|
| Backend | PHP 8.3, Laravel (τρέχουσα έκδοση του `composer.json`) |
| Βάση | MariaDB/MySQL στην παραγωγή, SQLite στην ανάπτυξη/δοκιμές |
| Frontend | Blade + απλό JavaScript, **χωρίς build step** (Leaflet στο `public/vendor`) |
| Χάρτης | Leaflet + πλακίδια OpenStreetMap (όχι Google). Το Leaflet σερβίρεται από τον δικό μας server (GDPR: καμία εξωτερική CDN) |
| Auth | Laravel session auth, εγγραφή με email + επιβεβαίωση email |
| Ρόλοι | στήλη `users.role`: `admin`, `curator`, `researcher`, `visitor` + Policies |
| Ιστορικό | πίνακας `record_revisions` (JSON snapshot ανά αλλαγή) |
| Εισαγωγή | CSV (native) και XLSX (`phpoffice/phpspreadsheet`) |
| i18n | `lang/{el,en}.json` για τη διεπαφή· περιεχόμενο σε JSON ανά γλώσσα (`{"el":..,"en":..}`) με fallback στα ελληνικά. Προσθήκη γλώσσας = ένα αρχείο + είσοδος στο `config/pontos.php` |

Παρέκκλιση από την αρχική πρόταση: οι μεταφράσεις του περιεχομένου είναι JSON στήλες αντί για πίνακες `*_translations` (λιγότερα joins, ίδια λειτουργικότητα για αυτή τη φάση). Αν χρειαστεί πλήρης αναζήτηση ανά γλώσσα, μεταφέρονται σε πίνακες χωρίς αλλαγή στο API.

## Μοντέλο δεδομένων
Ένας κεντρικός πίνακας `records` για όλους τους τύπους (`dance, costume, place, person, music, testimony, media, event`) ώστε τα υποχρεωτικά πεδία (πηγή, άδεια, ερευνητής, κατάσταση, θέση, ιστορικό) να ισχύουν παντού με έναν κώδικα. Τα ειδικά πεδία κάθε τύπου ορίζονται στο `config/record_types.php` και αποθηκεύονται στη στήλη `details` (JSON). Η ίδια ρύθμιση παράγει φόρμες, επικύρωση και φίλτρα.

```
users            id, name, email, password, role, locale, privacy_accepted_at, email_verified_at
regions          id, slug, parent_id, name(json), lat, lng, wikidata_id
licenses         id, code, name(json), url, is_open
sources          id, kind(book|interview|archive|web|other), title, author, publisher, year, url, notes
records          id, uuid(permalink), type, subtype, slug, title(json), summary(json), description(json),
                 details(json), status(draft|review|published), license_id, source_id, locator(σελίδα/λεπτό),
                 researcher_id→users, credit(όνομα ερευνητή/συγγραφέα), region_id, place_name,
                 lat, lng, era_from, era_to, era_label, wikidata_id,
                 consent_at, consent_version, is_demo, published_at, withdrawn_at, timestamps, softDeletes
record_revisions id, record_id, user_id, action, snapshot(json), created_at
```
Δείκτες: `(status,type)`, `(region_id)`, `(lat,lng)`. Αργότερα: στήλη `POINT SRID 4326` + spatial index στη MariaDB.

## Ροή έγκρισης
`draft → review → published`. Ο ερευνητής δημιουργεί/επεξεργάζεται **μόνο τα δικά του**, υποβάλλει σε έλεγχο και μπορεί να **αποσύρει** (soft delete + `withdrawn_at`) οποιαδήποτε στιγμή. Ο επιμελητής δημοσιεύει ή επιστρέφει σε πρόχειρο. Επεξεργασία δημοσιευμένου από ερευνητή το επιστρέφει σε `review`. Ο διαχειριστής έχει πλήρη πρόσβαση και διαχειρίζεται χρήστες.

## Διαδρομές
- Δημόσιες: `/` χάρτης, `/r/{uuid}` permalink, `/api/v1/records` (GeoJSON), `/api/v1/records.csv`, `/api/v1/records/{uuid}`, `/lang/{locale}`
- Back office: `/admin` (λίστα, φίλτρα), `/admin/records/{type}/create`, `/admin/records/{id}/edit`, `/admin/import`, `/admin/users`
- Auth: `/login`, `/register`, επιβεβαίωση email

## GDPR
Συναίνεση στην εγγραφή και σε κάθε υποβολή (`consent_at`, έκδοση κειμένου), σελίδα πολιτικής απορρήτου, ο χρήστης εξάγει/διαγράφει τον λογαριασμό του, καμία εξωτερική υπηρεσία εκτός από τα πλακίδια OSM (αναφέρεται στην πολιτική).

## Φάσεις
1. (Αυτή) Σχήμα, back office, δημόσιος χάρτης με φίλτρα, εισαγωγή CSV/XLSX, API/export/permalink, δοκιμαστικά δεδομένα.
2. Εισαγωγή από το βιβλίο χορών (PDF), μεταφόρτωση αρχείων media, Wikidata sync.
3. Χρονολογική μπάρα, επικάλυψη παλιών χαρτών, spatial index, ρωσικά/τουρκικά.

## Παραγωγή (Plesk) — δεν εκτελείται τίποτα χωρίς δική σου έγκριση
Βλ. `docs/DEPLOY.md`.
