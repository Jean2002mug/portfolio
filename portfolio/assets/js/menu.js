const menuButton = document.querySelector('.menu-toggle');
const mobileMenu = window.matchMedia('(max-width: 740px)');

function resetMenu() {
  menuButton.hidden = !mobileMenu.matches;
  menuButton.setAttribute('aria-expanded', 'false');
}

menuButton.addEventListener('click', () => {
  const open = menuButton.getAttribute('aria-expanded') === 'true';
  menuButton.setAttribute('aria-expanded', String(!open));
});
document.addEventListener('keydown', event => {
  if (event.key === 'Escape' && menuButton.getAttribute('aria-expanded') === 'true') {
    resetMenu();
    menuButton.focus();
  }
});
mobileMenu.addEventListener('change', resetMenu);
resetMenu();
