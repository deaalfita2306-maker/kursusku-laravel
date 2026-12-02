<nav class="bg-white border-b border-brand-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg text-gray-900 no-underline">
                    <div class="w-8 h-8 bg-brand-700 text-white rounded-lg flex items-center justify-center font-bold text-sm">K</div>
                    KurusKu
                </a>

                <div class="flex items-center gap-1">
                    @php
                        $links = [
                            ['route' => 'dashboard',      'label' => 'Beranda',     'pattern' => 'dashboard'],
                            ['route' => 'course.index',   'label' => 'Course',      'pattern' => 'course.*'],
                            ['route' => 'participant.index','label' => 'Participant','pattern' => 'participant.*'],
                            ['route' => 'enrollment.index','label' => 'Enrollment', 'pattern' => 'enrollment.*'],
                        ];
                    @endphp
                    @foreach ($links as $link)
                        <a href="{{ route($link['route']) }}"
                           class="px-4 py-2 text-sm rounded-lg transition no-underline
                                  {{ request()->routeIs($link['pattern']) ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-gray-500 hover:bg-brand-50 hover:text-brand-700' }}">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                    <a href="#" class="px-4 py-2 text-sm rounded-lg text-gray-500 hover:bg-brand-50 hover:text-brand-700 transition no-underline">Akun Staff</a>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-brand-600 text-white rounded-full flex items-center justify-center font-semibold text-sm">A</div>
                <span class="text-sm font-medium text-gray-700">{{ session('user.name', 'Administrator KurusKu') }}</span>

                <form method="POST" action="{{ route('logout') }}" class="ml-2">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400 hover:text-brand-700 border border-gray-200 rounded-lg px-3 py-1.5 transition">Logout</button>
                </form>
            </div>

        </div>
    </div>
</nav>