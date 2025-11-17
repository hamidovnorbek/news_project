<div class="flex items-center py-2" style="padding-left: {{ $level * 20 }}px;">
    @if($level > 0)
        <span class="text-gray-400 mr-2">├─</span>
    @endif
    <div class="flex-1">
        <div class="flex items-center justify-between">
            <div>
                <span class="text-sm font-medium text-gray-900">{{ $menu->title }}</span>
                <span class="text-xs text-gray-500 ml-2">({{ $menu->slug }})</span>
                @if($menu->url)
                    <a href="{{ $menu->url }}" target="_blank" class="text-xs text-blue-600 ml-2 hover:underline">
                        {{ $menu->url }}
                    </a>
                @endif
            </div>
            <div class="flex items-center space-x-2">
                <span class="text-xs text-gray-500">Order: {{ $menu->order }}</span>
                <a href="{{ route('admin.menus.edit', $menu) }}"
                   class="text-xs text-blue-600 hover:text-blue-800">Edit</a>
            </div>
        </div>
    </div>
</div>

@if($menu->children && $menu->children->count() > 0)
    @foreach($menu->children as $child)
        @include('admin.menus.partials.menu-tree', ['menu' => $child, 'level' => $level + 1])
    @endforeach
@endif
