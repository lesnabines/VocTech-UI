<?php

namespace App\Http\Controllers;

use App\Domain\Audit\Audit;
use App\Domain\Reporting\Reports;
use App\Models\Account;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    const TITLES = ['trial' => 'Trial Balance', 'income' => 'Income Statement (Multi-Step)', 'position' => 'Statement of Financial Position', 'ledger' => 'General Ledger', 'cashflow' => 'Statement of Cash Flows', 'programs' => 'Program Income and Cost Report', 'journals' => 'Journal Detail'];

    public function show(Request $r, Reports $reports, string $type = 'trial')
    {
        abort_unless(isset(self::TITLES[$type]), 404);
        $d = $r->validate(['start' => 'nullable|date_format:Y-m-d', 'end' => 'nullable|date_format:Y-m-d|after_or_equal:start', 'account' => 'nullable|integer|exists:accounts,id', 'export' => 'nullable|in:csv']);
        $start = $d['start'] ?? now()->startOfYear()->toDateString();
        $end = $d['end'] ?? now()->endOfYear()->toDateString();
        abort_if($start > $end, 422);
        $account = isset($d['account']) ? (int) $d['account'] : Account::orderBy('code')->value('id');
        $table = $reports->build($type, $start, $end, $account);
        $title = self::TITLES[$type];
        Audit::record(isset($d['export']) ? 'report.export' : 'report.view', 'report', $type, null, ['start' => $start, 'end' => $end, 'account' => $account]);
        if (isset($d['export'])) {
            return response()->streamDownload(function () use ($table, $title, $start, $end) {
                $f = fopen('php://output', 'w');
                fwrite($f, "\xEF\xBB\xBF");
                foreach ([[config('accounting.company')], [$title], [$start.' to '.$end], $table['headers'], ...$table['rows']] as $row) {
                    fputcsv($f, array_map(fn ($v) => preg_match('/^[=+@\-\t\r]/', (string) $v) ? "'".$v : $v, $row), ',', '"', '');
                }fclose($f);
            }, 'Voctech_'.$type.'_'.$end.'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
        }

        return view('reports.show', compact('type', 'title', 'start', 'end', 'table', 'account') + ['accounts' => Account::orderBy('title')->get(), 'titles' => self::TITLES]);
    }
}
