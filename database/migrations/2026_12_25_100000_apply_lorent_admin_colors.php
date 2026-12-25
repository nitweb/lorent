<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Setting::putMany([
            'color_primary' => '#10231C',
            'color_accent' => '#B8925A',
            'color_text' => '#0D1512',
            'color_background' => '#F3F4F2',
        ]);
    }

    public function down(): void
    {
        // The earlier colours were store specific, so there is nothing to restore.
    }
};
