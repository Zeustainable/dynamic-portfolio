<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Home_hero_model;

class Home_controller extends Controller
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
    public function store(Request $request, string $home_type) {
        if($home_type == 'hero'){
            $rules = [
                'applicant_name'        => ['required'],
                'applicant_position'    => ['required'],
                'content_data'          => ['required'],
                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            // Save to database
            Home_hero_model::create($validateData);
        } else if($home_type == 'body'){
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
            Home_hero_model::create($validateData);
        }

        return redirect('/admin/about')->with('success', 'New Data Has Been Added!');
    }

    // ======== Display all the resource in admin page ======== //
    public function view() {
        $home_hero = Home_hero_model::all();
        return view('/admin/home', [
            'title' => 'Home',
            'active' => 'admin_home',
            'home_hero' => $home_hero
        ]);
    }

    // ======== Display all the resource in public page ======== //
    public function view_home_public() {
        $home_hero = Home_hero_model::where('content_status', 'published')
            ->where('is_deleted', 0)
            ->get();
            
        return view('/home/home', [
            'title' => 'Home',
            'active' => 'home',
            'home_hero' => $home_hero
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $home_type, string $id) {
        if($home_type == 'hero'){
            $data = Home_hero_model::findOrFail($id);
            return view('/admin/edit_home_hero', [
                'title' => 'Edit Home Hero',
                'active' => 'admin_home',
                'data' => $data
            ]);
        } 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $home_type, string $id) {
        if($home_type == 'hero') {
            $rules = [
                'applicant_name'        => ['required'],
                'applicant_position'    => ['required'],
                'content_data'          => ['required'],
                'content_status'        => ['required'],
            ];

            // Validate inputs
            $validateData = $request->validate($rules);

            $record = Home_hero_model::findOrFail($id);
            $record->update($validateData);
        }

        return redirect('/admin/home')->with('success', 'Data Has Been Updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $home_type, string $id) {
        if($home_type == 'hero'){
            $record = Home_hero_model::findOrFail($id);
            $record->update([
                'is_deleted' => 1
            ]);
        }

        return redirect('/admin/home')->with('success', 'Data has been deleted!');
    }
}
