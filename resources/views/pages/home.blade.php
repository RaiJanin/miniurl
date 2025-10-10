@extends('layout.app')

@section('title', 'Mini Url || Create mini url')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/spinner.css') }}">
    <link rel="stylesheet" href="{{ asset('css/loader1.css') }}">
@endsection

@section('main-section')

    @include('components.alert-noti')

    @include('components.header')

    <div class="max-w-4xl mx-auto">
        @include('ui.input-section')
        @include('components.warning-ui')
        @include('ui.list-section')
        @include('components.info-ui')
    </div>

    @if($displayAnn)
        <div id="display-ann" class="hidden">
            @include('components.cookie-ann')
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('display-ann').classList.remove('hidden');
            }, 1000);
        </script>
    @endif

    @include('components.confirm-ui')

    @include('components.footer')

@endsection

@section('scripts')
    @include('includes.script-src')
@endsection