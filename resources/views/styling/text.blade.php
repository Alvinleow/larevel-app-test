@extends('layouts.app')

@section('title', 'Text Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Text Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows basic text styling using Tailwind utilities.
    </p>

    {{-- Font Size --}}
    <h2 class="text-xl font-semibold mb-2">Font Size</h2>
    <p class="text-sm mb-2">Small text: <code>text-sm</code></p>
    <p class="text-lg mb-2">Medium text: <code>text-lg</code></p>
    <p class="text-2xl mb-4">Large text: <code>text-2xl</code></p>

    {{-- Font Weight --}}
    <h2 class="text-xl font-semibold mb-2">Font Weight</h2>
    <p class="font-light mb-2">Light: <code>font-light</code></p>
    <p class="font-medium mb-2">Medium: <code>font-medium</code></p>
    <p class="font-bold mb-4">Bold: <code>font-bold</code></p>

    {{-- Text Color --}}
    <h2 class="text-xl font-semibold mb-2">Text Color</h2>
    <p class="text-red-500 mb-2">Red text: <code>text-red-500</code></p>
    <p class="text-green-500 mb-2">Green text: <code>text-green-500</code></p>
    <p class="text-blue-500 mb-4">Blue text: <code>text-blue-500</code></p>
    
    {{-- Text Alignment --}}
    <h2 class="text-xl font-semibold mb-2">Text Alignment</h2>
    <p class="text-left mb-2 bg-gray-200 p-2">Left aligned: <code>text-left</code></p>
    <p class="text-center mb-2 bg-gray-200 p-2">Center aligned: <code>text-center</code></p>
    <p class="text-right mb-2 bg-gray-200 p-2">Right aligned: <code>text-right</code></p>
@endsection
