<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('journal_entries',function(Blueprint $t){$t->foreignId('cancelled_reverses_id')->nullable()->constrained('journal_entries');});Schema::create('support_records',function(Blueprint $t){$t->id();$t->string('kind',20);$t->string('reference',80);$t->date('as_of');$t->json('data');$t->unsignedInteger('version')->default(1);$t->timestamps();$t->unique(['kind','reference']);});}
 public function down():void{Schema::dropIfExists('support_records');Schema::table('journal_entries',function(Blueprint $t){$t->dropForeign(['cancelled_reverses_id']);$t->dropColumn('cancelled_reverses_id');});}
};
