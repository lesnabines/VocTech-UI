<?php

namespace App\Policies;

use App\Models\JournalEntry;
use App\Models\User;

class JournalEntryPolicy
{
    public function create(User $u): bool
    {
        return $u->active && in_array($u->role, ['admin', 'maker']);
    }

    public function update(User $u, JournalEntry $e): bool
    {
        return $this->create($u) && $e->created_by === $u->id && $e->status === 'draft' && ! $e->reverses_id;
    }

    public function submit(User $u, JournalEntry $e): bool
    {
        return $this->create($u) && $e->created_by === $u->id && $e->status === 'draft';
    }

    public function approve(User $u, JournalEntry $e): bool
    {
        return $u->active && in_array($u->role, ['admin', 'approver']) && $e->created_by !== $u->id && $e->status === 'submitted';
    }

    public function post(User $u, JournalEntry $e): bool
    {
        return $u->active && in_array($u->role, ['admin', 'approver']) && $e->created_by !== $u->id && $e->approved_by === $u->id && $e->status === 'approved';
    }

    public function reverse(User $u, JournalEntry $e): bool
    {
        return $this->create($u) && $e->status === 'posted' && ! $e->reverses_id;
    }

 public function void(User $u, JournalEntry $e):bool {return $this->create($u)&&$e->created_by===$u->id&&$e->status==='draft';}
}
