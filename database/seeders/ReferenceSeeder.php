<?php

namespace Database\Seeders;

use App\Models\License;
use App\Models\Region;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $lic = [
            ['CC0-1.0', 'CC0 — Κοινό κτήμα', 'CC0 — Public domain', 'https://creativecommons.org/publicdomain/zero/1.0/', true],
            ['CC-BY-4.0', 'CC BY 4.0 — Αναφορά δημιουργού', 'CC BY 4.0 — Attribution', 'https://creativecommons.org/licenses/by/4.0/', true],
            ['CC-BY-SA-4.0', 'CC BY-SA 4.0 — Αναφορά, παρόμοια διάθεση', 'CC BY-SA 4.0 — Attribution-ShareAlike', 'https://creativecommons.org/licenses/by-sa/4.0/', true],
            ['CC-BY-NC-4.0', 'CC BY-NC 4.0 — Αναφορά, μη εμπορική', 'CC BY-NC 4.0 — Attribution-NonCommercial', 'https://creativecommons.org/licenses/by-nc/4.0/', false],
            ['CC-BY-NC-SA-4.0', 'CC BY-NC-SA 4.0', 'CC BY-NC-SA 4.0', 'https://creativecommons.org/licenses/by-nc-sa/4.0/', false],
            ['CC-BY-ND-4.0', 'CC BY-ND 4.0 — Χωρίς παράγωγα', 'CC BY-ND 4.0 — NoDerivatives', 'https://creativecommons.org/licenses/by-nd/4.0/', false],
            ['ARR', 'Διατηρούνται όλα τα δικαιώματα', 'All rights reserved', null, false],
        ];
        foreach ($lic as [$code, $el, $en, $url, $open]) {
            License::updateOrCreate(['code' => $code], ['name' => ['el' => $el, 'en' => $en], 'url' => $url, 'is_open' => $open]);
        }

        // [slug, parent, el, en, lat, lng, wikidata]
        $regions = [
            ['pontos', null, 'Πόντος', 'Pontos', 40.9, 38.5, 'Q215111'],
            ['trapezounta', 'pontos', 'Τραπεζούντα', 'Trebizond', 41.0027, 39.7168, 'Q43294'],
            ['kerasounta', 'pontos', 'Κερασούντα', 'Kerasous (Giresun)', 40.9128, 38.3895, 'Q202226'],
            ['amisos', 'pontos', 'Αμισός (Σαμψούντα)', 'Amisos (Samsun)', 41.2867, 36.33, 'Q130178'],
            ['sinope', 'pontos', 'Σινώπη', 'Sinope', 42.0231, 35.1531, 'Q187398'],
            ['oinoe', 'pontos', 'Οινόη', 'Oinoe (Ünye)', 41.1278, 37.2878, null],
            ['argyroupoli', 'pontos', 'Αργυρούπολη', 'Argyroupolis (Gümüşhane)', 40.4603, 39.4814, null],
            ['kars', null, 'Καρς', 'Kars', 40.6013, 43.0975, 'Q165404'],
            ['kaukasos', null, 'Καύκασος', 'Caucasus', 42.0, 44.0, null],
        ];
        foreach ($regions as [$slug, $parent, $el, $en, $lat, $lng, $wd]) {
            Region::updateOrCreate(['slug' => $slug], [
                'parent_id' => $parent ? Region::where('slug', $parent)->value('id') : null,
                'name' => ['el' => $el, 'en' => $en], 'lat' => $lat, 'lng' => $lng, 'wikidata_id' => $wd,
            ]);
        }

        // Λογαριασμοί ανάπτυξης (ΑΛΛΑΞΕ τους κωδικούς ή διέγραψέ τους στην παραγωγή).
        foreach ([['Διαχειριστής', 'admin@example.test', 'admin'], ['Επιμελητής', 'curator@example.test', 'curator'], ['Ερευνητής', 'researcher@example.test', 'researcher']] as [$n, $e, $r]) {
            User::updateOrCreate(['email' => $e], ['name' => $n, 'password' => 'change-me-please', 'role' => $r, 'email_verified_at' => now(), 'privacy_accepted_at' => now()]);
        }
    }
}
