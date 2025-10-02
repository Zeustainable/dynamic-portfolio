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

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $project_type)
    {
        switch($project_type)
        {
            case 'graphic-design':
            {
                $rules = [
                    'folder_type'       => ['required'],
                    'file'              => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
                    'content_status'    => ['required']
                ];

                $validated = $request->validate($rules);

                // Handle file upload
                $file = $request->file('file');

                // Generate metadata
                $complete_file_name = $file->getClientOriginalName();
                $file_name          = pathinfo($complete_file_name, PATHINFO_FILENAME);
                $file_type          = $file->getClientOriginalExtension();

                // Correct target path (inside /public)
                $specific_file_path = '';

                switch($validated['folder_type'])
                {
                    case 'folder-one':
                    {
                        $specific_file_path = 'shs_projects';
                        break;
                    }
                    case 'folder-two':
                    {
                        $specific_file_path = 'college_projects';
                        break;
                    }
                    case 'folder-three':
                    {
                        $specific_file_path = 'itpc_organization';
                        break;
                    }
                    case 'folder-four':
                    {
                        $specific_file_path = 'freelance_projects';
                        break;
                    }
                }

                $file_path = '/assets/img/public/content/project/graphic_design/'.$specific_file_path;

                // Ensure the folder exists
                if (!file_exists(public_path($file_path))) {
                    mkdir(public_path($file_path), 0777, true);
                }

                $file->move(public_path($file_path), $complete_file_name);

                // Save to DB
                Project_gdesign_model::create([
                    'folder_type'           => $validated['folder_type'],
                    'complete_file_name'    => $complete_file_name,
                    'file_name'             => $file_name,
                    'file_type'             => $file_type,
                    'file_path'             => "{$file_path}/{$complete_file_name}",
                    'content_status'        => $validated['content_status'],
                ]);

                break;
            }
            case 'web-design':
            {
                $rules = [
                    'project_name'      => ['required'],
                    'project_url'       => ['required'],
                    'date_modified'     => ['required'],
                    'project_type'      => ['required'],
                    'file_size'         => ['required'],
                    'content_status'    => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                // Save to database
                Project_wdesign_model::create($validateData);

                break;
            }
            case 'web-development':
            {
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

                    'database_detail'       => [],
                    'mobile_detail'         => ['required'],
                    'interactive_detail'    => ['required'],
                    'system_detail'         => ['required'],
                    'framework_detail'      => [],

                    'content_status'        => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                // Save to database
                Project_development_model::create($validateData);

                break;
            }
        }

        return redirect('/admin/project')->with('success', 'New Data Has Been Added!');
    }

    /**
     * Display the graphic design resource.
     */
    public function show_graphic_design($folder_type)
    {
        $get_folder = ''; $data = ''; $title = '';

        switch($folder_type)
        {
            case 'one':
            {
                $get_folder = 'folder_one';

                $data = Project_gdesign_model::where('content_status', 'published')
                    ->where('folder_type', 'folder-one')
                    ->where('is_deleted', 0)
                    ->get();
                
                $title = 'SHS Projects';

                break;
            }
            case 'two':
            {
                $get_folder = 'folder_two';

                $data = Project_gdesign_model::where('content_status', 'published')
                    ->where('folder_type', 'folder-two')
                    ->where('is_deleted', 0)
                    ->get();
                
                $title = 'College Projects';

                break;
            }
            case 'three':
            {
                $get_folder = 'folder_three';

                $data = Project_gdesign_model::where('content_status', 'published')
                    ->where('folder_type', 'folder-three')
                    ->where('is_deleted', 0)
                    ->get();
                
                $title = 'ITPC Organization';

                break;
            }
            case 'four':
            {
                $get_folder = 'folder_four';

                $data = Project_gdesign_model::where('content_status', 'published')
                    ->where('folder_type', 'folder-four')
                    ->where('is_deleted', 0)
                    ->get();
                
                $title = 'Freelance Projects';

                break;
            }
        }

        return view('/project/graphic_design/'.$get_folder, [
            'title'     => $title,
            'active'    => 'project',
            'data'      => $data
        ]);
    }

    /**
     * Display the web design resource.
     */
    public function show_web_design()
    {
        $web_design = Project_wdesign_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        return view('/project/web_design', [
            'title'         => 'Project',
            'active'        => 'project',
            'web_design'    => $web_design
        ]);
    }

    /**
     * Display the web development resource.
     */
    public function show_web_development()
    {
        $web_development = Project_development_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        return view('/project/web_development', [
            'title'             => 'Project',
            'active'            => 'project',
            'web_development'   => $web_development
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $project_type, string $id)
    {
        $data = ''; $title = '';

        switch($project_type)
        {
            case 'graphic-design':
            {
                $data = Project_gdesign_model::findOrFail($id);
                $title = 'Graphic Design';
                break;
            }
            case 'web-design':
            {
                $data = Project_wdesign_model::findOrFail($id);
                $title = 'Web Design';
                break;
            }
            case 'web-development':
            {
                $data = Project_development_model::findOrFail($id);
                $title = 'Web Development';
                break;
            }
        }

        return view('/admin/edit_form', [
            'title'     => 'Edit '.$title,
            'active'    => 'admin_project',
            'page_type' => $project_type,
            'data'      => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $project_type, string $id)
    {
        switch($project_type)
        {
            case 'graphic-design':
            {
                $rules = [
                    'folder_type'    => ['required'],
                    'file'           => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
                    'content_status' => ['required'],
                ];

                $validated = $request->validate($rules);

                $record = Project_gdesign_model::findOrFail($id);

                // Keep existing file details
                $complete_file_name = $record->complete_file_name;
                $file_name          = $record->file_name;
                $file_type          = $record->file_type;
                $file_path          = $record->file_path;

                // If new file is uploaded
                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $complete_file_name = $file->getClientOriginalName();
                    $file_name          = pathinfo($complete_file_name, PATHINFO_FILENAME);
                    $file_type          = $file->getClientOriginalExtension();

                    // Folder selection
                    switch ($validated['folder_type']) {
                        case 'folder-one':
                            $specific_file_path = 'shs_projects';
                            break;
                        case 'folder-two':
                            $specific_file_path = 'college_projects';
                            break;
                        case 'folder-three':
                            $specific_file_path = 'itpc_organization';
                            break;
                        case 'folder-four':
                            $specific_file_path = 'freelance_projects';
                            break;
                        default:
                            $specific_file_path = 'others';
                            break;
                    }

                    $base_path = '/assets/img/public/content/project/graphic_design/' . $specific_file_path;

                    if (!file_exists(public_path($base_path))) {
                        mkdir(public_path($base_path), 0777, true);
                    }

                    // Move new file
                    $file->move(public_path($base_path), $complete_file_name);

                    // Save full path with filename
                    $file_path = "{$base_path}/{$complete_file_name}";
                }

                // Final update payload (either new file or old one)
                $validateData = [
                    'folder_type'        => $validated['folder_type'],
                    'complete_file_name' => $complete_file_name,
                    'file_name'          => $file_name,
                    'file_type'          => $file_type,
                    'file_path'          => $file_path,
                    'content_status'     => $validated['content_status'],
                ];

                break;
            }
            case 'web-design':
            {
                $rules = [
                    'project_name'      => ['required'],
                    'project_url'       => ['required'],
                    'date_modified'     => ['required'],
                    'project_type'      => ['required'],
                    'file_size'         => ['required'],
                    'content_status'    => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                $record = Project_wdesign_model::findOrFail($id);

                break;
            }
            case 'web-development':
            {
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

                    'database_detail'       => [],
                    'mobile_detail'         => ['required'],
                    'interactive_detail'    => ['required'],
                    'system_detail'         => ['required'],
                    'framework_detail'      => [],

                    'content_status'        => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                $record = Project_development_model::findOrFail($id);
                
                break;
            }
        }

        $record->update($validateData);

        return redirect('/admin/project')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $project_type, string $id)
    {
        switch($project_type)
        {
            case 'graphic-design':
            {
                $record = Project_gdesign_model::findOrFail($id);
                break;
            }
            case 'web-design':
            {
                $record = Project_wdesign_model::findOrFail($id);
                break;
            }
            case 'web-development':
            {
                $record = Project_development_model::findOrFail($id);
                break;
            }
        }

        $record->update([ 'is_deleted' => 1 ]);

        return redirect('/admin/project')->with('success', 'Data has been deleted!');
    }
}