<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Resume_controller;
use App\Http\Controllers\Login_controller;

// Route::get('/', function () {
//     return view('welcome');
// });

// ================ PUBLIC PAGE ================ //

Route::view('/', 'home.home', ['title' => 'Home', 'active' => 'home']);

Route::view('/about', 'home.about', ['title' => 'About', 'active' => 'about']);
Route::get('/resume', [Resume_controller::class, 'view_resume_public']);

Route::view('/awards_certifications', 'about.awards_certifications', ['title' => 'Awards & Certifications', 'active' => 'about']);
Route::view('/educational_background', 'about.educational_background', ['title' => 'Educational Background', 'active' => 'about']);
Route::view('/hobbies_interests', 'about.hobbies_interests', ['title' => 'Hobbies Interests', 'active' => 'about']);

Route::view('/project', 'home.project', ['title' => 'Project', 'active' => 'project']);
    Route::view('/graphic_design', 'project.graphic_design', ['title' => 'Graphic Design', 'active' => 'project']);
        Route::view('/folder_one', 'project.graphic_design.folder_one', ['title' => 'SHS Projects', 'active' => 'project']);
        Route::view('/folder_two', 'project.graphic_design.folder_two', ['title' => 'College Projects', 'active' => 'project']);
        Route::view('/folder_three', 'project.graphic_design.folder_three', ['title' => 'ITPC Organization', 'active' => 'project']);
        Route::view('/folder_four', 'project.graphic_design.folder_four', ['title' => 'Freelance Projects', 'active' => 'project']);

    Route::view('/web_design', 'project.web_design', ['title' => 'Web Design', 'active' => 'project']);
    Route::view('/web_development', 'project.web_development', ['title' => 'Web Development', 'active' => 'project']);

Route::view('/contact', 'home.contact', ['title' => 'Contact', 'active' => 'contact']);

Route::view('/calculator', 'functional.calculator', ['title' => 'Calculator', 'active' => 'calculator']);
Route::view('/crud', 'functional.crud', ['title' => 'Crud', 'active' => 'crud']);

// ================ PRIVATE PAGE ================ //

Route::view('/auth/login', 'auth.login', ['title' => 'Login', 'active' => 'login']);

Route::view('/admin', 'admin.admin', ['title' => 'Admin', 'active' => 'admin']);
    Route::view('/admin/dashboard', 'admin.dashboard', ['title' => 'Dashboard', 'active' => 'admin_dashboard']);
    Route::view('/admin/home', 'admin.home', ['title' => 'Home', 'active' => 'admin_home']);
    Route::view('/admin/about', 'admin.about', ['title' => 'About', 'active' => 'admin_about']);
    Route::get('/admin/about', [Resume_controller::class, 'view']);



    Route::get('/admin/about/{resume_type}/{id}', [Resume_controller::class, 'show']);

    Route::view('/admin/project', 'admin.project', ['title' => 'Project', 'active' => 'admin_project']);
    Route::view('/admin/contact', 'admin.contact', ['title' => 'Contact', 'active' => 'admin_contact']);

// ================ FORM HANDLING ================ //

Route::post('/auth/login', [Login_controller::class, 'authenticate']);
Route::post('/auth/logout', [Login_controller::class, 'logout']);

Route::post('/add_content/resume_header', [Resume_controller::class, 'store_header']);
Route::post('/add_content/resume_body', [Resume_controller::class, 'store_body']);

Route::put('/edit_content/resume/{resume_type}/{id}', [Resume_controller::class, 'update']);
Route::delete('/delete_content/resume/{resume_type}/{id}', [Resume_controller::class, 'destroy']);