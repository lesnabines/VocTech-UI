<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>VocTech Accounting Login</title>
  <link rel="preconnect" href="https://googleapis.com">
  <link rel="stylesheet" href="https://googleapis.com">
  <link rel="stylesheet" href="{{ asset('login.css') }}">
  <style>
    :root {
      --bg: #040b0d;
      --bg-2: #062a2e;
      --teal: #10a3a8;
      --teal-bright: #2fd4dc;
      --card: #0d0f10;
      --field: #1b1d1f;
      --fg: #f2f5f5;
      --muted: #9aa5a6;
      --line: rgba(47, 212, 220, 0.35);
      --font-ui: "Inter", system-ui, -apple-system, "Segoe UI", sans-serif;
      --font-type: "Courier Prime", "Courier New", Courier, monospace;
      color-scheme: dark;
    }
    * { box-sizing: border-box; }
    html, body { min-height: 100%; margin: 0; padding: 0; }
    body {
      background: var(--bg);
      color: var(--fg);
      font-family: var(--font-ui);
      overflow-x: hidden;
    }
    .stage {
      position: relative;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      padding-left: max(16px, env(safe-area-inset-left, 0px));
      padding-right: max(16px, env(safe-area-inset-right, 0px));
      padding-block: 20px;
      background:
        radial-gradient(ellipse 40% 55% at 50% -5%, rgba(160, 230, 230, 0.35), transparent 70%),
        radial-gradient(ellipse 70% 60% at 22% 55%, rgba(16, 120, 125, 0.45), transparent 70%),
        radial-gradient(ellipse 60% 60% at 80% 50%, rgba(10, 70, 75, 0.35), transparent 70%),
        linear-gradient(180deg, #071518 0%, var(--bg) 100%);
      overflow: hidden;
      isolation: isolate;
    }
    .stage::before {
      content: "";
      position: absolute; inset: 0;
      z-index: -1;
      background: repeating-linear-gradient(125deg, rgba(255,255,255,0.025) 0 1px, transparent 1px 38px);
      pointer-events: none;
    }
    header { display: flex; align-items: center; gap: 12px; padding: 0 clamp(0px, 4vw, 40px); }
    .logo {
      width: 36px; height: 36px; border-radius: 50%;
      background: linear-gradient(135deg, var(--teal-bright), var(--teal));
      display: grid; place-items: center;
      flex-shrink: 0;
      box-shadow: 0 0 18px rgba(47, 212, 220, 0.35);
    }
    .logo svg { width: 20px; height: 20px; }
    .brand {
      font-family: var(--font-type);
      font-weight: 700;
      font-size: 1.05rem;
      letter-spacing: 0.02em;
      white-space: nowrap;
    }
    .caret {
      display: inline-block;
      width: 0.55em; height: 1.1em;
      margin-left: 2px;
      vertical-align: -0.18em;
      background: var(--teal-bright);
      animation: blink 1s steps(1) infinite;
    }
    @keyframes blink { 50% { opacity: 0; } }
    main {
      flex: 1;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      gap: 40px;
      padding-block: 48px 32px;
    }
    .headline { text-align: center; }
    .headline h1 {
      margin: 0;
      font-size: clamp(1.9rem, 5vw, 3rem);
      font-weight: 800;
      letter-spacing: -0.01em;
      background: linear-gradient(180deg, #e4f2f1 0%, #6fb3b0 100%);
      -webkit-background-clip: text; background-clip: text; color: transparent;
      text-wrap: balance;
    }
    .headline p {
      margin: 4px 0 0;
      font-size: clamp(1.4rem, 3.6vw, 2.1rem);
      font-weight: 700;
      color: var(--teal-bright);
    }
    .card-wrap { position: relative; width: 100%; max-width: 400px; }
    .frame {
      position: absolute; top: 50%; width: 260px; height: 1px;
      pointer-events: none;
    }
    .frame::before, .frame::after {
      content: ""; position: absolute; width: 1px; height: 150px;
      background: linear-gradient(var(--line), transparent);
    }
    .frame.left { right: calc(100% + 20px); background: linear-gradient(90deg, transparent, var(--line)); }
    .frame.left::before { right: 0; bottom: 1px; height: 130px; background: linear-gradient(0deg, var(--line), transparent); }
    .frame.left::after { right: 0; top: 1px; }
    .frame.right { left: calc(100% + 20px); background: linear-gradient(270deg, transparent, var(--line)); }
    .frame.right::before { left: 0; bottom: 1px; height: 130px; background: linear-gradient(0deg, var(--line), transparent); }
    .frame.right::after { left: 0; top: 1px; }
    .card {
      position: relative;
      background: var(--card);
      border: 1px solid rgba(47, 212, 220, 0.4);
      border-radius: 18px;
      padding: 30px 26px 26px;
      box-shadow: 0 0 40px rgba(16, 163, 168, 0.15), 0 20px 60px rgba(0,0,0,0.6);
    }
    .card h2 { margin: 0; text-align: center; font-size: 1.2rem; font-weight: 600; }
    .card .sub { margin: 6px 0 26px; text-align: center; font-size: 0.85rem; color: var(--muted); }
    form { display: flex; flex-direction: column; gap: 18px; }
    .field { display: flex; flex-direction: column; gap: 8px; }
    label { font-size: 0.82rem; color: #cfd6d6; }
    .input {
      display: flex; align-items: center; gap: 10px;
      background: var(--field);
      border: 1px solid transparent;
      border-radius: 10px;
      padding: 0 12px;
      transition: border-color .2s, box-shadow .2s;
    }
    .input:focus-within { border-color: var(--teal); box-shadow: 0 0 0 3px rgba(16,163,168,0.2); }
    .input svg { width: 18px; height: 18px; flex-shrink: 0; color: #c9d1d1; }
    .input input {
      flex: 1; min-width: 0;
      background: none; border: 0; outline: none;
      color: var(--fg); font: inherit; font-size: 0.9rem;
      padding: 13px 0;
    }
    .input input::placeholder { color: #6b7475; }
    .eye { background: none; border: 0; padding: 4px; cursor: pointer; color: #c9d1d1; display: grid; border-radius: 6px; }
    .eye:focus-visible { outline: 2px solid var(--teal-bright); }
    .forgot { align-self: flex-end; margin-top: -6px; font-size: 0.8rem; color: #dfe5e5; text-decoration: none; }
    .forgot:hover { color: var(--teal-bright); }
    .forgot:focus-visible { outline: 2px solid var(--teal-bright); outline-offset: 2px; }
    .btn {
      margin-top: 6px;
      border: 0; border-radius: 10px;
      padding: 13px;
      font: inherit; font-weight: 600; font-size: 0.95rem;
      color: #fff;
      background: linear-gradient(180deg, #15b3b8, #0b8d92);
      cursor: pointer;
      transition: filter .2s, transform .1s;
    }
    .btn:hover { filter: brightness(1.12); }
    .btn:active { transform: translateY(1px); }
    .btn:focus-visible { outline: 2px solid var(--teal-bright); outline-offset: 3px; }
    .msg { min-height: 1.2em; margin: 0; font-size: 0.8rem; text-align: center; color: var(--teal-bright); }
    .msg.err { color: #ff8a8a; }
    footer { text-align: center; font-size: 0.75rem; color: var(--muted); }
    @media (max-width: 900px) { .frame { display: none; } }
    @media (prefers-reduced-motion: reduce) { .caret { animation: none; } }
  </style>
</head>
<body>

<div class="stage">
  <header>
    <div class="logo" aria-hidden="true">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#04282b" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h2M12 18h4"/></svg>
    </div>
    <span class="brand" aria-label="VocTech Accounting"><span id="typed" aria-hidden="true"></span><span class="caret" aria-hidden="true"></span></span>
  </header>

  <main>
    <div class="headline">
      <h1>Build with Confidence</h1>
      <p>Deploy with Ease</p>
    </div>

    <div class="card-wrap">
      <span class="frame left" aria-hidden="true"></span>
      <span class="frame right" aria-hidden="true"></span>
      <section class="card">
        <h2>Welcome Back</h2>
        <p class="sub">Login to your account to continue</p>
        <form id="loginForm" method="POST" action="{{ route('login') }}">
          @csrf
          <div class="field">
            <label for="username">Username</label>
            <div class="input">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
              <input id="username" name="email" type="email" value="{{ old('email') }}" placeholder="Enter your email" required>
            </div>
          </div>
          <div class="field">
            <label for="password">Password</label>
            <div class="input">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><circle cx="12" cy="16" r="1"/></svg>
              <input id="password" name="password" type="password" placeholder="Enter your password" required>
              <button type="button" class="eye" id="togglePw" aria-label="Show password">
                <svg id="eyeIcon" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3l18 18"/><path d="M10.6 6.1A9.8 9.8 0 0 1 12 6c5 0 9 6 9 6a16 16 0 0 1-2.6 3.2M6.6 6.6A16 16 0 0 0 3 12s4 6 9 6a9 9 0 0 0 4.4-1.1"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
              </button>
            </div>
          </div>
          <a href="#forgot" class="forgot" id="forgot">Forgot password?</a>
          <button type="submit" class="btn">Login</button>
          <p class="msg {{ $errors->any() ? 'err' : '' }}" id="msg" role="status">{{ $errors->first() }}</p>
        </form>
      </section>
    </div>
  </main>

  <footer>© 2026 VocTech Accounting. All rights reserved.</footer>
</div>

<script src="{{ asset('login.js') }}"></script>

<script>
(function () {
  const text = "VocTech Accounting";
  const el = document.getElementById("typed");
const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
if (reduce) { el.textContent = text; return; }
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
const eyeOpen = '';
const eyeClosed = eyeIcon.innerHTML;
toggle.addEventListener("click", () => {
const show = pw.type === "password";
pw.type = show ? "text" : "password";
eyeIcon.innerHTML = show ? eyeOpen : eyeClosed;
toggle.setAttribute("aria-label", show ? "Hide password" : "Show password");
});
const msg = document.getElementById("msg");
document.getElementById("loginForm").addEventListener("submit", (e) => {
const email = document.getElementById("username").value.trim();
msg.classList.remove("err");
if (!/^[^\s@]+@[^\s@]+.[^\s@]+$/.test(email)) {
e.preventDefault();
msg.textContent = "Enter a valid email address.";
msg.classList.add("err");
return;
}
if (pw.value.length < 6) {
e.preventDefault();
msg.textContent = "Password must be at least 6 characters.";
msg.classList.add("err");
return;
}
msg.textContent = "Signing you in…";
});
document.getElementById("forgot").addEventListener("click", (e) => {
e.preventDefault();
msg.classList.remove("err");
msg.textContent = "Contact your designated system administrator for a password reset.";
});
</script>