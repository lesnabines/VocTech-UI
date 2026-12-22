<?php

namespace App\Domain\Audit;

use App\Models\AuditEvent;
use Illuminate\Support\Str;

class Audit
{
    public static function record(string $action, string $entity, mixed $id = null, mixed $before = null, mixed $after = null, ?string $reason = null): void
    {
        AuditEvent::create(['actor_id' => auth()->id(), 'action' => $action, 'entity' => $entity, 'entity_id' => $id, 'before' => $before, 'after' => $after, 'reason' => $reason, 'request_id' => request()->attributes->get('request_id') ?? (string) Str::uuid(), 'created_at' => now()]);
    }
}
