<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Record;
use App\Models\Region;
use App\Models\Source;
use App\Support\RecordPresenter;
use Illuminate\Http\Request;

class RecordApiController extends Controller
{
    private const FILTERS = ['type', 'subtype', 'region', 'license', 'source', 'researcher', 'year_from', 'year_to', 'q'];

    private function query(Request $r)
    {
        return Record::published()->with(['license', 'source', 'region'])->filter($r->only(self::FILTERS));
    }

    /** GeoJSON FeatureCollection. Εγγραφές χωρίς θέση επιστρέφονται με geometry null. */
    public function index(Request $r)
    {
        $features = $this->query($r)->orderBy('id')->limit(2000)->get()
            ->map(fn (Record $x) => RecordPresenter::feature($x))->values();

        return response()->json(['type' => 'FeatureCollection', 'features' => $features]);
    }

    public function show(string $uuid)
    {
        $rec = Record::published()->with(['license', 'source', 'region'])->where('uuid', $uuid)->firstOrFail();

        return response()->json(RecordPresenter::full($rec));
    }

    public function csv(Request $r)
    {
        $rows = $this->query($r)->orderBy('id')->get();
        $cols = ['uuid', 'type', 'subtype', 'title_el', 'title_en', 'summary_el', 'region', 'place_name', 'lat', 'lng',
            'era_label', 'source', 'locator', 'credit', 'license', 'wikidata_id', 'permalink', 'status'];

        return response()->streamDownload(function () use ($rows, $cols) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, $cols);
            foreach ($rows as $x) {
                fputcsv($o, [
                    $x->uuid, $x->type, $x->subtype, $x->title['el'] ?? '', $x->title['en'] ?? '', $x->summary['el'] ?? '',
                    $x->region?->name['el'] ?? '', $x->place_name, $x->lat, $x->lng, $x->era_label,
                    $x->source->label(), $x->locator, $x->credit, $x->license->code, $x->wikidata_id, $x->permalink(), $x->status,
                ]);
            }
            fclose($o);
        }, 'pontos-records.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Τιμές για τα φίλτρα του χάρτη. */
    public function meta()
    {
        $types = collect(config('record_types'))->map(fn ($c, $k) => [
            'key' => $k, 'icon' => $c['icon'], 'color' => $c['color'], 'label' => __('type.'.$k),
            'subtypes' => collect($c['subtypes'])->map(fn ($s) => ['key' => $s, 'label' => __("subtype.$k.$s")])->values(),
        ])->values();

        return response()->json([
            'types' => $types,
            'regions' => Region::orderBy('id')->get()->map(fn ($x) => ['id' => $x->id, 'label' => $x->t(), 'parent_id' => $x->parent_id]),
            'licenses' => License::orderBy('id')->get()->map(fn ($x) => ['id' => $x->id, 'label' => $x->t(), 'code' => $x->code]),
            'sources' => Source::whereIn('id', Record::published()->select('source_id'))->orderBy('title')->get()
                ->map(fn ($x) => ['id' => $x->id, 'label' => $x->label()]),
            'researchers' => Record::published()->distinct()->orderBy('credit')->pluck('credit'),
            'map' => config('pontos.map') + ['tiles' => config('pontos.tiles')],
        ]);
    }
}
