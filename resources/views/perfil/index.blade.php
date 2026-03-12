@extends('layouts.app')

@section('title')
Edit Profile: {{ auth()->user()->username }}
@endsection

@section('content')
<div class="md:flex md:justify-center">
    <div class="md:w-1/2 bg-white shadow p-6">
        {{-- Edit profile form --}}
        <form class="mt-10 md:mt-0" method="POST" action="{{ route('perfil.store', auth()->user()->username) }}"
            enctype="multipart/form-data">
            @csrf

            <div class="mb-5">
                {{-- Username --}}
                <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">Username</label>

                <input id="username" name="username" type="text" placeholder="Your username"
                    class="border p-3 w-full rounded-lg @error('username') border-red-500 @enderror"
                    value="{{ auth()->user()->username }}" />

                @error('username')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Profile image --}}
                <label for="image" class="mb-2 block uppercase text-gray-500 font-bold">Profile image</label>

                <input id="image" name="image" type="file" class="border p-3 w-full rounded-lg" value=""
                    accept=".jpg, .jpeg, .png" />
            </div>

            <div class="mb-5">
                {{-- Email --}}
                <label for="email" class="mb-2 block uppercase text-gray-500 font-bold">Email</label>

                <input id="email" name="email" type="email" placeholder="Your email"
                    class="border p-3 w-full rounded-lg @error('email') border-red-500 @enderror"
                    value="{{ auth()->user()->email }}" />

                @error('email')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            {{-- If the current password is incorrect --}}
            @if(session('message'))
            <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ session('message') }}</p>
            @endif

            <div class="mb-5">
                {{-- Current password --}}
                <label for="current_password" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Current
                    password</label>

                <input id="current_password" name="current_password" type="password" placeholder="Your current password"
                    class="border p-3 w-full rounded-lg @error('actual_password') border-red-500 @enderror" />

                @error('password')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- New password --}}
                <label for="password" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Password</label>

                <input id="password" name="password" type="password" placeholder="New password"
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
            <input type="submit" value="Save changes"
                class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg" />
        </form>
    </div>
</div>
@endsection
