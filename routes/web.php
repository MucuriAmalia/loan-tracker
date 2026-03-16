<?php

use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\LoansImport;
use App\Http\Controllers\LoanController;

Route::get('/', function () {
    return view('welcome');
});


// ----------------------------
// Defaulters Dashboard
// ----------------------------

// Main village dashboard
Route::get('/defaulters', [LoanController::class, 'defaulters'])
    ->name('defaulters.index');

// Village → show loans in that village
Route::get('/defaulters/village/{village}', [LoanController::class, 'villageDetails'])
    ->name('defaulters.village');


// ----------------------------
// Loan Questionnaire
// ----------------------------

// View questionnaire
Route::get('/loan/{id}/questionnaire', [LoanController::class, 'showQuestionnaire'])
    ->name('loan.questionnaire.show');

// Save full questionnaire
Route::post('/loan/{id}/questionnaire/save', [LoanController::class, 'saveQuestionnaire'])
    ->name('loan.questionnaire.save');

// Save individual section (AJAX)
Route::post('/loan/{id}/questionnaire/save-section', [LoanController::class, 'saveQuestionnaireSection'])
    ->name('loan.questionnaire.saveSection');


// ----------------------------
// Import Excel Loans
// ----------------------------

Route::get('/import-loans', function () {
    Excel::import(new LoansImport, storage_path('app/loans.xlsx'));
    return "Loans imported successfully!";
});