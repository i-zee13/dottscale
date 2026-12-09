<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CreateClientLogosTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('client_logos')) {
            Schema::create('client_logos', function (Blueprint $table) {
                $table->id();
                $table->integer('sequence')->nullable();
                $table->string('name')->nullable();
                $table->string('logo')->nullable();
                $table->string('alt_text')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('updated_by')->nullable();
                $table->timestamps();
            });
        }

        $map = [
            'topstar-air-pros.png' => 'topstar-air-pros.png',
            'security-locksmith-okc.png' => 'security-locksmith-okc.png',
            'moda-kitchen-bath.png' => 'moda-kitchen-bath.png',
            'boxstar-movers.png' => 'boxstar-movers.png',
            'miran-motors.png' => 'miran-motors.png',
            'driveways.svg' => 'driveways.svg',
            'locksmith.svg' => 'locksmith.svg',
            'phone-repair.svg' => 'phone-repair.svg',
            'car-mechanic.svg' => 'car-mechanic.svg',
            'mover.svg' => 'mover.svg',
            'remodeler.svg' => 'remodeler.svg',
            'hvac.svg' => 'hvac.svg',
        ];

        $destDir = storage_path('app/public/client_logos');
        if (!File::isDirectory($destDir)) {
            File::makeDirectory($destDir, 0755, true);
        }
        $publicStorage = public_path('storage/client_logos');
        if (!File::isDirectory($publicStorage)) {
            File::makeDirectory($publicStorage, 0755, true);
        }
        foreach ($map as $srcName => $destName) {
            $src = public_path('images/' . $srcName);
            if (!File::exists($src)) {
                continue;
            }
            File::copy($src, $destDir . '/' . $destName);
            File::copy($src, $publicStorage . '/' . $destName);
        }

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

        foreach ($logos as $logo) {
            $exists = DB::table('client_logos')->where('name', $logo['name'])->exists();
            $row = $logo + [
                'created_by' => 1,
                'updated_at' => now(),
                'created_at' => now(),
            ];
            if ($exists) {
                unset($row['created_at']);
                DB::table('client_logos')->where('name', $logo['name'])->update($row);
            } else {
                DB::table('client_logos')->insert($row);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('client_logos');
    }
}
