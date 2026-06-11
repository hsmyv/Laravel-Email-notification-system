<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::get('/test-10-register', function () {
    for ($i = 1; $i <= 10; $i++) {
        $user = User::create([
            'name' => 'Test User ' . $i,
            'email' => 'test' . Str::random(8) . '@mail.com',
            'password' => Hash::make('password'),
        ]);

        event(new UserRegistered($user));
    }

    return '10 user created and 10 events dispatched';
});




Route::get('/users-cache', function () {

    $users = Cache::remember('users_all', 60, function () {
        sleep(3); // DB ağır sorğu imitasiyası
        return User::select('id', 'name', 'email')->get();
    });

    return response()->json($users);
});



Route::get('/clear-cache', function(){
    Cache::forget('users_all');
    Cache::flush();
    return response()->json(['Cache deleted']);

});
