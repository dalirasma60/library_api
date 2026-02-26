<?php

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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('member_id')
                ->constrained('members')
                ->cascadeOnDelete();

            $table->foreignId('staff_id')
                ->constrained('staffs')
                ->cascadeOnDelete();

            $table->foreignId('hall_id')
                ->nullable()
                ->constrained('halls')
                ->nullOnDelete();

            $table->date('due_date');
            $table->timestamp('returned_at')->nullable();

            $table->foreignId('loan_status_id')
                ->default(1)
                ->constrained('loan_statuses');

            $table->integer('fine')->default(0);


            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
