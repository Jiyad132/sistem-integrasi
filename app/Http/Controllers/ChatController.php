<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Http\Requests\ChatMessageRequest;
use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        return view('chat.index', ['users' => $this->contacts($request->user())]);
    }

    public function show(Request $request, User $user): View
    {
        $auth = $request->user();
        $messages = Chat::with(['sender', 'receiver'])
            ->where(fn ($query) => $query->where('sender_id', $auth->id)->where('receiver_id', $user->id))
            ->orWhere(fn ($query) => $query->where('sender_id', $user->id)->where('receiver_id', $auth->id))
            ->oldest()
            ->get();

        return view('chat.show', ['users' => $this->contacts($auth), 'contact' => $user, 'messages' => $messages]);
    }

    public function store(ChatMessageRequest $request, User $user): RedirectResponse
    {
        $chat = Chat::create(['sender_id' => $request->user()->id, 'receiver_id' => $user->id, 'message' => $request->message]);
        broadcast(new MessageSent($chat))->toOthers();

        return back();
    }

    private function contacts(User $user)
    {
        return User::whereKeyNot($user->id)->orderBy('name')->get();
    }
}
