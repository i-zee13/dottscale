<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;

class ReplaceClientLogosWithPriorWork extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('client_logos')) {
            return;
        }

        $files = [
            'topstar-air-pros.png',
            'security-locksmith-okc.png',
            'moda-kitchen-bath.png',
            'boxstar-movers.png',
            'miran-motors.png',
            'driveways.svg',
            'locksmith.svg',
            'phone-repair.svg',
            'car-mechanic.svg',
            'mover.svg',
            'remodeler.svg',
            'hvac.svg',
        ];

        $destDir = storage_path('app/public/client_logos');
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }
        $publicStorage = public_path('storage/client_logos');
        if (!File::isDirectory($publicStorage)) {
            File::makeDirectory($publicStorage, 0755, true);
        }

        foreach ($files as $name) {
            $src = public_path('images/' . $name);
            if (!File::exists($src)) {
                continue;
            }
            File::copy($src, $destDir . '/' . $name);
            File::copy($src, $publicStorage . '/' . $name);
        }

        DB::table('client_logos')->delete();

        $logos = [
            ['sequence' => 1, 'name' => 'Top Star Air Pros', 'logo' => 'client_logos/topstar-air-pros.png', 'alt_text' => 'Top Star Air Pros logo'],
            ['sequence' => 2, 'name' => 'Security Locksmith OKC', 'logo' => 'client_logos/security-locksmith-okc.png', 'alt_text' => 'Security Locksmith OKC logo'],
            ['sequence' => 3, 'name' => 'Moda Kitchen and Bath', 'logo' => 'client_logos/moda-kitchen-bath.png', 'alt_text' => 'Moda Kitchen and Bath logo'],
            ['sequence' => 4, 'name' => 'BoxStar Movers', 'logo' => 'client_logos/boxstar-movers.png', 'alt_text' => 'BoxStar Movers logo'],
            ['sequence' => 5, 'name' => 'Miran Motors', 'logo' => 'client_logos/miran-motors.png', 'alt_text' => 'Miran Motors logo'],
            ['sequence' => 6, 'name' => 'Driveways', 'logo' => 'client_logos/driveways.svg', 'alt_text' => 'Driveways logo'],
            ['sequence' => 7, 'name' => 'Locksmith', 'logo' => 'client_logos/locksmith.svg', 'alt_text' => 'Locksmith logo'],
            ['sequence' => 8, 'name' => 'Phone Repair', 'logo' => 'client_logos/phone-repair.svg', 'alt_text' => 'Phone Repair logo'],
            ['sequence' => 9, 'name' => 'Car Mechanic', 'logo' => 'client_logos/car-mechanic.svg', 'alt_text' => 'Car Mechanic logo'],
            ['sequence' => 10, 'name' => 'Mover', 'logo' => 'client_logos/mover.svg', 'alt_text' => 'Mover logo'],
            ['sequence' => 11, 'name' => 'Remodeler', 'logo' => 'client_logos/remodeler.svg', 'alt_text' => 'Remodeler logo'],
            ['sequence' => 12, 'name' => 'HVAC', 'logo' => 'client_logos/hvac.svg', 'alt_text' => 'HVAC logo'],
        ];

        $now = now();
        foreach ($logos as $logo) {
            DB::table('client_logos')->insert($logo + [
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down()
    {
        // no-op: previous dummy logos intentionally replaced
    }
}
