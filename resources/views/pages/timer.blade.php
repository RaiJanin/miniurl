@extends('layout.app')

@section('title', 'Mini URL || Redirecting')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/trucker.css') }}">
    <style>
        .layout {
            width: 100%;

            display: grid;
            grid-template-rows: repeat(auto-fill, 1fr);
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .col1Last1 { 
            grid-column: 1;
            grid-column: span 3;
        }
    </style>
@endsection

@section('second-body')
<body class="bg-gray-50 p-4">
    <section class="layout">
        <div>
            <div class="max-w-2xl mx-auto">
                <h4 class="text-2xl font-bold mb-4 bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                    {{ config('app.name') }}
                </h4>
            </div>
        </div>
        <div class="col1Last1 py-10"></div>
        <div class="col1Last1 py-5"></div>
        <div class="col1Last1">
            <div class="flex justify-center items-center">
                @include('components.trucker')
            </div>
        </div>
        <div class="col1Last1">
            <div class="text-center text-white w-full mb-10">
                <p class="text-sm md:text-base font-medium text-gray-700">On the way to your link in <span id="timer">10</span></p>
                <div id="link-div" class="hidden" data-link="{{ $going_to_link }}"></div>
            </div>
        </div>
        <div class="col1Last1">
            <div class="text-center text-white w-full mt-10 mb-5">
                <p class="text-sm md:text-base text-gray-400">This page only appears every firstime you visit your link</p>
            </div>
        </div>
        <div class="col1Last1">
            @include('components.footer')
        </div>
    </section>
</body>
@endsection

@section('scripts')
    <script>
        let timeLeft = 10;
        const timerElement = document.getElementById('timer');
        const linkDiv = document.getElementById('link-div');
        const targetLink = linkDiv.dataset.link;

        const countdown = setInterval(() => {
            timeLeft--;

            if(timeLeft < 10000) {
                timerElement.textContent = '';
            }
            timerElement.textContent = timeLeft;

            if (timeLeft <= 0) {
                clearInterval(countdown);
                window.location.href = targetLink;
            }
        }, 1000);
    </script>
@endsection

