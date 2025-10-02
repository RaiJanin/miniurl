const warnCont = document.getElementById('warnCont');
const warnMessage = document.getElementById('warnMessage');
const closeWarn = document.getElementById('closeWarn');

function warningFire(message) {
    warnCont.classList.remove('hidden');
    warnMessage.innerHTML = message;
}
window.warningFire = warningFire;

closeWarn.onclick = function () {
    warnCont.classList.add('hidden');
}