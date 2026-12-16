<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class CategoryController extends Controller
{
    public function index(){ $categories=Category::withCount('skills')->orderBy('name')->paginate(12);return view('admin.categories.index',compact('categories')); }
    public function create(){return view('admin.categories.create');}
    public function store(Request $request){$data=$request->validate(['name'=>'required|max:100|unique:categories,name','icon'=>'required|max:20','description'=>'nullable|max:300','is_active'=>'nullable']);$data['slug']=Str::slug($data['name']);$data['is_active']=$request->boolean('is_active');Category::create($data);return redirect()->route('admin.categories.index')->with('success','Category created.');}
    public function edit(Category $category){return view('admin.categories.edit',compact('category'));}
    public function update(Request $request,Category $category){$data=$request->validate(['name'=>'required|max:100|unique:categories,name,'.$category->id,'icon'=>'required|max:20','description'=>'nullable|max:300','is_active'=>'nullable']);$data['slug']=Str::slug($data['name']);$data['is_active']=$request->boolean('is_active');$category->update($data);return redirect()->route('admin.categories.index')->with('success','Category updated.');}
    public function destroy(Category $category){if($category->skills()->exists())return back()->with('error','Remove or move the skills in this category first.');$category->delete();return back()->with('success','Category deleted.');}
}
