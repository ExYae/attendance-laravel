

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id(); // auto-increment primary key
            $table->string('student_id', 255);
            $table->string('status', 255)->default('PRESENT');
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->unsignedBigInteger('class_session_id')->nullable();
            $table->timestamp('arrival_time')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_makeup_redeemed')->default(false);
            $table->boolean('is_pop_in')->default(false);
            $table->string('enrollment_type', 255)->default('REGULAR');
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->unsignedBigInteger('transferred_from_session_id')->nullable();

            // Indexes only (no foreign keys since other tables don’t exist)
            $table->index('student_id');
            $table->index('status');
            $table->index('is_makeup_redeemed');
            $table->index('is_pop_in');
            $table->index('enrollment_type');
        });
    }

    public function down()
    {
        Schema::dropIfExists('attendances');
    }
};
