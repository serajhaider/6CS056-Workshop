<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $hasExistingCourses = DB::table('courses')->exists();
        $ownerIds = $hasExistingCourses
            ? DB::table('users')->orderBy('id')->pluck('id')
            : collect();

        if ($hasExistingCourses && $ownerIds->count() !== 1) {
            throw new RuntimeException(
                'Existing courses need an owner. Assign them to a user before running this migration.'
            );
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
        });

        if ($hasExistingCourses) {
            DB::table('courses')->whereNull('user_id')->update([
                'user_id' => $ownerIds->first(),
            ]);
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
