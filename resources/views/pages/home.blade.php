@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Carousel -->
    @include('partials.hero')

    <!-- Jadwal Pertandingan -->
    @include('partials.matches')

    <!-- Membership Section -->
    @include('partials.membership')
@endsection