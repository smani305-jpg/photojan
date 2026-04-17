<x-social-layout>
    <div class="w-full max-w-6xl mx-auto h-[calc(100vh-4rem)] flex overflow-hidden bg-white rounded-3xl shadow-2xl border border-gray-100 my-4">
        
        <!-- Sidebar: Conversations List -->
        <div class="w-full md:w-80 lg:w-96 flex flex-col border-r border-gray-100 bg-gray-50/50">
            <div class="p-6 border-b border-gray-100 bg-white">
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Messages</h2>
                <div class="mt-4 relative">
                    <input type="text" placeholder="Search conversations..." 
                           class="w-full pl-10 pr-4 py-2 bg-gray-100 border-0 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 transition">
                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto">
                @forelse($conversations as $conversation)
                    <a href="{{ route('messages.show', $conversation->id) }}" 
                       class="flex items-center p-4 hover:bg-white transition relative {{ isset($activeConversation) && $activeConversation->id === $conversation->id ? 'bg-white border-r-4 border-indigo-600' : '' }}">
                        <div class="relative">
                            <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-100 to-purple-100 overflow-hidden shadow-sm">
                                @if($conversation->hasMedia('avatar'))
                                    <img src="{{ $conversation->getFirstMediaUrl('avatar') }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-indigo-600 font-bold text-xl uppercase">
                                        {{ substr($conversation->name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                            @if($conversation->unread_count > 0)
                                <span class="absolute -top-1 -right-1 w-5 h-5 bg-indigo-600 text-white text-[10px] font-bold rounded-full border-2 border-white flex items-center justify-center">
                                    {{ $conversation->unread_count }}
                                </span>
                            @endif
                        </div>
                        <div class="ml-4 flex-1 min-w-0">
                            <div class="flex justify-between items-baseline">
                                <h4 class="text-sm font-extrabold text-gray-900 truncate">{{ $conversation->name }}</h4>
                                <span class="text-[10px] font-bold text-gray-400 uppercase">
                                    {{ $conversation->latest_message ? $conversation->latest_message->created_at->diffForHumans(null, true) : '' }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-500 truncate mt-0.5">
                                @if($conversation->latest_message && $conversation->latest_message->sender_id === auth()->id())
                                    <span class="font-bold text-indigo-400">You:</span>
                                @endif
                                {{ $conversation->latest_message ? $conversation->latest_message->content : 'Start a conversation' }}
                            </p>
                        </div>
                    </a>
                @empty
                    <div class="p-10 text-center">
                        <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4 text-gray-400">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                        </div>
                        <p class="text-sm font-bold text-gray-400">No messages yet</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Main Chat Area -->
        <div class="flex-1 flex flex-col bg-white overflow-hidden relative">
            @if(isset($activeConversation))
                <!-- Chat Header -->
                <div class="p-6 border-b border-gray-100 flex items-center justify-between shadow-sm z-10">
                    <div class="flex items-center">
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 overflow-hidden">
                            @if($activeConversation->hasMedia('avatar'))
                                <img src="{{ $activeConversation->getFirstMediaUrl('avatar') }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-indigo-600 font-bold text-lg uppercase">
                                    {{ substr($activeConversation->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-extrabold text-gray-900 tracking-tight">{{ $activeConversation->name }}</h3>
                            <span class="text-xs font-bold text-green-500 uppercase tracking-widest">Active Now</span>
                        </div>
                    </div>
                    <div class="flex space-x-3">
                        <button class="p-2.5 bg-gray-50 text-gray-400 rounded-xl hover:bg-gray-100 transition shadow-sm">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </button>
                    </div>
                </div>

                <!-- Messages Feed -->
                <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] bg-fixed" id="messageFeed">
                    @foreach($messages as $message)
                        <div class="flex {{ $message->sender_id === auth()->id() ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[70%] group">
                                @if($message->booking_date)
                                    <!-- Booking Inquiry Layout -->
                                    <div class="mb-2 p-4 bg-indigo-50 border-2 border-indigo-100 rounded-[2rem] shadow-sm overflow-hidden flex items-center space-x-4">
                                        <div class="w-12 h-12 bg-white rounded-2xl flex flex-col items-center justify-center shadow-sm border border-indigo-100">
                                            <span class="text-[10px] font-black text-indigo-600 uppercase">{{ $message->booking_date->format('M') }}</span>
                                            <span class="text-lg font-black text-gray-900 leading-none">{{ $message->booking_date->format('d') }}</span>
                                        </div>
                                        <div>
                                            <span class="block text-[10px] font-black text-indigo-400 uppercase tracking-widest">Inquiry Date</span>
                                            <span class="text-sm font-extrabold text-gray-900">Check Availability</span>
                                        </div>
                                    </div>
                                @endif
                                
                                <div class="relative px-5 py-3.5 rounded-[1.8rem] shadow-sm 
                                    {{ $message->sender_id === auth()->id() 
                                        ? 'bg-gradient-to-br from-indigo-600 to-purple-600 text-white rounded-tr-none' 
                                        : 'bg-white border border-gray-100 text-gray-800 rounded-tl-none' }}">
                                    <p class="text-sm font-medium leading-relaxed">{{ $message->content }}</p>
                                    <span class="block text-[9px] font-bold mt-1 opacity-60 uppercase tracking-tighter text-right">
                                        {{ $message->created_at->format('h:i A') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Message Input -->
                <div class="p-6 border-t border-gray-100 bg-white">
                    <form action="{{ route('messages.store') }}" method="POST" class="flex items-center space-x-4">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $activeConversation->id }}">
                        
                        <div class="flex-1 relative">
                            <input type="text" name="content" required placeholder="Type your message..." 
                                   class="w-full px-6 py-3.5 bg-gray-50 border-gray-100 rounded-2xl text-sm font-medium focus:ring-2 focus:ring-indigo-500 focus:bg-white transition-all shadow-inner">
                        </div>
                        
                        <button type="submit" style="background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);"
                                class="p-3.5 text-white rounded-2xl shadow-xl hover:shadow-indigo-200 transition-all active:scale-95 group focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="w-6 h-6 transform rotate-90 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                        </button>
                    </form>
                </div>
            @else
                <!-- Empty State -->
                <div class="flex-1 flex flex-col items-center justify-center p-12 text-center bg-gray-50/30">
                    <div class="w-32 h-32 bg-white rounded-[3rem] shadow-2xl flex items-center justify-center text-indigo-600 mb-8 border border-gray-100 animate-bounce">
                        <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-3xl font-black text-gray-900 tracking-tight mb-4">Your Conversations</h3>
                    <p class="text-gray-500 max-w-xs mx-auto font-medium leading-relaxed">Select a photographer or customer from the list to start discussing your next project.</p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Auto-scroll to bottom of chat
        const feed = document.getElementById('messageFeed');
        if (feed) {
            feed.scrollTop = feed.scrollHeight;
        }
    </script>
</x-social-layout>
