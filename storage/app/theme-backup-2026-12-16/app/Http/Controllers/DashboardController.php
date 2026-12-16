<?php
namespace App\Http\Controllers;
use App\Models\Skill;
class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $mySkills = $user->skills()->with('category')->latest()->get();
        $received = $user->requestsReceived()->with(['skill','requester'])->latest()->take(5)->get();
        $sent = $user->requestsMade()->with(['skill','owner'])->latest()->take(5)->get();
        return view('client.dashboard', compact('user','mySkills','received','sent'));
    }
}
