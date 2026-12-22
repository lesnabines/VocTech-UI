<?php

namespace App\Http\Controllers;

use App\Domain\Accounting\LegacyImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ImportController extends Controller
{
    public function show()
    {
        Gate::authorize('admin');

        return view('admin.import');
    }

    public function store(Request $r, LegacyImport $import)
    {
        Gate::authorize('admin');
        $r->validate(['backup' => 'required|file|max:20480', 'as_of' => 'nullable|date_format:Y-m-d']);
        $n = $import->run(file_get_contents($r->file('backup')->getRealPath()), $r->input('as_of'));

        return back()->with('status', "Imported $n draft entries and validated supporting schedules. Review and approve journals before they appear in ledger reports.");
    }
}
