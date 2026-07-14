<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CandidateController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InterviewController;
use App\Http\Controllers\Api\MonitoringController;
use App\Http\Controllers\Api\VacancyController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Modul 1 — Dashboard (all authenticated roles; row-level scoping is
    // handled inside DashboardController, Director gets Modul 10 later).
    Route::get('/dashboard/recruitment', [DashboardController::class, 'recruitment']);

    // Modul 7 — Monitoring Center
    Route::get('/monitoring', [MonitoringController::class, 'index']);

    // Modul 2 — Vacancy Management
    Route::get('/vacancies', [VacancyController::class, 'index']);
    Route::get('/vacancies/{vacancy}', [VacancyController::class, 'show']);
    Route::post('/vacancies', [VacancyController::class, 'store'])->middleware('role:ta');
    Route::post('/vacancies/{vacancy}/submit', [VacancyController::class, 'submit'])->middleware('role:ta');
    Route::post('/vacancies/{vacancy}/decide', [VacancyController::class, 'decide'])->middleware('role:hr_manager,director');
    Route::post('/vacancies/{vacancy}/close', [VacancyController::class, 'close'])->middleware('role:ta,hr_manager');

    // Modul 3 — Candidate Pipeline
    Route::get('/candidates/pipeline', [CandidateController::class, 'pipeline']);
    Route::post('/candidates', [CandidateController::class, 'store'])->middleware('role:ta');
    Route::patch('/candidates/{candidate}/move-stage', [CandidateController::class, 'moveStage'])->middleware('role:ta,hr_manager');
    Route::get('/candidates/{candidate}/history', [CandidateController::class, 'history']);

    // Modul 4 — Interview Management
    Route::get('/interviews', [InterviewController::class, 'index']);
    Route::post('/interviews', [InterviewController::class, 'store'])->middleware('role:ta');
    Route::post('/interviews/{interview}/evaluation', [InterviewController::class, 'submitEvaluation'])->middleware('role:hr_manager,hiring_manager,interviewer');
    Route::post('/interviews/{interview}/cancel', [InterviewController::class, 'cancel'])->middleware('role:ta');
});
