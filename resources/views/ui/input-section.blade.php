        <div id="urlInput" class="mb-8 border-2 border-blue-200 shadow-lg bg-white rounded-lg">
            <div class="bg-gray-50 pb-4 px-6 pt-6 rounded-t-lg">
                <h2 class="text-2xl font-semibold text-gray-900">URL Shortening</h2>
                <p class="text-gray-600 text-base">
                    Enter your long URL below to create a mini version of your url
                </p>
            </div>
            <div class="pt-6 px-6 pb-6">
                <form id="urlForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-600">Original URL</label>
                            <input
                                type="url"
                                id="original-url"
                                placeholder="https://example.com/very-long-url-path"
                                class="h-12 px-3 py-2 border border-gray-300 rounded-md text-base w-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-600">Link Name (Optional)</label>
                            <input
                                id="link-name"
                                placeholder="My Link"
                                class="h-12 px-3 py-2 border border-gray-300 rounded-md text-base w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-600">Custom Alias (Optional)</label>
                            <input
                                id="custom-alias"
                                placeholder="my-custom-link"
                                class="h-12 px-3 py-2 border border-gray-300 rounded-md text-base w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-4 items-center">
                        <button 
                            type="submit" 
                            id="submit-btn"
                            class="h-12 px-8 text-base font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-md w-full md:w-auto disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
                            disabled
                        >
                            <span id="submitText">Create Short URL</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>