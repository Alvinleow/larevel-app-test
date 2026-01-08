@extends('layouts.app')

@section('title', 'Layout Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Layout Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows simple layout styling using Tailwind utilities.
    </p>

    {{-- Flex Example --}}
    <h2 class="text-xl font-semibold mb-2">Flex Layout</h2>
    <div class="flex gap-4 mb-6">
        <div class="bg-blue-500 text-white p-4 rounded">Flex Item 1</div>
        <div class="bg-green-500 text-white p-4 rounded">Flex Item 2</div>
        <div class="bg-purple-500 text-white p-4 rounded">Flex Item 3</div>
    </div>

    {{-- Grid Example --}}
    <h2 class="text-xl font-semibold mb-2">Grid Layout</h2>
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-yellow-400 p-4 rounded">Grid 1</div>
        <div class="bg-red-400 p-4 rounded">Grid 2</div>
        <div class="bg-teal-400 p-4 rounded">Grid 3</div>
    </div>
@endsection
