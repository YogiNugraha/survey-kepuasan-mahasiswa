<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Frontend / Public Survey Links
Route::get('/api/prodi-by-faculty', [\App\Http\Controllers\SurveyController::class, 'getProdiByFaculty'])->name('api.prodi-by-faculty');

Route::prefix('s/{slug}')->name('survey.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SurveyController::class, 'show'])->name('show');
    Route::post('/start', [\App\Http\Controllers\SurveyController::class, 'start'])->name('start');
    Route::get('/wizard', [\App\Http\Controllers\SurveyController::class, 'wizard'])->name('wizard');
    Route::get('/api/questions', [\App\Http\Controllers\SurveyController::class, 'getQuestions'])->name('api.questions');
    Route::post('/submit', [\App\Http\Controllers\SurveyController::class, 'submit'])->name('submit');
});

Route::prefix('admin')->middleware(['auth'])->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('faculties', \App\Http\Controllers\Admin\FacultyController::class);
    Route::resource('study-programs', \App\Http\Controllers\Admin\StudyProgramController::class);
    Route::get('/questionnaires/{questionnaire}/report', [\App\Http\Controllers\Admin\QuestionnaireController::class, 'report'])->name('questionnaires.report');
    Route::get('/questionnaires/{questionnaire}/export', [\App\Http\Controllers\Admin\QuestionnaireController::class, 'export'])->name('questionnaires.export');
    Route::resource('questionnaires', \App\Http\Controllers\Admin\QuestionnaireController::class);
    Route::resource('question-segments', \App\Http\Controllers\Admin\QuestionSegmentController::class);
    Route::resource('questions', \App\Http\Controllers\Admin\QuestionController::class);
});

require __DIR__ . '/auth.php';
