@extends('layouts.app')

@section('title')
Search results for: {{ $searchTerm }}
@endsection

@section('content')
<div class="container md:flex justify-center mx-auto">
    <div class="md:w-1/2 md:mb-0 mb-5 bg-white rounded-md">
        <x-listar-users :users="$users" />
    </div>
</div>
@endsection
