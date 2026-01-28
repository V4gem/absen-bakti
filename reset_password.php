<?php

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'admin@internabsen.com')->first();

if ($user) {
    $user->password = Hash::make('password');
    $user->save();
    echo "Password reset successfully for: " . $user->email . "\n";
} else {
    echo "User not found!\n";
}
