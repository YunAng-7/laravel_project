<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-red-600 leading-tight">
            {{ __('System Administrator Panel') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-l-4 border-red-500">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-lg font-bold">Admin Controls</h3>
                    <p class="text-gray-600">You are in the Admin space. Here you can manage users and system settings.</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>