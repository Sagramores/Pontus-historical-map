@extends('layouts.app')
@section('content')
<div class="container"><div class="card"><h1>{{ __('Εγγραφή ερευνητή') }}</h1>
<form method="post">@csrf
<label>{{ __('Ονοματεπώνυμο') }}</label><input name="name" value="{{ old('name') }}" required>
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required>
<label>{{ __('Κωδικός (τουλάχιστον 10 χαρακτήρες)') }}</label><input type="password" name="password" required>
<label>{{ __('Επιβεβαίωση κωδικού') }}</label><input type="password" name="password_confirmation" required>
@foreach($errors->all() as $e)<p class="err">{{ $e }}</p>@endforeach
<p><label><input type="checkbox" name="privacy" value="1" required> {{ __('Αποδέχομαι την') }} <a href="{{ route('privacy') }}" target="_blank">{{ __('πολιτική απορρήτου') }}</a> {{ __('και συναινώ στην επεξεργασία των στοιχείων μου.') }}</label></p>
<button class="btn">{{ __('Εγγραφή') }}</button></form></div></div>
@endsection
