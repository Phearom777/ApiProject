<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Logos;
use Illuminate\Http\Request;

class LogoController extends Controller
{
    public function index(){
        $logos = Logos::orderBy('id', 'desc')->get();
        return view('backend.Logo.index', compact('logos'));
    }
    public function create(){
        return view('backend.Logo.create');
    }
    public function store(Request $request){
        $request->validate([
            'logo' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        if ($request->hasFile('logo')) {
            $filename = date('y-m-d_h-i-s') . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move('uploads/logo', $filename);
            $logo['logo'] = url('uploads/logo/' . $filename);
        }

        $result = Logos::create($logo);
        if ($result) {
            return redirect()->route('logo.create')->with('success', 'Logo created successfully.');
        } else {
            return redirect()->route('logo.create')->with('error', 'Failed to create logo.');
        }
    }

    public function edit($id)
    {
        $logo = Logos::where('id', $id)->first();
        return view('backend.Logo.edit', compact('logo'));
    }
    public function update(Request $request)
    {
        $id = $request->id;
        if ($request->hasFile('logo')) {
            $filename = date('y-m-d_h-i-s') . '_' . $request->file('logo')->getClientOriginalName();
            $request->file('logo')->move('uploads/logo', $filename);
            $logo['logo'] = url('uploads/logo/' . $filename);
        } else {
            $logo['logo'] = $request->img_logo; // If no new file is uploaded, keep the existing logo
        }

        $result = Logos::where('id', $id)->update($logo);
        if ($result) {
            return redirect()->route('logo.index')->with('success', 'Logo updated successfully.');
        } else {
            return redirect()->route('logo.index')->with('error', 'Failed to update logo.');
        }
    }
    public function destroy(Request $request)
    {
        $id = $request->logo_id;
        $delete = Logos::where('id', $id)->delete();
        if ($delete) {
            return redirect()->route('logo.index')->with('success', 'Logo deleted successfully.');
        } else {
            return redirect()->route('logo.index')->with('error', 'Failed to delete Logo.');
        }
        
    }
}
