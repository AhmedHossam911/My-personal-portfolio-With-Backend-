<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::orderByDesc('created_at');

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(10);
        return view('dashboard.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        return view('dashboard.messages.show', compact('message'));
    }

    public function markUnread(Message $message)
    {
        $message->update(['is_read' => false]);
        return redirect()->route('dashboard.messages.index')->with('success', 'Message marked as unread.');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('dashboard.messages.index')->with('success', 'Message deleted.');
    }
}
