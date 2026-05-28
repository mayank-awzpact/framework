@extends('layouts.app')

@section('content')


    {{-- @include('notifications.tn-news') --}}
    {{--  @include('home.budget-highlight') --}}

    @include('home.latest-blog')
    {{-- @include('home.itrfile') --}}
    {{-- @include('home.categories')  --}}
    @include('home.post')

@endsection
