<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home_controller;
use App\Http\Controllers\Login_controller;
use App\Http\Controllers\Resume_controller;
use App\Http\Controllers\Contact_controller;
use App\Http\Controllers\Project_controller;

// ========================== PUBLIC | ROUTING ========================== //

// --------------------- HOME PAGE (START) | ROUTING -------------------- //

    Route::get('/', [Home_controller::class, 'view_home_public']);

// ---------------------- HOME PAGE (END) | ROUTING --------------------- //

// -------------------- ABOUT PAGE (START) | ROUTING -------------------- //

    Route::view('/about', 'home.about', ['title' => 'About', 'active' => 'about']);
    Route::get('/resume', [Resume_controller::class, 'view_resume_public']);
    Route::view('/awards_certifications', 'about.awards_certifications', ['title' => 'Awards & Certifications', 'active' => 'about']);
    Route::view('/educational_background', 'about.educational_background', ['title' => 'Educational Background', 'active' => 'about']);
    Route::view('/hobbies_interests', 'about.hobbies_interests', ['title' => 'Hobbies Interests', 'active' => 'about']);

// --------------------- ABOUT PAGE (END) | ROUTING --------------------- //

// ------------------- PROJECT PAGE (START) | ROUTING ------------------- //

    Route::view('/project', 'home.project', ['title' => 'Project', 'active' => 'project']);
    Route::view('/graphic_design', 'project.graphic_design', ['title' => 'Graphic Design', 'active' => 'project']);
    Route::view('/folder_one', 'project.graphic_design.folder_one', ['title' => 'SHS Projects', 'active' => 'project']);
    Route::view('/folder_two', 'project.graphic_design.folder_two', ['title' => 'College Projects', 'active' => 'project']);
    Route::view('/folder_three', 'project.graphic_design.folder_three', ['title' => 'ITPC Organization', 'active' => 'project']);
    Route::view('/folder_four', 'project.graphic_design.folder_four', ['title' => 'Freelance Projects', 'active' => 'project']);

    Route::get('/web_design', [Project_controller::class, 'view_web_design']);
    Route::get('/web_development', [Project_controller::class, 'view_web_development']);

// -------------------- PROJECT PAGE (END) | ROUTING -------------------- //

// ------------------- CONTACT PAGE (START) | ROUTING ------------------- //
    
    Route::get('/contact', [Contact_controller::class, 'view_contact_public']);

// -------------------- CONTACT PAGE (END) | ROUTING -------------------- //

// ------------------ FUNCTIONAL PAGE (START) | ROUTING ----------------- //

    Route::view('/calculator', 'functional.calculator', ['title' => 'Calculator', 'active' => 'calculator']);
    Route::view('/crud', 'functional.crud', ['title' => 'Crud', 'active' => 'crud']);

// ------------------- FUNCTIONAL PAGE (END) | ROUTING ------------------ //



// =========================== AUTH | ROUTING =========================== //

// -------------------- LOGIN PAGE (START) | ROUTING -------------------- //

    Route::view('/auth/login', 'auth.login', ['title' => 'Login', 'active' => 'login']);

// --------------------- LOGIN PAGE (END) | ROUTING --------------------- //



// ========================== ADMIN | ROUTING =========================== //

// ------------------ DASHBOARD PAGE (START) | ROUTING ------------------ //

    Route::view('/admin/dashboard', 'admin.dashboard', ['title' => 'Dashboard', 'active' => 'admin_dashboard']);

// ------------------- DASHBOARD PAGE (END) | ROUTING ------------------- //

// --------------------- HOME PAGE (START) | ROUTING -------------------- //

    Route::get('/admin/home', [Home_controller::class, 'view']);
    Route::get('/admin/home/{home_type}/{id}', [Home_controller::class, 'show']);

// ---------------------- HOME PAGE (END) | ROUTING --------------------- //

// --------------------- ABOUT PAGE (START) | ROUTING ------------------- //

    Route::get('/admin/about', [Resume_controller::class, 'view']);
    Route::get('/admin/about/{resume_type}/{id}', [Resume_controller::class, 'show']);

// ---------------------- ABOUT PAGE (END) | ROUTING -------------------- //

// -------------------- PROJECT PAGE (START) | ROUTING ------------------ //

    Route::get('/admin/project', [Project_controller::class, 'view']);
    Route::get('/admin/project/{project_type}/{id}', [Project_controller::class, 'show']);

    // Route::view('/admin/project', 'admin.project', ['title' => 'Project', 'active' => 'admin_project']);

// --------------------- PROJECT PAGE (END) | ROUTING ------------------- //

// -------------------- CONTACT PAGE (START) | ROUTING ------------------ //

    Route::get('/admin/contact', [Contact_controller::class, 'view']);
    Route::get('/admin/contact/{id}', [Contact_controller::class, 'show']);

// --------------------- CONTACT PAGE (END) | ROUTING ------------------- //



// ======================== AUTH | FORM HANDLING ======================== //

// -------------------- LOGIN FORM (START) | HANDLING ------------------- //

    Route::post('/auth/login', [Login_controller::class, 'authenticate']);
    Route::post('/auth/logout', [Login_controller::class, 'logout']);

// --------------------- LOGIN FORM (END) | HANDLING -------------------- //

// ======================== ADMIN | FORM HANDLING ======================= //

// --------------------- HOME FORM (START) | HANDLING ------------------- //

    Route::post('/add_content/home/{home_type}', [Home_controller::class, 'store']);
    Route::put('/edit_content/home/{home_type}/{id}', [Home_controller::class, 'update']);
    Route::delete('/delete_content/home/{home_type}/{id}', [Home_controller::class, 'destroy']);

// ---------------------- HOME FORM (END) | HANDLING -------------------- //

// -------------------- ABOUT FORM (START) | HANDLING ------------------- //

    Route::post('/add_content/about/{resume_type}', [Resume_controller::class, 'store']);
    Route::put('/edit_content/about/{resume_type}/{id}', [Resume_controller::class, 'update']);
    Route::delete('/delete_content/about/{resume_type}/{id}', [Resume_controller::class, 'destroy']);

// --------------------- ABOUT FORM (END) | HANDLING -------------------- //

// ------------------- PROJECT FORM (START) | HANDLING ------------------ //

    Route::post('/add_content/project/{project_type}', [Project_controller::class, 'store']);
    Route::put('/edit_content/project/{project_type}/{id}', [Project_controller::class, 'update']);
    Route::delete('/delete_content/project/{project_type}/{id}', [Project_controller::class, 'destroy']);

// -------------------- PROJECT FORM (END) | HANDLING ------------------- //

// ------------------- CONTACT FORM (START) | HANDLING ------------------ //

    Route::post('/add_content/contact', [Contact_controller::class, 'store']);
    Route::put('/edit_content/contact/{id}', [Contact_controller::class, 'update']);
    Route::delete('/delete_content/contact/{id}', [Contact_controller::class, 'destroy']);

// -------------------- CONTACT FORM (END) | HANDLING ------------------- //