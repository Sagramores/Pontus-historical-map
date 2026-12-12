<?php

namespace App\Http\Controllers;

use App\Models\Record;
use App\Support\RecordPresenter;

class PageController extends Controller
{
    public function map() { return view('map'); }

    public function show(string $uuid)
    {
        $x = Record::published()->with(['license', 'source', 'region'])->where('uuid', $uuid)->firstOrFail();

        return view('record', ['r' => $x, 'data' => RecordPresenter::full($x)]);
    }

    public function privacy() { return view('privacy'); }

    public function lang(string $locale)
    {
        abort_unless(array_key_exists($locale, config('pontos.locales')), 404);
        session(['locale' => $locale]);
        if (auth()->check()) {
            auth()->user()->update(['locale' => $locale]);
        }

        return back();
    }
}
