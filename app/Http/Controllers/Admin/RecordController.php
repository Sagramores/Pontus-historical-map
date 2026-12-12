<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Record;
use App\Models\Region;
use App\Models\Source;
use App\Support\RecordForm;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    public function index(Request $r)
    {
        $u = $r->user();
        $q = Record::with(['license', 'region', 'researcher'])->latest('updated_at');
        if (! $u->isCurator()) {
            $q->where('researcher_id', $u->id);
        }
        $q->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->when($r->type, fn ($q, $v) => $q->where('type', $v))
            ->when($r->q, fn ($q, $v) => $q->filter(['q' => $v]));

        return view('admin.records.index', ['records' => $q->paginate(25)->withQueryString()]);
    }

    public function create(Request $r, string $type)
    {
        $this->authorize('create', Record::class);
        abort_unless(config("record_types.$type"), 404);

        return view('admin.records.form', $this->formData(new Record(['type' => $type, 'credit' => $r->user()->name]), $type));
    }

    public function store(Request $r, string $type)
    {
        $this->authorize('create', Record::class);
        abort_unless(config("record_types.$type"), 404);
        $data = RecordForm::validate($r, $type);
        $rec = new Record($data);
        $rec->researcher_id = $r->user()->id;
        $rec->status = 'draft';
        $rec->slug = RecordForm::slug($data['title']);
        $rec->consent_at = now();
        $rec->consent_version = config('pontos.consent_version');
        $rec->save();
        $rec->log('created');

        return redirect()->route('admin.records.edit', $rec)->with('ok', __('Αποθηκεύτηκε ως πρόχειρο.'));
    }

    public function edit(Record $record)
    {
        $this->authorize('update', $record);

        return view('admin.records.form', $this->formData($record, $record->type) + ['revisions' => $record->revisions()->with('user')->limit(30)->get()]);
    }

    public function update(Request $r, Record $record)
    {
        $this->authorize('update', $record);
        $data = RecordForm::validate($r, $record->type);
        $record->fill($data);
        $record->slug = RecordForm::slug($data['title']);
        $record->consent_at = now();
        $record->consent_version = config('pontos.consent_version');
        // Επεξεργασία δημοσιευμένου από ερευνητή → επιστρέφει σε έλεγχο.
        if ($record->status === 'published' && ! $r->user()->isCurator()) {
            $record->status = 'review';
        }
        $record->save();
        $record->log('updated');

        return back()->with('ok', __('Αποθηκεύτηκε.'));
    }

    public function transition(Request $r, Record $record, string $to)
    {
        match ($to) {
            'review' => $this->authorize('submit', $record),
            'published', 'draft' => $this->authorize('publish', $record),
            default => abort(404),
        };
        $record->status = $to;
        if ($to === 'published') {
            $record->published_at = now();
        }
        $record->save();
        $record->log('status:'.$to);

        return back()->with('ok', __('Η κατάσταση άλλαξε.'));
    }

    /** Απόσυρση υλικού από τον ερευνητή (soft delete, μένει στο ιστορικό). */
    public function withdraw(Record $record)
    {
        $this->authorize('withdraw', $record);
        $record->withdrawn_at = now();
        $record->save();
        $record->log('withdrawn');
        $record->delete();

        return redirect()->route('admin.records.index')->with('ok', __('Το υλικό αποσύρθηκε.'));
    }

    private function formData(Record $rec, string $type): array
    {
        return [
            'rec' => $rec, 'type' => $type, 'cfg' => config("record_types.$type"),
            'licenses' => License::orderBy('id')->get(),
            'sources' => Source::orderBy('title')->get(),
            'regions' => Region::orderBy('id')->get(),
        ];
    }
}
