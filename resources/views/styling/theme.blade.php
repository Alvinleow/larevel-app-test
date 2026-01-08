@extends('layouts.app')

@section('title', 'Theme Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Theme Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows custom color, font, and spacing defined using @theme.
    </p>

    {{-- Custom Color Example --}}
    <div class="bg-primary text-white p-4 rounded mb-4">
        This box uses the custom theme color: <code>bg-primary</code>
    </div>

    {{-- Custom Font Example --}}
    <p class="font-title text-lg mb-4">
        This text uses the custom font: <code>font-title</code>
    </p>

    {{-- Custom Spacing Example --}}
    <div class="bg-gray-200 p-card rounded">
        This box uses the custom spacing size: <code>p-card</code>
    </div>
@endsection
