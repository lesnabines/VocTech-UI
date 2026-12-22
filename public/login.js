(function () {
  const text = "VocTech Accounting";
  const el = document.getElementById("typed");
  if (!el) return;
  let i = 0, deleting = false;
  function tick() {
    el.textContent = text.slice(0, i);
    let delay = deleting ? 45 : 90 + Math.random() * 60;
    if (!deleting && i === text.length) { deleting = true; delay = 2600; }
    else if (deleting && i === 0) { deleting = false; delay = 600; }
    i += deleting ? -1 : 1;
    if (!deleting && i > text.length) i = text.length;
    setTimeout(tick, delay);
  }
  tick();
})();

const pw = document.getElementById("password");
const toggle = document.getElementById("togglePw");
const eyeIcon = document.getElementById("eyeIcon");
if (pw && toggle && eyeIcon) {
  const eyeOpen = '<path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>';
  const eyeClosed = eyeIcon.innerHTML;
  toggle.addEventListener("click", () => {
    const show = pw.type === "password";
    pw.type = show ? "text" : "password";
    eyeIcon.innerHTML = show ? eyeOpen : eyeClosed;
  });
}
