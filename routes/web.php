<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::view('/', 'home.home', ['title' => 'Home', 'active' => 'home']);

Route::view('/about', 'home.about', ['title' => 'About', 'active' => 'about']);
Route::view('/resume', 'about.resume', ['title' => 'Resume', 'active' => 'about']);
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
Route::view('/login', 'auth.login', ['title' => 'Login', 'active' => 'login']);

Route::view('/calculator', 'functional.calculator', ['title' => 'Calculator', 'active' => 'calculator']);
Route::view('/crud', 'functional.crud', ['title' => 'Crud', 'active' => 'crud']);

Route::view('/admin', 'admin.admin', ['title' => 'Admin', 'active' => 'admin']);
    Route::view('/admin_dashboard', 'admin.dashboard', ['title' => 'Dashboard', 'active' => 'admin_dashboard']);
    Route::view('/admin_home', 'admin.home', ['title' => 'Home', 'active' => 'admin_home']);
    Route::view('/admin_about', 'admin.about', ['title' => 'About', 'active' => 'admin_about']);
    Route::view('/admin_project', 'admin.project', ['title' => 'Project', 'active' => 'admin_project']);
    Route::view('/admin_contact', 'admin.contact', ['title' => 'Contact', 'active' => 'admin_contact']);
    //Route::view('/admin_user_management', 'admin.admin_user_management', ['title' => 'User Management', 'active' => 'admin']);