<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    use WithoutModelEvents;


    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Address::truncate();
        Schema::enableForeignKeyConstraints();

        DB::disableQueryLog();

        $chunkSize = 5000;
        $totalUsers = 1000000;


        User::withoutSyncingToSearch(function () use ($chunkSize, $totalUsers) {
            for ($i = 0; $i < $totalUsers; $i += $chunkSize) {
                $batchStart = microtime(true);

                $beforeInsertMax = User::max('id') ?? 0;

                User::insert(
                    User::factory($chunkSize)
                        ->make()
                        ->map(fn($user) => [
                            'first_name' => $user->first_name,
                            'last_name' => $user->last_name,
                            'email' => $user->email,
                            'email_verified_at' => now(),
                            'password' => $user->password,
                            'remember_token' => $user->remember_token,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])
                        ->toArray()
                );

                $addressesArray = [];
                $firstId = $beforeInsertMax + 1;
                $lastId = $beforeInsertMax + $chunkSize;
                for ($userId = $firstId; $userId <= $lastId; $userId++) {
                    $addressesArray[] = [
                        'user_id' => $userId,
                        'country' => fake()->country(),
                        'city' => fake()->city(),
                        'post_code' => fake()->postcode(),
                        'street' => fake()->streetAddress(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                Address::insert($addressesArray);

                $batchEnd = microtime(true);
                $batchTime = round($batchEnd - $batchStart, 2);
                $progress = min(100, round(($i + $chunkSize) / $totalUsers * 100, 2));

                echo "Batch: {$i} - " . ($i + $chunkSize) .
                    " | Batch time: {$batchTime}s" .
                    " | Progress: {$progress}%\n";
            }
        });

        echo "Finished inserting users. Starting Typesense import...\n";

        Artisan::call('scout:flush', ['model' => User::class]);

        User::chunk($chunkSize, fn ($users) => $users->searchable());

        echo "Typesense import completed.\n";
    }
}
