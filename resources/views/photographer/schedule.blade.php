<x-social-layout>
    <x-slot name="title">Schedule - {{ $photographer->name }}</x-slot>

    <div class="max-w-4xl mx-auto px-6 py-12" x-data="calendar({{ json_encode($bookings) }})">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <h1 class="text-5xl font-black text-gray-900 tracking-tight mb-4">Availability</h1>
            <p class="text-gray-500 font-medium italic text-lg">Manage your bookings and free dates</p>
        </div>

        <!-- Calendar Controls & Month Display -->
        <div class="flex items-center justify-between mb-8 bg-white p-6 rounded-[2rem] border border-gray-100 shadow-sm">
            <button @click="prevMonth" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-gray-50 hover:bg-gray-100 transition text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            </button>
            
            <div class="text-center">
                <h2 class="text-3xl font-black text-gray-900 tracking-tight">
                    <span x-text="monthNames[month]"></span> <span x-text="year" class="text-indigo-600"></span>
                </h2>
            </div>

            <button @click="nextMonth" class="w-12 h-12 flex items-center justify-center rounded-2xl bg-gray-50 hover:bg-gray-100 transition text-gray-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            </button>
        </div>

        @if(session('success'))
            <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 font-bold text-sm text-center">
                {{ session('success') }}
            </div>
        @endif

        <!-- Calendar Grid -->
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
            <div class="grid grid-cols-7 bg-gray-50/50 border-b border-gray-100 p-4">
                <template x-for="day in ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat']">
                    <div class="text-center text-[10px] font-black uppercase tracking-widest text-gray-400" x-text="day"></div>
                </template>
            </div>
            
            <div class="grid grid-cols-7 p-2">
                <template x-for="blankDate in blankDays">
                    <div class="aspect-square bg-gray-50/30 rounded-2xl m-1"></div>
                </template>
                
                <template x-for="(day, index) in daysInMonth" :key="index">
                    <div @click="selectDate(day)" 
                         class="aspect-square m-1 rounded-[1.5rem] p-3 cursor-pointer transition-all duration-300 flex flex-col items-center justify-center relative group"
                         :class="{
                             'bg-emerald-50 hover:bg-emerald-100 border-2 border-transparent hover:border-emerald-200': !isBooked(day),
                             'bg-rose-50 hover:bg-rose-100 border-2 border-transparent hover:border-rose-200': isBooked(day)
                         }">
                        
                        <span class="text-xl font-black mb-1" 
                              :class="{'text-emerald-700': !isBooked(day), 'text-rose-700': isBooked(day)}"
                              x-text="day"></span>
                        
                        <div class="h-1.5 w-1.5 rounded-full"
                             :class="{'bg-emerald-400': !isBooked(day), 'bg-rose-400': isBooked(day)}"></div>

                        <!-- Mini indicator for booked names on hover -->
                        <template x-if="isBooked(day)">
                            <div class="absolute inset-x-0 bottom-2 px-2 text-center overflow-hidden">
                                <span class="text-[8px] font-black uppercase tracking-tighter text-rose-400 truncate block" x-text="getBookingName(day)"></span>
                            </div>
                        </template>
                    </div>
                </template>
            </div>
        </div>

        <!-- Legend -->
        <div class="mt-8 flex items-center justify-center space-x-8">
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                <span class="text-xs font-black text-gray-500 uppercase tracking-widest">Available</span>
            </div>
            <div class="flex items-center space-x-2">
                <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                <span class="text-xs font-black text-gray-500 uppercase tracking-widest">Booked</span>
            </div>
        </div>

        <!-- Modals (Same style as other creation forms) -->
        <!-- Booking Modal -->
        <div x-show="showBookingModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-gray-900/60 backdrop-blur-md" 
             style="display: none;">
            <div @click.outside="showBookingModal = false" class="bg-white rounded-[2.5rem] w-full max-w-lg overflow-hidden shadow-2xl">
                <div class="p-10">
                    <h2 class="text-3xl font-black text-gray-900 mb-2">Block Date</h2>
                    <p class="text-gray-500 font-medium italic mb-8">Scheduling for <span class="text-indigo-600 font-black" x-text="selectedDateString"></span></p>
                    
                    <form method="POST" action="{{ route('photographer.schedule.store') }}" class="space-y-6">
                        @csrf
                        <input type="hidden" name="event_date" :value="selectedDateFormatted">
                        
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Event / Customer Name</label>
                            <input type="text" name="customer_name" required class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition font-medium" placeholder="e.g. Wedding Shoot">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Contact Number</label>
                            <input type="text" name="customer_phone" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition font-medium" placeholder="Optional">
                        </div>

                        <div>
                            <label class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Notes</label>
                            <textarea name="notes" rows="3" class="w-full px-6 py-4 rounded-2xl bg-gray-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition font-medium" placeholder="Any details for yourself..."></textarea>
                        </div>

                        <div class="flex space-x-4 pt-4">
                            <button type="button" @click="showBookingModal = false" class="flex-1 py-4 rounded-2xl border-2 border-gray-100 text-gray-400 font-black uppercase tracking-widest hover:bg-gray-50 transition">Cancel</button>
                            <button type="submit" class="flex-1 py-4 rounded-2xl bg-indigo-600 text-white font-black uppercase tracking-widest hover:bg-indigo-700 transition shadow-lg shadow-indigo-200">Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Details Modal -->
        <div x-show="showDetailsModal" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="fixed inset-0 z-[100] flex items-center justify-center p-6 bg-gray-900/60 backdrop-blur-md" 
             style="display: none;">
            <div @click.outside="showDetailsModal = false" class="bg-white rounded-[2.5rem] w-full max-w-lg overflow-hidden shadow-2xl">
                <div class="h-3 bg-gradient-to-r from-rose-400 to-pink-600"></div>
                <div class="p-10">
                    <h2 class="text-3xl font-black text-gray-900 mb-2">Booking Info</h2>
                    <p class="text-gray-500 font-medium italic mb-8" x-text="selectedDateString"></p>
                    
                    <div class="space-y-8">
                        <div>
                            <span class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Booked For</span>
                            <span class="text-2xl font-black text-gray-900" x-text="selectedBooking?.customer_name || 'Manual Block'"></span>
                        </div>

                        <template x-if="selectedBooking?.customer_phone">
                            <div>
                                <span class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Contact</span>
                                <span class="text-xl font-bold text-indigo-600" x-text="selectedBooking.customer_phone"></span>
                            </div>
                        </template>

                        <template x-if="selectedBooking?.notes">
                            <div class="p-6 rounded-2xl bg-gray-50 border border-gray-100">
                                <span class="block text-xs font-black text-gray-400 uppercase tracking-[0.2em] mb-2">Notes</span>
                                <p class="text-gray-600 font-medium italic" x-text="selectedBooking.notes"></p>
                            </div>
                        </template>

                        <button @click="showDetailsModal = false" class="w-full py-4 rounded-2xl bg-gray-900 text-white font-black uppercase tracking-widest hover:bg-black transition shadow-xl">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('calendar', (backendBookings) => ({
                month: new Date().getMonth(),
                year: new Date().getFullYear(),
                daysInMonth: [],
                blankDays: [],
                monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                bookings: backendBookings,
                
                showBookingModal: false,
                showDetailsModal: false,
                selectedDateFormatted: null,
                selectedDateString: null,
                selectedBooking: null,

                init() {
                    this.renderCalendar();
                },

                renderCalendar() {
                    let firstDayOfWeek = new Date(this.year, this.month, 1).getDay();
                    let daysInMonth = new Date(this.year, this.month + 1, 0).getDate();

                    this.blankDays = Array.from({length: firstDayOfWeek}, (_, i) => i);
                    this.daysInMonth = Array.from({length: daysInMonth}, (_, i) => i + 1);
                },

                prevMonth() {
                    if (this.month === 0) {
                        this.year--;
                        this.month = 11;
                    } else {
                        this.month--;
                    }
                    this.renderCalendar();
                },

                nextMonth() {
                    if (this.month === 11) {
                        this.year++;
                        this.month = 0;
                    } else {
                        this.month++;
                    }
                    this.renderCalendar();
                },

                formatDate(day) {
                    let m = String(this.month + 1).padStart(2, '0');
                    let d = String(day).padStart(2, '0');
                    return `${this.year}-${m}-${d}`;
                },

                getBookingForDay(day) {
                    let dateStr = this.formatDate(day);
                    return this.bookings.find(b => b.event_date.startsWith(dateStr) && ['confirmed', 'pending'].includes(b.status));
                },

                isBooked(day) {
                    return !!this.getBookingForDay(day);
                },

                getBookingName(day) {
                    let b = this.getBookingForDay(day);
                    if (!b) return '';
                    return b.customer_name || (b.customer ? b.customer.name : 'Booked');
                },

                selectDate(day) {
                    let dateStr = this.formatDate(day);
                    let displayStr = `${this.monthNames[this.month]} ${day}, ${this.year}`;
                    
                    this.selectedDateFormatted = dateStr;
                    this.selectedDateString = displayStr;
                    
                    let booking = this.getBookingForDay(day);
                    
                    if (booking) {
                        this.selectedBooking = booking;
                        this.showDetailsModal = true;
                    } else {
                        this.showBookingModal = true;
                    }
                }
            }))
        })
    </script>
</x-social-layout>
