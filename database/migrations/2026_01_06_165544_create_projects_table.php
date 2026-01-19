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
        Schema::create('client_projects', function (Blueprint $table) {
            $table->id('project_id');
            $table->unsignedBigInteger('eid');
            $table->string('project_name');
            $table->text('project_scope')->nullable();
            $table->string('status')->default('pending');
            $table->date('deadline')->nullable();
            $table->text('details')->nullable();
            $table->string('type')->nullable();
            $table->string('size')->nullable();
            $table->string('location')->nullable();
            $table->decimal('rates', 10, 2)->nullable();
            $table->text('obstacles')->nullable();
            $table->string('division')->nullable();
            $table->text('bid_proposal')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('eid')->references('eid')->on('clients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('client_projects');
    }
};