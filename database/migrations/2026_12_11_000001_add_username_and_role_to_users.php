<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('email')->nullable()->change();
            $table->string('username', 40)->nullable()->unique();
            $table->enum('role', ['student', 'admin'])->default('student')->index();
            $table->unsignedTinyInteger('admin_slot')
                ->virtualAs("CASE WHEN role = 'admin' THEN 1 ELSE NULL END")->unique();
        });

        DB::table('users')->select('id')->whereNull('username')->chunkById(500, function ($users): void {
            foreach ($users as $user) {
                DB::table('users')->where('id', $user->id)->update(['username' => 'legacy-'.$user->id]);
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('username', 40)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->whereNull('email')->exists()) {
            throw new RuntimeException('Cannot restore required email addresses while accounts without email exist.');
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['admin_slot']);
            $table->dropUnique(['username']);
            $table->dropIndex(['role']);
            $table->dropColumn(['admin_slot', 'username', 'role']);
            $table->string('email')->nullable(false)->change();
        });
    }
};
