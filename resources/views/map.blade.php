@extends('layouts.app')
@section('body-class', 'map-page')
@section('no-footer', '1')
@section('content')
<div class="map-wrap">
  <div id="map"></div>
  <details class="filters" id="filters" open>
    <summary>🔎 {{ __('Φίλτρα & αναζήτηση') }} <span id="count" class="muted"></span></summary>
    <div class="body">
      <input type="search" id="q" placeholder="{{ __('Αναζήτηση κειμένου…') }}">
      <label>{{ __('Είδος πληροφορίας') }}</label>
      <div class="chips" id="types"></div>
      <div class="row c2">
        <div><label for="subtype" id="subtype-label">{{ __('Τύπος') }}</label><select id="subtype"><option value="">—</option></select></div>
        <div><label for="region">{{ __('Περιοχή προέλευσης') }}</label><select id="region"><option value="">—</option></select></div>
        <div><label for="year_from">{{ __('Εποχή από (έτος)') }}</label><input type="number" id="year_from" placeholder="1204"></div>
        <div><label for="year_to">{{ __('έως (έτος)') }}</label><input type="number" id="year_to" placeholder="1923"></div>
        <div><label for="source">{{ __('Πηγή') }}</label><select id="source"><option value="">—</option></select></div>
        <div><label for="researcher">{{ __('Ερευνητής/συγγραφέας') }}</label><select id="researcher"><option value="">—</option></select></div>
        <div><label for="license">{{ __('Άδεια χρήσης') }}</label><select id="license"><option value="">—</option></select></div>
      </div>
      <p><button class="btn sec" id="reset" type="button">{{ __('Καθαρισμός') }}</button></p>
      <div class="results" id="results"></div>
    </div>
  </details>
  <aside class="panel" id="panel" aria-live="polite"><button class="close" id="close" aria-label="{{ __('Κλείσιμο') }}">×</button><div id="detail"></div></aside>
</div>
@endsection
@push('scripts')
<script src="/vendor/leaflet/leaflet.js"></script>
@php
$i18n = ['source_rights' => __('Πηγή & Δικαιώματα'), 'source' => __('Πηγή'), 'researcher' => __('Ερευνητής/συγγραφέας'),
  'license' => __('Άδεια'), 'registered' => __('Ημερομηνία καταχώρησης'), 'citation' => __('Παραπομπή'), 'permalink' => __('Μόνιμος σύνδεσμος'),
  'copy' => __('Αντιγραφή'), 'no_location' => __('χωρίς θέση'), 'none' => __('Κανένα αποτέλεσμα'), 'results' => __('αποτελέσματα')];
@endphp
<script>window.PONTOS_I18N = @json($i18n);</script>
<script src="/js/map.js"></script>
@endpush
