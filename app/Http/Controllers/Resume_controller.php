<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Resume_body_model;
use App\Models\Resume_header_model;

class Resume_controller extends Controller
{
    // ======== Display a listing of the resource ======== //
    public function index() {
        //
    }

    // ======== Show the form for creating a new resource ======== //
    public function create() {
        //
    }

    // ======== Store a newly created resource in storage ======== //
    public function store(Request $request, string $resume_type) {
        if($resume_type == 'header'){
            $rules = [
                'content_category' => ['required'],
                'content_status'   => ['required'],
                'content_title'   => ['required'],
                'content_url'   => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            // Save to database
            Resume_header_model::create($validateData);
        } else if($resume_type == 'body'){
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
        }

        return redirect('/admin/about')->with('success', 'New Data Has Been Added!');
    }

    // ======== Display all the resource in admin page ======== //
    public function view() {
        $resume_header = Resume_header_model::all();
        $resume_body = Resume_body_model::all();
        return view('/admin/about', [
            'title' => 'About',
            'active' => 'admin_about',
            'resume_header' => $resume_header,
            'resume_body' => $resume_body
        ]);
    }

    // ======== Display all the resource in public page ======== //
    public function view_resume_public() {
        $resume_header = Resume_header_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();

        $resume_body = Resume_body_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/about/resume', [
            'title' => 'Resume',
            'active' => 'about',
            'resume_header' => $resume_header,
            'resume_body' => $resume_body
        ]);
    }

    // ======== Display the specified resource ======== //
    public function show(string $resume_type, string $id) {
        if($resume_type == 'header'){
            $data = Resume_header_model::findOrFail($id);
            return view('/admin/edit_form', [
                'title' => 'Edit Resume Header',
                'active' => 'admin_about',
                'page_type' => $resume_type,
                'data' => $data
            ]);
        } else if($resume_type == 'body'){
            $data = Resume_body_model::findOrFail($id);
            return view('/admin/edit_form', [
                'title' => 'Edit Resume Body',
                'active' => 'admin_about',
                'page_type' => $resume_type,
                'data' => $data
            ]);
        }
    }

    // ======== Show the form for editing the specified resource ======== //
    public function edit(string $id) {
        //
    }

    // ======== Update the specified resource in storage ======== //
    public function update(Request $request, string $resume_type, string $id) {
        if($resume_type == 'header') {
            $rules = [
                'content_category' => ['required'],
                'content_title'      => ['required'],
                'content_url'     => ['required'],
                'content_status'   => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            $record = Resume_header_model::findOrFail($id);
            $record->update($validateData);
        } else if($resume_type == 'body') {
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

            $record = Resume_body_model::findOrFail($id);
            $record->update($validateData);
        }

        return redirect('/admin/about')->with('success', 'Data Has Been Updated!');
    }

    // ======== Remove the specified resource from storage ======== //
    public function destroy(string $resume_type, string $id) {
        if($resume_type == 'header'){
            $record = Resume_header_model::findOrFail($id);
            $record->update([
                'is_deleted' => 1
            ]);
        } else if($resume_type == 'body'){
            $record = Resume_body_model::findOrFail($id);
            $record->update([
                'is_deleted' => 1
            ]);
        }

        return redirect('/admin/about')->with('success', 'Data has been deleted!');
    }
}
