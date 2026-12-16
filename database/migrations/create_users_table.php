<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nom_prenoms', 60)->nullable();
            $table->string('fonction', 60)->nullable();
            $table->string('entreprise', 60)->nullable();
            $table->string('email', 40);
            $table->string('password', 170);
            $table->string('telephone', 30)->nullable()->comment('0178248651');
            $table->unsignedInteger('groupes_id');
            $table->tinyInteger('active');
            $table->integer('login_token')->nullable();
            $table->integer('count_login')->nullable();
            $table->integer('created_by');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('groupes_id')
                ->references('id')
                ->on('groupes')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};