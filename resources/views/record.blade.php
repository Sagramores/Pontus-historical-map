@extends('layouts.app')
@section('title', $data['title'].' — '.__('Ψηφιακός Χάρτης του Πόντου'))
@section('content')
<div class="container">
  <p class="muted">{{ $data['icon'] }} {{ $data['type_label'] }}@if($data['subtype_label']) · {{ $data['subtype_label'] }}@endif</p>
  <h1>{{ $data['title'] }}</h1>
  <p class="muted">{{ collect([$data['place_name'], $data['region'], $data['era']])->filter()->implode(' · ') }}</p>
  <p><strong>{{ $data['summary'] }}</strong></p>
  @if($data['description'])<p>{!! nl2br(e($data['description'])) !!}</p>@endif
  @if(count($data['details']))<div class="table-wrap"><table>@foreach($data['details'] as $k => $v)<tr><th>{{ $k }}</th><td>{{ $v }}</td></tr>@endforeach</table></div>@endif
  @if($data['lat'] !== null)<p><a href="{{ route('map') }}">🗺️ {{ __('Δες στον χάρτη') }}</a> · {{ $data['lat'] }}, {{ $data['lng'] }}</p>@endif
  <div class="rights"><strong>{{ __('Πηγή & Δικαιώματα') }}</strong><br>
    {{ __('Πηγή') }}: {{ $data['source']['label'] }}@if($data['source']['locator']), {{ $data['source']['locator'] }}@endif
    @if($data['source']['url']) (<a href="{{ $data['source']['url'] }}" rel="noopener" target="_blank">link</a>)@endif<br>
    {{ __('Ερευνητής/συγγραφέας') }}: {{ $data['credit'] }}<br>
    {{ __('Άδεια') }}: @if($data['license']['url'])<a href="{{ $data['license']['url'] }}" rel="noopener" target="_blank">{{ $data['license']['name'] }}</a>@else{{ $data['license']['name'] }}@endif<br>
    {{ __('Ημερομηνία καταχώρησης') }}: {{ $data['registered_at'] }}
    @if($data['wikidata_id'])<br>Wikidata: <a href="https://www.wikidata.org/wiki/{{ $data['wikidata_id'] }}" rel="noopener" target="_blank">{{ $data['wikidata_id'] }}</a>@endif
  </div>
  <p><strong>{{ __('Παραπομπή') }}</strong></p>
  <div class="cite">{{ $data['citation'] }}</div>
  <p class="muted">{{ __('Μόνιμος σύνδεσμος') }}: {{ $data['permalink'] }}</p>
</div>
@endsection
