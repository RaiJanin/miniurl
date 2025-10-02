<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Short URL - Advanced URL Shortener</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        border: "hsl(var(--border))",
                        input: "hsl(var(--input))",
                        ring: "hsl(var(--ring))",
                        background: "hsl(var(--background))",
                        foreground: "hsl(var(--foreground))",
                        primary: {
                            DEFAULT: "hsl(var(--primary))",
                            foreground: "hsl(var(--primary-foreground))"
                        },
                        secondary: {
                            DEFAULT: "hsl(var(--secondary))",
                            foreground: "hsl(var(--secondary-foreground))"
                        },
                        destructive: {
                            DEFAULT: "hsl(var(--destructive))",
                            foreground: "hsl(var(--destructive-foreground))"
                        },
                        muted: {
                            DEFAULT: "hsl(var(--muted))",
                            foreground: "hsl(var(--muted-foreground))"
                        },
                        accent: {
                            DEFAULT: "hsl(var(--accent))",
                            foreground: "hsl(var(--accent-foreground))"
                        },
                        popover: {
                            DEFAULT: "hsl(var(--popover))",
                            foreground: "hsl(var(--popover-foreground))"
                        },
                        card: {
                            DEFAULT: "hsl(var(--card))",
                            foreground: "hsl(var(--card-foreground))"
                        },
                    },
                    borderRadius: {
                        lg: "var(--radius)",
                        md: "calc(var(--radius) - 2px)",
                        sm: "calc(var(--radius) - 4px)"
                    },
                },
            },
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .animate-spin { animation: spin 1s linear infinite; }
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
    </style>
