<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Inertia\Inertia;
use Inertia\Response;

class MessageController extends Controller
{
    /**
     * Show the private inbox, newest message first.
     */
    public function index(): Response
    {
        return Inertia::render('Messages/Inbox', [
            'messages' => Message::query()->latest()->latest('id')->get(),
        ]);
    }

    /**
     * Save a message sent from the public contact form.
     */
    public function store(ContactMessageRequest $request): JsonResponse
    {
        Message::create($request->validated());

        return response()->json(['message' => 'Thank you! Your message was sent.'], 201);
    }

    /**
     * Mark one message as read.
     */
    public function markRead(Message $message): JsonResponse
    {
        // Keep the first read time if the owner marks it twice.
        if ($message->read_at === null) {
            $message->forceFill(['read_at' => now()])->save();
        }

        return response()->json($message);
    }
}
