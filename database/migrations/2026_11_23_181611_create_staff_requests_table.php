
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_requests', function (Blueprint $table) {
            $table->id();

            $table->string('organisation', 160);
            $table->string('contact_name', 120);
            $table->string('phone', 30);
            $table->string('email', 160);
            $table->string('service_type', 80);
            $table->string('location', 160);
            $table->text('details');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_requests');
    }
};
