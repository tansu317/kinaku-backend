<?php

use App\Support\PuskesmasCatalog;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('puskesmas', function (Blueprint $table) {
            $table->string('district')->nullable()->after('slug');
            $table->string('address')->nullable()->after('district');
            $table->string('phone')->nullable()->after('address');
            $table->text('description')->nullable()->after('phone');
        });

        DB::table('users')->update(['puskesmas_id' => null]);
        DB::table('assessment_submissions')->update(['puskesmas_id' => null]);
        DB::table('puskesmas')->delete();

        $now = now();
        foreach (PuskesmasCatalog::all() as $row) {
            DB::table('puskesmas')->insert([
                ...$row,
                'address' => null,
                'phone' => null,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $lawawoi = DB::table('puskesmas')->where('slug', 'lawawoi')->value('id');
        DB::table('users')->where('email', 'pkm01@kinaku.local')->update([
            'name' => 'Petugas UPT Puskesmas Lawawoi',
            'puskesmas_id' => $lawawoi,
        ]);
    }

    public function down(): void
    {
        Schema::table('puskesmas', function (Blueprint $table) {
            $table->dropColumn(['district', 'address', 'phone', 'description']);
        });
    }
};
