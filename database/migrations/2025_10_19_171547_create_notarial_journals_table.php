<?php
// database/migrations/2025_10_19_000003_create_notarial_journals_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('notarial_journals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->string('document_type');
            $table->string('id_type')->nullable();
            $table->string('id_number')->nullable();
            $table->decimal('notarial_fee', 8, 2);
            $table->text('additional_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('notarial_journals');
    }
};