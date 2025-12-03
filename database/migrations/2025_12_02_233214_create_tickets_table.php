<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('location', ['Bogor', 'Cibodas', 'Bali', 'Purwodadi', 'Eka Karya']);
            $table->enum('type', ['regular', 'weekend', 'student', 'group', 'vip', 'foreigner'])->default('regular');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->integer('quota')->nullable()->comment('Kuota harian, null untuk unlimited');
            $table->boolean('is_active')->default(true);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['location', 'is_active']);
            $table->index('type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
