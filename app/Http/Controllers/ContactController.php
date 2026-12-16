<?php
namespace App\Http\Controllers;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
class ContactController extends Controller
{
    public function show(){return view('client.contact');}
    public function store(Request $request){$data=$request->validate(['name'=>'required|max:100','email'=>'required|email|max:150','subject'=>'required|max:180','message'=>'required|max:2000']);ContactMessage::create($data);return back()->with('success','Thanks! Your message has been sent to the SkillBridge team.');}
}
