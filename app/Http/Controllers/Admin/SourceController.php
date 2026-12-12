<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Source;
use Illuminate\Http\Request;

class SourceController extends Controller
{
    public function index() { return view('admin.sources', ['sources' => Source::orderBy('title')->paginate(50)]); }

    public function store(Request $r)
    {
        $d = $r->validate([
            'kind' => 'required|in:book,interview,archive,web,other', 'title' => 'required|string|max:255',
            'author' => 'nullable|string|max:190', 'publisher' => 'nullable|string|max:190',
            'year' => 'nullable|string|max:10', 'url' => 'nullable|url|max:500', 'notes' => 'nullable|string|max:2000',
        ]);
        Source::create($d + ['created_by' => $r->user()->id]);

        return back()->with('ok', __('Η πηγή προστέθηκε.'));
    }
}
