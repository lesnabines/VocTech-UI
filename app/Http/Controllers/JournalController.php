<?php

namespace App\Http\Controllers;

use App\Domain\Accounting\JournalService;
use App\Http\Requests\JournalRequest;
use App\Models\Account;
use App\Models\CostCenter;
use App\Models\JournalEntry;
use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class JournalController extends Controller
{
    public function index()
    {
        return view('journals.index', ['entries' => JournalEntry::with('maker')->latest('id')->paginate(30)]);
    }

    public function create()
    {
        Gate::authorize('create', JournalEntry::class);

        return $this->form(new JournalEntry);
    }

    public function show(JournalEntry $entry)
    {
        return $this->form($entry->load('lines'));
    }

    private function form($entry)
    {
        return view('journals.form', ['entry' => $entry, 'accounts' => Account::orderBy('title')->get(), 'programs' => Program::all(), 'centers' => CostCenter::all()]);
    }

    public function store(JournalRequest $r, JournalService $s)
    {
        $e = $s->save($r->validated());

        return redirect('/journals/'.$e->id)->with('status', 'Draft saved.');
    }

    public function update(JournalRequest $r, JournalEntry $entry, JournalService $s)
    {
        $s->save($r->validated(), $entry);

        return back()->with('status', 'Draft updated.');
    }

    public function transition(Request $r, JournalEntry $entry, string $action, JournalService $s)
    {
        $d = $r->validate(['reason' => 'nullable|string|max:2000']);
        $s->transition($entry, $action, $d['reason'] ?? null);

        return back()->with('status', 'Workflow action completed.');
    }


    public function void(Request $r,JournalEntry $entry,JournalService $s){$d=$r->validate(['reason'=>'required|string|min:5|max:2000']);$s->void($entry,$d['reason']);return back()->with('status','Draft voided. Its history remains available.');}

    public function reverse(Request $r, JournalEntry $entry, JournalService $s)
    {
        $d = $r->validate(['date' => 'required|date_format:Y-m-d', 'reference' => 'required|string|max:80', 'reason' => 'required|string|min:5|max:2000']);
        $e = $s->reverse($entry, $d);

        return redirect('/journals/'.$e->id)->with('status','Reversal draft created. Submit it for separate approval.');
    }
}
