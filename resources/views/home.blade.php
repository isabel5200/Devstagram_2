@extends('layouts.app')

@section('title')
Home
@endsection

@section('content')

{{--  Show posts component  --}}
<x-listar-post :posts="$posts"/>

@endsection
