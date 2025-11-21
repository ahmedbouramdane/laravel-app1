<?php
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InformationController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileController;
use App\Services\MathOperations;
use Psr\Container\ContainerInterface; //* PSR-11
use Illuminate\Support\Facades\Route;

// Profiles Page
/*
Route::get('/profiles', [ProfileController::class, 'index'])->name("profiles.index");
Route::get('/profiles/create', [ProfileController::class, 'create'])->name('profiles.create');
Route::post('/profiles', [ProfileController::class, 'store'])->name("profiles.store");
Route::get('/profiles/{profile}', [ProfileController::class, "show"])->where('profile', '\d+')->name("profiles.show");
Route::get('/profiles/{profile}/edit', [ProfileController::class, 'edit'])->where('profile', '\d+')->name("profiles.edit");
Route::put('/profiles/{profile}', [ProfileController::class, "update"])->where('profile', '\d+')->name('profiles.update');
Route::delete("/profiles/{profile}", [ProfileController::class, "destroy"])->where('profile', '\d+')->name("profiles.destroy");
 */

//* Using routes groups
/*
Route::prefix('/profiles')->name("profiles.")->controller(ProfileController::class)->group(function () {
    Route::get('/', 'index')->name("index");
    Route::get('/create', 'create')->name('create');
    Route::post('/', 'store')->name("store");
    Route::get('/{profile}', "show")->where('profile', '\d+')->name("show");
    Route::get('/{profile}/edit', 'edit')->name("edit");
    Route::put('/{profile}', "update")->where('profile', '\d+')->name('update');
    Route::delete("/{profile}", "destroy")->where('profile', '\d+')->name("destroy");
});
*/

//* Route with resource
Route::resource(
    "profiles",
    ProfileController::class,
); /* ->middlewareFor(['index', "edit"], "auth"); */

// HomePage
Route::get("/", [HomeController::class, "index"])
    ->name("homepage")
    ->middleware("auth");

// Login
Route::middleware(["guest"])->group(function () {
    Route::get("/login", [LoginController::class, "show"])->name("login.show");
    Route::post("/login", [LoginController::class, "login"])->name("login");
    /**
     * You can use ->withoutMiddleware(['guest', ...]) for exceptions
     */
});
Route::get("/logout", [LoginController::class, "logout"])
    ->name("logout")
    ->middleware("auth");

// Information Page
Route::get("/settings", [InformationController::class, "index"])->name(
    "settings.index",
);

//* Optional parameter
Route::get(
    "/name/{username?}",
    fn(string $username = "Unknown") => "Hello $username",
);

//* Information about current Route
Route::get("/route", function () {
    dd(
        Route::current(),
        Route::currentRouteName(),
        Route::currentRouteAction(),
    );
})->name("route");

//* Redirect to extern url & dependencies injection
Route::get("/google", function (
    MathOperations $operations,
    ContainerInterface $containerInterface,
) {
    // $operations = new MathOperations();
    return $operations->sum(120, 391);
    //! return redirect()->away("https://www.google.com");
});

//? To improve the performance of your site
//* in the production version use: php artisan route:cache != php artisan route:clear

// arrow function
Route::get("/arrow", fn() => "Hello World");
