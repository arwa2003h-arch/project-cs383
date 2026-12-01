@extends('layouts.app')

@section('title')
    {{ __('layout.home') }}
@endsection

@section('content')
    <h1>{{ __('layout.welcome') }}</h1>
    <p class="lead">{{ __('layout.intro') }}</p>
@endsection