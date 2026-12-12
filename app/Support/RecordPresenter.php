<?php

namespace App\Support;

use App\Models\Record;

class RecordPresenter
{
    public static function base(Record $x): array
    {
        $type = config("record_types.{$x->type}");

        return [
            'id' => $x->uuid,
            'type' => $x->type,
            'type_label' => __('type.'.$x->type),
            'subtype' => $x->subtype,
            'subtype_label' => $x->subtype ? __("subtype.{$x->type}.{$x->subtype}") : null,
            'icon' => $type['icon'] ?? '•',
            'color' => $type['color'] ?? '#555',
            'title' => $x->t('title'),
            'summary' => $x->t('summary'),
            'region' => $x->region?->t(),
            'place_name' => $x->place_name,
            'era' => $x->era_label,
            'permalink' => $x->permalink(),
            'wikidata_id' => $x->wikidata_id,
        ];
    }

    public static function feature(Record $x): array
    {
        return [
            'type' => 'Feature',
            'geometry' => ($x->lat !== null && $x->lng !== null) ? ['type' => 'Point', 'coordinates' => [$x->lng, $x->lat]] : null,
            'properties' => self::base($x),
        ];
    }

    public static function full(Record $x): array
    {
        $details = collect($x->details ?? [])->filter(fn ($v) => $v !== null && $v !== '' && $v !== [])
            ->mapWithKeys(fn ($v, $k) => [__("field.$k") => is_array($v) ? implode(', ', $v) : $v]);

        return self::base($x) + [
            'description' => $x->t('description'),
            'details' => $details,
            'source' => [
                'label' => $x->source->label(), 'kind' => $x->source->kind, 'url' => $x->source->url, 'locator' => $x->locator,
            ],
            'credit' => $x->credit,
            'license' => ['code' => $x->license->code, 'name' => $x->license->t(), 'url' => $x->license->url],
            'registered_at' => $x->created_at?->toDateString(),
            'published_at' => $x->published_at?->toDateString(),
            'citation' => $x->citation(),
            'lat' => $x->lat, 'lng' => $x->lng,
        ];
    }
}
