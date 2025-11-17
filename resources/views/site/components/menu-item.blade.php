@if($menu->children && $menu->children->count() > 0)
    <!-- Dropdown Menu -->
    <div class="relative" x-data="{ open: false }">
        <button @click="open = !open"
                class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium flex items-center">
            {{ $menu->title }}
            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>

        <div x-show="open"
             x-transition:enter="transition ease-out duration-100"
             x-transition:enter-start="transform opacity-0 scale-95"
             x-transition:enter-end="transform opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-75"
             x-transition:leave-start="transform opacity-100 scale-100"
             x-transition:leave-end="transform opacity-0 scale-95"
             @click.away="open = false"
             class="absolute z-10 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5">
            <div class="py-1">
                @foreach($menu->children as $child)
                    <a href="{{ $child->url ?: route('menu.show', $child->slug) }}"
                       class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 hover:text-blue-600">
                        {{ $child->title }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@else
    <!-- Single Menu Item -->
    <a href="{{ $menu->url ?: route('menu.show', $menu->slug) }}"
       class="text-gray-700 hover:text-blue-600 px-3 py-2 rounded-md text-sm font-medium">
        {{ $menu->title }}
    </a>
@endif

