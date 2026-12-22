<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalLine extends Model
{
    public $timestamps = false;

    protected static function booted(): void
    {
        $check = function ($line) {
            $ids = array_filter([$line->journal_entry_id, $line->getOriginal('journal_entry_id')]);
            if (JournalEntry::whereIn('id', $ids)->whereIn('status', ['posted', 'reversed'])->exists()) {
                throw new \LogicException('Posted lines are immutable.');
            }
        };
        static::saving($check);
        static::deleting($check);
    }

    protected $guarded = [];

    protected function casts(): array
    {
        return ['debit' => 'decimal:2', 'credit' => 'decimal:2'];
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function entry()
    {
        return $this->belongsTo(JournalEntry::class, 'journal_entry_id');
    }
}
