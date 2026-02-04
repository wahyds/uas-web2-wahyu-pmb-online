<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <!-- LEFT MENU -->
            <div class="flex">
                
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-gray-200" />
                    </a>
                </div>

                <!-- Menu Desktop -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    
                    <!-- Dashboard -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <!-- MENU KHUSUS ADMIN -->
                    @auth
                        @if(auth()->user()->role === 'admin')
                        
                            <x-nav-link :href="url('/mahasiswa')" 
                                :active="request()->is('mahasiswa*')">
                                Mahasiswa
                            </x-nav-link>

                            <x-nav-link :href="route('bimbingan.index')" 
                                :active="request()->is('bimbingan*')">
                                Bimbingan Online 
                                <span id="notif-bimbingan" class="ml-1 inline-block bg-red-600 text-white text-xs px-1 rounded-full" style="display:none;">0</span>
                            </x-nav-link>

                        @endif
                    @endauth

                </div>
            </div>

            <!-- RIGHT MENU USER -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                
                <x-dropdown align="right" width="48">
                    
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-700 transition">
                            
                            <div>{{ Auth::user()->name }}</div>

                            <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" 
                                d="M5.293 7.293a1 1 0 011.414 0L10 
                                10.586l3.293-3.293a1 1 0 111.414 
                                1.414l-4 4a1 1 0 01-1.414 
                                0l-4-4a1 1 0 010-1.414z" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>

                    </x-slot>
                </x-dropdown>

            </div>

            <!-- HAMBURGER MOBILE -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">
                    
                    <svg class="h-6 w-6" fill="none" stroke="currentColor">
                        <path :class="{'hidden': open}" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        
                        <path :class="{'hidden': ! open}" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>

                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @auth
                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="url('/mahasiswa')">
                        Mahasiswa
                    </x-responsive-nav-link>

                    <x-responsive-nav-link :href="route('bimbingan.index')">
                        Bimbingan Online 
                        <span id="notif-bimbingan-mobile" class="ml-1 inline-block bg-red-600 text-white text-xs px-1 rounded-full" style="display:none;">0</span>
                    </x-responsive-nav-link>
                @endif
            @endauth

        </div>

        <!-- User Info Mobile -->
        <div class="pt-4 pb-1 border-t">
            
            <div class="px-4">
                <div class="font-medium text-gray-800 dark:text-gray-200">
                    {{ Auth::user()->name }}
                </div>

                <div class="text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                        this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>
</nav>

<!-- JS Realtime Notifications -->
<script src="https://js.pusher.com/8.0/pusher.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/laravel-echo/1.12.0/echo.iife.js"></script>

<script>
    Pusher.logToConsole = false;

    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: '{{ env("PUSHER_APP_KEY") }}',
        cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
        forceTLS: true
    });

    // Listener tiket baru
    Echo.channel('bimbingan-channel')
        .listen('BimbinganCreated', (e) => {
            
            // Update badge desktop
            let notif = document.getElementById('notif-bimbingan');
            notif.style.display = 'inline-block';
            notif.innerText = parseInt(notif.innerText||0) + 1;

            // Update badge mobile
            let notifMobile = document.getElementById('notif-bimbingan-mobile');
            notifMobile.style.display = 'inline-block';
            notifMobile.innerText = parseInt(notifMobile.innerText||0) + 1;

            // Optional: alert
            // alert('Tiket Bimbingan baru: ' + e.tiket.judul);
        });
</script>
