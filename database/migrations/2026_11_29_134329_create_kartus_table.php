<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('kartus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained()->cascadeOnDelete();
            $table->string('judul', 150);
            $table->date('deadline')->nullable();
            $table->enum('status', ['todo', 'doing', 'done'])->default('todo');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kartus'); }
};
