<?php

namespace App\Http\Controllers;

use App\Models\SkillRequest;
use Illuminate\Http\Request;

class MySpaceController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Requests sent by logged-in user
        $sentRequests = SkillRequest::with([
            'skill',
            'owner'
        ])
        ->where('requester_id', $user->id)
        ->latest()
        ->get();

        // Requests received by logged-in user
        $receivedRequests = SkillRequest::with([
            'skill',
            'requester'
        ])
        ->where('owner_id', $user->id)
        ->latest()
        ->get();

        $pendingReceived = $receivedRequests
            ->where('status', 'pending')
            ->count();

        $acceptedSent = $sentRequests
            ->where('status', 'accepted')
            ->count();

        $completedSent = $sentRequests
            ->where('status', 'completed')
            ->count();

        return view('client.my-space', compact(
            'sentRequests',
            'receivedRequests',
            'pendingReceived',
            'acceptedSent',
            'completedSent'
        ));
    }
}
