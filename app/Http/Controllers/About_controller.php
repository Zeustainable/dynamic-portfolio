<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\About_hobbies_interests_model;
use App\Models\About_educational_background_model;
use App\Models\About_awards_certifications_model;
use App\Models\Resume_header_model;
use App\Models\Resume_body_model;

class About_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resume_header = Resume_header_model::all();
        $resume_body = Resume_body_model::all();
        $hobbies_interests = About_hobbies_interests_model::all();
        $educational_background = About_educational_background_model::all();
        $awards_certifications = About_awards_certifications_model::all();
        
        return view('/admin/about', [
            'title'                     => 'About',
            'active'                    => 'admin_about',
            'resume_header'             => $resume_header,
            'resume_body'               => $resume_body,
            'hobbies_interests'         => $hobbies_interests,
            'educational_background'    => $educational_background,
            'awards_certifications'     => $awards_certifications
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $about_type)
    {
        switch($about_type)
        {
            case 'body':
            {
                $rules = [
                    'content_category' => ['required'],
                    'format_type'      => ['required'],
                    'content_data'     => ['required'],
                    'content_status'   => ['required'],
                ];

                // Add conditional rules depending on format_type
                switch ($request->input('format_type')) {
                    case 'A':
                        $request->merge([
                            'content_title' => '###',
                            'from_month'    => '###',
                            'from_year'     => '###',
                            'to_month'      => '###',
                            'to_year'       => '###',
                        ]);
                        break;

                    case 'B':
                        $rules = array_merge($rules, [
                            'content_title' => ['required', 'min:3'],
                            'from_month'    => ['required'],
                            'from_year'     => ['required'],
                            'to_month'      => ['required'],
                            'to_year'       => ['required'],
                        ]);
                        break;

                    case 'C':
                        $request->merge(['content_title' => '###']);
                        $rules = array_merge($rules, [
                            'from_month'    => ['required'],
                            'from_year'     => ['required'],
                            'to_month'      => ['required'],
                            'to_year'       => ['required'],
                        ]);
                        break;
                }

                // Validate inputs
                $validateData = $request->validate($rules);

                // Save to database
                Resume_body_model::create($validateData);

                break;
            }
            case 'hobbies-interests':
            {
                $rules = [
                    'content_title'     => ['required'],
                    'content_data'      => ['required'],
                    'file'              => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:10240'],
                    'content_status'    => ['required']
                ];

                $validated = $request->validate($rules);

                // Handle file upload
                $file = $request->file('file');

                // Generate metadata
                $complete_file_name = $file->getClientOriginalName();

                // Correct target path (inside /public)
                $file_path = '/assets/img/public/content/about/hobbies_interest';

                if (!file_exists(public_path($file_path))) {
                    mkdir(public_path($file_path), 0777, true);
                }

                $file->move(public_path($file_path), $complete_file_name);

                // Save to DB
                About_hobbies_interests_model::create([
                    'content_title'         => $validated['content_title'],
                    'content_data'          => $validated['content_data'],
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => "{$file_path}/{$complete_file_name}",
                    'content_status'        => $validated['content_status'],
                ]);

                break;
            }
            case 'educational-background':
            {
                $rules = [
                    'content_title'     => ['required'],
                    'content_data'      => ['required'],
                    'file'              => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:10240'],
                    'content_status'    => ['required']
                ];

                $validated = $request->validate($rules);

                // Handle file upload
                $file = $request->file('file');

                // Generate metadata
                $complete_file_name = $file->getClientOriginalName();

                // Correct target path (inside /public)
                $file_path = '/assets/img/public/content/about/educational_background';

                if (!file_exists(public_path($file_path))) {
                    mkdir(public_path($file_path), 0777, true);
                }

                $file->move(public_path($file_path), $complete_file_name);

                // Save to DB
                About_educational_background_model::create([
                    'content_title'         => $validated['content_title'],
                    'content_data'          => $validated['content_data'],
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => "{$file_path}/{$complete_file_name}",
                    'content_status'        => $validated['content_status'],
                ]);

                break;
            }
            case 'awards-certifications':
            {
                $rules = [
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
                $file_path = '/assets/img/public/content/about/awards_certifications';

                // Ensure the folder exists
                if (!file_exists(public_path($file_path))) {
                    mkdir(public_path($file_path), 0777, true);
                }

                // Move file directly into public/assets/img/public/content/contact
                $file->move(public_path($file_path), $complete_file_name);

                // Save to DB
                About_awards_certifications_model::create([
                    'complete_file_name'  => $complete_file_name,
                    'file_name'           => $file_name,
                    'file_type'           => $file_type,
                    'file_path'           => "{$file_path}/{$complete_file_name}",
                    'content_status'      => $validated['content_status'],
                ]);

                break;
            }
        }

        return redirect('/admin/about')->with('success', 'New Data Has Been Added!');
    }

    /**
     * Display the resume resource.
     */
    public function show_resume()
    {
        $resume_header = Resume_header_model::all();

        foreach ($resume_header as $item) {
            $item->href_one   = $this->validateHref($item->content_type_one);
            $item->target_one = $this->validateTarget($item->content_type_one);

            $item->href_two   = $this->validateHref($item->content_type_two);
            $item->target_two = $this->validateTarget($item->content_type_two);

            $item->href_three = $this->validateHref($item->content_type_three);
            $item->target_three = $this->validateTarget($item->content_type_three);

            $item->href_four  = $this->validateHref($item->content_type_four);
            $item->target_four = $this->validateTarget($item->content_type_four);
        }

        $resume_body = Resume_body_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/about/resume', [
            'title'         => 'Resume',
            'active'        => 'about',
            'resume_header' => $resume_header,
            'resume_body'   => $resume_body,
        ]);
    }

    /**
     * Display the hobbies & interests resource.
     */
    public function show_hobbies_interests()
    {
        $hobbies_interests = About_hobbies_interests_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/about/hobbies_interests', [
            'title'             => 'Hobbies & Interests',
            'active'            => 'about',
            'hobbies_interests' => $hobbies_interests
        ]);
    }

    /**
     * Display the educational background resource.
     */
    public function show_educational_background()
    {
        $educational_background = About_educational_background_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/about/educational_background', [
            'title'                     => 'Educational Background',
            'active'                    => 'about',
            'educational_background'    => $educational_background
        ]);
    }

    /**
     * Display the awards & certifications resource.
     */
    public function show_awards_certifications()
    {
        $awards_certifications = About_awards_certifications_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/about/awards_certifications', [
            'title'                 => 'Awards & Certifications',
            'active'                => 'about',
            'awards_certifications' => $awards_certifications
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $about_type, string $id)
    {
        $data = ''; $title = '';

        switch($about_type)
        {
            case 'body':
            {
                $data = Resume_body_model::findOrFail($id);
                $title = 'Resume Body';

                break;
            }
            case 'hobbies-interests':
            {
                $data = About_hobbies_interests_model::findOrFail($id);
                $title = 'Hobbies & Interests';

                break;
            }
            case 'educational-background':
            {
                $data = About_educational_background_model::findOrFail($id);
                $title = 'Educational Background';

                break;
            }
            case 'awards-certifications':
            {
                $data = About_awards_certifications_model::findOrFail($id);
                $title = 'Awards & Certifications';

                break;
            }
        }

        return view('/admin/edit_form', [
            'title'     => 'Edit '.$title,
            'active'    => 'admin_about',
            'page_type' => $about_type,
            'data'      => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $about_type, string $id)
    {
        switch($about_type)
        {
            case 'header':
            {
                $record = Resume_header_model::findOrFail($id);

                $rules = [
                    'applicant_name'        => ['required'],
                    'applicant_objective'   => ['required'],
        
                    'content_type_one'      => ['nullable'],
                    'icon_slot_one'         => ['nullable'],
                    'title_slot_one'        => ['nullable'],
                    'url_slot_one'          => ['nullable'],

                    'content_type_two'      => ['nullable'],
                    'icon_slot_two'         => ['nullable'],
                    'title_slot_two'        => ['nullable'],
                    'url_slot_two'          => ['nullable'],

                    'content_type_three'    => ['nullable'],
                    'icon_slot_three'       => ['nullable'],
                    'title_slot_three'      => ['nullable'],
                    'url_slot_three'        => ['nullable'],

                    'content_type_four'     => ['nullable'],
                    'icon_slot_four'        => ['nullable'],
                    'title_slot_four'       => ['nullable'],
                    'url_slot_four'         => ['nullable'],

                    'location_url'          => ['required'],
                    'location_embed'        => ['required'],
                    'location_description'  => ['required'],
                ];

                // Validate inputs
                $validateData = $request->validate($rules);

                break;
            }
            case 'body':
            {
                $record = Resume_body_model::findOrFail($id);

                $rules = [
                    'content_category' => ['required'],
                    'format_type'      => ['required'],
                    'content_data'     => ['required'],
                    'content_status'   => ['required'],
                ];

                // Add conditional rules depending on format_type
                switch ($request->input('format_type')) {
                    case 'A':
                        $request->merge([
                            'content_title' => '###',
                            'from_month'    => '###',
                            'from_year'     => '###',
                            'to_month'      => '###',
                            'to_year'       => '###',
                        ]);
                        break;

                    case 'B':
                        $rules = array_merge($rules, [
                            'content_title' => ['required', 'min:3'],
                            'from_month'    => ['required'],
                            'from_year'     => ['required'],
                            'to_month'      => ['required'],
                            'to_year'       => ['required'],
                        ]);
                        break;

                    case 'C':
                        $request->merge(['content_title' => '###']);
                        $rules = array_merge($rules, [
                            'from_month'    => ['required'],
                            'from_year'     => ['required'],
                            'to_month'      => ['required'],
                            'to_year'       => ['required'],
                        ]);
                        break;
                }

                // Validate inputs
                $validateData = $request->validate($rules);

                break;
            }
            case 'hobbies-interests':
            {
                $record = About_hobbies_interests_model::findOrFail($id);

                $rules = [
                    'content_title'         => ['required'],
                    'content_data'          => ['required'],
                    'file'                  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
                    'content_status'        => ['required']
                ];

                $validated = $request->validate($rules);

                // Keep existing file details
                $complete_file_name = $record->complete_file_name;
                $file_path          = $record->file_path;

                // If new file is uploaded
                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $complete_file_name = $file->getClientOriginalName();

                    $base_path = '/assets/img/public/content/about/hobbies_interest';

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
                    'content_title'         => $validated['content_title'],
                    'content_data'          => $validated['content_data'],
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => $file_path,
                    'content_status'        => $validated['content_status'],
                ];

                break;
            }
            case 'educational-background':
            {
                $record = About_educational_background_model::findOrFail($id);

                $rules = [
                    'content_title'         => ['required'],
                    'content_data'          => ['required'],
                    'file'                  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
                    'content_status'        => ['required']
                ];

                $validated = $request->validate($rules);

                // Keep existing file details
                $complete_file_name = $record->complete_file_name;
                $file_path          = $record->file_path;

                // If new file is uploaded
                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $complete_file_name = $file->getClientOriginalName();

                    $base_path = '/assets/img/public/content/about/educational_background';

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
                    'content_title'         => $validated['content_title'],
                    'content_data'          => $validated['content_data'],
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => $file_path,
                    'content_status'        => $validated['content_status'],
                ];

                break;
            }
            case 'awards-certifications':
            {
                $record = About_awards_certifications_model::findOrFail($id);

                $rules = [
                    'file'                  => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
                    'content_status'        => ['required']
                ];

                $validated = $request->validate($rules);

                // Keep existing file details
                $complete_file_name = $record->complete_file_name;
                $file_path          = $record->file_path;

                // If new file is uploaded
                if ($request->hasFile('file')) {
                    $file = $request->file('file');

                    $complete_file_name = $file->getClientOriginalName();

                    $base_path = '/assets/img/public/content/about/awards_certifications';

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
                    'complete_file_name'    => $complete_file_name,
                    'file_path'             => $file_path,
                    'content_status'        => $validated['content_status'],
                ];

                break;
            }
        }

        $record->update($validateData);

        return redirect('/admin/about')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $about_type, string $id)
    {
        switch($about_type)
        {
            case 'header':
            {
                $record = Resume_header_model::findOrFail($id);
                break;
            }
            case 'body':
            {
                $record = Resume_body_model::findOrFail($id);
                break;
            }
            case 'hobbies-interests':
            {
                $record = About_hobbies_interests_model::findOrFail($id);
                break;
            }
            case 'educational-background':
            {
                $record = About_educational_background_model::findOrFail($id);
                break;
            }
            case 'awards-certifications':
            {
                $record = About_awards_certifications_model::findOrFail($id);
                break;
            }
        }

        $record->update([ 'is_deleted' => 1 ]);

        return redirect('/admin/about')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Validate the content type if it is not equal to URL.
     */
    private function validateHref($type)
    {
        switch($type)
        {
            case 'category-mail': return 'mailto:';
            case 'category-phone': return 'tel:';
            case 'category-url': return '';
        }
    }

    /**
     * Validate the content type if it is equal to URL.
     */
    private function validateTarget($type)
    {
        switch($type)
        {
            case 'category-url': return 'target="_blank"';
            default: return '';
        }
    }
}