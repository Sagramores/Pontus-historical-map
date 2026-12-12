<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Record;
use App\Models\Region;
use App\Models\Source;
use App\Support\RecordForm;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    private const BASE = ['type', 'subtype', 'title_el', 'title_en', 'summary_el', 'summary_en', 'description_el', 'description_en',
        'license', 'source', 'locator', 'credit', 'region', 'place_name', 'lat', 'lng', 'era_from', 'era_to', 'era_label', 'wikidata_id'];

    public function form() { return view('admin.import', ['columns' => $this->columns()]); }

    private function columns(): array
    {
        $d = collect(config('record_types'))->flatMap(fn ($c) => array_keys($c['fields']))->unique()->map(fn ($k) => "d_$k")->all();

        return array_merge(self::BASE, $d);
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, $this->columns());
            fputcsv($o, ['dance', 'circle', 'Παράδειγμα', 'Example', 'Σύντομη περίληψη', '', '', '', 'CC-BY-SA-4.0', 'Τίτλος πηγής', 'σ. 12',
                'Όνομα ερευνητή', 'trapezounta', 'Τραπεζούντα', '41.0027', '39.7168', '', '', 'Νεότερα χρόνια', '']);
        }, 'pontos-import-template.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function run(Request $r)
    {
        $this->authorize('create', Record::class);
        $r->validate(['file' => 'required|file|max:10240|mimes:csv,txt,xlsx', 'consent' => 'accepted']);
        $rows = $this->readRows($r->file('file'));
        $ok = 0;
        $errors = [];

        foreach ($rows as $i => $row) {
            $n = $i + 2;
            $type = trim($row['type'] ?? '');
            if (! config("record_types.$type")) {
                $errors[] = "Γραμμή $n: άγνωστος τύπος «$type»";
                continue;
            }
            $in = $this->map($row, $type, $r);
            [$data, $err] = RecordForm::validateArray($in, $type);
            if ($err) {
                $errors[] = "Γραμμή $n: ".implode('; ', $err);
                continue;
            }
            $rec = new Record($data);
            $rec->researcher_id = $r->user()->id;
            $rec->status = 'draft';
            $rec->slug = RecordForm::slug($data['title']);
            $rec->consent_at = now();
            $rec->consent_version = config('pontos.consent_version');
            $rec->save();
            $rec->log('imported');
            $ok++;
        }

        return back()->with('ok', __('Εισήχθησαν :n εγγραφές ως πρόχειρα.', ['n' => $ok]))->with('import_errors', $errors);
    }

    private function map(array $row, string $type, Request $r): array
    {
        $g = fn ($k) => ($v = trim((string) ($row[$k] ?? ''))) === '' ? null : $v;
        $license = License::where('code', $g('license'))->first();
        $source = null;
        if ($g('source')) {
            $source = is_numeric($g('source')) ? Source::find($g('source')) : Source::firstOrCreate(['title' => $g('source')], ['kind' => 'other', 'created_by' => $r->user()->id]);
        }
        $region = $g('region') ? Region::where('slug', $g('region'))->first() : null;
        $details = [];
        foreach (array_keys(config("record_types.$type.fields")) as $k) {
            $details[$k] = $g("d_$k");
        }

        return [
            'subtype' => $g('subtype'),
            'title' => ['el' => $g('title_el'), 'en' => $g('title_en')],
            'summary' => ['el' => $g('summary_el'), 'en' => $g('summary_en')],
            'description' => ['el' => $g('description_el'), 'en' => $g('description_en')],
            'license_id' => $license?->id, 'source_id' => $source?->id,
            'locator' => $g('locator'), 'credit' => $g('credit') ?? $r->user()->name,
            'region_id' => $region?->id, 'place_name' => $g('place_name'),
            'lat' => $g('lat'), 'lng' => $g('lng'),
            'era_from' => $g('era_from'), 'era_to' => $g('era_to'), 'era_label' => $g('era_label'),
            'wikidata_id' => $g('wikidata_id'), 'details' => $details,
        ];
    }

    private function readRows($file): array
    {
        $table = [];
        if (strtolower($file->getClientOriginalExtension()) === 'xlsx') {
            abort_unless(class_exists(\PhpOffice\PhpSpreadsheet\IOFactory::class), 422, 'XLSX not available');
            $table = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath())->getActiveSheet()->toArray(null, true, true, false);
        } else {
            $h = fopen($file->getRealPath(), 'r');
            $first = fgets($h);
            rewind($h);
            $sep = substr_count($first, ';') > substr_count($first, ',') ? ';' : ',';
            while (($line = fgetcsv($h, 0, $sep)) !== false) {
                $table[] = $line;
            }
            fclose($h);
        }
        $head = array_map(fn ($x) => trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $x)), array_shift($table) ?? []);

        return collect($table)->filter(fn ($l) => collect($l)->filter(fn ($c) => trim((string) $c) !== '')->isNotEmpty())
            ->map(fn ($l) => array_combine($head, array_pad(array_slice($l, 0, count($head)), count($head), null)))->values()->all();
    }
}
