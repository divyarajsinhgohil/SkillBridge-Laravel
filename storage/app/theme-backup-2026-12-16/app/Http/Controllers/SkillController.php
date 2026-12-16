<?php
namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class SkillController extends Controller
{
    public function index(Request $request)
    {
        $query = Skill::with(['user','category'])->where('is_active', true);
        if ($request->filled('q')) $query->where(fn($q)=>$q->where('title','like','%'.$request->q.'%')->orWhere('short_description','like','%'.$request->q.'%'));
        if ($request->filled('category')) $query->where('category_id',$request->category);
        if ($request->filled('mode')) $query->where('mode',$request->mode);
        if ($request->filled('level')) $query->where('level',$request->level);
        if ($request->filled('location')) $query->where('location','like','%'.$request->location.'%');
        if ($request->filled('sort') && $request->sort === 'popular') $query->withCount('requests')->orderByDesc('requests_count');
        elseif ($request->filled('sort') && $request->sort === 'rating') $query->withAvg('reviews','rating')->orderByDesc('reviews_avg_rating');
        else $query->latest();
        $skills = $query->paginate(9)->withQueryString();
        $categories = Category::where('is_active',true)->orderBy('name')->get();
        return view('skills.index', compact('skills','categories'));
    }
    public function show(Skill $skill)
    {
        abort_unless($skill->is_active || auth()->id()===$skill->user_id, 404);
        $skill->load(['user','category','reviews.reviewer']);
        $skill->loadAvg('reviews', 'rating');
        $availableSlots = \App\Models\AvailabilitySlot::where('user_id',$skill->user_id)->where('is_available',true)->where('starts_at','>',now())->whereDoesntHave('booking',fn($q)=>$q->whereIn('status',['pending','confirmed']))->orderBy('starts_at')->take(8)->get();
        $related = Skill::where('category_id',$skill->category_id)->where('id','!=',$skill->id)->where('is_active',true)->with('user')->latest()->take(3)->get();
        return view('skills.show', compact('skill','related','availableSlots'));
    }
    public function create() { $categories = Category::where('is_active',true)->orderBy('name')->get(); return view('skills.create',compact('categories')); }
    public function store(Request $request)
    {
        $data = $request->validate(['title'=>'required|string|max:150','category_id'=>'required|exists:categories,id','short_description'=>'required|string|max:240','description'=>'required|string|max:3000','level'=>'required|in:Beginner,Intermediate,Advanced','mode'=>'required|in:Online,In person,Both','location'=>'nullable|string|max:120','image'=>'nullable|url|max:500']);
        $data['user_id']=auth()->id(); $data['slug']=Str::slug($data['title']).'-'.Str::lower(Str::random(6)); $data['is_active']=false;
        Skill::create($data); return redirect()->route('dashboard')->with('success','Your skill was submitted and is awaiting admin approval.');
    }
    public function destroy(Skill $skill)
    {
        abort_unless($skill->user_id===auth()->id(),403); $skill->delete(); return back()->with('success','Skill removed from your profile.');
    }
}
