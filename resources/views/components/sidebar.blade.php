<!-- Sidebar -->
<aside class="w-16 bg-white border-r border-gray-300 flex flex-col items-center py-4 space-y-6">
    <!-- Logo -->
    <div class="flex items-center justify-center sidebar-logo">
        <img src="{{ asset('img/digii.png') }}" alt="Logo"/>
    </div>

    <!-- Menu -->
    <nav class="flex flex-col space-y-10 text-gray-600 mt-2">
        <a href="{{ url('/') }}" 
        class="btn-circle p-3 flex items-center justify-center rounded-full transition-all duration-400 ease-in-out 
                hover:bg-blue-100 hover:text-blue-600 
                {{ request()->is('/') ? 'bg-blue-100 text-blue-600' : '' }}">
            <i class='bx bx-dashboard text-2xl'></i>
        </a>

        <a href="{{ url('/transaction') }}" 
        class="btn-circle p-3 flex items-center justify-center rounded-full transition-all duration-400 ease-in-out 
                hover:bg-blue-100 hover:text-blue-600 
                {{ request()->is('transaction') ? 'bg-blue-100 text-blue-600' : '' }}">
            <i class='bx bx-computer text-2xl'></i>
        </a>    

        <a href="{{ url('/history') }}" 
        class="btn-circle p-3 flex items-center justify-center rounded-full transition-all duration-400 ease-in-out 
                hover:bg-blue-100 hover:text-blue-600 
                {{ request()->is('history') ? 'bg-blue-100 text-blue-600' : '' }}">
            <i class='bx bx-bookmark-alt text-2xl'></i>
        </a>

        <a href="{{ url('/product') }}" 
        class="btn-circle p-3 flex items-center justify-center rounded-full transition-all duration-400 ease-in-out 
                hover:bg-blue-100 hover:text-blue-600 
                {{ request()->is('product') ? 'bg-blue-100 text-blue-600' : '' }}">
            <i class='bx bx-box text-2xl'></i>
        </a>

        <button onclick="document.documentElement.requestFullscreen()" class="">
            <i class='bx bx-fullscreen text-2xl'></i>
        </button>
    </nav>
</aside>
