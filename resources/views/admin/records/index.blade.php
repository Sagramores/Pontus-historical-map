@extends('layouts.app')
@section('content')
<div class="container"><h1>{{ __('Υλικό') }}</h1>
<p>@foreach(config('record_types') as $k => $c)<a class="btn sec" href="{{ route('admin.records.create', $k) }}">+ {{ $c['icon'] }} {{ __('type.'.$k) }}</a> @endforeach</p>
<p><a href="{{ route('admin.sources') }}">{{ __('Πηγές') }}</a> · <a href="{{ route('admin.import') }}">{{ __('Μαζική εισαγωγή') }}</a>@if(auth()->user()->isAdmin()) · <a href="{{ route('admin.users') }}">{{ __('Χρήστες') }}</a>@endif · <a href="{{ route('account.export') }}">{{ __('Εξαγωγή των δεδομένων μου') }}</a></p>
<form class="row c3" method="get">
  <input name="q" value="{{ request('q') }}" placeholder="{{ __('Αναζήτηση…') }}">
  <select name="status" onchange="this.form.submit()"><option value="">{{ __('Κάθε κατάσταση') }}</option>@foreach(config('pontos.statuses') as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ __('status.'.$s) }}</option>@endforeach</select>
  <select name="type" onchange="this.form.submit()"><option value="">{{ __('Κάθε τύπος') }}</option>@foreach(config('record_types') as $k => $c)<option value="{{ $k }}" @selected(request('type')===$k)>{{ __('type.'.$k) }}</option>@endforeach</select>
</form>
<div class="table-wrap"><table><tr><th>{{ __('Τίτλος') }}</th><th>{{ __('Τύπος') }}</th><th>{{ __('Κατάσταση') }}</th><th>{{ __('Ερευνητής') }}</th><th>{{ __('Ενημερώθηκε') }}</th></tr>
@forelse($records as $r)<tr><td><a href="{{ route('admin.records.edit', $r) }}">{{ $r->t('title') }}</a>@if($r->is_demo) <span class="badge">demo</span>@endif</td>
<td>{{ __('type.'.$r->type) }}</td><td><span class="badge {{ $r->status }}">{{ __('status.'.$r->status) }}</span></td><td>{{ $r->credit }}</td><td>{{ $r->updated_at->format('d/m/Y') }}</td></tr>
@empty<tr><td colspan="5" class="muted">{{ __('Κανένα αποτέλεσμα') }}</td></tr>@endforelse</table></div>
{{ $records->links() }}</div>
@endsection
