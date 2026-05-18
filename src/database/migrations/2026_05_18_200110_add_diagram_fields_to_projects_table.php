<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('diagram_type')->nullable()->after('description');
            $table->string('diagram_image')->nullable()->after('diagram_type');
            $table->text('diagram_description')->nullable()->after('diagram_image');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'diagram_type',
                'diagram_image',
                'diagram_description',
            ]);
        });
    }
};