@extends('layouts.app')
@section('content')
@php($v = fn ($k, $d = null) => old($k, data_get($rec, $k, $d)))
<div class="container">
<h1>{{ $rec->exists ? __('Επεξεργασία') : __('Νέα εγγραφή') }}: {{ $cfg['icon'] }} {{ __('type.'.$type) }}</h1>
@if($rec->exists)<p><span class="badge {{ $rec->status }}">{{ __('status.'.$rec->status) }}</span>
  @can('submit', $rec)<form class="inline" method="post" action="{{ route('admin.records.transition', [$rec, 'review']) }}">@csrf<button class="btn sec">{{ __('Υποβολή σε έλεγχο') }}</button></form>@endcan
  @can('publish', $rec)
    @if($rec->status !== 'published')<form class="inline" method="post" action="{{ route('admin.records.transition', [$rec, 'published']) }}">@csrf<button class="btn">{{ __('Δημοσίευση') }}</button></form>@endif
    @if($rec->status !== 'draft')<form class="inline" method="post" action="{{ route('admin.records.transition', [$rec, 'draft']) }}">@csrf<button class="btn sec">{{ __('Επιστροφή σε πρόχειρο') }}</button></form>@endif
  @endcan
  @if($rec->status === 'published')<a href="{{ $rec->permalink() }}">{{ __('Μόνιμος σύνδεσμος') }}</a>@endif</p>@endif
<form method="post" action="{{ $rec->exists ? route('admin.records.update', $rec) : route('admin.records.store', $type) }}" class="card">
@csrf @if($rec->exists) @method('PUT') @endif
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<div class="row c2">
  <div><label>{{ __('Τίτλος') }} (Ελληνικά) *</label><input name="title[el]" value="{{ old('title.el', $rec->title['el'] ?? '') }}"></div>
  <div><label>{{ __('Τίτλος') }} (English)</label><input name="title[en]" value="{{ old('title.en', $rec->title['en'] ?? '') }}"></div>
  <div><label>{{ __('Περίληψη') }} (Ελληνικά)</label><textarea name="summary[el]" maxlength="1000">{{ old('summary.el', $rec->summary['el'] ?? '') }}</textarea></div>
  <div><label>{{ __('Περίληψη') }} (English)</label><textarea name="summary[en]" maxlength="1000">{{ old('summary.en', $rec->summary['en'] ?? '') }}</textarea></div>
  <div><label>{{ __('Περιγραφή') }} (Ελληνικά)</label><textarea name="description[el]">{{ old('description.el', $rec->description['el'] ?? '') }}</textarea></div>
  <div><label>{{ __('Περιγραφή') }} (English)</label><textarea name="description[en]">{{ old('description.en', $rec->description['en'] ?? '') }}</textarea></div>
</div>
<div class="row c3">
  <div><label>{{ __('Τύπος') }}</label><select name="subtype"><option value="">—</option>@foreach($cfg['subtypes'] as $s)<option value="{{ $s }}" @selected($v('subtype')===$s)>{{ __("subtype.$type.$s") }}</option>@endforeach</select></div>
  @foreach($cfg['fields'] as $k => $kind)
    <div><label>{{ __("field.$k") }}@if($kind==='list') <span class="muted">({{ __('χώρισε με ;') }})</span>@endif</label>
    <input name="details[{{ $k }}]" value="{{ old("details.$k", is_array($x = $rec->details[$k] ?? null) ? implode('; ', $x) : $x) }}"></div>
  @endforeach
</div>
<h3>{{ __('Θέση & εποχή') }}</h3>
<div class="row c3">
  <div><label>{{ __('Περιοχή προέλευσης') }}</label><select name="region_id"><option value="">—</option>@foreach($regions as $g)<option value="{{ $g->id }}" @selected($v('region_id')==$g->id)>{{ $g->t() }}</option>@endforeach</select></div>
  <div><label>{{ __('Τοπωνύμιο') }}</label><input name="place_name" value="{{ $v('place_name') }}"></div>
  <div><label>{{ __('Εποχή (κείμενο)') }}</label><input name="era_label" value="{{ $v('era_label') }}"></div>
  <div><label>{{ __('Έτος από') }}</label><input type="number" name="era_from" value="{{ $v('era_from') }}"></div>
  <div><label>{{ __('Έτος έως') }}</label><input type="number" name="era_to" value="{{ $v('era_to') }}"></div>
  <div><label>Wikidata ID</label><input name="wikidata_id" placeholder="Q12345" value="{{ $v('wikidata_id') }}"></div>
  <div><label>{{ __('Γεωγρ. πλάτος') }}</label><input name="lat" id="lat" value="{{ $v('lat') }}"></div>
  <div><label>{{ __('Γεωγρ. μήκος') }}</label><input name="lng" id="lng" value="{{ $v('lng') }}"></div>
