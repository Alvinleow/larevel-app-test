@extends('layouts.app')

@section('title', 'Laravel Styling Demo')

@section('content')
    <h1 class="text-3xl font-bold mb-4">Laravel Styling Demo</h1>
    <p class="text-gray-600 mb-6">Choose a styling example to view:</p>

    <div class="grid grid-cols-2 gap-4">
        <a href="/styling/container" class="bg-blue-600 text-white p-4 rounded text-center">Container Styling</a>
        <a href="/styling/text" class="bg-purple-600 text-white p-4 rounded text-center">Text Styling</a>
        <a href="/styling/button" class="bg-green-600 text-white p-4 rounded text-center">Button Styling</a>
        <a href="/styling/card" class="bg-orange-500 text-white p-4 rounded text-center">Card Styling</a>
        <a href="/styling/form" class="bg-red-500 text-white p-4 rounded text-center">Form Styling</a>
        <a href="/styling/layout" class="bg-teal-600 text-white p-4 rounded text-center">Layout Styling</a>
        <a href="/styling/theme" class="bg-yellow-500 text-white p-4 rounded text-center">Theme Styling</a>
        <a href="/styling/animation" class="bg-gray-800 text-white p-4 rounded text-center">Animation Styling</a>
    </div>
@endsection
