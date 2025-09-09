<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Models\User;

class userSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get("database/json/user.json");
        $users = collect(json_decode($json));

        $users->each(function($user){
            User::create([
                "name" => $user->name,
                "email" => $user->email,
                "role" => $user->role,
                "age" => $user->age,
                "password" => $user->password
            ]);
        });


    }
}
