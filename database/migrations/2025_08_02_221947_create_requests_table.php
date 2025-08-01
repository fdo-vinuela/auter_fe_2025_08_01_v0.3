<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Ot;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('priority');
            $table->foreignIdFor(Ot::class);
            $table->string('equipment')->nullable();
            $table->string('comment')->nullable();
            $table->string('controller')->nullable();
            $table->string('license')->nullable();
            $table->string('otu')->nullable();
            $table->string('ups')->nullable();
            $table->string('daps')->nullable();
            $table->string('cctv')->nullable();
            $table->date('date_contract_manager')->nullable();
            $table->date('date_planned_delivery')->nullable();
            $table->string('status'); 
            $table->string('type_controller')->nullable();
            $table->foreignId('user_id_created_by')->constrained('users')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requests');
    }
};
