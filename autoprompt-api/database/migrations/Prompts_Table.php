<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration{
    // run the migrations

    public function up (): void{
        Schema::create('prompts', function (Blueprint $table){
            $table->id();

            $table  ->foreignId('user_id')
                    ->constrained()
                    ->onDelete('cascade');

            $table->string('title');
            $table->text('content');
            $table->string('kategori');
            $table->json('tags')->nullable();
            $table->boolean('is_favorite')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('prompts');
    }
};
