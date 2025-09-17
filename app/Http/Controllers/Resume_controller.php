<?php

namespace App\Http\Controllers;

use App\Models\Resume_model;
use Illuminate\Http\Request;

class Resume_controller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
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
        Resume_model::create($validateData);

        return redirect('/admin/about')->with('success', 'New Data Has Been Added!');
    }

    /**
     * Display all the resource.
     */
    public function view() {
        $data = Resume_model::all();
        return view('/admin/about', [
            'title' => 'About',
            'active' => 'admin_about',
            'data' => $data
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id) {
        $editData = Resume_model::where('id', $id)->first();
        return view('/admin/edit_resume', [
            'title' => 'About',
            'active' => 'admin_about',
            'data' => $editData
        ]);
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
    public function update(Request $request, string $id) {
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

        $record = Resume_model::findOrFail($id);
        $record->update($validateData);

        return redirect('/admin/about')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) {
        $record = Resume_model::findOrFail($id);
        $record->update([
            'is_deleted' => 1
        ]);

        return redirect('/admin/about')->with('success', 'Data has been deleted!');
    }
}
