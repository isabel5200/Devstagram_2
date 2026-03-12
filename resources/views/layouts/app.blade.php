<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Styles --}}
    @stack('styles')
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    @livewireStyles

    <title>DevStagram - @yield('title')</title>

</head>

<body class="bg-gray-300">
    {{-- Warning --}}
    <div class="text-center p-3 border-b bg-red-400 text-white font-bold">
        "Disclaimer: For portfolio purposes only. Please refrain from entering real or personal information."
    </div>

    {{-- Header --}}
    <header class="p-5 border-b bg-white shadow">
        @auth
        <div class="flex justify-end items-center mb-5">
            {{-- Search --}}
            <form action="{{ route('search') }}" method="POST">
                @csrf
                @error('search')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
                <input type="text" id="search" name="search" placeholder="Search for users..."
                    class="px-4 py-2 border-2 rounded-md focus:outline-none focus:ring focus:border-blue-300 mr-0 @error('search') border-red-500 @enderror"">
                <button type="submit"
                    class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 focus:outline-none focus:bg-blue-600">
                    <div class="inline-flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                </button>
            </form>
        </div>
        @endauth
        <div class="container md:mx-auto flex justify-between items-center">
            <h1 class="md:text-3xl font-black text-lg mr-2">
                <a href="{{ route('home') }}">
                    DevStagram
                </a>
            </h1>

            {{-- If the user is authenticated --}}
            @auth
            <nav class="hidden md:flex gap-2 items-center">
                {{-- Create a new post --}}
                <a class="flex items-center gap-2 bg-white border p-2 text-gray-600 rounded text-sm uppercase font-bold cursor-pointer"
                    href="{{ route('posts.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Create
                </a>

                {{-- Authenticated user's username --}}
                <a class="font-bold text-gray-600 text-sm" href="{{ route('posts.index', auth()->user()-> username) }}">
                    Hello: <span class="font-normal">{{ auth()->user()->username }}</span>
                </a>

                {{-- Log out form --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="font-bold uppercase text-gray-600 text-sm">
                        Log out
                    </button>
                </form>
            </nav>

            {{-- Hamburger menu (only for mobile devices)--}}
            <div class="md:hidden flex items-center">
                <button id="menu-toggle" class="focus:outline-none focus:bg-gray-400 p-2 rounded-md">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16m-7 6h7"></path>
                    </svg>
                </button>
            </div>

            <nav id="mobile-menu" class="hidden md:hidden flex flex-col items-center">
                <a class="flex items-center gap-2 bg-white border p-2 text-gray-600 rounded text-sm uppercase font-bold cursor-pointer"
                    href="{{ route('posts.create') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Create
                </a>
                <a class="font-bold text-gray-600 text-sm my-2"
                    href="{{ route('posts.index', auth()->user()->username) }}">Hello: <span class="font-normal">{{
                        auth()->user()->username }}</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-bold uppercase text-gray-600 text-sm my-2">
                        Log out
                    </button>
                </form>
            </nav>
            @endauth

            {{-- If there is no authenticated user --}}
            @guest
            <nav class="flex gap-2 items-center">
                <a class="font-bold uppercase text-gray-600 text-sm" href="{{ route('login') }}">Login</a>
                <a class="font-bold uppercase text-gray-600 text-sm" href="{{ route('register') }}">
                    Sign up
                </a>
            </nav>
            @endguest

        </div>
    </header>

    {{-- Content --}}
    <main class="container mx-auto mt-10">
        <h2 class="font-black text-center text-3xl mb-10">
            @yield('title')
        </h2>

        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-10 text-center p-5 text-gray-500 font-bold uppercase">
        DevStagram - All rights reserved {{ now()->year }}
    </footer>

</body>

{{-- Scripts --}}
@stack('scripts')
@livewireScripts
<script>
    // Hamburger menu
    document.addEventListener("DOMContentLoaded", function () {

        var menuToggle = document.getElementById("menu-toggle");
        var mobileMenu = document.getElementById("mobile-menu");

        menuToggle.addEventListener("click", function () {
            mobileMenu.classList.toggle("hidden");
        });
    });
</script>

</html>
