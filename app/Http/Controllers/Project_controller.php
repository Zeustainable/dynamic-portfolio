<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project_gdesign_model;
use App\Models\Project_wdesign_model;
use App\Models\Project_development_model;

class Project_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    // ======== Store a newly created resource in storage ======== //
    public function store(Request $request, string $project_type) {
        if($project_type == 'graphic-design'){
            $rules = [
                'applicant_name'        => ['required'],
                'applicant_position'    => ['required'],
                'content_data'          => ['required'],
                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            // Save to database
            Project_gdesign_model::create($validateData);
        } else if($project_type == 'web-design'){
            $rules = [
                'technical_skill'   => ['required'],
                'content_theme'     => ['required'],
                'content_icon'      => ['required'],
                'content_data'      => ['required'],
                'proficiency_level' => ['required'],
                'content_status'    => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            // Save to database
            Project_wdesign_model::create($validateData);
        } else if($project_type == 'web-development'){
            $rules = [
                'project_name'          => ['required'],
                'project_url'           => ['required'],
                'date_modified'         => ['required'],
                'project_type'          => ['required'],
                'file_size'             => ['required'],

                'html_content'          => ['required'],
                'css_content'           => ['required'],
                'bootstrap_content'     => ['required'],
                'javascript_content'    => ['required'],
                'api_content'           => ['required'],
                'github_content'        => ['required'],

                'database_detail'       => ['required'],
                'mobile_detail'         => ['required'],
                'interactive_detail'    => ['required'],
                'system_detail'         => ['required'],
                'framework_detail'      => ['required'],

                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            // Save to database
            Project_development_model::create($validateData);
        }

        return redirect('/admin/project')->with('success', 'New Data Has Been Added!');
    }

    // ======== Display all the resource in admin page ======== //
    public function view() {
        $graphic_design = Project_gdesign_model::all();
        $web_design = Project_wdesign_model::all();
        $web_development = Project_development_model::all();
        
        return view('/admin/project', [
            'title'             => 'Project',
            'active'            => 'admin_project',
            'graphic_design'    => $graphic_design,
            'web_design'        => $web_design,
            'web_development'   => $web_development
        ]);
    }

    // ======== Display all the resource in public page ======== //
    public function view_project_public() {
        $graphic_design = Project_gdesign_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        $web_design = Project_wdesign_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        $web_development = Project_development_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        return view('/home/home', [
            'title'             => 'Project',
            'active'            => 'admin_project',
            'graphic_design'    => $graphic_design,
            'web_design'        => $web_design,
            'web_development'   => $web_development
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $project_type, string $id) {
        if($project_type == 'graphic-design'){
            $data = Project_gdesign_model::findOrFail($id);
            return view('/admin/edit_form', [
                'title'     => 'Edit Project Graphic Design',
                'active'    => 'admin_project',
                'page_type' => $project_type,
                'data'      => $data
            ]);
        } else if($project_type == 'web-design'){
            $data = Project_wdesign_model::findOrFail($id);
            return view('/admin/edit_form', [
                'title'     => 'Edit Project Web Design',
                'active'    => 'admin_project',
                'page_type' => $project_type,
                'data'      => $data
            ]);
        } else if($project_type == 'web-development'){
            $data = Project_development_model::findOrFail($id);
            return view('/admin/edit_form', [
                'title'     => 'Edit Project Web Development',
                'active'    => 'admin_project',
                'page_type' => $project_type,
                'data'      => $data
            ]);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $project_type, string $id) {
        if($project_type == 'graphic-design') {
            $rules = [
                'applicant_name'        => ['required'],
                'applicant_position'    => ['required'],
                'content_data'          => ['required'],
                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            $record = Project_gdesign_model::findOrFail($id);
        } else if($project_type == 'web-design') {
            $rules = [
                'technical_skill'   => ['required'],
                'content_theme'     => ['required'],
                'content_icon'      => ['required'],
                'content_data'      => ['required'],
                'proficiency_level' => ['required'],
                'content_status'    => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            $record = Project_wdesign_model::findOrFail($id);
        } else if($project_type == 'web-development') {
            $rules = [
                'project_name'          => ['required'],
                'project_url'           => ['required'],
                'date_modified'         => ['required'],
                'project_type'          => ['required'],
                'file_size'             => ['required'],

                'html_content'          => ['required'],
                'css_content'           => ['required'],
                'bootstrap_content'     => ['required'],
                'javascript_content'    => ['required'],
                'api_content'           => ['required'],
                'github_content'        => ['required'],

                'database_detail'       => ['required'],
                'mobile_detail'         => ['required'],
                'interactive_detail'    => ['required'],
                'system_detail'         => ['required'],
                'framework_detail'      => ['required'],

                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            $record = Project_development_model::findOrFail($id);
        }

        $record->update($validateData);

        return redirect('/admin/project')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project_type, string $id) {
        if($project_type == 'graphic-design'){
            $record = Project_gdesign_model::findOrFail($id);
        } else if($project_type == 'web-design'){
            $record = Project_wdesign_model::findOrFail($id);
        } else if($project_type == 'web-development'){
            $record = Project_development_model::findOrFail($id);
        }

        $record->update([
                'is_deleted' => 1
            ]);

        return redirect('/admin/project')->with('success', 'Data has been deleted!');
    }
}
