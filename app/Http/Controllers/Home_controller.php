<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Home_hero_model;
use App\Models\Home_tool_model;
use App\Models\Custom_page_model;
use App\Models\Home_technical_model;

class Home_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $home_hero = Home_hero_model::all();
        $home_technical = Home_technical_model::all();
        $home_tool = Home_tool_model::all();
        
        return view('/admin/home', [
            'title'             => 'Home',
            'active'            => 'admin_home',
            'home_hero'         => $home_hero,
            'home_technical'    => $home_technical,
            'home_tool'         => $home_tool
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $home_type)
    {
        switch($home_type)
        {
            case 'technical-skill':
            {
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
                Home_technical_model::create($validateData);

                break;
            }
            case 'tool-technology':
            {
                $rules = [
                    'tool_used'         => ['required'],
                    'technology_used'   => ['required'],
                    'content_theme'     => ['required'],
                    'content_icon'      => ['required'],
                    'content_status'    => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                // Save to database
                Home_tool_model::create($validateData);

                break;
            }
        }

        return redirect('/admin/home')->with('success', 'New Data Has Been Added!');
    }

    /**
     * Display all the home resource.
     */
    public function show()
    {
        $custom_page = Custom_page_model::findOrFail(1);
        $home_hero = Home_hero_model::all();

        $home_technical = Home_technical_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        $home_tool = Home_tool_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        if($custom_page->background_color != 'bg-light') {
            $preferred_color = str_replace('bg-', '', $custom_page->background_color);
        } else {
            $preferred_color = str_replace('text-', '', $custom_page->text_color);
        }

        return view('/home/home', [
            'title'             => 'Home',
            'active'            => 'home',
            'custom_page'       => $custom_page,
            'preferred_color'   => $preferred_color,
            'home_hero'         => $home_hero,
            'home_technical'    => $home_technical,
            'home_tool'         => $home_tool
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $home_type, string $id)
    {
        $data = ''; $title = '';

        switch($home_type)
        {
            case 'custom':
            {
                $data = Custom_page_model::findOrFail($id);

                return view('/admin/custom', [
                    'title'     => 'Custom Page',
                    'active'    => 'admin_custom',
                    'page_type' => $home_type,
                    'data'      => $data
                ]);

                break;
            }
            case 'hero':
            {
                $data = Home_hero_model::findOrFail($id);
                $title = 'Hero';

                break;
            }
            case 'technical-skill':
            {
                $data = Home_technical_model::findOrFail($id);
                $title = 'Technical Skills';

                break;
            }
            case 'tool-technology':
            {
                $data = Home_tool_model::findOrFail($id);
                $title = 'Tools and Technologies';

                break;
            }
        }
        
        return view('/admin/edit_form', [
            'title'     => 'Edit '.$title,
            'active'    => 'admin_home',
            'page_type' => $home_type,
            'data'      => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $home_type, string $id)
    {
        switch($home_type)
        {
            case 'custom':
            {
                $record = Custom_page_model::findOrFail($id);

                $rules = [
                    'header_text'       => ['required'],
                    'background_color'  => ['required'],
                    'text_color'        => ['required'],
                    'footer_main_text'  => ['required'],
                    'footer_sub_text'   => ['required'],
                    'icon_slot_one'     => ['nullable'],
                    'url_slot_one'      => ['nullable'],
                    'icon_slot_two'     => ['nullable'],
                    'url_slot_two'      => ['nullable'],
                    'icon_slot_three'   => ['nullable'],
                    'url_slot_three'    => ['nullable'],
                    'icon_slot_four'    => ['nullable'],
                    'url_slot_four'     => ['nullable'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                $record->update($validateData);

                return redirect('/admin/home/custom/1')->with('success', 'Data Has Been Updated!');

                break;
            }
            case 'hero':
            {
                $record = Home_hero_model::findOrFail($id);

                $rules = [
                    'applicant_name'        => ['required'],
                    'applicant_position'    => ['required'],
                    'content_data'          => ['required'],
                    'file' => [
                        'nullable',
                        'file',
                        'mimes:jpg,jpeg,png',
                        'max:10240',
                        'dimensions:width=1000,height=1300'
                    ],                ];

                $validated = $request->validate($rules);

                // Keep existing file details
                $complete_file_name = $record->complete_file_name;
                $file_path          = $record->file_path;

                // If new file is uploaded
                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $complete_file_name = $file->getClientOriginalName();

                    $base_path = '/assets/img/public/content/home';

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
                    'applicant_name'        => $validated['applicant_name'],
                    'applicant_position'    => $validated['applicant_position'],
                    'content_data'          => $validated['content_data'],
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => $file_path
                ];

                break;
            }
            case 'technical-skill':
            {
                $record = Home_technical_model::findOrFail($id);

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

                break;
            }
            case 'tool-technology':
            {
                $record = Home_tool_model::findOrFail($id);

                $rules = [
                    'tool_used'         => ['required'],
                    'technology_used'   => ['required'],
                    'content_theme'     => ['required'],
                    'content_icon'      => ['required'],
                    'content_status'    => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                break;
            }
        }

        $record->update($validateData);

        return redirect('/admin/home')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $home_type, string $id)
    {
        switch($home_type)
        {
            case 'hero':
            {
                $record = Home_hero_model::findOrFail($id);
                break;
            }
            case 'technical-skill':
            {
                $record = Home_technical_model::findOrFail($id);
                break;
            }
            case 'tool-technology':
            {
                $record = Home_tool_model::findOrFail($id);
                break;
            }
        }

        $record->update([ 'is_deleted' => 1 ]);

        return redirect('/admin/home')->with('success', 'Data has been deleted!');
    }
}