@extends('layouts.app')
@section('content')
<div class="container"><div class="card"><h1>{{ __('Επιβεβαίωση email') }}</h1>
<p>{{ __('Στείλαμε σύνδεσμο επιβεβαίωσης στο email σου. Χωρίς επιβεβαίωση δεν έχεις πρόσβαση στο back office.') }}</p>
<form method="post" action="{{ route('verification.send') }}">@csrf<button class="btn">{{ __('Αποστολή ξανά') }}</button></form></div></div>
@endsection
