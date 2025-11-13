<aside id="sidebar"
    class="fixed top-0 left-0 z-40 w-52 h-screen transition-transform -translate-x-full sm:translate-x-0 bg-blue-500 shadow-lg">
    <div class="h-full px-2 py-3 overflow-y-auto">

        <!-- Logo/Brand -->
        <div class="flex items-center mb-6 px-2">
            <div
                class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                <i class="fa-solid fa-rocket"></i>
            </div>
            <span class="ml-2 text-lg font-bold text-white">Kepegawaian P4OP</span>
        </div>

        <!-- Navigation Menu -->
        <ul class="space-y-1 font-medium text-sm">
            <li>
                <a href="{{ route('index') }}"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all">
                    <i class="fas fa-home w-5 text-sm"></i>
                    <span class="ml-2">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('profile') }}"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-user w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Profile</span>
                </a>
            </li>
            <li>
                <a href="{{route('dokumen')}}"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-folder w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Dokumen</span>
                </a>
            </li>
            <li>
                <a href="{{route('departemen')}}"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-users w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Departemen</span>
                </a>
            </li>
            <li>
                <a href="#"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-pen-to-square w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Activity</span>
                </a>
            </li>
            <li>
                <a href="#"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-envelope w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Employee</span>
                </a>
            </li>

            <!-- Divider -->
            <li class="pt-3 mt-3 border-t border-gray-700">
                <a href="#"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-cog w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Settings</span>
                </a>
            </li>
            <li>
                <a href="#"
                    class="flex items-center p-2 text-gray-300 rounded-lg hover:bg-gray-800 transition-all group">
                    <i class="fas fa-question-circle w-5 text-sm text-gray-400 group-hover:text-blue-400"></i>
                    <span class="ml-2">Help</span>
                </a>
            </li>
        </ul>

        <!-- User Profile Section (Bottom) -->
        @if(Auth::check())
        <div class="absolute bottom-3 left-0 right-0 px-2">
            <div class="flex items-center p-2 bg-gray-800 rounded-lg border border-gray-700">
                <img class="w-8 h-8 rounded-full"
                    src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                <div class="ml-2 flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                </div>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-gray-400 hover:text-gray-200 ml-1">
                        <i class="fas fa-sign-out-alt text-xs"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<!-- Mobile Toggle Button -->
<button id="toggleSidebar"
    class="fixed top-4 left-4 z-50 sm:hidden p-2 text-gray-500 rounded-lg bg-white shadow-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200">
    <i class="fas fa-bars text-xl"></i>
</button>

<!-- Backdrop for mobile -->
<div id="backdrop" class="fixed inset-0 z-30 bg-gray-900 bg-opacity-50 hidden sm:hidden"></div>
