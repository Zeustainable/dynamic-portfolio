<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Home_controller;
use App\Http\Controllers\About_controller;
use App\Http\Controllers\Login_controller;
use App\Http\Controllers\Contact_controller;
use App\Http\Controllers\Project_controller;

// ========================== PUBLIC | ROUTING ========================== //

// --------------------- HOME PAGE (START) | ROUTING -------------------- //

    Route::get('/', [Home_controller::class, 'show']);

// ---------------------- HOME PAGE (END) | ROUTING --------------------- //

// -------------------- ABOUT PAGE (START) | ROUTING -------------------- //

    Route::view('/about', 'home.about', ['title' => 'About', 'active' => 'about']);
    Route::get('/resume', [About_controller::class, 'show_resume']);
    Route::get('/awards_certifications', [About_controller::class, 'show_awards_certifications']);
    Route::get('/educational_background', [About_controller::class, 'show_educational_background']);
    Route::get('/hobbies_interests', [About_controller::class, 'show_hobbies_interests']);

// --------------------- ABOUT PAGE (END) | ROUTING --------------------- //

// ------------------- PROJECT PAGE (START) | ROUTING ------------------- //

    Route::view('/project', 'home.project', ['title' => 'Project', 'active' => 'project']);
    Route::view('/graphic_design', 'project.graphic_design', ['title' => 'Graphic Design', 'active' => 'project']);
    
    Route::get('/folder/{folder_type}', [Project_controller::class, 'show_graphic_design']);
    Route::get('/web_design', [Project_controller::class, 'show_web_design']);
    Route::get('/web_development', [Project_controller::class, 'show_web_development']);

// -------------------- PROJECT PAGE (END) | ROUTING -------------------- //

// ------------------- CONTACT PAGE (START) | ROUTING ------------------- //
    
    Route::get('/contact', [Contact_controller::class, 'show']);

// -------------------- CONTACT PAGE (END) | ROUTING -------------------- //

// ------------------ FUNCTIONAL PAGE (START) | ROUTING ----------------- //

    Route::view('/calculator', 'functional.calculator', ['title' => 'Calculator', 'active' => 'calculator']);
    Route::view('/crud', 'functional.crud', ['title' => 'Crud', 'active' => 'crud']);

// ------------------- FUNCTIONAL PAGE (END) | ROUTING ------------------ //



// =========================== AUTH | ROUTING =========================== //

// -------------------- LOGIN PAGE (START) | ROUTING -------------------- //

    Route::get('/redirect/login', [Login_controller::class, 'index']);

// --------------------- LOGIN PAGE (END) | ROUTING --------------------- //



// ========================== ADMIN | ROUTING =========================== //

// -------------------- PROFILE PAGE (START) | ROUTING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::get('/admin/profile', [Login_controller::class, 'edit']);
    });

// --------------------- PROFILE PAGE (END) | ROUTING ------------------- //

// ------------------ DASHBOARD PAGE (START) | ROUTING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::view('/admin/dashboard', 'admin.dashboard', ['title' => 'Dashboard', 'active' => 'admin_dashboard']);
    });

// ------------------- DASHBOARD PAGE (END) | ROUTING ------------------- //

// --------------------- HOME PAGE (START) | ROUTING -------------------- //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::get('/admin/home', [Home_controller::class, 'index']);
        Route::get('/admin/home/{home_type}/{id}', [Home_controller::class, 'edit']);
    });

// ---------------------- HOME PAGE (END) | ROUTING --------------------- //

// --------------------- ABOUT PAGE (START) | ROUTING ------------------- //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::get('/admin/about', [About_controller::class, 'index']);
        Route::get('/admin/about/{about_type}/{id}', [About_controller::class, 'edit']);
    });

// ---------------------- ABOUT PAGE (END) | ROUTING -------------------- //

// -------------------- PROJECT PAGE (START) | ROUTING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::get('/admin/project', [Project_controller::class, 'index']);
        Route::get('/admin/project/{project_type}/{id}', [Project_controller::class, 'edit']);
    });

// --------------------- PROJECT PAGE (END) | ROUTING ------------------- //

// -------------------- CONTACT PAGE (START) | ROUTING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::get('/admin/contact', [Contact_controller::class, 'index']);
        Route::get('/admin/contact/{id}', [Contact_controller::class, 'edit']);
    });

// --------------------- CONTACT PAGE (END) | ROUTING ------------------- //



// ======================== AUTH | FORM HANDLING ======================== //

// -------------------- LOGIN FORM (START) | HANDLING ------------------- //

    Route::get('/auth/login', [Login_controller::class, 'index']);
    Route::post('/verify/login', [Login_controller::class, 'authenticate']);
    Route::post('/auth/logout', [Login_controller::class, 'logout']);

// --------------------- LOGIN FORM (END) | HANDLING -------------------- //

// ======================== ADMIN | FORM HANDLING ======================= //

// -------------------- PROFILE FORM (START) | ROUTING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::put('/admin/profile/update', [Login_controller::class, 'update']);
    });

// --------------------- PROFILE FORM (END) | ROUTING ------------------- //

// --------------------- HOME FORM (START) | HANDLING ------------------- //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::post('/add_content/home/{home_type}', [Home_controller::class, 'store']);
        Route::put('/edit_content/home/{home_type}/{id}', [Home_controller::class, 'update']);
        Route::delete('/delete_content/home/{home_type}/{id}', [Home_controller::class, 'destroy']);
    });

// ---------------------- HOME FORM (END) | HANDLING -------------------- //

// -------------------- ABOUT FORM (START) | HANDLING ------------------- //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::post('/add_content/about/{about_type}', [About_controller::class, 'store']);
        Route::put('/edit_content/about/{about_type}/{id}', [About_controller::class, 'update']);
        Route::delete('/delete_content/about/{about_type}/{id}', [About_controller::class, 'destroy']);
    });

// --------------------- ABOUT FORM (END) | HANDLING -------------------- //

// ------------------- PROJECT FORM (START) | HANDLING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::post('/add_content/project/{project_type}', [Project_controller::class, 'store']);
        Route::put('/edit_content/project/{project_type}/{id}', [Project_controller::class, 'update']);
        Route::delete('/delete_content/project/{project_type}/{id}', [Project_controller::class, 'destroy']);
    });

// -------------------- PROJECT FORM (END) | HANDLING ------------------- //

// ------------------- CONTACT FORM (START) | HANDLING ------------------ //

    Route::middleware('encrypt-admin-access')->group(function () {
        Route::post('/add_content/contact', [Contact_controller::class, 'store']);
        Route::put('/edit_content/contact/{id}', [Contact_controller::class, 'update']);
        Route::delete('/delete_content/contact/{id}', [Contact_controller::class, 'destroy']);
    });

// -------------------- CONTACT FORM (END) | HANDLING ------------------- //