</head>
<body class="min-h-screen bg-gray-50 p-4 md:p-8">
    <!-- Enhanced Header -->
    <header class="text-center mb-12 md:mb-16 bg-gradient-to-r from-blue-50 via-indigo-50 to-blue-50 py-8 md:py-12 rounded-xl px-4">
        <div class="max-w-2xl mx-auto">
            <div class="inline-flex items-center justify-center bg-blue-200 px-4 py-2 rounded-full mb-4">
                <span class="text-xs font-semibold text-blue-700">🚀 POWERFUL URL SHORTENER</span>
            </div>
            <h1 class="text-4xl md:text-6xl font-bold mb-4 bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                Shorten URLs with Ease
            </h1>
            <p class="text-gray-600 text-lg md:text-xl mb-6 max-w-2xl mx-auto">
                Transform long, complex URLs into short, shareable links with advanced analytics and tracking
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <div class="flex items-center text-sm text-gray-600">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                    Instant shortening
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <span class="w-2 h-2 bg-indigo-600 rounded-full mr-2"></span>
                    Real-time analytics
                </div>
                <div class="flex items-center text-sm text-gray-600">
                    <span class="w-2 h-2 bg-blue-600 rounded-full mr-2"></span>
                    Custom branding
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto">
        <!-- Enhanced Input Form -->
        <div class="mb-8 border-2 border-blue-200 shadow-lg bg-white rounded-lg">
            <div class="bg-gray-50 pb-4 px-6 pt-6 rounded-t-lg">
                <h2 class="text-2xl font-semibold text-gray-900">Advanced URL Shortening</h2>
                <p class="text-gray-600 text-base">
                    Enter your long URL below and customize your shortened link with powerful features
                </p>
            </div>
            <div class="pt-6 px-6 pb-6">
                <form id="urlForm" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-600">Original URL</label>
                            <input
                                type="url"
                                id="originalUrl"
                                placeholder="https://example.com/very-long-url-path"
                                class="h-12 px-3 py-2 border border-gray-300 rounded-md text-base w-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                required
                            />
                        </div>
                        <div class="space-y-2">
                            <label class="text-sm font-medium text-gray-600">Custom Alias (Optional)</label>
                            <input
                                id="customAlias"
                                placeholder="my-custom-link"
                                class="h-12 px-3 py-2 border border-gray-300 rounded-md text-base w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent"
                            />
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="trackClicks" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500" checked />
                            <label for="trackClicks" class="text-sm text-gray-600">Track Clicks</label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="qrCode" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500" />
                            <label for="qrCode" class="text-sm text-gray-600">Generate QR Code</label>
                        </div>
                        <div class="flex items-center space-x-2">
                            <input type="checkbox" id="passwordProtect" class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500" />
                            <label for="passwordProtect" class="text-sm text-gray-600">Password Protect</label>
                        </div>
                    </div>
                    
                    <div class="flex flex-col md:flex-row gap-4 items-center">
                        <button 
                            type="submit" 
                            id="submitBtn"
                            class="h-12 px-8 text-base font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-md w-full md:w-auto disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center"
                            disabled
                        >
                            <span id="submitText">Create Short URL</span>
                        </button>
                        <button 
                            type="button" 
                            class="h-12 px-8 text-base font-medium border border-gray-300 hover:border-gray-400 text-gray-700 rounded-md w-full md:w-auto"
                        >
                            Advanced Options
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Shortened URLs List -->
        <div id="urlsList" class="hidden">
            <div class="bg-white border border-gray-200 rounded-lg">
                <div class="px-6 pt-6 pb-2">
                    <h2 class="text-xl font-semibold text-gray-900">Your Shortened URLs</h2>
                    <p class="text-gray-600 text-sm">
                        Click the copy button to share your shortened links
                    </p>
                </div>
                <div class="px-6 pb-6">
                    <div id="urlsContainer" class="space-y-4"></div>
                </div>
            </div>
        </div>

        <!-- Enhanced Statistics Dashboard -->
        <div class="mt-8 bg-white border-2 border-indigo-200 rounded-lg">
            <div class="bg-indigo-50 px-6 pt-6 pb-4 rounded-t-lg">
                <h2 class="text-2xl font-semibold text-gray-900">Advanced Analytics Dashboard</h2>
                <p class="text-gray-600 text-base">
                    Comprehensive insights into your shortened URL performance
                </p>
            </div>
            <div class="pt-6 px-6 pb-6">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-25 rounded-xl border border-blue-200 text-center">
                        <p id="totalLinks" class="text-3xl font-bold text-blue-600">0</p>
                        <p class="text-sm text-gray-600 mt-2">Total Links Created</p>
                    </div>
                    <div class="p-6 bg-gradient-to-br from-indigo-50 to-indigo-25 rounded-xl border border-indigo-200 text-center">
                        <p id="totalClicks" class="text-3xl font-bold text-indigo-600">0</p>
                        <p class="text-sm text-gray-600 mt-2">Total Clicks Today</p>
                    </div>
                    <div class="p-6 bg-gradient-to-br from-blue-50 to-blue-25 rounded-xl border border-blue-200 text-center">
                        <p id="activeLinks" class="text-3xl font-bold text-blue-600">0</p>
                        <p class="text-sm text-gray-600 mt-2">Active Links</p>
                    </div>
                    <div class="p-6 bg-gradient-to-br from-indigo-50 to-indigo-25 rounded-xl border border-indigo-200 text-center">
                        <p id="avgClicks" class="text-3xl font-bold text-indigo-600">0</p>
                        <p class="text-sm text-gray-600 mt-2">Avg. Clicks/Link</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Real-time Performance Metrics</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600">24h</p>
                            <p class="text-sm text-gray-600">Time Frame</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-indigo-600">+12.5%</p>
                            <p class="text-sm text-gray-600">Growth Rate</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-blue-600">98.7%</p>
                            <p class="text-sm text-gray-600">Uptime</p>
                        </div>
                        <div class="text-center">
                            <p class="text-2xl font-bold text-indigo-600">2.3s</p>
                            <p class="text-sm text-gray-600">Avg. Load Time</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-12 pt-8 border-t border-gray-200">
        <p class="text-sm text-gray-600">
            Powered by Short.ly - Simple and fast URL shortening
        </p>
    </footer>

    <script>
        // State management
        let originalUrl = '';
        let shortenedUrls = [];
        let isLoading = false;

        // DOM elements
        const urlForm = document.getElementById('urlForm');
        const originalUrlInput = document.getElementById('originalUrl');
        const customAliasInput = document.getElementById('customAlias');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const urlsList = document.getElementById('urlsList');
        const urlsContainer = document.getElementById('urlsContainer');
        const totalLinksEl = document.getElementById('totalLinks');
        const totalClicksEl = document.getElementById('totalClicks');
        const activeLinksEl = document.getElementById('activeLinks');
        const avgClicksEl = document.getElementById('avgClicks');

        // Event listeners
        originalUrlInput.addEventListener('input', (e) => {
            originalUrl = e.target.value;
            submitBtn.disabled = !originalUrl.trim() || isLoading;
        });

        urlForm.addEventListener('submit', handleSubmit);

        function handleSubmit(e) {
            e.preventDefault();
            if (!originalUrl.trim()) return;

            isLoading = true;
            submitBtn.disabled = true;
            submitText.innerHTML = '<span class="flex items-center"><span class="animate-spin mr-2">⏳</span>Shortening...</span>';

            // Simulate API call
            setTimeout(() => {
                const shortCode = Math.random().toString(36).substring(2, 8);
                const customAlias = customAliasInput.value.trim();
                const shortUrl = customAlias ? `https://short.ly/${customAlias}` : `https://short.ly/${shortCode}`;
                
                const newShortenedUrl = {
                    original: originalUrl,
                    short: shortUrl,
                    clicks: 0
                };
                
                shortenedUrls.unshift(newShortenedUrl); // Add to beginning
                renderUrlsList();
                updateStats();
                originalUrlInput.value = '';
                customAliasInput.value = '';
                originalUrl = '';
                
                isLoading = false;
                submitBtn.disabled = true;
                submitText.textContent = 'Create Short URL';
            }, 500);
        }

        function renderUrlsList() {
            if (shortenedUrls.length === 0) {
                urlsList.classList.add('hidden');
                return;
            }
            urlsList.classList.remove('hidden');
            
            urlsContainer.innerHTML = shortenedUrls.map((url, index) => `
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex-1 mb-4 md:mb-0 md:mr-4">
                        <p class="text-sm text-gray-600 mb-1 truncate max-w-xs">
                            ${url.original}
                        </p>
                        <p class="text-blue-600 font-medium truncate max-w-xs">
                            ${url.short}
                        </p>
                        <p class="text-xs text-gray-500 mt-1">
                            ${url.clicks} clicks
                        </p>
                    </div>
                    <button
                        onclick="copyToClipboard('${url.short}')"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-md w-full md:w-auto"
                    >
                        Copy Link
                    </button>
                </div>
            `).join('');
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Optional: Show a toast notification
                alert('Link copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy: ', err);
            });
        }

        function updateStats() {
            const totalLinks = shortenedUrls.length;
            const totalClicks = shortenedUrls.reduce((sum, url) => sum + url.clicks, 0);
            const activeLinks = shortenedUrls.filter(url => url.clicks > 0).length;
            const avgClicks = totalLinks > 0 ? Math.round(totalClicks / totalLinks) : 0;

            totalLinksEl.textContent = totalLinks;
            totalClicksEl.textContent = totalClicks;
            activeLinksEl.textContent = activeLinks;
            avgClicksEl.textContent = avgClicks;
        }

        // Initial render
        renderUrlsList();
        updateStats();
    </script>
</body>
</html>
