<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'lamia09louktam@gmail.com',
            'password' => Hash::make('@dmin!1a'),
            'username' => 'admin1',
            'matricule' => 'admin1234',
        ]);
        $admin->assignRole('admin');

        $workers = [
            [
                'name' => 'Worker1',
                'email' => 'user1@gmail.com',
                'password' => Hash::make('Worker@!1'),
                'username' => 'worker1',
                'matricule' => 'worker1234',
            ],
            [
                'name' => 'Mariem',
                'email' => 'Mariem1@gmail.com',
                'password' => Hash::make('Mariem@!2'),
                'username' => 'Mariem1',
                'matricule' => 'Mariem2134',
            ],
        ];

        foreach ($workers as $workerData) {
            $worker = User::create($workerData);
            $worker->assignRole('worker');
        }
    }
}