</div>
<p class="muted">{{ __('Κάνε κλικ στον χάρτη για να ορίσεις θέση.') }}</p>
<div id="pick-map"></div>
<h3>{{ __('Πηγή & Δικαιώματα') }}</h3>
<div class="row c2">
  <div><label>{{ __('Πηγή') }} * <a href="{{ route('admin.sources') }}" target="_blank">({{ __('νέα πηγή') }})</a></label><select name="source_id" required><option value="">—</option>@foreach($sources as $s)<option value="{{ $s->id }}" @selected($v('source_id')==$s->id)>{{ $s->label() }}</option>@endforeach</select></div>
  <div><label>{{ __('Σελίδα / λεπτό / αρ. φακέλου') }}</label><input name="locator" value="{{ $v('locator') }}"></div>
  <div><label>{{ __('Ερευνητής/συγγραφέας') }} *</label><input name="credit" value="{{ $v('credit') }}" required></div>
  <div><label>{{ __('Άδεια χρήσης') }} *</label><select name="license_id" required><option value="">—</option>@foreach($licenses as $l)<option value="{{ $l->id }}" @selected($v('license_id')==$l->id)>{{ $l->t() }}</option>@endforeach</select></div>
</div>
<p><label><input type="checkbox" name="consent" value="1" required> {{ __('Δηλώνω ότι έχω το δικαίωμα να υποβάλω αυτό το υλικό και συναινώ στη δημοσίευσή του με την άδεια που επέλεξα. Διατηρώ τα δικαιώματά μου και μπορώ να το αποσύρω.') }}</label></p>
<button class="btn">{{ __('Αποθήκευση') }}</button>
</form>
@if($rec->exists)
  @can('withdraw', $rec)<form method="post" action="{{ route('admin.records.withdraw', $rec) }}" onsubmit="return confirm('{{ __('Να αποσυρθεί το υλικό;') }}')">@csrf @method('DELETE')<button class="btn sec">{{ __('Απόσυρση υλικού') }}</button></form>@endcan
  <div class="card"><h3>{{ __('Ιστορικό αλλαγών') }}</h3><ul>@foreach($revisions as $rv)<li>{{ $rv->created_at->format('d/m/Y H:i') }} — {{ $rv->action }} — {{ $rv->user?->name }}</li>@endforeach</ul>
  <p class="muted">{{ __('Καταχωρήθηκε') }}: {{ $rec->created_at->format('d/m/Y') }}</p></div>
@endif
</div>
@endsection
@push('scripts')
<script src="/vendor/leaflet/leaflet.js"></script>
<script>
(() => {
  const lat = document.getElementById('lat'), lng = document.getElementById('lng');
  const c = (parseFloat(lat.value) && parseFloat(lng.value)) ? [parseFloat(lat.value), parseFloat(lng.value)] : @json(config('pontos.map.center'));
  const m = L.map('pick-map').setView(c, lat.value ? 10 : 6);
  L.tileLayer(@json(config('pontos.tiles.url')), { attribution: @json(config('pontos.tiles.attribution')), maxZoom: 18 }).addTo(m);
  let mk = lat.value ? L.marker(c).addTo(m) : null;
  const set = (ll) => { lat.value = ll.lat.toFixed(6); lng.value = ll.lng.toFixed(6); mk ? mk.setLatLng(ll) : (mk = L.marker(ll).addTo(m)); };
  m.on('click', (e) => set(e.latlng));
  [lat, lng].forEach((i) => i.addEventListener('change', () => { const a = parseFloat(lat.value), b = parseFloat(lng.value); if (!isNaN(a) && !isNaN(b)) { set({ lat: a, lng: b }); m.panTo([a, b]); } }));
})();
</script>
@endpush
