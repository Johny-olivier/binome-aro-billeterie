// Bascule l'état affiché de chaque maquette : normal, chargement, vide, erreur, succès.
document.querySelectorAll('.ecran').forEach((ecran) => {
    const maquette = ecran.querySelector('.maquette');
    const boutons = ecran.querySelectorAll('.barre-etats button');

    boutons.forEach((bouton) => {
        bouton.addEventListener('click', () => {
            boutons.forEach((autre) => {
                const actif = autre === bouton;
                autre.classList.toggle('actif', actif);
                autre.setAttribute('aria-pressed', String(actif));
            });

            maquette.dataset.etat = bouton.dataset.etat;
        });
    });
});
