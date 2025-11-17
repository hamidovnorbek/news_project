<tr class="hover:bg-gray-50">
    <td class="px-6 py-4 whitespace-nowrap">
        <div class="flex items-center" style="padding-left: {{ $level * 20 }}px;">
            @if($level > 0)
                <span class="text-gray-400 mr-2">├─</span>
            @endif
            <div>
                <div class="text-sm font-medium text-gray-900">{{ $menu->title }}</div>
                <div class="text-xs text-gray-500">{{ $menu->slug }}</div>
            </div>
        </div>
    </td>
    <td class="px-6 py-4 whitespace-nowrap">
        @if($menu->url)
            <a href="{{ $menu->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 text-sm">
                {{ $menu->url }}
            </a>
        @else
            <span class="text-gray-400 text-sm">No URL</span>
        @endif
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
        {{ $menu->order }}
    </td>
    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
        <div class="flex space-x-2">
            <a href="{{ route('admin.menus.edit', $menu) }}"
               class="text-blue-600 hover:text-blue-900">Edit</a>
            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}"
                  class="inline"
                  onsubmit="return confirm('Are you sure you want to delete this menu?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
            </form>
        </div>
    </td>
</tr>

@if($menu->children && $menu->children->count() > 0)
    @foreach($menu->children as $child)
        @include('admin.menus.partials.menu-row', ['menu' => $child, 'level' => $level + 1])
    @endforeach
@endif
