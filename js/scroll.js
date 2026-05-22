document.addEventListener('DOMContentLoaded', () =>
{
    const srrollPos = localStorage.getItem("scrollPos");
    if (srrollPos !== null) {
        window.scrollTo(0, parseInt(srrollPos));
    }
})
window.onbeforeunload = function() {
    localStorage.setItem("scrollPos", scrollY);
}