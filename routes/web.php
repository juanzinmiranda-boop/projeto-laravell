use App\Http\Controllers\PrincipalController;

Route::get('/bakery', [PrincipalController::class, 'bakery'])->name('bakery');
