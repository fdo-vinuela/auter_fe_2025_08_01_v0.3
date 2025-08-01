<?php

use App\Models\Contract;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ots', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('ot_number')->unique();
            $table->foreignIdFor(Contract::class);
            $table->text('description')->nullable();
            $table->foreignId('user_id_contract_manager')->constrained('users')->nullable();
            $table->foreignId('user_id_project_manager')->constrained('users')->nullable();
            $table->foreignId('user_id_created_by')->constrained('users')->nullable();
            $table->string('status')->nullable();
            $table->date('date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('internal_date')->nullable();
            $table->text('task')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ots');
    }
};
