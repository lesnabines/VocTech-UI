<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('viewer');
            $t->boolean('active')->default(true);
        });
        Schema::create('accounts', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('title');
            $t->string('class');
            $t->string('section');
            $t->string('presentation')->default('current');
            $t->boolean('cash')->default(false);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
        Schema::create('cost_centers', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('name');
        });
        Schema::create('programs', function (Blueprint $t) {
            $t->id();
            $t->string('code', 40)->unique();
            $t->string('name');
            $t->foreignId('cost_center_id')->constrained();
        });
        Schema::create('accounting_periods', function (Blueprint $t) {
            $t->id();
            $t->date('start')->unique();
            $t->date('end');
            $t->boolean('closed')->default(false);
            $t->timestamps();
        });
        Schema::create('journal_entries', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 80)->unique();
            $t->date('date');
            $t->string('payee')->nullable();
            $t->string('document')->nullable();
            $t->text('memo');
            $t->boolean('opening')->default(false);
            $t->boolean('closing')->default(false);
            $t->string('status')->default('draft');
            $t->unsignedInteger('version')->default(1);
            $t->foreignId('created_by')->constrained('users');
            $t->foreignId('approved_by')->nullable()->constrained('users');
            $t->timestamp('approved_at')->nullable();
            $t->timestamp('posted_at')->nullable();
            $t->foreignId('reverses_id')->nullable()->unique()->constrained('journal_entries');
            $t->text('reason')->nullable();
            $t->timestamps();
            $t->index(['status', 'date']);
        });
        Schema::create('journal_lines', function (Blueprint $t) {
            $t->id();
            $t->foreignId('journal_entry_id')->constrained()->cascadeOnDelete();
            $t->foreignId('account_id')->constrained();
            $t->decimal('debit', 18, 2);
            $t->decimal('credit', 18, 2);
            $t->foreignId('program_id')->nullable()->constrained();
            $t->foreignId('cost_center_id')->nullable()->constrained();
            $t->string('flow')->nullable();
            $t->string('memo')->nullable();
        });
        Schema::create('audit_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('actor_id')->nullable()->constrained('users');
            $t->string('action');
            $t->string('entity');
            $t->string('entity_id')->nullable();
            $t->json('before')->nullable();
            $t->json('after')->nullable();
            $t->text('reason')->nullable();
            $t->uuid('request_id');
            $t->timestamp('created_at');
        });
        Schema::create('import_batches', function (Blueprint $t) {
            $t->id();
            $t->string('sha256', 64)->unique();
            $t->unsignedInteger('entries');
            $t->foreignId('actor_id')->constrained('users');
            $t->timestamp('created_at');
        });
    }

    public function down(): void
    {
        foreach (['import_batches', 'audit_events', 'journal_lines', 'journal_entries', 'accounting_periods', 'programs', 'cost_centers', 'accounts'] as $x) {
            Schema::dropIfExists($x);
        }Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role', 'active']));
    }
};
