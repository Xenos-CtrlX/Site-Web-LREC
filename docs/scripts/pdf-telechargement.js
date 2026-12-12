/*
 * Téléchargement PDF complet (html2pdf.js).
 *
 * Remplace le comportement des boutons [data-pdf-element] sans toucher à
 * administration.js : ce script intercepte le clic en premier (phase de capture)
 * et empêche l'ancien gestionnaire de se déclencher en double.
 *
 * Ce qui causait un PDF incomplet :
 *  - les tableaux sont dans .table-responsive (overflow:auto) : html2canvas ne
 *    capture que la partie visible, donc les colonnes de droite étaient coupées ;
 *  - la capture dépendait de la largeur de l'écran et du défilement de la page ;
 *  - une seule page A4 portrait pour un tableau de 9 colonnes.
 * Solution : on photographie une COPIE du bloc, placée dans un conteneur de
 * largeur fixe, sans overflow, puis on génère un PDF A4 paysage multi-pages.
 */
(function () {
  'use strict';

  var LARGEUR_PX = 1100;          // largeur fixe de la capture
  var HAUTEUR_CANVAS_MAX = 16000; // limite sûre d'un canvas selon les navigateurs

  function attendreHtml2pdf() {
    return new Promise(function (resolve, reject) {
      var essais = 0;
      (function verifier() {
        if (window.html2pdf) { resolve(window.html2pdf); return; }
        if (++essais > 100) { reject(new Error('Bibliothèque html2pdf non chargée.')); return; }
        setTimeout(verifier, 100);
      })();
    });
  }

  function telechargerBlob(blob, nom) {
    var url = URL.createObjectURL(blob);
    var a = document.createElement('a');
    a.href = url;
    a.download = nom;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    setTimeout(function () { URL.revokeObjectURL(url); }, 10000);
  }

  function preparerCopie(source) {
    var conteneur = document.createElement('div');
    conteneur.style.cssText =
      'position:absolute;left:0;top:0;z-index:-1;pointer-events:none;' +
      'width:' + LARGEUR_PX + 'px;background:#fff;color:#000;';
    var copie = source.cloneNode(true);
    copie.removeAttribute('id');
    copie.style.width = '100%';
    copie.style.maxWidth = 'none';
    copie.style.overflow = 'visible';
    var defilants = copie.querySelectorAll('.table-responsive');
    for (var i = 0; i < defilants.length; i++) {
      defilants[i].style.overflow = 'visible';
      defilants[i].style.maxWidth = 'none';
      defilants[i].style.width = '100%';
    }
    var tableaux = copie.querySelectorAll('table');
    for (var j = 0; j < tableaux.length; j++) {
      tableaux[j].style.width = '100%';
      tableaux[j].style.maxWidth = 'none';
    }
    conteneur.appendChild(copie);
    document.body.appendChild(conteneur);
    return { conteneur: conteneur, copie: copie };
  }

  async function genererPdf(bouton) {
    var idElement = bouton.getAttribute('data-pdf-element');
    var nomFichier = bouton.getAttribute('data-pdf-filename') || 'document.pdf';
    var source = document.getElementById(idElement);
    if (!source) { alert('Contenu à exporter introuvable.'); return; }

    var texteOriginal = bouton.textContent;
    var scrollX = window.scrollX, scrollY = window.scrollY;
    var prepare = null;
    bouton.disabled = true;
    bouton.textContent = 'Création du PDF…';

    try {
      var html2pdf = await attendreHtml2pdf();
      if (document.fonts && document.fonts.ready) { await document.fonts.ready; }
      window.scrollTo(0, 0); // html2canvas décale la capture si la page est défilée

      prepare = preparerCopie(source);
      await new Promise(function (r) { requestAnimationFrame(function () { requestAnimationFrame(r); }); });

      var hauteur = prepare.copie.scrollHeight || prepare.copie.offsetHeight || 1;
      var echelle = Math.max(1, Math.min(2, HAUTEUR_CANVAS_MAX / hauteur));

      var options = {
        margin: [10, 8, 10, 8],
        filename: nomFichier,
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: {
          scale: echelle,
          useCORS: true,
          backgroundColor: '#ffffff',
          scrollX: 0,
          scrollY: 0,
          windowWidth: LARGEUR_PX,
          logging: false
        },
        jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' },
        pagebreak: { mode: ['css', 'legacy'], avoid: ['tr', 'h2', '.informations-parent'] }
      };

      var blob = await html2pdf().set(options).from(prepare.copie).outputPdf('blob');
      if (!blob || blob.size < 1000) { throw new Error('PDF vide.'); }
      telechargerBlob(blob, nomFichier);
    } catch (erreur) {
      console.error('Erreur PDF :', erreur);
      alert('Le PDF n’a pas pu être créé. Réessayez dans un instant.');
    } finally {
      if (prepare && prepare.conteneur.parentNode) { prepare.conteneur.parentNode.removeChild(prepare.conteneur); }
      window.scrollTo(scrollX, scrollY);
      bouton.disabled = false;
      bouton.textContent = texteOriginal;
    }
  }

  document.addEventListener('click', function (evenement) {
    var cible = evenement.target;
    var bouton = cible && cible.closest ? cible.closest('[data-pdf-element]') : null;
    if (!bouton) { return; }
    evenement.preventDefault();
    evenement.stopImmediatePropagation(); // coupe l'ancien gestionnaire (pas de double téléchargement)
    if (!bouton.disabled) { genererPdf(bouton); }
  }, true);
})();
