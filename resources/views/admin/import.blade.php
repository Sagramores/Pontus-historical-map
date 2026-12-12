@extends('layouts.app')
@section('content')
<div class="container"><h1>{{ __('Μαζική εισαγωγή CSV/Excel') }}</h1>
<div class="card">
<p>{{ __('Όλες οι γραμμές εισάγονται ως πρόχειρα. Κάθε γραμμή χρειάζεται τύπο, τίτλο, άδεια (κωδικός), πηγή (id ή τίτλος) και ερευνητή.') }}</p>
<p><a class="btn sec" href="{{ route('admin.import.template') }}">{{ __('Λήψη υποδείγματος CSV') }}</a></p>
<form method="post" enctype="multipart/form-data">@csrf
<label>{{ __('Αρχείο') }} (.csv, .xlsx)</label><input type="file" name="file" accept=".csv,.txt,.xlsx" required>
<p><label><input type="checkbox" name="consent" value="1" required> {{ __('Δηλώνω ότι έχω το δικαίωμα να υποβάλω αυτό το υλικό και συναινώ στη δημοσίευσή του με την άδεια που επέλεξα.') }}</label></p>
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<button class="btn">{{ __('Εισαγωγή') }}</button></form></div>
@if(session('import_errors'))<div class="card"><h3>{{ __('Σφάλματα') }}</h3><ul>@foreach(session('import_errors') as $e)<li class="err">{{ $e }}</li>@endforeach</ul></div>@endif
<p class="muted">{{ __('Στήλες') }}: {{ implode(', ', $columns) }}</p></div>
@endsection
