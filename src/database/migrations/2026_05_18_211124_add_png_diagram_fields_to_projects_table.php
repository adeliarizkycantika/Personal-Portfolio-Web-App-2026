<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'diagram_title')) {
                $table->string('diagram_title')->nullable()->after('description');
            }

            if (! Schema::hasColumn('projects', 'diagram_png')) {
                $table->string('diagram_png')->nullable()->after('diagram_title');
            }

            if (! Schema::hasColumn('projects', 'diagram_notes')) {
                $table->text('diagram_notes')->nullable()->after('diagram_png');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'diagram_title')) {
                $table->dropColumn('diagram_title');
            }

            if (Schema::hasColumn('projects', 'diagram_png')) {
                $table->dropColumn('diagram_png');
            }

            if (Schema::hasColumn('projects', 'diagram_notes')) {
                $table->dropColumn('diagram_notes');
            }
        });
    }
};