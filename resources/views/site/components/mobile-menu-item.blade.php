<a href="{{ $menu->url ?: route('menu.show', $menu->slug) }}"
   class="block px-3 py-2 rounded-md text-base font-medium text-gray-700 hover:text-blue-600 hover:bg-gray-100">
    {{ $menu->title }}
</a>

@if($menu->children && $menu->children->count() > 0)
    @foreach($menu->children as $child)
        <a href="{{ $child->url ?: route('menu.show', $child->slug) }}"
           class="block px-6 py-2 rounded-md text-sm text-gray-600 hover:text-blue-600 hover:bg-gray-100">
            └ {{ $child->title }}
        </a>
    @endforeach
@endif
