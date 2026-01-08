@extends('layouts.app')

@section('title', 'Button Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Button Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows simple button styling using Tailwind utilities.
    </p>

    {{-- Primary Button --}}
    <h2 class="text-xl font-semibold mb-2">Primary Button</h2>
    <button class="bg-blue-500 text-white px-6 py-2 rounded mb-4">
        Primary
    </button>

    {{-- Secondary Button --}}
    <h2 class="text-xl font-semibold mb-2">Secondary Button</h2>
    <button class="bg-gray-500 text-white px-4 py-2 rounded mb-4">
        Secondary
    </button>

    {{-- Button with Hover Effect --}}
    <h2 class="text-xl font-semibold mb-2">Button Hover Effect</h2>
    <button class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-700 mb-4">
        Hover Me
    </button>
@endsection
