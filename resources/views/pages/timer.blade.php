@extends('layout.app')

@section('title', 'Mini URL || Redirecting')

@section('styles')
    @vite('resources/css/app.css')
    @vite('resources/css/trucker.css')
@endsection

@section('second-body')
<body class="bg-gray-900 flex items-center justify-center min-h-screen p-4">
    <!-- From Uiverse.io by vinodjangid07 -->
    @include('components.header')
    @include('components.trucker')
    <div class="text-center text-white max-w-md w-full mt-10">
        <p class="text-sm md:text-base text-gray-300">Redirecting to link in <span id="timer"></span></p>
        <div id="link-div" class="hidden" data-link="{{ $going_to_link }}"></div>
    </div>
    @include('components.footer')
</body>
@endsection

@section('scripts')
    <script>
        let timeLeft = 60;
        const timerElement = document.getElementById('timer');
        const linkDiv = document.getElementById('link-div');
        const targetLink = linkDiv.dataset.link;

        const countdown = setInterval(() => {
            timeLeft--;
            timerElement.textContent = timeLeft;

            if (timeLeft <= 0) {
                clearInterval(countdown);
                window.location.href = targetLink;
            }
        }, 1000);
    </script>
@endsection

