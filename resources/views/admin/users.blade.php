@extends('layouts.app')
@section('content')
<div class="container"><h1>{{ __('Χρήστες') }}</h1>
<div class="table-wrap"><table><tr><th>{{ __('Όνομα') }}</th><th>Email</th><th>{{ __('Ρόλος') }}</th><th></th></tr>
@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td>
<td><form method="post" action="{{ route('admin.users.update', $u) }}">@csrf @method('PUT')
<select name="role" @disabled($u->id === auth()->id())>@foreach(config('pontos.roles') as $r)<option value="{{ $r }}" @selected($u->role === $r)>{{ __('role.'.$r) }}</option>@endforeach</select></td>
<td>@if($u->id !== auth()->id())<button class="btn sec">{{ __('Αποθήκευση') }}</button>@endif</form></td></tr>@endforeach</table></div>
{{ $users->links() }}</div>
@endsection
