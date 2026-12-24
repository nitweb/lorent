<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('slot', 1)->default('a')->after('id');
            $table->string('eyebrow', 60)->nullable()->after('alt_text');
            $table->string('title', 120)->nullable()->after('eyebrow');
            $table->string('button_text', 40)->nullable()->after('title');
        });

        // Existing banners fill the home layout in their current order: a, b, c, d.
        foreach (DB::table('banners')->orderBy('sort_order')->orderBy('id')->pluck('id')->take(4)->values() as $index => $id) {
            DB::table('banners')->where('id', $id)->update(['slot' => ['a', 'b', 'c', 'd'][$index]]);
        }
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['slot', 'eyebrow', 'title', 'button_text']);
        });
    }
};
