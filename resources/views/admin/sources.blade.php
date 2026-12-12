@extends('layouts.app')
@section('content')
<div class="container"><h1>{{ __('Πηγές') }}</h1>
<form method="post" class="card">@csrf
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<div class="row c3">
<div><label>{{ __('Είδος') }}</label><select name="kind">@foreach(['book' => 'Βιβλίο', 'interview' => 'Συνέντευξη', 'archive' => 'Αρχείο', 'web' => 'Ιστοσελίδα', 'other' => 'Άλλο'] as $k => $l)<option value="{{ $k }}">{{ $l }}</option>@endforeach</select></div>
<div><label>{{ __('Τίτλος') }} *</label><input name="title" required></div>
<div><label>{{ __('Συγγραφέας') }}</label><input name="author"></div>
<div><label>{{ __('Εκδότης') }}</label><input name="publisher"></div>
<div><label>{{ __('Έτος') }}</label><input name="year"></div>
<div><label>URL</label><input name="url" type="url"></div></div>
<button class="btn">{{ __('Προσθήκη πηγής') }}</button></form>
<div class="table-wrap"><table><tr><th>ID</th><th>{{ __('Πηγή') }}</th><th>URL</th></tr>
@foreach($sources as $s)<tr><td>{{ $s->id }}</td><td>{{ $s->label() }}</td><td>{{ $s->url }}</td></tr>@endforeach</table></div>
{{ $sources->links() }}</div>
@endsection
