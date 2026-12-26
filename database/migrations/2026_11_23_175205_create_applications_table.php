
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            $table->string('name', 120);
            $table->string('phone', 30);
            $table->string('email', 160);
            $table->string('role', 80);
            $table->string('postcode', 12)->nullable();

            $table->string('cv_path')->nullable();

            $table->text('message')->nullable();

            $table->boolean('consent')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
