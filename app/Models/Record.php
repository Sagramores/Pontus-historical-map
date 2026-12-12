<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Record extends Model
{
    use SoftDeletes;

    protected $guarded = ['id', 'uuid'];

    protected $casts = [
        'title' => 'array', 'summary' => 'array', 'description' => 'array', 'details' => 'array',
        'lat' => 'float', 'lng' => 'float', 'is_demo' => 'boolean',
        'consent_at' => 'datetime', 'published_at' => 'datetime', 'withdrawn_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Record $r) {
            $r->uuid ??= (string) Str::uuid();
        });
    }

    public function license(): BelongsTo { return $this->belongsTo(License::class); }
    public function source(): BelongsTo { return $this->belongsTo(Source::class); }
    public function region(): BelongsTo { return $this->belongsTo(Region::class); }
    public function researcher(): BelongsTo { return $this->belongsTo(User::class, 'researcher_id'); }
    public function revisions(): HasMany { return $this->hasMany(RecordRevision::class)->latest('id'); }

    /** Μεταφρασμένο πεδίο με fallback στα ελληνικά, μετά σε οποιαδήποτε γλώσσα. */
    public function t(string $field, ?string $locale = null): ?string
    {
        $v = $this->{$field};
        if (! is_array($v)) {
            return $v;
        }
        $locale ??= app()->getLocale();

        return $v[$locale] ?? $v['el'] ?? (collect($v)->filter()->first());
    }

    public function scopePublished(Builder $q): Builder { return $q->where('status', 'published'); }

    /** Εφαρμογή των φίλτρων του χάρτη/API. */
    public function scopeFilter(Builder $q, array $f): Builder
    {
        $like = fn ($s) => '%'.str_replace(['%', '_'], ['\%', '\_'], $s).'%';

        return $q
            ->when($f['type'] ?? null, fn ($q, $v) => $q->whereIn('type', (array) $v))
            ->when($f['subtype'] ?? null, fn ($q, $v) => $q->whereIn('subtype', (array) $v))
            ->when($f['region'] ?? null, function ($q, $v) {
                $ids = Region::query()->where('id', $v)->orWhere('parent_id', $v)->pluck('id');
                $q->whereIn('region_id', $ids);
            })
            ->when($f['license'] ?? null, fn ($q, $v) => $q->where('license_id', $v))
            ->when($f['source'] ?? null, fn ($q, $v) => $q->where('source_id', $v))
            ->when($f['researcher'] ?? null, fn ($q, $v) => $q->where('credit', 'like', $like($v)))
            ->when(isset($f['year_from']) && $f['year_from'] !== '', fn ($q) => $q->where(fn ($w) => $w->whereNull('era_to')->orWhere('era_to', '>=', (int) $f['year_from'])))
            ->when(isset($f['year_to']) && $f['year_to'] !== '', fn ($q) => $q->where(fn ($w) => $w->whereNull('era_from')->orWhere('era_from', '<=', (int) $f['year_to'])))
            ->when($f['q'] ?? null, function ($q, $v) use ($like) {
                $q->where(fn ($w) => $w
                    ->where('title', 'like', $like($v))
                    ->orWhere('summary', 'like', $like($v))
                    ->orWhere('description', 'like', $like($v))
                    ->orWhere('place_name', 'like', $like($v))
                    ->orWhere('details', 'like', $like($v)));
            });
    }

    public function permalink(): string { return url('/r/'.$this->uuid); }

    /** Έτοιμη παραπομπή (citation). */
    public function citation(): string
    {
        $src = $this->source;
        $year = $this->published_at?->year ?? $this->created_at?->year ?? now()->year;
        $parts = [$this->credit.' ('.$year.').', '«'.$this->t('title').'».'];
        $from = trim(($src->author ? $src->author.', ' : '').$src->title.($src->year ? ' ('.$src->year.')' : ''));
        $parts[] = __('Πηγή').': '.$from.($this->locator ? ', '.$this->locator : '').'.';
        $parts[] = __('Ψηφιακός Χάρτης του Πόντου').', '.$this->permalink().'.';
        $parts[] = __('Άδεια').': '.$this->license->t('name').'.';
        $parts[] = __('Ανακτήθηκε').' '.now()->format('d/m/Y').'.';

        return implode(' ', $parts);
    }

    public function snapshot(): array
    {
        return $this->only([
            'type', 'subtype', 'title', 'summary', 'description', 'details', 'status', 'license_id',
            'source_id', 'locator', 'credit', 'region_id', 'place_name', 'lat', 'lng',
            'era_from', 'era_to', 'era_label', 'wikidata_id',
        ]);
    }

    public function log(string $action, ?User $user = null): void
    {
        $this->revisions()->create([
            'user_id' => $user?->id ?? auth()->id(),
            'action' => $action,
            'snapshot' => $this->snapshot(),
        ]);
    }
}
