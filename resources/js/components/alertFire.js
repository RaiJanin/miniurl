const alertFireCont = document.getElementById('alertNoti');
const alertTitle = document.getElementById('alertTitle');
const alertMessage = document.getElementById('alertMessage');
const closeAlert = document.getElementById('closeAlert');

function alertFire(title, message) {
    alertFireCont.classList.remove('hidden');
    alertTitle.textContent = title;
    alertMessage.textContent = message;

    setTimeout(() => {
        alertFireCont.classList.add('hidden');
    }, 5000);
}
window.alertFire = alertFire;

closeAlert.onclick = function () {
    alertFireCont.classList.add('hidden');
}