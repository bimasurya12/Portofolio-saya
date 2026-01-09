@extends('layout')

@section('title', 'Home')

@section('content')
    {{-- Hero Section --}}
    @include('partials.hero')


    {{-- Experience Section --}}
    @include('partials.tentang')
    @include('partials.experience')
    @include('partials.skill')
    @include('partials.project')
   
@endsection
