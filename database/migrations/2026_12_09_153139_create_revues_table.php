
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('revues', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('issn');

            $table->foreignId('editeur_id')
                  ->constrained('editeurs')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('revues');
    }
};
