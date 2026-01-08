@extends('layouts.app')

@section('title', 'Form Styling')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Form Styling Demo</h1>

    <p class="text-gray-600 mb-6">
        This page shows simple form styling using Tailwind utilities.
    </p>

    <form class="space-y-4 max-w-md">
        {{-- Name Input --}}
        <div>
            <label class="block mb-1 font-semibold" for="name">Name</label>
            <input type="text" id="name" class="w-full border border-gray-400 p-2 rounded" placeholder="Enter your name">
        </div>

        {{-- Email Input --}}
        <div>
            <label class="block mb-1 font-semibold" for="email">Email</label>
            <input type="email" id="email" class="w-full border border-gray-400 p-2 rounded" placeholder="Enter your email">
        </div>

        {{-- Message Textarea --}}
        <div>
            <label class="block mb-1 font-semibold" for="message">Message</label>
            <textarea id="message" class="w-full border border-gray-400 p-2 rounded" rows="4" placeholder="Type your message"></textarea>
        </div>

        {{-- Select --}}
        <div>
            <label class="block mb-1 font-semibold" for="role">Role</label>
            <select id="role" class="w-full border border-gray-400 p-2 rounded">
                <option>Student</option>
                <option>Teacher</option>
                <option>Admin</option>
            </select>
        </div>

        {{-- Submit Button --}}
        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-700">
            Submit
        </button>
    </form>
@endsection
