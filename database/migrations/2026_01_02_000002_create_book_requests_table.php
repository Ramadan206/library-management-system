<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_requests', function (Blueprint $table) {
            $table->id('request_id');
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('book_id');
            $table->string('status', 20)->default('Pending');
            $table->string('note', 255)->nullable();
            $table->unsignedBigInteger('loan_id')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('student_id')->on('students')->cascadeOnDelete();
            $table->foreign('book_id')->references('book_id')->on('books')->cascadeOnDelete();
            $table->foreign('loan_id')->references('loan_id')->on('loans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_requests');
    }
};
