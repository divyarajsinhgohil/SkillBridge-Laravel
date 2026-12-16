<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\SkillRequest;
use Illuminate\Http\Request;
use App\Notifications\MessageNotification;

class ConversationController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $conversations = Conversation::with([
            'userOne',
            'userTwo',
            'skillRequest.skill',
            'messages' => function ($query) {
                $query->latest();
            },
        ])
        ->where(function ($query) use ($userId) {
            $query->where('user_one_id', $userId)
                ->orWhere('user_two_id', $userId);
        })
        ->latest('updated_at')
        ->get();

        return view('client.messages.index', compact('conversations'));
    }

    public function start(SkillRequest $skillRequest)
    {
        abort_unless(
            in_array(auth()->id(), [
                $skillRequest->requester_id,
                $skillRequest->owner_id,
            ]),
            403
        );

        abort_unless(
            $skillRequest->status === 'accepted',
            422,
            'Messaging is available after the request is accepted.'
        );

        $userId = auth()->id();

        $otherUserId = $skillRequest->requester_id === $userId
            ? $skillRequest->owner_id
            : $skillRequest->requester_id;

        $conversation = Conversation::where(
            'skill_request_id',
            $skillRequest->id
        )->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'skill_request_id' => $skillRequest->id,
                'user_one_id' => min($userId, $otherUserId),
                'user_two_id' => max($userId, $otherUserId),
            ]);
        }

        return redirect()->route(
            'messages.show',
            $conversation
        );
    }

    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->load([
            'userOne',
            'userTwo',
            'skillRequest.skill',
        ]);

        Message::where('conversation_id', $conversation->id)
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        $messages = $conversation->messages()
            ->with('sender')
            ->oldest()
            ->get();

        return view(
            'client.messages.show',
            compact('conversation', 'messages')
        );
    }

    public function send(
    Request $request,
    Conversation $conversation
    ) {
        $this->authorizeConversation($conversation);

        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'message' => $data['message'],
        ]);

        $conversation->touch();

        $receiverId = $conversation->user_one_id === auth()->id()
            ? $conversation->user_two_id
            : $conversation->user_one_id;

        $receiver = \App\Models\User::find($receiverId);

        if ($receiver) {
            $receiver->notify(
                new MessageNotification($message)
            );
        }

        return back()->with('success', 'Message sent.');
    }

    private function authorizeConversation(
        Conversation $conversation
    ): void {
        abort_unless(
            in_array(auth()->id(), [
                $conversation->user_one_id,
                $conversation->user_two_id,
            ]),
            403
        );
    }
}