        <div id="urlsList" class="hidden">
            <div class="bg-white border border-gray-200 rounded-lg">
                @include('components.search-ui')
                <div class="px-6 pt-6 pb-2">
                    <h2 id="url-list-h2" class="text-xl font-semibold text-gray-900"></h2>
                    <p id="url-list-info" class="text-gray-600 text-sm"></p>
                </div>
                <div class="px-6 pb-6">
                    <div id="urlsContainer" class="space-y-4"></div>
                    <div class="mt-10 text-xxs sm:text-sm px-4">
                        <nav id="pagination" aria-label="Pagination Navigation" class="inline-flex items-center space-x-2 text-sm font-semibold"></nav>
                        <div id="pagination-meta" class="mt-2"></div>
                    </div>
                </div>
            </div>
        </div>