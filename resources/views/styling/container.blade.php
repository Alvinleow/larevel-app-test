@extends('layouts.app')

@section('title', 'Container Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Container Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows simple container styling using Tailwind utilities.
    </p>

    {{-- Simple Box --}}
    <h2 class="text-xl font-semibold mb-2">Box with Padding & Background</h2>
    <div class="bg-blue-500 text-white p-10 rounded mb-4">
        This container uses <code>bg-blue-500</code>, <code>p-10</code>, <code>rounded</code>
    </div>

    {{-- Container with Margin --}}
    <h2 class="text-xl font-semibold mb-2">Box with Margin</h2>
    <div class="bg-green-500 text-white p-4 rounded m-4">
        This container uses <code>m-4</code> for margin
    </div>

    {{-- Box with Border --}}
    <h2 class="text-xl font-semibold mb-2">Box with Border</h2>
    <div class="bg-white text-black p-4 rounded border-2 border-gray-400">
        This container uses <code>border-2</code> and <code>border-gray-400</code>
    </div>
@endsection
