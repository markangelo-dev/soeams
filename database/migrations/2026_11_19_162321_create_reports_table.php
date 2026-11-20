
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();

            // Organization and event references
            $table->foreignId('organization_id')
                ->constrained('organizations')
                ->restrictOnDelete();

            $table->foreignId('event_id')
                ->constrained('events')
                ->restrictOnDelete();

            // NULL for anonymous reports
            $table->foreignId('student_id')
                ->nullable()
                ->constrained('students')
                ->nullOnDelete();

            // Report information
            $table->string('concern_type');
            $table->text('description');

            // Identity preference
            $table->boolean('is_anonymous')->default(true);

            // Admin report status
            $table->string('status')->default('Pending');

            $table->timestamps();

            $table->index(['organization_id', 'event_id']);
            $table->index(['concern_type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
