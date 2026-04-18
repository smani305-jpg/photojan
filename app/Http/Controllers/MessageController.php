<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MessageController extends Controller
{
    /**
     * Display a listing of conversations.
     */
    public function index()
    {
        $userId = auth()->id();

        // Fetch unique users the current user has chatted with
        $conversations = User::whereIn('id', function($query) use ($userId) {
                $query->select('sender_id')
                    ->from('messages')
                    ->where('receiver_id', $userId)
                    ->union(
                        DB::table('messages')
                            ->select('receiver_id')
                            ->where('sender_id', $userId)
                    );
            })
            ->with(['receivedMessages' => function($q) use ($userId) {
                $q->where('sender_id', $userId)->latest();
            }, 'sentMessages' => function($q) use ($userId) {
                $q->where('receiver_id', $userId)->latest();
            }])
            ->get()
            ->map(function($user) use ($userId) {
                // Get the latest message for this conversation
                $latestSent = $user->sentMessages->first();
                $latestReceived = $user->receivedMessages->first();
                
                $user->latest_message = collect([$latestSent, $latestReceived])
                    ->filter()
                    ->sortByDesc('created_at')
                    ->first();
                    
                return $user;
            })
            ->sortByDesc(function($user) {
                return $user->latest_message ? $user->latest_message->created_at : 0;
            });

        return view('messages.index', compact('conversations'));
    }

    /**
     * Display the conversation with a specific user.
     */
    public function show(User $user)
    {
        $userId = auth()->id();

        $messages = Message::where(function($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })
            ->orWhere(function($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('messages.index', [
            'conversations' => $this->getConversations(), // Re-use index logic
            'activeConversation' => $user,
            'messages' => $messages
        ]);
    }

    /**
     * Store a newly created message.
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'content' => 'required|string',
            'booking_date' => 'nullable|date|after_or_equal:today',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $request->receiver_id,
            'content' => $request->content,
            'booking_date' => $request->booking_date,
        ]);

        return redirect()->route('messages.show', $request->receiver_id)
            ->with('success', 'Message sent successfully!');
    }

    /**
     * Search for users to start a new conversation.
     */
    public function searchUsers(Request $request)
    {
        $search = $request->get('q');
        $users = User::where('id', '!=', auth()->id())
            ->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get()
            ->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'avatar' => $user->hasMedia('avatar') ? $user->getFirstMediaUrl('avatar') : "https://ui-avatars.com/api/?name=".urlencode($user->name)."&background=random",
                ];
            });

        return response()->json($users);
    }

    /**
     * Helper to get conversations (DRY)
     */

    protected function getConversations()
    {
        $userId = auth()->id();
        return User::whereIn('id', function($query) use ($userId) {
                $query->select('sender_id')
                    ->from('messages')
                    ->where('receiver_id', $userId)
                    ->union(
                        DB::table('messages')
                            ->select('receiver_id')
                            ->where('sender_id', $userId)
                    );
            })
            ->get()
            ->map(function($user) use ($userId) {
                $latestSent = Message::where('sender_id', $userId)->where('receiver_id', $user->id)->latest()->first();
                $latestReceived = Message::where('sender_id', $user->id)->where('receiver_id', $userId)->latest()->first();
                
                $user->latest_message = collect([$latestSent, $latestReceived])
                    ->filter()
                    ->sortByDesc('created_at')
                    ->first();
                    
                $user->unread_count = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return $user;
            })
            ->sortByDesc(function($user) {
                return $user->latest_message ? $user->latest_message->created_at : 0;
            });
    }
}
