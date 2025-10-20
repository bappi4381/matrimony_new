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
        Schema::create('biodatas', function (Blueprint $table) {
            $table->id();
            
            // Unique biodata identifier
            $table->string('biodata_number')->unique();

            // Personal information
            $table->string('full_name');
            $table->string('gender');
            $table->date('date_of_birth');
            $table->string('religion');
            $table->string('community')->nullable();
            $table->string('marital_status');

            // Physical attributes
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('complexion')->nullable();

            // JSON fields for dynamic data
            $table->json('education')->nullable();   // e.g. multiple degrees
            $table->json('occupation')->nullable();  // e.g. multiple jobs

            // Biography and family
            $table->text('about')->nullable();
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('family_status')->nullable(); // e.g. "Middle Class"

            // Address (stored as JSON)
            $table->json('address')->nullable(); // {"present": "...", "permanent": "..."}

            // Contact info
            $table->string('phone');
            $table->string('email')->nullable();

            // Media and status
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);

            // Timestamps
            $table->timestamps();

            // Indexes for faster search/filter
            $table->index(['gender', 'religion', 'marital_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biodatas');
    }
};
