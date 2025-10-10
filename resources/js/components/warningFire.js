const warnCont = document.getElementById('warnCont');
const warnMessage = document.getElementById('warnMessage');
const closeWarn = document.getElementById('closeWarn');
const textColors = document.getElementById('text-colors');
const errorType = document.getElementById('error-type');

function warningFire(message, type = null) {
    warnCont.classList.remove('hidden');
    warnMessage.innerHTML = message;

    if(type == 'error') {
        errorType.textContent = 'Warning';
        warnCont.classList.add('border-red-700', 'bg-red-50');
        textColors.classList.add('text-red-700');
        warnMessage.classList.add('text-red-700');
        closeWarn.classList.add('text-red-500', 'border-red-100', 'hover:shadow-[inset_0_-100px_0_0_#bd1919]', 'shadow-[inset_0_0_0_0_#bd1919]');
    } else 
    if(type == 'caution') {
        errorType.textContent = 'Caution';
        warnCont.classList.add('border-yellow-700', 'bg-yellow-50');
        textColors.classList.add('text-yellow-700');
        warnMessage.classList.add('text-yellow-700');
        closeWarn.classList.add('text-red-500', 'border-red-100', 'hover:shadow-[inset_0_-100px_0_0_#e7aa00]', 'shadow-[inset_0_0_0_0_#e7aa00]');
    }
}
window.warningFire = warningFire;

closeWarn.onclick = function () {
    warnCont.classList.add('hidden');
}