@extends('admin.layout')

@section('title', 'Menu Management')
@section('page-title', 'Menu Management')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h3 class="text-lg font-semibold text-gray-900">All Menus</h3>
    <a href="{{ route('admin.menus.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition duration-200">
        Create New Menu
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <p class="text-sm text-gray-600">
            Manage your website's navigation menu structure. You can create nested menus by assigning parent menus.
        </p>
    </div>

    @if($menus->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Menu Structure
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            URL
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Order
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($menuTree as $menu)
                        @include('admin.menus.partials.menu-row', ['menu' => $menu, 'level' => 0])
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900">No menus</h3>
            <p class="mt-1 text-sm text-gray-500">Get started by creating your first menu item.</p>
            <div class="mt-6">
                <a href="{{ route('admin.menus.create') }}"
                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                    Create Menu
                </a>
            </div>
        </div>
    @endif
</div>

<!-- Menu Tree Structure (Alternative View) -->
{{--@if($menuTree->count() > 0)--}}
{{--<div class="mt-8 bg-white rounded-lg shadow p-6">--}}
{{--    <h4 class="text-lg font-medium text-gray-900 mb-4">Menu Tree Structure</h4>--}}
{{--    <div class="space-y-2">--}}
{{--        @foreach($menuTree as $menu)--}}
{{--            @include('admin.menus.partials.menu-tree', ['menu' => $menu, 'level' => 0])--}}
{{--        @endforeach--}}
{{--    </div>--}}
{{--</div>--}}
{{--@endif--}}
@endsection
