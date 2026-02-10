<?php
use App\Models\Music;
use App\Models\Video;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\YearController;
use App\Http\Controllers\MusicController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\UserVideoController;
use App\Http\Controllers\ReviewController;

// Show Forms
Route::get('/register', fn() => view('auth.register'))->name('register.form');
Route::get('/login', fn() => view('auth.login'))->name('login.form');

// Register
Route::post('/register', function (\Illuminate\Http\Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'phone' => 'required',
        'address' => 'required',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'address' => $request->address,
        'password' => Hash::make($request->password),
        'role' => 'user',
    ]);

    Auth::login($user);
    return redirect('/'); // Or to dashboard
})->name('register');

// Login
Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect('/');
    }

    return back()->with('error', 'Invalid credentials');
})->name('login');

// Logout
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

//Categories Routes
Route::middleware(['auth', 'admin'])->group(function () {
Route::resource('albums', AlbumController::class);
Route::resource('artists', ArtistController::class);
Route::resource('genres', GenreController::class);
Route::resource('languages', LanguageController::class);
Route::resource('years', YearController::class);
Route::resource('musics', MusicController::class);
// Admin-only routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
    Route::get('/videos/create', [VideoController::class, 'create'])->name('videos.create');
    Route::post('/videos', [VideoController::class, 'store'])->name('videos.store');
    Route::get('/videos/{video}/edit', [VideoController::class, 'edit'])->name('videos.edit');
    Route::put('/videos/{video}', [VideoController::class, 'update'])->name('videos.update');
    Route::delete('/videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');

});

// Public `show` route
Route::get('/videos/{id}', [VideoController::class, 'show'])->name('videos.show');


});

Route::middleware(['auth'])->group(function () {
    Route::post('/music/{id}/review', [ReviewController::class, 'storeMusicReview'])->name('music.review.store');
});

Route::middleware(['auth'])->group(function () {
    Route::post('/videos/{id}/review', [ReviewController::class, 'storeVideoReview'])->name('video.review.store');
});


Route::get('/', function () {
    $latestMusics = Music::latest()->take(5)->get();
    $latestVideos = Video::latest()->take(5)->get();
    return view('index', compact('latestMusics', 'latestVideos'));
});

Route::get('/user/musics', [MusicController::class, 'publicIndex'])->name('musics_index');
Route::get('/user/videos', [UserVideoController::class, 'PublicIndex'])->name('videos_index');
Route::get('/songs/{id}', [MusicController::class, 'show'])->name('songs.show');
Route::get('/videos/{id}', [VideoController::class, 'show'])->name('videos.show');
