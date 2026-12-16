<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller
{
    public function edit() { return view('profile.edit',['user'=>auth()->user()]); }
    public function update(Request $request)
    {
        $user=auth()->user(); $data=$request->validate(['name'=>'required|string|max:100','email'=>'required|email|max:150|unique:users,email,'.$user->id,'bio'=>'nullable|string|max:1000','location'=>'nullable|string|max:120','avatar'=>'nullable|url|max:500']); $user->update($data); return back()->with('success','Profile updated successfully.');
    }
    public function password(Request $request)
    {
        $data=$request->validate(['current_password'=>'required','password'=>'required|confirmed|min:8']); if(!Hash::check($data['current_password'],auth()->user()->password)) return back()->withErrors(['current_password'=>'Current password is incorrect.']); auth()->user()->update(['password'=>$data['password']]); return back()->with('success','Password changed successfully.');
    }
}
