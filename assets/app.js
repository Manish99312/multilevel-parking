document.addEventListener('DOMContentLoaded', () => {
  if (document.querySelector('.login-box')) document.body.classList.add('login-page');
  document.querySelectorAll('.sidebar a').forEach(a => { if (a.pathname === location.pathname) a.classList.add('active'); });
  if (!document.querySelector('.sidebar')) return;
  const b = document.createElement('button');
  b.className = 'menu-btn'; b.textContent = 'Menu';
  b.onclick = () => document.body.classList.toggle('menu-open');
  document.body.appendChild(b);
});
