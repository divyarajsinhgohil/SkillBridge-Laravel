<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Skill;
class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->withCount(['skills' => fn ($q) => $q->where('is_active', true)])->orderBy('name')->get();
        $featuredSkills = Skill::forCards()->where('is_active', true)->latest()->take(12)->get();
        $stats = ['skills' => Skill::where('is_active', true)->count(), 'members' => \App\Models\User::where('role','user')->count(), 'categories' => $categories->count()];
        return view('client.home', compact('categories','featuredSkills','stats'));
    }
}
