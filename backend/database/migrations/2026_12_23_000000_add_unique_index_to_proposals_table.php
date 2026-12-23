<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // الفريلانسر يقدم مرة واحدة فقط على كل مشروع
    public function up(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->unique(['project_id', 'freelancer_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            // MySQL يحتاج index للـ foreign key قبل حذف الـ unique
            $table->index('project_id');
            $table->dropUnique(['project_id', 'freelancer_profile_id']);
        });
    }
};
