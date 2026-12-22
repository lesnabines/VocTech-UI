<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    protected $guarded = [];

    protected static function booted(): void
    {
        static::updating(function ($e) {
            if (in_array($e->getOriginal('status'), ['posted', 'reversed'])) {
                if (! ($e->getOriginal('status') === 'posted' && $e->status === 'reversed' && count(array_diff(array_keys($e->getDirty()), ['status', 'version', 'updated_at'])) === 0)) {
                    throw new \LogicException('Posted entries are immutable; use a reversal.');
                }
            }
        });
        static::deleting(function ($e) {
            if ($e->status !== 'draft') {
                throw new \LogicException('Submitted or posted entries cannot be deleted.');
            }
        });
    }

    protected function casts(): array
    {
        return ['opening' => 'boolean', 'closing' => 'boolean'];
    }

    public function lines()
    {
        return $this->hasMany(JournalLine::class);
    }

    public function maker()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
