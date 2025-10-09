<!-- Cookie Notice Card -->

<div
id="cookie-card"
  class="fixed inset-x-0 bottom-0 flex items-center justify-between z-50 border-t border-gray-200 bg-gradient-to-r from-[#8968ff] to-[#af98ff] px-4 py-3 text-gray-900"
>
  <span class="block font-semibold text-white text-lg">Cookie Notice</span>

  <p class="mt-2 text-sm text-white leading-relaxed mb-2 px-4">
    This website use cookies to work. By using this website you automatically accept that we use cookies
  </p>

  <div class="flex items-center justify-between gap-3 mt-2 mb-2">
    <button id="accept-cookies"
      class="text-xs font-medium text-white bg-gray-900 px-4 py-2 rounded-lg 
             hover:bg-gray-700 transition-colors duration-200"
    >
      Accept
    </button>
  </div>
</div>

<script>
    document.getElementById('accept-cookies').addEventListener('click', function () {
        document.getElementById('cookie-card').classList.add('hidden');
    });
</script>

<!-- Animation keyframes -->
<style>
@keyframes slide-up {
  0% {
    transform: translate(-50%, 30px);
    opacity: 0;
  }
  100% {
    transform: translate(-50%, 0);
    opacity: 1;
  }
}
.animate-slide-up {
  animation: slide-up 0.5s ease-out forwards;
}
</style>
