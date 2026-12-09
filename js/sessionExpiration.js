let inactivityTimer;
const timeout = 15 * 60 * 1000; // 15 minutes in milliseconds

function resetTimer() {

    clearTimeout(inactivityTimer);
    inactivityTimer = setTimeout(logout, timeout);

}

function logout() {
    const form = document.createElement("form");
    form.method = "POST";
    form.action = "backend/logout.php";

    document.body.appendChild(form);
    form.submit();
}


document.addEventListener("mousemove", resetTimer);
document.addEventListener("keydown", resetTimer);
document.addEventListener("click", resetTimer);
document.addEventListener("scroll", resetTimer);
document.addEventListener("touchstart", resetTimer);
resetTimer();