<?php

namespace App\Http\Controllers;

use App\Domain\Audit\Audit;
use App\Models\Account;
use App\Models\AccountingPeriod;
use App\Models\AuditEvent;
use App\Models\CostCenter;
use App\Models\JournalEntry;
use App\Models\JournalLine;
use App\Models\Program;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function accounts()
    {
        return view('admin.accounts', ['accounts' => Account::orderBy('code')->get(), 'programs' => Program::all(), 'centers' => CostCenter::all()]);
    }

    public function account(Request $r, ?Account $account = null)
    {
        Gate::authorize('admin');
        $d = $r->validate(['code' => ['required', 'string', 'max:40', Rule::unique('accounts')->ignore($account)], 'title' => 'required|string|max:255', 'class' => ['required', Rule::in(['Asset', 'Liability', 'Equity', 'Revenue', 'Direct Cost', 'Operating Expense', 'Other Income', 'Other Expense', 'Control'])], 'section' => 'required|string|max:255', 'presentation' => ['required', Rule::in(['current', 'noncurrent', 'tax'])], 'cash' => 'required|boolean', 'active' => 'required|boolean']);
        if ($d['presentation'] === 'tax' && ! in_array($d['class'], ['Operating Expense', 'Other Expense'])) {
            throw ValidationException::withMessages(['presentation' => 'Tax presentation is only for expense accounts.']);
        }
        DB::transaction(function () use ($account, $d) {
            $a = $account ? Account::lockForUpdate()->findOrFail($account->id) : null;
            $before = $a?->toArray();
            if ($a && $a->code !== $d['code']) {
                throw ValidationException::withMessages(['code' => 'Account codes cannot change.']);
            }
            if ($a && (JournalLine::where('account_id', $a->id)->exists() || \App\Models\SupportRecord::where('data->account', $a->code)->exists())) {
                foreach (['class', 'presentation', 'cash', 'section'] as $k) {
                    if ((string) $a->$k !== (string) $d[$k]) {
                        throw ValidationException::withMessages([$k => 'Used account classifications are locked to preserve historical reports.']);
                    }
                }
            }
            if ($a) {
                $a->update($d);
            } else {
                $a = Account::create($d);
            }Audit::record('account.saved', 'account', $a->id, $before, $a->toArray());
        }, 3);

        return back()->with('status', 'Account saved.');
    }

    public function periods()
    {
        Gate::authorize('admin');

        return view('admin.periods', ['periods' => AccountingPeriod::orderByDesc('start')->get()]);
    }

    public function year(Request $r)
    {
        Gate::authorize('admin');
        $d = $r->validate(['year' => 'required|integer|between:2000,2100']);
        DB::transaction(function () use ($d) {
            for ($m = 1; $m <= 12; $m++) {
                $s = CarbonImmutable::create($d['year'], $m, 1);
                AccountingPeriod::firstOrCreate(['start' => $s->toDateString()], ['end' => $s->endOfMonth()->toDateString()]);
            }Audit::record('period.year_created', 'period', $d['year']);
        });

        return back()->with('status', 'Monthly periods are ready.');
    }

    public function period(Request $r, AccountingPeriod $period)
    {
        Gate::authorize('admin');
        $d = $r->validate(['closed' => 'required|boolean', 'reason' => 'required|string|min:5|max:2000']);
        DB::transaction(function () use ($period, $d) {
            $p = AccountingPeriod::lockForUpdate()->findOrFail($period->id);
            if ($d['closed'] && JournalEntry::whereBetween('date', [$p->start, $p->end])->whereIn('status', ['draft', 'submitted', 'approved'])->exists()) {
                throw ValidationException::withMessages(['period' => 'Resolve all unfinished entries before closing this month.']);
            }$before = $p->toArray();
            $p->update(['closed' => $d['closed']]);
            Audit::record('period.changed', 'period', $p->id, $before, $p->toArray(), $d['reason']);
        }, 3);

        return back()->with('status', 'Period updated.');
    }

    public function users()
    {
        Gate::authorize('admin');

        return view('admin.users', ['users' => User::orderBy('name')->get()]);
    }

    public function user(Request $r, ?User $user = null)
    {
        Gate::authorize('admin');
        $d = $r->validate(['name' => 'required|string|max:255', 'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)], 'role' => ['required', Rule::in(['admin', 'maker', 'approver', 'viewer'])], 'active' => 'required|boolean', 'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(12)->mixedCase()->numbers()->symbols()]]);
        if ($user?->id === auth()->id() && (! $d['active'] || $d['role'] !== 'admin')) {
            throw ValidationException::withMessages(['role' => 'You cannot deactivate or demote your own administrator account.']);
        }
        DB::transaction(function () use ($d, $user) {
            $before = $user?->only(['name', 'email', 'role', 'active']);
            $password = $d['password'] ?? null;
            unset($d['password']);
            if ($password) {
                $d['password'] = Hash::make($password);
            }if ($user) {
                $user->update($d);
            } else {
                $user = User::create($d);
            }if ($password || ! $d['active']) {
                DB::table('sessions')->where('user_id', $user->id)->delete();
            }Audit::record('user.saved', 'user', $user->id, $before, $user->only(['name', 'email', 'role', 'active']));
        });

        return back()->with('status', 'User saved.');
    }

    public function audit()
    {
        Gate::authorize('audit');

        return view('admin.audit',['events' => AuditEvent::latest('id')->paginate(50)]);
    }
}
