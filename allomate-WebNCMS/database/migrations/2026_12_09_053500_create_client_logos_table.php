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
            'danpak.png' => 'danpak.png',
            'shahi.jpg' => 'shahi.jpg',
            'spencer.png' => 'spencer.png',
            'orichem.png' => 'orichem.png',
            'logo-savoz.png' => 'logo-savoz.png',
            'finewater.png' => 'finewater.png',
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
            ['sequence' => 1, 'name' => 'Danpak', 'logo' => 'client_logos/danpak.png', 'alt_text' => 'Danpak logo'],
            ['sequence' => 2, 'name' => 'Shahi', 'logo' => 'client_logos/shahi.jpg', 'alt_text' => 'Shahi logo'],
            ['sequence' => 3, 'name' => 'Spencer', 'logo' => 'client_logos/spencer.png', 'alt_text' => 'Spencer logo'],
            ['sequence' => 4, 'name' => 'Orichem', 'logo' => 'client_logos/orichem.png', 'alt_text' => 'Orichem logo'],
            ['sequence' => 5, 'name' => 'Savoz', 'logo' => 'client_logos/logo-savoz.png', 'alt_text' => 'Savoz logo'],
            ['sequence' => 6, 'name' => 'Fine Water', 'logo' => 'client_logos/finewater.png', 'alt_text' => 'Fine Water logo'],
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
