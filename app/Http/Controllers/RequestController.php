<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillRequest;
use App\Notifications\SkillRequestNotification;
use Illuminate\Http\Request;

class RequestController extends Controller
{
    public function store(Request $request, Skill $skill)
    {
        abort_unless($skill->is_active, 404);

        abort_if(
            $skill->user_id === auth()->id(),
            422,
            'You cannot request your own skill.'
        );

        $data = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $exists = SkillRequest::where('skill_id', $skill->id)
            ->where('requester_id', auth()->id())
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();

        if ($exists) {
            return back()->with(
                'error',
                'You already have an active request for this skill.'
            );
        }

        $skillRequest = SkillRequest::create([
            'skill_id' => $skill->id,
            'requester_id' => auth()->id(),
            'owner_id' => $skill->user_id,
            'message' => $data['message'],
            'status' => 'pending',
        ]);

        // Notify skill owner
        $skill->user->notify(
            new SkillRequestNotification(
                $skillRequest,
                'request_received'
            )
        );

        return back()->with(
            'success',
            'Request sent. The skill owner can now respond.'
        );
    }

    public function update(
        Request $request,
        SkillRequest $skillRequest
    ) {
        abort_unless(
            $skillRequest->owner_id === auth()->id(),
            403
        );

        $data = $request->validate([
            'status' => 'required|in:accepted,rejected,completed',
        ]);

        $skillRequest->update([
            'status' => $data['status'],
        ]);

        // Notify requester
        $notificationType = match ($data['status']) {
            'accepted' => 'request_accepted',
            'rejected' => 'request_rejected',
            'completed' => 'request_completed',
        };

        $skillRequest->requester->notify(
            new SkillRequestNotification(
                $skillRequest,
                $notificationType
            )
        );

        return back()->with(
            'success',
            'Request status updated.'
        );
    }
}