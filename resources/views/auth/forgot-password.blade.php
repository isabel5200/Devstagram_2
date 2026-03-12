@extends('layouts.app')

@section('title')
Forgot your password?
@endsection

@section('content')
<div class="md:flex md:justify-center md:gap-10 md:items-center p-5">
    <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">
        {{-- Reset password form --}}
        <form action="{{ route('password.email') }}" method="POST" novalidate>
            @csrf

            @if (session('status'))
            <p class="bg-green-500 text-white my-2 rounded-lg text-sm p-2 text-center">{{ session('status') }}</p>
            @endif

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

            {{-- Submit button --}}
            <input type="submit" value="Reset password"
                class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full p-3 text-white rounded-lg" />
        </form>
    </div>
</div>
@endsection
