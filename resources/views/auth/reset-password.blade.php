@extends('layouts.app')

@section('title')
Reset your password
@endsection

@section('content')
<div class="md:flex md:justify-center md:gap-10 md:items-center p-5">
    <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">
        <form action="{{ route('password.update') }}" method="POST" novalidate>
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div class="mb-5">
                {{-- Password --}}
                <label for="password" class="mb-2 block uppercase text-gray-500 font-bold mt-3">New password</label>

                <input id="password" name="password" type="password" placeholder="New password"
                    class="border p-3 w-full rounded-lg @error ('password') border-red-500 @enderror"
                    autocomplete="new-password" required />

                @error('password')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-5">
                {{-- Repeat password --}}
                <label for="password-confirm" class="mb-2 block uppercase text-gray-500 font-bold mt-3">Confirm
                    password</label>

                <input id="password-confirm" name="password_confirmation" type="password" placeholder="Confirm password"
                    class="border p-3 w-full rounded-lg @error ('password') border-red-500 @enderror"
                    autocomplete="new-password" required />

                @error('password')
                <p class="bg-red-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit button --}}
            <input type="submit" value="Reset password"
                class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg" />
        </form>
    </div>
</div>
@endsection
