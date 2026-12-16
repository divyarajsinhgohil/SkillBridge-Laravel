<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Skill;
use App\Models\SkillRequest;
use App\Models\User;
class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats=['users'=>User::count(),'skills'=>Skill::where('is_active',true)->count(),'pending_skills'=>Skill::where('is_active',false)->count(),'categories'=>Category::count(),'pending'=>SkillRequest::where('status','pending')->count()];
        $latestUsers=User::latest()->take(6)->get(); $latestSkills=Skill::with(['user','category'])->latest()->take(6)->get();
        return view('admin.dashboard',compact('stats','latestUsers','latestSkills'));
    }
}
