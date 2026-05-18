<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

$users = User::where('email', 'admin@lpmdigma.com')->get();

echo "Found " . $users->count() . " users with admin@lpmdigma.com\n";
foreach($users as $user) {
    echo "ID: $user->id, Password matches 'password123': " . (Hash::check('password123', $user->password) ? 'YES' : 'NO') . "\n";
}

// simulate login
$credentials = [
    'email' => 'admin@lpmdigma.com',
    'password' => 'password123'
];

if (Auth::attempt($credentials)) {
    echo "Auth::attempt SUCCESS\n";
} else {
    echo "Auth::attempt FAILED\n";
}
