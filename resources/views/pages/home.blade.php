@extends('layout.app')

@section('title', 'Mini Url || Create mini url')

@section('main-section')

    @include('components.alert-noti')

    @include('components.header')

    <div class="max-w-4xl mx-auto">
        @include('ui.input-section')
        @include('components.warning-ui')
        @include('components.search-ui')
        @include('ui.list-section')
        @include('components.info-ui')
    </div>

    @include('components.confirm-ui')

    @include('components.footer')

@endsection