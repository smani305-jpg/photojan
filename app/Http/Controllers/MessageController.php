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
        return view('messages.index', [
            'conversations' => $this->getConversations()
        ]);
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
        
        // Get unique IDs of people the user has exchanged messages with
        $userIds = DB::table('messages')
            ->where('sender_id', $userId)
            ->select('receiver_id as user_id')
            ->union(
                DB::table('messages')
                    ->where('receiver_id', $userId)
                    ->select('sender_id as user_id')
            )
            ->pluck('user_id');

        return User::whereIn('id', $userIds)
            ->get()
            ->map(function($user) use ($userId) {
                // Fetch the absolute latest message between these two users
                $user->latest_message = Message::where(function($q) use ($userId, $user) {
                        $q->where('sender_id', $userId)->where('receiver_id', $user->id);
                    })
                    ->orWhere(function($q) use ($userId, $user) {
                        $q->where('sender_id', $user->id)->where('receiver_id', $userId);
                    })
                    ->latest()
                    ->first();
                    
                $user->unread_count = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return $user;
            })
            ->sortByDesc(function($user) {
                return $user->latest_message ? $user->latest_message->created_at : 0;
            })
            ->values(); // Reset keys for clean iteration
    }
}
