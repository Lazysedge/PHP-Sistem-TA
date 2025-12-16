use App\Http\Controllers\PenetapanPengujiController;

Route::get('/penetapan-penguji', [PenetapanPengujiController::class, 'index']);
Route::post('/penetapan-penguji', [PenetapanPengujiController::class, 'store']);
