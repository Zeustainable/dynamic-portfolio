<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contact_page_model;
use App\Models\Resume_header_model;

class Contact_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact = Contact_page_model::all();
        
        return view('/admin/contact', [
            'title'     => 'Contact',
            'active'    => 'admin_contact',
            'contact'   => $contact
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'contact_name'        => ['required'],
            'contact_description' => ['required'],
            'contact_url'         => ['required'],
            'file'              => ['required', 'file', 'mimes:jpg,jpeg,png,pdf,JPG,JPEG,PNG,PDF', 'max:102400'],
            'content_status'      => ['required']
        ];

        $validated = $request->validate($rules);

        // Handle file upload
        $file = $request->file('file');

        // Generate metadata
        $complete_file_name = $file->getClientOriginalName();
        $file_name          = pathinfo($complete_file_name, PATHINFO_FILENAME);
        $file_type          = $file->getClientOriginalExtension();

        // Correct target path (inside /public)
        $file_path = '/assets/img/public/content/contact';

        // Ensure the folder exists
        if (!file_exists(public_path($file_path))) {
            mkdir(public_path($file_path), 0777, true);
        }

        // Move file directly into public/assets/img/public/content/contact
        $file->move(public_path($file_path), $complete_file_name);

        // Save to DB
        Contact_page_model::create([
            'contact_name'        => $validated['contact_name'],
            'contact_description' => $validated['contact_description'],
            'contact_url'         => $validated['contact_url'],
            'complete_file_name'  => $complete_file_name,
            'file_name'           => $file_name,
            'file_type'           => $file_type,
            'file_path'           => "{$file_path}/{$complete_file_name}",
            'content_status'      => $validated['content_status'],
        ]);

        return redirect('/admin/contact')->with('success', 'New Data Has Been Added!');
    }

    /**
     * Display the specified resource.
     */
    public function show()
    {
        $contact = Contact_page_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        $location = Resume_header_model::all();

        return view('/home/contact', [
            'title'     => 'Contact',
            'active'    => 'contact',
            'contact'   => $contact,
            'location'  => $location
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Contact_page_model::findOrFail($id);

        return view('/admin/edit_form', [
            'title'     => 'Edit Contact Page',
            'active'    => 'admin_contact',
            'data'      => $data
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}