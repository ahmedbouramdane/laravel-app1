<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        DB::table("profiles")->insert([
            'name' => 'Ahmed',
            'password' => Hash::make("test"),
            'email' => Str::random().'@example.com',
            'bio' => 'hhdhdhdhjdjs:DDL3Al: nxqqs;:QHEBDZKsn,k',
        ]);*/

        Profile::factory(5)->create();
    }
}
