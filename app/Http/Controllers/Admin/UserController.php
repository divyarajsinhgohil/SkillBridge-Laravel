<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
class UserController extends Controller
{
    public function index(Request $request){$users=User::when($request->q,fn($q,$v)=>$q->where('name','like','%'.$v.'%')->orWhere('email','like','%'.$v.'%'))->latest()->paginate(12)->withQueryString();return view('admin.users.index',compact('users'));}
    public function create(){return view('admin.users.create');}
    public function store(Request $request){$data=$request->validate(['name'=>'required|max:100','email'=>'required|email|unique:users','password'=>'required|min:8|confirmed','role'=>'required|in:user,admin','location'=>'nullable|max:120']);User::create($data);return redirect()->route('admin.users.index')->with('success','User created.');}
    public function edit(User $user){return view('admin.users.edit',compact('user'));}
    public function update(Request $request,User $user){$data=$request->validate(['name'=>'required|max:100','email'=>'required|email|unique:users,email,'.$user->id,'password'=>'nullable|min:8|confirmed','role'=>'required|in:user,admin','location'=>'nullable|max:120']);if(blank($data['password']??null))unset($data['password']);$user->update($data);return redirect()->route('admin.users.index')->with('success','User updated.');}
    public function destroy(User $user){if($user->id===auth()->id())return back()->with('error','You cannot delete your own admin account.');$user->delete();return back()->with('success','User deleted.');}
}
