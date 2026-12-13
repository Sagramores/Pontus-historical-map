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
            'pw_serra' => ['web', 'The Serra (Horon)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/586-the-serra'],
            'pw_kotchari' => ['web', 'Kotchari (Κότσαρι)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/585-kotchari'],
            'pw_atchapat' => ['web', 'How to dance the Atchapat (Ατσαπάτ)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/755-atchapat-dance'],
            'pw_tikdiplon' => ['web', 'How to Dance Tik Diplon', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/752-tik-diplon'],
            'pw_omal' => ['web', 'Omal Aplon', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/750-omal-aplon'],
            'pw_pipilo' => ['web', 'Pipilomatena (Gümüşhane)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/749-pipilomatena-gumushane'],
            'pw_seranitsa' => ['web', 'Seranitsa (Σερανίτσα, Şiran)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/748-seranitsa'],
            'pw_letsina' => ['web', 'Letsina Kars (Λετσίνα Καρς)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/747-letsina-kars'],
            'pw_lafranga' => ['web', 'Lafranga (Λαφράγκα)', 'PontosWorld', 'https://www.pontosworld.com/index.php/music/dances/746-lafranga'],
            'pw_dances_region' => ['web', 'Dances of Pontus (by region)', 'PontosWorld (πηγές: N. Zournatzidis, K. Moisidis· σύνταξη E. G. Tsirigotis)', 'https://www.pontosworld.com/index.php/music/dances/584-dances-by-pontus'],
            'pw_trabzon' => ['web', 'Trabzon: A History', 'Sam Topalidis (pontosworld.com)', 'https://www.pontosworld.com/index.php/pontus/places/215-a-history-of-trabzon-2'],
            'pw_soumela' => ['web', 'The Soumela Monastery', 'Sam Topalidis (pontosworld.com)', 'https://www.pontosworld.com/index.php/pontus/news/795-the-soumela-monastery-pontos-2'],
            'pw_matsouka' => ['web', 'Matsouka - Ματσούκα - Maçka', 'PontosWorld', 'https://www.pontosworld.com/index.php/pontus/places/201-matsouka-macka'],
            'pw_santa' => ['web', 'Santa - Σάντα - Dumanli', 'PontosWorld', 'https://www.pontosworld.com/index.php/pontus/news/793-santa-dumanli-2'],
            'pw_kotyora' => ['web', 'Kotyora - Κοτύωρα - Ordu', 'PontosWorld', 'https://www.pontosworld.com/index.php/pontus/news/936-kotiora-ordu-3'],
            'pw_argyr' => ['web', 'Argyroupoli - Αργυρούπολη - Gümüşhane', 'PontosWorld', 'https://www.pontosworld.com/index.php/pontus/archived/661-argyroupoli-guemueshane-2'],
            'pw_ophis' => ['web', 'A History of Ophis (Of) in Pontos', 'Sam Topalidis (pontosworld.com)', 'https://www.pontosworld.com/index.php/history/sam-topalidis/902-a-history-of-ophis-of-in-pontos'],
            'lyra' => ['web', 'The Pontic Lyra (Kemenche)', 'pontosworld.com', 'https://pontosworld.com/index.php/music/iistruments/331-the-pontic-lyra'],
        ] as $k => [$kind, $title, $author, $url]) {
            $S[$k] = Source::firstOrCreate(['url' => $url], ['kind' => $kind, 'title' => $title, 'author' => $author, 'year' => null, 'created_by' => $user->id]);
        }
        $L = fn ($c) => License::where('code', $c)->value('id');
        $R = fn ($s) => $s ? Region::where('slug', $s)->first() : null;

        // [type, subtype, el, en, summary_el, summary_en, region, lat, lng, era_label, from, to, details, source, license, wikidata, desc_el]
        $rows = [
            ['dance', 'war', 'Σέρα (Πυρρίχιος, Χορόν)', 'Serra (Pyrrhichios, Horon)', 'Πολεμικός χορός των Ποντίων με τρία μέρη: από τη χαρά στην ένταση και τη μίμηση του τραυματισμένου μαχητή που παλεύει να επιβιώσει. Λέγεται και Πυρρίχιος ή Λαζικόν· στην Τουρκία Horon.', 'A Pontic war dance in three parts, moving from joy to tension and the mimicry of a wounded fighter struggling to survive. Also called Pyrrhichios or Lazikon; Horon in Turkey.', 'trapezounta', 41.0, 39.4, null, null, null,
                ['participants' => 'Άνδρες', 'instruments' => ['λύρα'], 'alt_names' => ['Πυρρίχιος', 'Λαζικόν', 'Horon'], 'steps' => 'Τρία μέρη: αργό με υψωμένα χέρια, ένταση με κινήσεις εμπρός-πίσω, και ζωηρό φινάλε (ανάλυση Μουζενίδη στην «Ποντιακή Εστία», 1956, όπως παρατίθεται στην πηγή).'], 'pw_serra', 'ARR', null,
                'Η πηγή θεωρεί ότι το όνομα προέρχεται από τον ποταμό Σέρρα δυτικά της Τραπεζούντας και ότι οι κινήσεις θυμίζουν τον αρχαίο πυρρίχιο. Η αρχαία καταγωγή δίνεται ως πεποίθηση· χρειάζεται επιστημονική τεκμηρίωση.'],
            ['dance', 'circle', 'Ατσαπάτ', 'Atchapat (Atsiapat)', 'Πιο αργή εκδοχή της Σέρας με όνομα από το Ακτσααμπάτ (Πλατάνα) δυτικά της Τραπεζούντας. Βασίζεται στο Τικ Δίπλον με επιπλέον κινήσεις (σπάσιμο χεριών, κούνημα ώμων).', 'A slower version of the Serra named after Akçaabat (Platana) west of Trabzon; built on Tik Diplon with extra moves such as hand breaks and shoulder shrugs.', 'trapezounta', 41.0206, 39.5936, null, null, null,
                ['participants' => 'Άνδρες (Ακτσααμπάτ)· και γυναίκες στη Ματσούκα', 'instruments' => ['λύρα', 'νταούλι'], 'variants' => ['έκδοση Ματσούκας (και γυναίκες)']], 'pw_atchapat', 'ARR', null, null],
            ['dance', 'circle', 'Τικ Δίπλον', 'Tik Diplon', 'Χορός σε κλειστό κύκλο με 10 βήματα, με φορά δεξιόστροφη. Το Τικ είναι η βάση περίπου 30 ποντιακών χορών. Η σημερινή μορφή διαμορφώθηκε στην Ελλάδα τη δεκαετία του 1960.', 'A closed-circle dance with 10 steps, danced clockwise. Tik is the foundation of about 30 Pontic dances; today\'s form took shape in Greece in the 1960s.', 'pontos', 40.9, 38.5, null, 1960, 1969,
                ['rhythm' => null, 'participants' => 'Μικτός', 'instruments' => ['λύρα', 'βιολί', 'κεμάνε', 'κλαρίνο', 'ούτι', 'τουλούμ', 'φλογέρα', 'ζουρνάς'], 'alt_names' => ['Τικ σο γονατόν', 'Τ΄ απάν κε \'κά (Λιβερά)'], 'variants' => ['Τικ Μονόν']], 'pw_tikdiplon', 'ARR', null,
                'Το «τικ» προέρχεται από τουρκική λέξη που σημαίνει «όρθιος». Χορεύεται πάντα με τραγούδι.'],
            ['dance', 'circle', 'Ομάλ Απλόν', 'Omal Aplon', 'Ίσως ο πιο εύκολος ποντιακός χορός: 6 βήματα σε κλειστό κύκλο με λυγισμένους αγκώνες. «Ομάλ» σημαίνει ομαλός, λείος.', 'Perhaps the easiest Pontic dance: 6 steps in a closed circle with bent elbows. "Omal" means regular or smooth.', 'argyroupoli', 40.4603, 39.4814, null, null, null,
                ['participants' => 'Μικτός', 'steps' => '6 βήματα, κλειστός κύκλος, λυγισμένοι αγκώνες', 'alt_names' => ['Ομάλ Μονόν']], 'pw_omal', 'ARR', null, 'Χορευόταν σε Τσιμερά, Αργυρούπολη, Τραπεζούντα και αλλού.'],
            ['dance', 'circle', 'Κοτσαρί', 'Kotsari (Kochari)', 'Δημοφιλής χορός της ανατολής του Πόντου (Αργυρούπολη, Μπαϊμπούρτ, κυρίως Καρς) που έφτασε και στην Άνω Ματσούκα. Το όνομα συνδέεται με το «κότσι» (φτέρνα) και τα δύο «κουτσά» πρώτα βήματα.', 'A popular dance of eastern Pontos (Argyroupoli, Bayburt and mainly Kars) that reached Upper Matsouka; the name relates to the heel ("kotsi") and the first two "limping" steps.', 'kars', 40.6013, 43.0975, null, null, null,
                ['participants' => 'Μικτός', 'alt_names' => ['Kochari', 'Κοτσαρί']], 'pw_kotchari', 'ARR', null, 'Η πηγή αναφέρει και άλλες εξηγήσεις για το όνομα· οι Ματσουκαίοι λέγεται ότι το έμαθαν στα πανηγύρια της Παναγίας Σουμελά.'],
            ['dance', 'circle', 'Λετσίνα Καρς', 'Letsina (Kars)', 'Γρήγορος, έντονος χορός με 16 βήματα και 7/8 σε κλειστό κύκλο. Η εκδοχή του Καρς σηκώνει ψηλά τα πέλματα. Η ετυμολογία από το τουρκικό «lecin» (γεράκι) δεν είναι επιβεβαιωμένη.', 'A fast, intense dance with 16 steps in 7/8 in a closed circle; the Kars version lifts the soles high. The etymology from Turkish "lecin" (falcon) is unconfirmed.', 'kars', 40.6013, 43.0975, null, null, null,
                ['rhythm' => '7/8', 'participants' => 'Μικτός', 'steps' => '16 βήματα'], 'pw_letsina', 'ARR', null, null],
            ['dance', 'circle', 'Σερανίτσα', 'Seranitsa', 'Χορός από το Σιράν (Χεριάνα) της Αργυρούπολης με 16 βήματα και προεξάρχον το δεξί πόδι· λέγεται και «είκοσι ένα» ή Αρμενίτσα.', 'A dance from Şiran (Cheriana) in the Argyroupoli region, with 16 steps led by the right foot; also called "twenty-one" or Armenitsa.', 'argyroupoli', 40.19, 38.8, null, null, null,
                ['participants' => 'Μικτός', 'steps' => '16 βήματα προς τα δεξιά', 'alt_names' => ['Εικοσιένα', 'Αρμενίτσα', 'Σεράνιτσα']], 'pw_seranitsa', 'ARR', null, 'Οι πηγές διαφωνούν για το νόημα του «είκοσι ένα» (σχήμα στο έδαφος ή αριθμός βημάτων).'],
            ['dance', 'circle', 'Λαφράγκα', 'Lafranga', 'Χορός παρόμοιος με το κοτσαρί, από Πόντιους της Σαμψούντας (καταγραφή στο Αλμάτι του Καζακστάν). Έξι βήματα, κλειστός κύκλος, 2/4 ή 4/8.', 'A dance similar to Kotsari, from Pontic Greeks of Samsun (recorded in Almaty, Kazakhstan); six steps, closed circle, 2/4 or 4/8.', 'amisos', 41.2867, 36.33, null, null, null,
                ['rhythm' => '2/4 ή 4/8', 'participants' => 'Μικτός', 'steps' => '6 βήματα προς τα δεξιά'], 'pw_lafranga', 'ARR', null, null],
            ['dance', 'circle', 'Πιπιλομάτενα (Πατούλα)', 'Pipilomatena (Patula)', 'Χορός σε όλον τον Πόντο. Στην ανατολή πήρε το όνομα από ομώνυμο τραγούδι («πιπιλομάτης» = με μικρά μάτια), στη δύση λεγόταν Πατούλα (παχουλό, λευκό κορίτσι).', 'Danced throughout Pontos; in the east named after a song ("pipilomatis" = small-eyed), in the west called Patula (a plump, fair-skinned girl).', 'argyroupoli', 40.4603, 39.4814, null, null, null,
                ['alt_names' => ['Πατούλα', 'Κόρη Κοπέλα (Γαλιάνα)']], 'pw_pipilo', 'ARR', null, null],
            ['costume', 'female', 'Ζιπούνα (γυναικεία φορεσιά)', 'Zipouna (women\'s dress)', 'Βασικό γυναικείο ένδυμα του Πόντου. Οι μεγαλύτερες και οι χωρικές γυναίκες το φορούσαν μέχρι την ανταλλαγή πληθυσμών (1922-23).', 'The core women\'s garment of Pontos, worn by older and rural women until the 1922-23 population exchange.', 'pontos', 40.9, 38.5, 'Έως το 1923', null, 1923,
                ['garments' => ['ζιπούνα'], 'materials' => ['βαμβάκι', 'μαλλί', 'μετάξι', 'βελούδο', 'σατέν', 'τζάμπα (ταφτάς)'], 'occasion' => 'Καθημερινή και γιορτινή (διαφορετικά υφάσματα)'], 'topalidis', 'ARR', null,
                'Σύμφωνα με την πηγή η ενδυμασία ήταν σχετικά ομοιόμορφη σε όλο τον Πόντο· τα υφάσματα διέφεραν ανάλογα με την περίσταση.'],
            ['costume', 'female', 'Αστική φορεσιά Τραπεζούντας', 'Trebizond urban costume', 'Αστική ενδυμασία με ζωσμένο καφτάνι, πολύχρωμη ριγέ φώτα και σαλβάρι· κοινή σε Ελληνίδες και Αρμένισσες της πόλης.', 'Urban dress with a belted kaftan, a wide-striped fota and shalwar trousers, shared by Greek and Armenian women of the city.', 'trapezounta', 41.0027, 39.7168, null, null, null,
                ['garments' => ['καφτάνι', 'φώτα', 'σαλβάρι', 'ποδιά (στις μεγαλύτερες)']], 'folkcostume', 'ARR', null, 'Δευτερογενής πηγή (ιστολόγιο)· να τεκμηριωθεί από βιβλιογραφία.'],
            ['costume', 'female', 'Φορεσιά Κερασούντας', 'Kerasounta costume', 'Εγγραφή-σημαία: υπάρχει μόνο φωτογραφική λεζάντα για γυναικεία ενδυμασία από την Κερασούντα. Περιμένει περιγραφή από ερευνητή.', 'Placeholder: only a photo caption exists for women\'s dress from Kerasounta; awaiting a researcher\'s description.', 'kerasounta', 40.9128, 38.3895, null, null, null,
                ['garments' => []], 'topalidis', 'ARR', null, null],

            ['place', 'city', 'Τραπεζούντα', 'Trebizond (Trabzon)', 'Μεγαλύτερη πόλη του Πόντου και πρωτεύουσα της Αυτοκρατορίας της Τραπεζούντας.', 'The largest city of Pontos and capital of the Empire of Trebizond.', 'trapezounta', 41.0027, 39.7168, null, null, null,
                ['greek_name' => 'Τραπεζούς', 'modern_name' => 'Trabzon', 'country' => 'Τουρκία'], 'pw_trabzon', 'ARR', 'Q43294', 'Κατοικήθηκε από Έλληνες πιθανόν ήδη από τον 7ο αι. π.Χ.· πρωτεύουσα του κράτους των Κομνηνών (1204–1461). Το όνομα σχετίζεται με το «τραπέζι» (το επίπεδο ακρωτήρι).'],
            ['place', 'monastery', 'Μονή Παναγίας Σουμελά', 'Sumela Monastery', 'Ιστορική μονή στον Μελά, νότια της Τραπεζούντας. Η σημερινή μορφή της διαμορφώθηκε κυρίως την εποχή της Αυτοκρατορίας της Τραπεζούντας.', 'Historic monastery on Mount Mela south of Trebizond; its present form took shape mainly under the Empire of Trebizond.', 'trapezounta', 40.6903, 39.6589, null, 1300, 1400,
                ['greek_name' => 'Παναγία Σουμελά', 'modern_name' => 'Sümela Manastırı', 'country' => 'Τουρκία'], 'pw_soumela', 'ARR', null, 'Βρίσκεται 48 χλμ νότια της Τραπεζούντας, στο όρος Μελά (Karadağ). Κατά την παράδοση ιδρύθηκε από τους Αθηναίους μοναχούς Βαρνάβα και Σωφρόνιο· η ακριβής ίδρυση είναι αβέβαιη.'],
            ['place', 'city', 'Σαμψούντα (Αμισός)', 'Samsun (Amisos)', 'Λιμάνι του δυτικού Πόντου· σημείο απόβασης του Κεμάλ στις 19 Μαΐου 1919.', 'Port of western Pontos; where Mustafa Kemal landed on 19 May 1919.', 'amisos', 41.2867, 36.33, null, null, null,
                ['greek_name' => 'Αμισός', 'modern_name' => 'Samsun', 'country' => 'Τουρκία'], 'wiki_gen', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Σινώπη', 'Sinope', 'Αρχαία πόλη στη βόρεια ακτή της Μαύρης Θάλασσας, στο δυτικότερο άκρο του Πόντου.', 'Ancient city on the Black Sea\'s northern Anatolian coast, at the western end of Pontos.', 'sinope', 42.0231, 35.1531, null, null, null,
                ['greek_name' => 'Σινώπη', 'modern_name' => 'Sinop', 'country' => 'Τουρκία'], 'wiki_trap', 'CC-BY-SA-4.0', null, null],
            ['place', 'city', 'Κερασούντα', 'Kerasounta (Giresun)', 'Παραλιακή πόλη του Πόντου με παράδοση στην ενδυμασία και τη μουσική της ανατολικής περιοχής.', 'Coastal city of Pontos within the eastern region where kemenche/tulum traditions are strong.', 'kerasounta', 40.9128, 38.3895, null, null, null,
                ['greek_name' => 'Κερασούς', 'modern_name' => 'Giresun', 'country' => 'Τουρκία'], 'wiki_music', 'CC-BY-SA-4.0', null, null],
            ['place', 'town', 'Αργυρούπολη', 'Argyroupolis (Gümüşhane)', 'Ορεινή πόλη των μεταλλείων αργύρου στον νότιο Πόντο.', 'Mountain town of the silver mines in southern Pontos.', 'argyroupoli', 40.4603, 39.4814, null, null, null,
                ['greek_name' => 'Αργυρούπολις', 'modern_name' => 'Gümüşhane', 'country' => 'Τουρκία'], 'pw_argyr', 'ARR', null, 'Σύμφωνα με την πηγή ιδρύθηκε περ. 700 π.Χ. ως Θύρα από Ίωνες και έγινε κέντρο εξόρυξης αργύρου· μετά το 1461 έγινε κέντρο του ελληνισμού.'],
            ['place', 'city', 'Καρς', 'Kars', 'Πόλη του ανατολικού άκρου, σημαντικός πυρήνας ποντιακού ελληνισμού και προέλευση χορών όπως το Κοτσαρί.', 'Eastern city; a hub of Pontic Greek communities and the origin of dances such as Kotsari.', 'kars', 40.6013, 43.0975, null, null, null,
                ['modern_name' => 'Kars', 'country' => 'Τουρκία'], 'wiki_dance', 'CC-BY-SA-4.0', 'Q165404', null],

            ['place', 'region', 'Ματσούκα (Maçka)', 'Matsouka (Maçka)', 'Περιοχή νότια της Τραπεζούντας με 70 χωριά. Πριν το 1914 είχε 38.000 Έλληνες· φιλοξενούσε τις μονές Σουμελά, Βαζελώνα και Αγίου Γεωργίου Περιστερεώτα.', 'Region south of Trebizond with 70 villages; about 38,000 Greeks before 1914; home to the Sumela, Vazelon and St George Peristereota monasteries.', 'trapezounta', 40.8153, 39.6137, null, 1900, 1923,
                ['greek_name' => 'Ματσούκα', 'modern_name' => 'Maçka', 'alt_names' => ['Τζεβισλίκ'], 'country' => 'Τουρκία'], 'pw_matsouka', 'ARR', null, null],
            ['place', 'town', 'Σάντα (Dumanlı)', 'Santa (Dumanlı)', 'Αμιγώς ελληνική κωμόπολη στην επαρχία Αργυρούπολης, 52 χλμ ΝΑ της Τραπεζούντας, με 7 συνοικισμούς και περίπου 6.000 κατοίκους πριν το 1923.', 'An entirely Greek town in the Argyroupoli province, 52 km SE of Trebizond, with 7 settlements and about 6,000 inhabitants before 1923.', 'argyroupoli', 40.6, 39.7, null, 1900, 1923,
                ['greek_name' => 'Σάντα', 'modern_name' => 'Dumanlı', 'country' => 'Τουρκία'], 'pw_santa', 'ARR', null, 'Οι συντεταγμένες είναι κατά προσέγγιση· να διορθωθούν από τον επιμελητή.'],
            ['place', 'city', 'Κοτύωρα (Ορντού)', 'Kotyora (Ordu)', 'Παραθαλάσσια πόλη αρχαίας ιστορίας. Στις αρχές του 20ού αιώνα είχε 12.000 κατοίκους, οι μισοί Έλληνες.', 'Seaside town of ancient origin; about 12,000 inhabitants in the early 20th century, half of them Greeks.', 'oinoe', 40.9839, 37.8764, null, 1900, 1923,
                ['greek_name' => 'Κοτύωρα', 'modern_name' => 'Ordu', 'country' => 'Τουρκία'], 'pw_kotyora', 'ARR', null, null],
            ['place', 'town', 'Όφις (Of)', 'Ophis (Of)', 'Πόλη στις εκβολές του Σολακλί, περίπου 52 χλμ ανατολικά της Τραπεζούντας. Τσάι και φουντούκια είναι σήμερα βασικά προϊόντα· η περιοχή έχει δυνατή παράδοση λύρας.', 'Town at the mouth of the Solaklı river about 52 km east of Trabzon; tea and hazelnuts are key products today.', 'trapezounta', 40.9436, 40.2667, null, null, null,
                ['greek_name' => 'Όφις', 'modern_name' => 'Of', 'country' => 'Τουρκία'], 'pw_ophis', 'ARR', null, 'Η φράση για τη λύρα είναι από άλλη πηγή (βλ. εγγραφή λύρας).'],
            ['person', 'scholar', 'Διογένης ο Σινωπεύς', 'Diogenes of Sinope', 'Φιλόσοφος (412–323 π.Χ.) από τη Σινώπη, ένα από τα πιο γνωστά πρόσωπα που συνδέονται με τον Πόντο.', 'Philosopher (412–323 BC) from Sinope, one of the best-known figures associated with Pontos.', 'sinope', 42.0231, 35.1531, '412–323 π.Χ.', -412, -323,
                ['born' => '412 π.Χ.', 'died' => '323 π.Χ.', 'role' => 'Φιλόσοφος'], 'pw_trabzon', 'ARR', null, 'Η χρονολόγηση προέρχεται από τον κατάλογο βιογραφιών του pontosworld.com· η πηγή-άρθρο πρέπει να αντικατασταθεί με ειδική.'],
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
                'locator' => $S[$src]->title, 'researcher_id' => $user->id, 'credit' => 'Δοκιμαστική σύνοψη (πηγή: '.($S[$src]->author ?: 'δημόσια πηγή').')',
                'region_id' => $R($reg)?->id, 'place_name' => $tel,
                'lat' => $lat, 'lng' => $lng, 'era_label' => $era, 'era_from' => $from, 'era_to' => $to, 'wikidata_id' => $wd,
                'consent_at' => now(), 'consent_version' => config('pontos.consent_version'), 'is_demo' => true, 'published_at' => now(),
            ]);
            $rec->log('created', $user);
            $rec->log('status:published', $cur);
        }
    }
}
