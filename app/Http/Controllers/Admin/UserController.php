<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index() { return view('admin.users', ['users' => User::orderBy('id')->paginate(50)]); }

    public function update(Request $r, User $user)
    {
        $data = $r->validate(['role' => 'required|in:'.implode(',', config('pontos.roles'))]);
        abort_if($user->id === $r->user()->id, 422, 'Δεν αλλάζεις τον δικό σου ρόλο.');
        $user->update($data);

        return back()->with('ok', __('Ο ρόλος ενημερώθηκε.'));
    }
}
