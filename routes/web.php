<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\AdminSurveyController;
use App\Http\Controllers\AdminOperationsController;

Route::get('/', [FormController::class, 'index'])->name('form.index');
Route::get('/get-jadwals/{prodi_id}', [FormController::class, 'getJadwals']);
Route::post('/submit', [FormController::class, 'submit'])->middleware('throttle:20,1')->name('form.submit');
Route::get('/success', function() {
    return view('success');
})->name('form.success');

// Portal & Form 14 Kuesioner AMI & Akreditasi (Dipisah per frekuensi)
Route::get('/kuesioner', [SurveyController::class, 'index'])->name('survey.index');
Route::get('/kuesioner/per-semester', [SurveyController::class, 'index'])->defaults('frequencySlug', 'per-semester')->name('survey.semester');
Route::get('/kuesioner/per-tahun', [SurveyController::class, 'index'])->defaults('frequencySlug', 'per-tahun')->name('survey.tahun');
Route::get('/kuesioner/per-kegiatan', [SurveyController::class, 'index'])->defaults('frequencySlug', 'per-kegiatan')->name('survey.kegiatan');
Route::get('/kuesioner/{slug}', [SurveyController::class, 'show'])->name('survey.show');
Route::post('/kuesioner/{slug}', [SurveyController::class, 'submit'])->middleware('throttle:20,1')->name('survey.submit');

Route::get('/login', [App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\AuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [App\Http\Controllers\AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/sinkron', [AdminController::class, 'sinkron'])->name('admin.sinkron');
    Route::get('/jadwal', [AdminController::class, 'jadwal'])->name('admin.jadwal');
    Route::get('/jadwal/{id}/saran', [AdminController::class, 'saran'])->name('admin.jadwal.saran');
    Route::delete('/jadwal/{id}', [AdminController::class, 'destroyJadwal'])->name('admin.jadwal.destroy');
    Route::post('/scrape/periods', [AdminController::class, 'getPeriods'])->name('admin.scrape.periods');
    Route::post('/scrape', [AdminController::class, 'scrapeData'])->name('admin.scrape');
    Route::post('/sinkron/import', [AdminController::class, 'importSimakFile'])->name('admin.sinkron.import');
    Route::post('/periode', [AdminController::class, 'storePeriode'])->name('admin.periode.store');
    Route::post('/periode/{id}/toggle', [AdminController::class, 'togglePeriode'])->name('admin.periode.toggle');
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/cetak-tabel', [AdminController::class, 'cetakTabel'])->name('admin.laporan.cetak-tabel');
    Route::post('/laporan/config', [AdminController::class, 'saveLaporanConfig'])->name('admin.laporan.config');
    Route::get('/laporan/preview', [AdminController::class, 'previewLaporan'])->name('admin.laporan.preview');
    
    // Questions Management
    Route::resource('questions', App\Http\Controllers\QuestionController::class)->names('admin.questions');

    // AMI & Akreditasi Surveys Management & Report
    Route::get('/kuesioner-ami', [AdminSurveyController::class, 'index'])->name('admin.surveys.index');
    Route::post('/kuesioner-ami/{survey}/toggle', [AdminSurveyController::class, 'toggleSurvey'])->name('admin.surveys.toggle');
    Route::post('/kuesioner-ami/{survey}/questions', [AdminSurveyController::class, 'storeQuestion'])->name('admin.surveys.questions.store');
    Route::put('/kuesioner-ami/questions/{question}', [AdminSurveyController::class, 'updateQuestion'])->name('admin.surveys.questions.update');
    Route::delete('/kuesioner-ami/questions/{question}', [AdminSurveyController::class, 'destroyQuestion'])->name('admin.surveys.questions.destroy');
    Route::get('/laporan-ami', [AdminSurveyController::class, 'report'])->name('admin.surveys.report');
    Route::get('/laporan-ami/export-csv', [AdminSurveyController::class, 'exportCsv'])->name('admin.surveys.export-csv');
    Route::get('/laporan-ami/cetak', [AdminSurveyController::class, 'printReport'])->name('admin.surveys.print');
    Route::post('/laporan-ami/kirim-amira', [AdminSurveyController::class, 'sendToAmira'])->name('admin.surveys.send-amira');

    // Operasional: Token EDOM & Log Aktivitas
    Route::get('/edom-token', [AdminOperationsController::class, 'edomTokens'])->name('admin.edom-tokens.index');
    Route::post('/edom-token/generate', [AdminOperationsController::class, 'generateEdomTokens'])->name('admin.edom-tokens.generate');
    Route::get('/log-aktivitas', [AdminOperationsController::class, 'activityLogs'])->name('admin.logs.index');
});
