<?php

namespace Database\Seeders;

use App\Models\License;
use App\Models\Record;
use App\Models\Region;
use App\Models\Source;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * ΔΟΚΙΜΑΣΤΙΚΑ δεδομένα. Συνοψίσεις με δικά μας λόγια από δημόσιες πηγές (βλ. sources).
 * Όλα is_demo=true ώστε να διαγράφονται εύκολα. Δεν έχει γίνει ιστορικός έλεγχος ακριβείας:
 * ο επιμελητής πρέπει να τα επαληθεύσει πριν χρησιμοποιηθούν ως πραγματικό περιεχόμενο.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'researcher@example.test')->firstOrFail();
        $cur = User::where('email', 'curator@example.test')->firstOrFail();

        $S = [];
        foreach ([
            'wiki_dance' => ['web', 'Pontic Greek folk dance', 'Wikipedia', 'https://en.wikipedia.org/wiki/Pontic_Greek_folk_dance'],
            'wiki_serra' => ['web', 'Serra (dance)', 'Wikipedia', 'https://en.wikipedia.org/wiki/Serra_(dance)'],
            'wiki_omal' => ['web', 'Omal', 'Wikipedia', 'https://en.wikipedia.org/wiki/Omal'],
            'wiki_music' => ['web', 'Pontic Greek music', 'Wikipedia', 'https://en.wikipedia.org/wiki/Pontic_Greek_music'],
            'wiki_trap' => ['web', 'Empire of Trebizond', 'Wikipedia', 'https://en.wikipedia.org/wiki/Empire_of_Trebizond'],
            'wiki_osman' => ['web', 'Topal Osman', 'Wikipedia', 'https://en.wikipedia.org/wiki/Topal_Osman'],
            'wiki_gen' => ['web', 'Pontic Greek genocide', 'Wikipedia', 'https://en.wikipedia.org/wiki/Pontic_genocide'],
            'topalidis' => ['web', 'Traditional Pontic Greek Costumes', 'Sam Topalidis (pontosworld.com)', 'https://www.pontosworld.com/index.php/history/sam-topalidis/736-traditional-pontic-greek-costumes'],
            'folkcostume' => ['web', 'Costume of the city of Trabizond (folk costume blog)', null, 'https://folkcostume.blogspot.com/2021/02/costume-of-city-of-trabizond-and.html'],
            'moisiadis' => ['web', 'Ο ποντιακός χορός από την αρχαιότητα στο σήμερα', 'Π. Μωυσιάδης (e-ptolemeos.gr)', 'https://e-ptolemeos.gr/o-pontiakos-choros-apo-tin-archeotita-sto-simera-tou-moisiadi-panagioti'],
            'savvidis' => ['web', 'Dances of Pontos', 'Savvidis (socalfolkdance.org)', 'https://socalfolkdance.org/articles/dances_of_pontos_savvidis.htm'],
            'lyra' => ['web', 'The Pontic Lyra (Kemenche)', 'pontosworld.com', 'https://pontosworld.com/index.php/music/iistruments/331-the-pontic-lyra'],
        ] as $k => [$kind, $title, $author, $url]) {
            $S[$k] = Source::firstOrCreate(['url' => $url], ['kind' => $kind, 'title' => $title, 'author' => $author, 'year' => null, 'created_by' => $user->id]);
        }
        $L = fn ($c) => License::where('code', $c)->value('id');
        $R = fn ($s) => $s ? Region::where('slug', $s)->first() : null;

        // [type, subtype, el, en, summary_el, summary_en, region, lat, lng, era_label, from, to, details, source, license, wikidata, desc_el]
        $rows = [
            ['dance', 'war', 'Σέρα (Πυρρίχιος)', 'Serra (Pyrrhichios)', 'Πολεμικός ανδρικός χορός του Πόντου με συνοδεία λύρας, που συνδέεται με τον αρχαίο πυρρίχιο και το όνομα ποταμού κοντά στην Τραπεζούντα.', 'A martial men\'s dance of Pontos, linked to the ancient pyrrhic dance and named after the Serra river near Trebizond.', 'trapezounta', 40.95, 39.55, null, null, null,
                ['participants' => 'Άνδρες', 'instruments' => ['λύρα'], 'alt_names' => ['Πυρρίχιος'], 'steps' => 'Αργό και γρήγορο μέρος· ο χορός συχνά εμπλουτίζεται με επίδειξη μαχαιριών (σύμφωνα με τις πηγές).'], 'wiki_serra', 'CC-BY-SA-4.0', null,
                'Η σύνδεση με την αρχαιότητα παρουσιάζεται στις πηγές ως παράδοση/θεωρία και όχι ως αποδεδειγμένο γεγονός· χρειάζεται επιστημονική τεκμηρίωση.'],
            ['dance', 'line', 'Ομάλ', 'Omal', 'Ο «ομαλός» χορός: απλά βήματα χωρίς πηδήματα, με πολλές τοπικές παραλλαγές (Τραπεζούντας, Καρς κ.ά.).', 'The "smooth" dance: simple steps without jumping, with many local variants (Trebizond, Kars and others).', 'trapezounta', 41.0, 39.72, null, null, null,
                ['rhythm' => '9/8 (παραλλαγή Τραπεζούντας / Δίπατ)', 'participants' => 'Μικτός', 'variants' => ['Ομάλ Τραπεζούντας (Δίπατ)', 'Ομάλ Καρς', 'Ομάλ Κοτσαχτόν']], 'wiki_omal', 'CC-BY-SA-4.0', null, null],
            ['dance', 'circle', 'Τικ', 'Tik', 'Ένας από τους πιο διαδεδομένους ποντιακούς χορούς. Η λέξη «τικ» σημαίνει όρθιος/γενναίος στα ρωμαίικα (δάνειο από τα τουρκικά).', 'One of the most widespread Pontic dances; "tik" means upright/brave in Romeika (a Turkish loanword).', 'pontos', 40.9, 38.5, null, null, null,
                ['variants' => ['Δίπλον Τικ', 'Τρομαχτόν Τικ', 'Τικ Γρήγορο'], 'alt_names' => ['Τικ']], 'wiki_dance', 'CC-BY-SA-4.0', null, 'Το Δίπλον Τικ αναφέρεται σε μία πηγή ως χορός με δέκα βήματα που ξεκίνησε από το Καρς· να διασταυρωθεί.'],
            ['dance', 'circle', 'Κοτσαρί', 'Kotsari', 'Γρήγορος χορός σε 2/4 με προέλευση από το Καρς. Η ονομασία συνδέεται με τον αστράγαλο και την ανύψωση του ποδιού.', 'A fast 2/4 dance originating in Kars; the name is linked to the ankle and the lifting of the foot.', 'kars', 40.6013, 43.0975, null, null, null,
                ['rhythm' => '2/4', 'tempo' => 'Γρήγορο'], 'wiki_dance', 'CC-BY-SA-4.0', null, null],
            ['dance', 'other', 'Τρομαχτόν', 'Tromachto', 'Παραλλαγή του Τικ με τρέμουλο των ώμων· εμφανίζεται και ως γρήγορο μέρος της Σέρας.', 'A variant of Tik featuring shoulder tremors; also appears as the fast part of Serra.', 'trapezounta', 41.0, 39.7, null, null, null,
                ['alt_names' => ['Τρομαχτόν Τικ']], 'moisiadis', 'ARR', null, null],

            ['costume', 'female', 'Ζιπούνα (γυναικεία φορεσιά)', 'Zipouna (women\'s dress)', 'Βασικό γυναικείο ένδυμα του Πόντου. Οι μεγαλύτερες και οι χωρικές γυναίκες το φορούσαν μέχρι την ανταλλαγή πληθυσμών (1922-23).', 'The core women\'s garment of Pontos, worn by older and rural women until the 1922-23 population exchange.', 'pontos', 40.9, 38.5, 'Έως το 1923', null, 1923,
                ['garments' => ['ζιπούνα'], 'materials' => ['βαμβάκι', 'μαλλί', 'μετάξι', 'βελούδο', 'σατέν', 'τζάμπα (ταφτάς)'], 'occasion' => 'Καθημερινή και γιορτινή (διαφορετικά υφάσματα)'], 'topalidis', 'ARR', null,
                'Σύμφωνα με την πηγή η ενδυμασία ήταν σχετικά ομοιόμορφη σε όλο τον Πόντο· τα υφάσματα διέφεραν ανάλογα με την περίσταση.'],
            ['costume', 'female', 'Αστική φορεσιά Τραπεζούντας', 'Trebizond urban costume', 'Αστική ενδυμασία με ζωσμένο καφτάνι, πολύχρωμη ριγέ φώτα και σαλβάρι· κοινή σε Ελληνίδες και Αρμένισσες της πόλης.', 'Urban dress with a belted kaftan, a wide-striped fota and shalwar trousers, shared by Greek and Armenian women of the city.', 'trapezounta', 41.0027, 39.7168, null, null, null,
                ['garments' => ['καφτάνι', 'φώτα', 'σαλβάρι', 'ποδιά (στις μεγαλύτερες)']], 'folkcostume', 'ARR', null, 'Δευτερογενής πηγή (ιστολόγιο)· να τεκμηριωθεί από βιβλιογραφία.'],
            ['costume', 'female', 'Φορεσιά Κερασούντας', 'Kerasounta costume', 'Εγγραφή-σημαία: υπάρχει μόνο φωτογραφική λεζάντα για γυναικεία ενδυμασία από την Κερασούντα. Περιμένει περιγραφή από ερευνητή.', 'Placeholder: only a photo caption exists for women\'s dress from Kerasounta; awaiting a researcher\'s description.', 'kerasounta', 40.9128, 38.3895, null, null, null,
                ['garments' => []], 'topalidis', 'ARR', null, null],

            ['place', 'city', 'Τραπεζούντα', 'Trebizond (Trabzon)', 'Μεγαλύτερη πόλη του Πόντου και πρωτεύουσα της Αυτοκρατορίας της Τραπεζούντας.', 'The largest city of Pontos and capital of the Empire of Trebizond.', 'trapezounta', 41.0027, 39.7168, null, null, null,
                ['greek_name' => 'Τραπεζούς', 'modern_name' => 'Trabzon', 'country' => 'Τουρκία'], 'wiki_trap', 'CC-BY-SA-4.0', 'Q43294', null],
            ['place', 'monastery', 'Μονή Παναγίας Σουμελά', 'Sumela Monastery', 'Ιστορική μονή στον Μελά, νότια της Τραπεζούντας. Η σημερινή μορφή της διαμορφώθηκε κυρίως την εποχή της Αυτοκρατορίας της Τραπεζούντας.', 'Historic monastery on Mount Mela south of Trebizond; its present form took shape mainly under the Empire of Trebizond.', 'trapezounta', 40.6903, 39.6589, null, 1300, 1400,
                ['greek_name' => 'Παναγία Σουμελά', 'modern_name' => 'Sümela Manastırı', 'country' => 'Τουρκία'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Σαμψούντα (Αμισός)', 'Samsun (Amisos)', 'Λιμάνι του δυτικού Πόντου· σημείο απόβασης του Κεμάλ στις 19 Μαΐου 1919.', 'Port of western Pontos; where Mustafa Kemal landed on 19 May 1919.', 'amisos', 41.2867, 36.33, null, null, null,
                ['greek_name' => 'Αμισός', 'modern_name' => 'Samsun', 'country' => 'Τουρκία'], 'wiki_gen', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Σινώπη', 'Sinope', 'Αρχαία πόλη στη βόρεια ακτή της Μαύρης Θάλασσας, στο δυτικότερο άκρο του Πόντου.', 'Ancient city on the Black Sea\'s northern Anatolian coast, at the western end of Pontos.', 'sinope', 42.0231, 35.1531, null, null, null,
                ['greek_name' => 'Σινώπη', 'modern_name' => 'Sinop', 'country' => 'Τουρκία'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Κερασούντα', 'Kerasounta (Giresun)', 'Παραλιακή πόλη του Πόντου με παράδοση στην ενδυμασία και τη μουσική της ανατολικής περιοχής.', 'Coastal city of Pontos within the eastern region where kemenche/tulum traditions are strong.', 'kerasounta', 40.9128, 38.3895, null, null, null,
                ['greek_name' => 'Κερασούς', 'modern_name' => 'Giresun', 'country' => 'Τουρκία'], 'wiki_music', 'CC-BY-SA-4.0', null, null],
            ['place', 'town', 'Αργυρούπολη', 'Argyroupolis (Gümüşhane)', 'Ορεινή πόλη των μεταλλείων αργύρου στον νότιο Πόντο.', 'Mountain town of the silver mines in southern Pontos.', 'argyroupoli', 40.4603, 39.4814, null, null, null,
                ['greek_name' => 'Αργυρούπολις', 'modern_name' => 'Gümüşhane', 'country' => 'Τουρκία'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Καρς', 'Kars', 'Πόλη του ανατολικού άκρου, σημαντικός πυρήνας ποντιακού ελληνισμού και προέλευση χορών όπως το Κοτσαρί.', 'Eastern city; a hub of Pontic Greek communities and the origin of dances such as Kotsari.', 'kars', 40.6013, 43.0975, null, null, null,
                ['modern_name' => 'Kars', 'country' => 'Τουρκία'], 'wiki_dance', 'CC-BY-SA-4.0', 'Q165404', null],

            ['music', 'instrument', 'Ποντιακή λύρα (κεμεντζές)', 'Pontic lyra (kemenche)', 'Τρίχορδο δοξαρωτό όργανο σε σχήμα φιάλης, που παίζεται όρθιο και είναι το κατεξοχήν όργανο του ποντιακού χορού.', 'A three-stringed, bottle-shaped bowed fiddle played upright; the signature instrument of Pontic dance.', 'trapezounta', 41.0, 39.7, null, null, null,
                ['instrument_type' => 'Δοξαρωτό', 'strings' => '3'], 'lyra', 'ARR', null, 'Η παλαιότερη (πριν το 1922) λύρα ήταν λεπτότερη· η σημερινή μορφή αναπτύχθηκε στην Ελλάδα μετά την ανταλλαγή.'],
            ['music', 'instrument', 'Τουλούμ', 'Tulum (Pontic bagpipe)', 'Ποντιακός ασκός. Το όνομα προέρχεται από τα τουρκικά και αρχικά σήμαινε δερμάτινο σάκο.', 'The Pontic bagpipe; the name comes from Turkish and originally meant a skin sack.', 'kerasounta', 40.92, 38.4, null, null, null,
                ['instrument_type' => 'Πνευστό (ασκός)'], 'wiki_music', 'CC-BY-SA-4.0', null, 'Λύρα και τουλούμ επικρατούν στα ανατολικά (Τραπεζούντα, Όφη, Σούρμενα, Κερασούντα).'],
            ['music', 'instrument', 'Νταούλι και ζουρνάς', 'Daouli and zurna', 'Κρουστό και πνευστό όργανα που συνοδεύουν παραδοσιακά γλέντια και χορούς.', 'Drum and double-reed pipe traditionally accompanying festivities and dances.', 'pontos', 40.9, 38.5, null, null, null,
                ['instrument_type' => 'Κρουστό / πνευστό'], 'wiki_music', 'CC-BY-SA-4.0', null, null],

            ['event', 'political', 'Ίδρυση της Αυτοκρατορίας της Τραπεζούντας (1204)', 'Founding of the Empire of Trebizond (1204)', 'Ο Αλέξιος και ο Δαβίδ Κομνηνός ίδρυσαν το κράτος το 1204 με υποστήριξη από τη Γεωργία, εκμεταλλευόμενοι την κρίση μετά την Τέταρτη Σταυροφορία.', 'Alexios and David Komnenos founded the state in 1204 with Georgian support, exploiting the crisis after the Fourth Crusade.', 'trapezounta', 41.0027, 39.7168, '1204', 1204, 1204,
                ['parties' => ['Κομνηνοί', 'Βασίλισσα Θάμαρ της Γεωργίας'], 'date_text' => '1204'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['event', 'battle', 'Άλωση της Τραπεζούντας (1461)', 'Fall of Trebizond (1461)', 'Το 1461 ο Δαβίδ Κομνηνός, τελευταίος αυτοκράτορας, εκθρονίστηκε από τους Οθωμανούς και η αυτοκρατορία έπαψε να υπάρχει.', 'In 1461 David Komnenos, the last emperor, was deposed by the Ottomans and the empire ceased to exist.', 'trapezounta', 41.0027, 39.7168, '1461', 1461, 1461,
                ['parties' => ['Αυτοκρατορία της Τραπεζούντας', 'Οθωμανική Αυτοκρατορία'], 'outcome' => 'Οθωμανική κατάκτηση', 'date_text' => '1461'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['event', 'political', '19 Μαΐου 1919 — Σαμψούντα', '19 May 1919 — Samsun', 'Ημερομηνία αναφοράς για την ποντιακή μνήμη: έναρξη της περιόδου που η ελληνική πολιτεία τιμά ως ημέρα μνήμης της γενοκτονίας των Ελλήνων του Πόντου.', 'A reference date in Pontic memory: the start of the period that Greece commemorates as the Pontic Greek genocide remembrance day.', 'amisos', 41.2867, 36.33, '1919', 1919, 1919,
                ['date_text' => '19/5/1919'], 'wiki_gen', 'CC-BY-SA-4.0', null, 'Ευαίσθητο θέμα με αντικρουόμενες αφηγήσεις: ο επιμελητής να επαληθεύσει διατυπώσεις και πηγές.'],
            ['event', 'resistance', 'Ποντιακό αντάρτικο (1919–1922)', 'Pontic guerrilla resistance (1919–1922)', 'Ένοπλη αντίσταση πληθυσμών στα βουνά του Πόντου. Οι εκτιμήσεις για τον αριθμό των ανταρτών διαφέρουν πολύ ανά πηγή (π.χ. 18.000 έναντι 25.000).', 'Armed resistance in the Pontic mountains; estimates of the number of guerrillas vary widely by source (e.g. 18,000 vs 25,000).', 'pontos', 40.6, 39.0, '1919–1922', 1919, 1922,
                ['parties' => ['Πόντιοι αντάρτες', 'Ατακτες του Τοπάλ Οσμάν'], 'date_text' => '1919–1922'], 'wiki_osman', 'CC-BY-SA-4.0', null, 'Οι πηγές είναι κυρίως διασπορικά μέσα· χρειάζεται ακαδημαϊκή βιβλιογραφία.'],
            ['event', 'migration', 'Ανταλλαγή πληθυσμών (1923)', 'Population exchange (1923)', 'Η ανταλλαγή πληθυσμών μετά τη Συνθήκη της Λωζάνης οδήγησε τους περισσότερους Πόντιους που είχαν απομείνει στην Ελλάδα.', 'The population exchange after the Treaty of Lausanne brought most remaining Pontic Greeks to Greece.', 'pontos', 40.9, 38.5, '1923', 1923, 1923,
                ['date_text' => '1923'], 'topalidis', 'ARR', null, null],

            ['person', 'ruler', 'Αλέξιος Α΄ Μέγας Κομνηνός', 'Alexios I Megas Komnenos', 'Ιδρυτής και πρώτος αυτοκράτορας της Τραπεζούντας (1204–1222).', 'Founder and first emperor of Trebizond (1204–1222).', 'trapezounta', 41.0027, 39.7168, '1204–1222', 1204, 1222,
                ['born' => null, 'died' => '1222', 'role' => 'Αυτοκράτορας'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['person', 'ruler', 'Δαβίδ Μέγας Κομνηνός', 'David Megas Komnenos', 'Τελευταίος αυτοκράτορας της Τραπεζούντας· εκθρονίστηκε από τους Οθωμανούς το 1461.', 'Last emperor of Trebizond, deposed by the Ottomans in 1461.', 'trapezounta', 41.0027, 39.7168, '15ος αι.', 1460, 1461,
                ['role' => 'Αυτοκράτορας'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['person', 'military', 'Τοπάλ Οσμάν', 'Topal Osman', 'Ηγέτης άτακτων ένοπλων ομάδων στην περιοχή του Πόντου (1919–1923), υπεύθυνος για βιαιότητες κατά Ελλήνων και Αρμενίων σύμφωνα με πολλές πηγές.', 'Leader of irregular militias in the Pontic region (1919–1923), responsible for violence against Greeks and Armenians according to many sources.', 'kerasounta', 40.9128, 38.3895, '1919–1923', 1919, 1923,
                ['role' => 'Αρχηγός ατάκτων'], 'wiki_osman', 'CC-BY-SA-4.0', null, 'Αμφιλεγόμενη προσωπικότητα· οι αφηγήσεις διαφέρουν ανάλογα με την πηγή.'],
        ];

        foreach ($rows as [$type, $sub, $tel, $ten, $sel, $sen, $reg, $lat, $lng, $era, $from, $to, $det, $src, $lic, $wd, $desc]) {
            $rec = Record::create([
                'type' => $type, 'subtype' => $sub, 'slug' => Str::slug($ten),
                'title' => ['el' => $tel, 'en' => $ten], 'summary' => ['el' => $sel, 'en' => $sen],
                'description' => $desc ? ['el' => $desc] : null, 'details' => $det,
                'status' => 'published', 'license_id' => $L($lic), 'source_id' => $S[$src]->id,
                'locator' => null, 'researcher_id' => $user->id, 'credit' => 'Δοκιμαστικά δεδομένα (σύνοψη από δημόσιες πηγές)',
                'region_id' => $R($reg)?->id, 'place_name' => $tel,
                'lat' => $lat, 'lng' => $lng, 'era_label' => $era, 'era_from' => $from, 'era_to' => $to, 'wikidata_id' => $wd,
                'consent_at' => now(), 'consent_version' => config('pontos.consent_version'), 'is_demo' => true, 'published_at' => now(),
            ]);
            $rec->log('created', $user);
            $rec->log('status:published', $cur);
        }
    }
}
