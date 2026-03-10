
<!-- Manager Sidebar -->
<aside class="lg:w-64 flex-shrink-0">
    <div class="bg-white dark:bg-gray-800 rounded-2xl p-4 sticky top-24 shadow-sm">
        <div class="text-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700">
            
            {{-- Profile Photo --}}
            <a href="{{ route('profile') }}" class="block relative group w-fit mx-auto mb-3">
                @if(Auth::user()->foto)
                    <img src="{{ asset('storage/' . Auth::user()->foto) }}" 
                         alt="{{ Auth::user()->name }}" 
                         class="w-20 h-20 rounded-full object-cover border-4 border-orange-200 shadow-lg group-hover:border-orange-400 transition-colors mx-auto">
                @else
                    <div class="w-20 h-20 bg-gradient-to-br from-orange-500 to-red-500 rounded-full flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                        <span class="text-2xl font-bold text-white">{{ Auth::user()->initials }}</span>
                    </div>
                @endif
                <div class="absolute inset-0 bg-black/30 rounded-full flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity">
                    <span class="text-white text-xs">✏️ Edit</span>
                </div>
            </a>

            <h3 class="font-bold text-gray-800 dark:text-white text-sm">{{ Auth::user()->name }}</h3>
            <span class="inline-block mt-1 px-2 py-0.5 bg-orange-100 dark:bg-orange-900/40 text-orange-600 dark:text-orange-400 text-xs font-semibold rounded-full">
                🏆 FoodBell Manager
            </span>
        </div>

        <nav class="space-y-1">
   <a href="{{ route('manager.dashboard') }}"
   class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm
   {{ request()->routeIs('manager.dashboard') 
        ? 'text-gray-800 bg-orange-100 shadow' 
        : 'text-gray-700 hover:bg-orange-50' }}">
    <span>📊</span>
    <span>Dashboard</span>
</a>

    {{-- Manajemen Kantin --}}
    <a href="{{ route('manager.canteen.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm
       {{ request()->routeIs('manager.canteen.*') 
            ? 'text-gray-800 bg-orange-100 shadow' 
            : 'text-gray-700 hover:bg-orange-50' }}">
        <span>🏪</span>
        <span>Manajemen Kantin</span>
    </a>

      {{-- Admin Kantin --}}
    <a href="{{ route('manager.admin.index') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm
       {{ request()->routeIs('manager.admin.*') 
            ? 'text-gray-800 bg-orange-100 shadow' 
            : 'text-gray-700 hover:bg-orange-50' }}">
        <span>👨‍💼</span>
        <span>Admin Kantin</span>
    </a>

            {{-- Monitoring Keuangan --}}
    <a href="{{ route('manager.keuangan') }}"
       class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium text-sm
       {{ request()->routeIs('manager.keuangan') 
            ? 'text-gray-800 bg-orange-100 shadow' 
            : 'text-gray-700 hover:bg-orange-50' }}">
        <span>💰</span>
        <span>Monitoring Keuangan</span>
    </a>

        </nav>
    </div>
</aside>