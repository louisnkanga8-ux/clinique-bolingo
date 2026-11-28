/* Compatibilité des anciennes adresses où les deux formulaires partageaient une page. */
(() => {
  function route() {
    const page = location.pathname.split('/').pop();
    if (page === 'connexion.html' && location.hash === '#inscription') location.replace('inscription.html');
    if (page === 'inscription.html' && location.hash === '#connexion') location.replace('connexion.html');
  }
  route();
  window.addEventListener('hashchange', route);
})();
