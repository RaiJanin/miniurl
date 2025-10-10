import './bootstrap';
import '../js/components/alertFire.js';
import '../js/components/confirmFire.js';
import '../js/components/pagination.js';
import '../js/components/warningFire.js';

const urlInput = document.getElementById('urlInput');
const origUrlInput = document.getElementById('original-url');
const customAlias = document.getElementById('custom-alias');
const linkName = document.getElementById('link-name');
const submitBtn = document.getElementById('submit-btn');
const submitText = document.getElementById('submitText');

const urlList = document.getElementById('urlsList');
const urlsContainer = document.getElementById('urlsContainer');
const searchInput = document.getElementById('searchInput');
const urlListH2 = document.getElementById('url-list-h2');
const urlListInfo = document.getElementById('url-list-info');

const infoUi = document.getElementById('info-ui');
const infoTitle = document.getElementById('info-title');
const infoText = document.getElementById('info-text');

const pagination = document.getElementById('pagination');
const paginationMeta = document.getElementById('pagination-meta');

const loader1 = document.getElementById('loader-1');

loadUrls();

searchInput.addEventListener('input', function () {
    loadUrls();
});

function loadUrls(page = 1) {
    
    loader1.classList.remove('hidden');
    urlsContainer.innerHTML = '';
    pagination.innerHTML = '';
    paginationMeta.innerHTML = '';

    const searchVal = searchInput.value.toLowerCase().replace(" ","");

    fetch(`${window.appRoutes.loadUrlsApi}?page=${page}&find=${searchVal}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json'
        }
    })
    .then(response => {
        if(!response.ok) {
            throw new Error(response.statusText);
        }
        return response.json();
    })
    .then(load => {
        let enable;
        if(load.hasUrls && load.data.length !== 0) {
            enable = true;
        } else {
            enable = false;
        }

        handlePagination(load.meta, load.links, enable);
        if(!load.hasUrls) {
            urlList.classList.add('hidden');
            infoUi.classList.remove('hidden');
            infoTitle.textContent = 'No Urls Yet'
            infoText.textContent = 'We couldn’t find any URLs. Add your first one';
            return;
        }
        urlList.classList.remove('hidden');
        infoUi.classList.add('hidden');

        if(load.data.length === 0) {
            urlListH2.textContent = '';
            urlListInfo.textContent = 'No urls found on your search';
            urlsContainer.innerHTML = '';
            return;
        }
        urlListH2.textContent = 'Your Shortened URLs';
        urlListInfo.textContent = 'Click the copy button to share your shortened links';

        urlsContainer.innerHTML = load.data.map(url => `
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between p-4 border border-gray-200 rounded-lg">
                <div class="flex-1 mb-4 md:mb-0 md:mr-4">
                    <p class="text text-gray-900 font-medium mb-1 break-words">
                        ${url.linkName}
                    </p>
                    <p class="text-sm text-gray-600 mb-1 max-w-xs sm:max-w-lg break-all">
                        ${url.longUrl}
                    </p>
                    <a href="/${url.shortCode}" id="href-click" target="_blank" class="text-blue-600 font-medium truncate max-w-xs">
                        ${window.appUrl}/${url.shortCode}
                    </a>
                    <p class="text-xs text-gray-500 mt-1">
                        ${url.clicks} clicks
                    </p>
                </div>
                <button
                    onclick="copyToClipboard('${window.appUrl}/${url.shortCode}', this)"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 hover:bg-gray-300 rounded-md w-full md:w-auto mr-0 sm:mr-4 mb-4 sm:mb-0"
                >
                    Copy Link
                </button>
                <button
                    onclick="deleteUrl('${url.shortCode}', this)"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 hover:bg-red-500 rounded-md w-full md:w-auto disabled:opacity-50 disabled:cursor-not-allowed"
                    data-url-code="${url.shortCode}"
                >
                    Delete
                </button>
            </div>
        `).join('');

        document.getElementById('href-click').addEventListener('click', function () {
            loadUrls();
        });

    })
    .catch(error => {
        console.error(error);
        warningFire(error, 'error')
    })
    .finally(() => {
        loader1.classList.add('hidden');
    })
}
window.loadUrls = loadUrls;

origUrlInput.addEventListener('input', function () {
    if(!origUrlInput.value.trim()) {
        submitBtn.disabled = true;
        return;
    }
    if(origUrlInput.validity.valid) {
        submitBtn.disabled = false;
    } else {
        submitBtn.disabled = true;
    }
});

submitBtn.addEventListener('click', function() {
    const button = this;
    button.disabled = true;
    submitText.innerHTML = `<span class="flex items-center"><span class="animate-spin mr-2"><i class="fa-solid fa-circle-notch"></i></span>Shortening...</span>`

    fetch( window.appRoutes.submitApi, {
        method: 'POST',
        headers: {
            'Content-type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        credentials: 'include',
        body: JSON.stringify({
            longUrl: origUrlInput.value.trim(),
            linkName: linkName.value.trim(),
            customAlias: customAlias.value.trim()
        })
    })
    .then(async response => {
        const reply = await response.json();
        if(!response.ok) {
            console.log(response.statusText);
            if(reply.errors) {
                console.log("sHOW ERRORS LOG: "+reply.errors);
                warningFire(reply.errors.join('<br>'), 'caution');
            } else {
                warningFire(reply.message, 'caution');
            }
            return;
        }
        
        if(!reply.success) {
            console.log('Response from server: '+reply.message);
            warningFire(reply.message+'<br>'+reply.reason, 'caution');
            return;
        }
        alertFire('Success', reply.message);
        origUrlInput.value = '';
        linkName.value = '';
        customAlias.value = '';
        warnCont.classList.add('hidden');
        loadUrls();
    })
    .catch(error => {
        console.error(error);
        warningFire(error, 'error');
    }).finally(() => {
        submitText.textContent = 'Create Short URL';
        button.disabled = true;
        urlList.classList.remove('hidden');
        urlList.scrollIntoView({block: 'nearest', behavior: 'smooth'});
    });
});

function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(() => {

        alertFire('Success', 'URL Copied to Clipboard');
        button.textContent = 'Copied';

        setTimeout(() => {
            button.textContent = 'Copy Link';
        }, 5000);
        warnCont.classList.add('hidden');
    }).catch(err => {
        console.error('Failed to copy: ', err);
        warningFire('Failed to copy: '+err, 'error')
    });
}
window.copyToClipboard = copyToClipboard;

function deleteUrl(shortCode, button) {

    showConfirmationModal("Confirm Delete?", "Are you sure you want to delete this URL?", () => {
        button.disabled = true;
        button.textContent = 'Deleting...';

        fetch(`${window.appRoutes.deleteUrlApi}/${shortCode}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(async response => {
            const reply = await response.json();
            if(reply.success) {
                loadUrls();
                alertFire('Success', reply.message);
                warnCont.classList.add('hidden');
            }
        })
        .catch(error => {
            console.error(error);
            warningFire(error, 'error');
            return;
        })
        .finally(() => {
            button.disabled = false;
            button.textContent = 'Delete';
        })
    });
}
window.deleteUrl = deleteUrl;

function refreshList() {
    loadUrls();
}
window.refreshList = refreshList;