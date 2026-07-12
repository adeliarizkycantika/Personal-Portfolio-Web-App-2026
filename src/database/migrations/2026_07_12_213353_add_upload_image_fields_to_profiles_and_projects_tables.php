<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'avatar_image')) {
                $column = $table->string('avatar_image')->nullable();

                if (Schema::hasColumn('profiles', 'avatar_url')) {
                    $column->after('avatar_url');
                }
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (! Schema::hasColumn('projects', 'project_image')) {
                $column = $table->string('project_image')->nullable();

                if (Schema::hasColumn('projects', 'image_url')) {
                    $column->after('image_url');
                }
            }

            if (! Schema::hasColumn('projects', 'diagram_title')) {
                $column = $table->string('diagram_title')->nullable();

                if (Schema::hasColumn('projects', 'description')) {
                    $column->after('description');
                }
            }

            if (! Schema::hasColumn('projects', 'erd_image')) {
                $column = $table->string('erd_image')->nullable();

                if (Schema::hasColumn('projects', 'diagram_title')) {
                    $column->after('diagram_title');
                }
            }

            if (! Schema::hasColumn('projects', 'flowchart_image')) {
                $column = $table->string('flowchart_image')->nullable();

                if (Schema::hasColumn('projects', 'erd_image')) {
                    $column->after('erd_image');
                }
            }

            if (! Schema::hasColumn('projects', 'diagram_png')) {
                $column = $table->string('diagram_png')->nullable();

                if (Schema::hasColumn('projects', 'flowchart_image')) {
                    $column->after('flowchart_image');
                }
            }

            if (! Schema::hasColumn('projects', 'diagram_notes')) {
                $column = $table->text('diagram_notes')->nullable();

                if (Schema::hasColumn('projects', 'diagram_png')) {
                    $column->after('diagram_png');
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'avatar_image')) {
                $table->dropColumn('avatar_image');
            }
        });

        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'project_image')) {
                $table->dropColumn('project_image');
            }

            if (Schema::hasColumn('projects', 'diagram_title')) {
                $table->dropColumn('diagram_title');
            }

            if (Schema::hasColumn('projects', 'erd_image')) {
                $table->dropColumn('erd_image');
            }

            if (Schema::hasColumn('projects', 'flowchart_image')) {
                $table->dropColumn('flowchart_image');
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