<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('arsiva_users', function(Blueprint $t){
            $t->id();
            $t->string('name',80);
            $t->string('email')->unique();
            $t->string('password');
            $t->timestamps();
        });
        Schema::create('arsiva_files', function(Blueprint $t){
            $t->id();
            $t->foreignId('owner')->constrained('arsiva_users')->cascadeOnDelete();
            $t->string('name');
            $t->string('folder',50);
            $t->integer('bytes');
            $t->boolean('starred')->default(false);
            $t->string('link_hash',64)->nullable()->unique();
            $t->timestamp('expires')->nullable();
            $t->timestamp('created_at');
            $t->softDeletes();
            $t->index(['owner','deleted_at']);
        });
        Schema::create('arsiva_data', function(Blueprint $t){
            $t->foreignId('file_id')->primary()->constrained('arsiva_files')->cascadeOnDelete();
            $t->longText('payload');
        });
        Schema::create('arsiva_inbox', function(Blueprint $t){
            $t->foreignId('file_id')->constrained('arsiva_files')->cascadeOnDelete();
            $t->foreignId('recipient')->constrained('arsiva_users')->cascadeOnDelete();
            $t->timestamp('sent_at');
            $t->primary(['file_id','recipient']);
        });
    }
    public function down(): void {
        foreach(['inbox','data','files','users'] as $table) Schema::dropIfExists('arsiva_'.$table);
    }
};
