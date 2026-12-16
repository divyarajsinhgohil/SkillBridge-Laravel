<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
class SkillController extends Controller
{
    public function index(Request $request){$skills=Skill::with(['user','category'])->when($request->q,fn($q,$v)=>$q->where('title','like','%'.$v.'%'))->latest()->paginate(12)->withQueryString();return view('admin.skills.index',compact('skills'));}
    public function edit(Skill $skill){return view('admin.skills.edit',compact('skill'));}
    public function update(Request $request,Skill $skill){$data=$request->validate(['title'=>'required|max:150','short_description'=>'required|max:240','description'=>'required|max:3000','is_active'=>'nullable']);$data['is_active']=$request->boolean('is_active');$skill->update($data);return redirect()->route('admin.skills.index')->with('success','Skill updated.');}
    public function destroy(Skill $skill){$skill->delete();return back()->with('success','Skill deleted.');}
}
