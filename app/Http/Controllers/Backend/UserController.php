<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Corrected import for Auth facade
use Laravel\Socialite\Facades\Socialite;


class UserController extends Controller
{
    public function Dashboard(){
        if(Auth::user()->is_admin == '0'){
            return redirect('/');
        }else{
            return view('backend.dashboard');
        }
    }
    public function signup()
    {
        return view('backend.register');
    }
    public function signin()
    {
        return view('backend.login');
    }
    
    public function signupSubmit(Request $request){
        $input=$request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required',
        ]);
        if($request->hasFile('profile')){
            $file=$request->file('profile');
            $fileName =  $file->getClientOriginalName();
            $file->move(public_path('uploads'), $fileName);
            $input['profile']=url('uploads/'. $fileName);

        }
        $result=User::create($input);
        if($result){
            return redirect()->route('login')->with('success', 'User created successfully. Please login to continue.');
        } else {
            return redirect()->back()->with('error', 'User creation failed. Please try again.');
        }
    }

    public function signinSubmit(Request $request)
    {
        $name_email = $request->input('name_email');
        $password = $request->input('password');
        if(Auth::attempt(['email' => $name_email, 'password' => $password]) || Auth::attempt(['name' => $name_email, 'password' => $password])){
            if(Auth::user()->is_admin == '1'){
                return redirect('/dashboard')->with('success', 'Login successful.');
            }else{
                return redirect('/')->with('success', 'Login successful.');
            }
        }else {
            return redirect()->back()->with('error', 'Invalid credentials. Please try again.');
        }
    }

    // sign in with google
 

    public function LogOut()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'You have been logged out successfully.');
    }
    public function index()
    {
        $users = User::orderBy('id', 'DESC')->get();
        return view('backend.User.index', compact('users'));
    }
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('backend.User.edit', compact('user'));
    }
    public function update(Request $request){
        $data=$request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $request->id,
            'is_admin' => 'required|boolean',
        ]);

        $id = $request->id;
        
        if ($request->hasFile('profile')) {
        $filename = date('y-m-d_H-i-s') . '_' . $request->file('profile')->getClientOriginalName();
        $request->file('profile')->move('uploads/profile', $filename);
        $data['profile'] = url('uploads/profile/' . $filename); // Add to $data array
        } else {
            $data['profile'] = $request->img_profile; // Retain existing profile image
        }


        $result = User::where('id', $id)->update($data);
        if ($result) {
            return redirect()->route('user.index')->with('success', 'User updated successfully.');
        } else {
            return redirect()->route('user.index')->with('error', 'Failed to update user.');
        }
    }
}