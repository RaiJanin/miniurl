<div id="warnCont" role="alert" class="border-s-4 border-red-700 bg-red-50 p-4 hidden mb-5">
    <div class="flex items-center gap-2 text-red-700">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="size-5">
            <path
                fill-rule="evenodd"
                d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z"
                clip-rule="evenodd"
            />
            </svg>

            <strong class="font-medium"> Warning </strong>
    </div>

    <p id="warnMessage" class="mt-2 text-sm text-red-700"></p>

    <button id="closeWarn" class="relative text-sm inline-block m-4 px-4 py-2 text-center tracking-wide no-underline 
            text-red-500 bg-transparent cursor-pointer 
            border-2 border-red-100 rounded-lg 
            transition-all duration-500 ease-out 
            shadow-[inset_0_0_0_0_#bd1919] 
            hover:text-white hover:shadow-[inset_0_-100px_0_0_#bd1919] 
            active:scale-90">
            Okay
    </button>
</div>