@extends('layouts.app')

@section('title')
Sign up on DevStagram
@endsection

@section('content')
<div class="md:flex md:justify-center md:gap-10 md:items-center p-5">
    <div class="md:w-6/12">
        {{-- Register's image --}}
        <img src="{{ asset('img/registrar.jpg') }}" alt="Register's image">
    </div>

    <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">
        {{-- Register form --}}
        <form action="{{ route('register') }}" method="POST" novalidate>
            @csrf

            <div class="mb-5">
                {{-- Full name --}}
                <label for="name" class="mb-2 block uppercase text-gray-500 font-bold">Nombre</label>

                <input id="name" name="name" type="text" placeholder="Your full name"
                    class="border p-3 w-full rounded-lg @error('name') border-red-500 @enderror"
                    value="{{ old('name') }}" />

                @error('name')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Username --}}
                <label for="username" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Username</label>

                <input id="username" name="username" type="text" placeholder="Your username"
                    class="border p-3 w-full rounded-lg @error('username') border-red-500 @enderror"
                    value="{{ old('username') }}" />

                @error('username')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Email --}}
                <label for="email" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Email</label>

                <input id="email" name="email" type="email" placeholder="Your email"
                    class="border p-3 w-full rounded-lg @error ('email') border-red-500 @enderror"
                    value="{{ old('email') }}" />

                @error('email')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Password --}}
                <label for="password" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Password</label>

                <input id="password" name="password" type="password" placeholder="Your password"
                    class="border p-3 w-full rounded-lg @error('password') border-red-500 @enderror" />

                @error('password')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Password confirmation --}}
                <label for="password_confirmation" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Repeat your
                    password</label>
                <input id="password_confirmation" name="password_confirmation" type="password"
                    placeholder="Repeat your password" class="border p-3 w-full rounded-lg" />
            </div>

            {{-- Submit button --}}
            <input type="submit" value="Create an account"
                class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg" />
        </form>
    </div>
</div>
@endsection
