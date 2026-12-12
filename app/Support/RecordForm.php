<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/** Επικύρωση/κανονικοποίηση εγγραφής — κοινή για τη φόρμα και την εισαγωγή CSV/XLSX. */
class RecordForm
{
    public static function rules(string $type): array
    {
        $cfg = config("record_types.$type");

        return [
            'subtype' => ['nullable', 'in:'.implode(',', $cfg['subtypes'])],
            'title.el' => 'required_without:title.en|nullable|string|max:255',
            'title.en' => 'nullable|string|max:255',
            'summary.el' => 'nullable|string|max:1000', 'summary.en' => 'nullable|string|max:1000',
            'description.el' => 'nullable|string|max:20000', 'description.en' => 'nullable|string|max:20000',
            'license_id' => 'required|exists:licenses,id',
            'source_id' => 'required|exists:sources,id',
            'locator' => 'nullable|string|max:190',
            'credit' => 'required|string|max:190',
            'region_id' => 'nullable|exists:regions,id',
            'place_name' => 'nullable|string|max:190',
            'lat' => 'nullable|numeric|between:-90,90|required_with:lng',
            'lng' => 'nullable|numeric|between:-180,180|required_with:lat',
            'era_from' => 'nullable|integer|between:-3000,2100',
            'era_to' => 'nullable|integer|between:-3000,2100',
            'era_label' => 'nullable|string|max:120',
            'wikidata_id' => ['nullable', 'regex:/^Q\d+$/'],
            'details' => 'nullable|array',
            'consent' => 'accepted',
        ];
    }

    public static function validate(Request $r, string $type): array
    {
        return self::clean($r->validate(self::rules($type)), $type);
    }

    /** Για εισαγωγή: επιστρέφει [δεδομένα, σφάλματα]. Η συναίνεση θεωρείται δοσμένη από τον χρήστη που εισάγει. */
    public static function validateArray(array $in, string $type): array
    {
        $in['consent'] = true;
        $v = Validator::make($in, self::rules($type));
        if ($v->fails()) {
            return [null, $v->errors()->all()];
        }

        return [self::clean($v->validated(), $type), []];
    }

    private static function clean(array $d, string $type): array
    {
        unset($d['consent']);
        $fields = config("record_types.$type.fields");
        $details = [];
        foreach ($fields as $k => $kind) {
            $val = $d['details'][$k] ?? null;
            if ($kind === 'list') {
                $val = is_array($val) ? $val : preg_split('/\s*[;\n]\s*/', (string) $val, -1, PREG_SPLIT_NO_EMPTY);
            }
            $details[$k] = $val === '' ? null : $val;
        }
        $d['details'] = $details;
        $d['type'] = $type;
        foreach (['title', 'summary', 'description'] as $f) {
            $d[$f] = array_filter($d[$f] ?? [], fn ($x) => filled($x));
        }

        return $d;
    }

    public static function slug(array $title): string
    {
        return Str::slug($title['en'] ?? '') ?: Str::slug(Str::transliterate($title['el'] ?? '')) ?: 'record';
    }
}
