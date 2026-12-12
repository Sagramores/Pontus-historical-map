@extends('layouts.app')
@section('content')
<div class="container"><div class="card"><h1>{{ __('Σύνδεση') }}</h1>
<form method="post">@csrf
<label>Email</label><input type="email" name="email" value="{{ old('email') }}" required autofocus>
<label>{{ __('Κωδικός') }}</label><input type="password" name="password" required>
@error('email')<p class="err">{{ $message }}</p>@enderror
<p><label><input type="checkbox" name="remember"> {{ __('Να με θυμάσαι') }}</label></p>
<button class="btn">{{ __('Σύνδεση') }}</button> <a href="{{ route('register') }}">{{ __('Εγγραφή') }}</a></form></div></div>
@endsection
