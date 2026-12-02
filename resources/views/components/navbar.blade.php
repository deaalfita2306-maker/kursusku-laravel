<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            
            <!-- Kiri: Logo + Menu -->
            <div class="flex items-center">
                
                <!-- Logo -->
                <div class="flex items-center mr-8">
                    <div class="bg-[#d63384] text-white font-bold rounded-lg w-8 h-8 flex items-center justify-center mr-2 text-sm">
                        K
                    </div>
                    <span class="font-bold text-lg text-[#d63384]">KursusKu</span>
                </div>

                <!-- Menu -->
                <div class="flex space-x-1">
                    <a href="{{ url('/dashboard') }}" 
                       class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('dashboard') ? 'bg-pink-100 text-pink-700' : 'text-gray-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        Beranda
                    </a>
                    <a href="{{ url('/courses') }}" 
                       class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('courses*') ? 'bg-pink-100 text-pink-700' : 'text-gray-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        Course
                    </a>
                    <a href="{{ url('/participants') }}" 
                       class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('participants*') ? 'bg-pink-100 text-pink-700' : 'text-gray-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        Participant
                    </a>
                    <a href="{{ url('/enrollments') }}" 
                       class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('enrollments*') ? 'bg-pink-100 text-pink-700' : 'text-gray-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        Enrollment
                    </a>
                    <a href="{{ url('/staff') }}" 
                       class="px-4 py-2 rounded-md text-sm font-medium {{ request()->is('staff*') ? 'bg-pink-100 text-pink-700' : 'text-gray-600 hover:text-pink-600 hover:bg-pink-50' }}">
                        Akun Staff
                    </a>
                </div>
            </div>

            <!-- Kanan: Admin + Logout -->
            <div class="flex items-center space-x-4">
                <div class="flex items-center">
                    <div class="bg-[#d63384] text-white font-bold rounded-full w-8 h-8 flex items-center justify-center mr-2 text-sm">
                        A
                    </div>
                    <span class="text-sm font-medium text-gray-700 mr-4">Admin KursusKu</span>
                </div>
                <a href="{{ url('/logout') }}" class="text-sm text-[#d63384] hover:text-pink-800 font-medium">
                    Logout
                </a>
            </div>

        </div>
    </div>
</nav>