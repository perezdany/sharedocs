<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fichiers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nom', 60);
            $table->date('mis_en_ligne')->nullable()->comment('Date de mise en ligne qui se met automatiquement');
            $table->date('date_creation')->nullable();
            $table->string('path', 170)->nullable();
            $table->tinyInteger('online')->comment('Si il est en ligne(1) sinon(0)');
            $table->unsignedInteger('folder_id');
            $table->unsignedInteger('user_id');
            $table->dateTime('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('folder_id')
                ->references('id')
                ->on('folders')
                ->onDelete('cascade');

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fichiers');
    }
};