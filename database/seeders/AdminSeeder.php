<?php 
namespace Database\Seeders; 
use App\Models\User; 
use Illuminate\Database\Seeder; 
use Illuminate\Support\Facades\Hash; 
class AdminSeeder extends Seeder 
{ 
public function run(): void 
{ 
User::create([ 
'name' => 'Admin Sekolah', 
'email' => 'adelia@gmail.com', 
'password' => Hash::make('adelia123'), 
'role' => 'admin' 
]); 
} 
}