/* Fonctions JavaScript propres à l'administration LREC. */
(() => {
    'use strict';

    async function telechargerRecherchePDF(elementId, nomFichier) {
        const contenu = document.getElementById(elementId);
        if (!contenu) {
            alert('Les informations à télécharger sont introuvables.');
            return;
        }
        if (typeof window.html2pdf !== 'function') {
            alert('Le module PDF n’est pas disponible. Vérifiez votre connexion Internet et réessayez.');
            return;
        }

        const zonePDF = document.createElement('div');
        zonePDF.className = 'pdf-export-clone';
        const copie = contenu.cloneNode(true);
        copie.removeAttribute('id');
        zonePDF.appendChild(copie);
        document.body.appendChild(zonePDF);

        const largeurPDF = Math.max(1100, contenu.scrollWidth, contenu.getBoundingClientRect().width);
        zonePDF.style.width = largeurPDF + 'px';
        copie.style.width = '100%';
        copie.style.maxWidth = 'none';
        zonePDF.querySelectorAll('.bloc, .table-responsive').forEach(element => {
            element.style.overflow = 'visible';
            element.style.maxWidth = 'none';
        });
        zonePDF.querySelectorAll('table').forEach(table => {
            table.style.width = '100%';
            table.style.minWidth = '0';
            table.style.tableLayout = 'auto';
        });

        try {
            await window.html2pdf().set({
                margin: [8, 8, 8, 8],
                filename: nomFichier,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: {
                    scale: 1.5,
                    useCORS: true,
                    backgroundColor: '#ffffff',
                    scrollX: 0,
                    scrollY: 0,
                    windowWidth: Math.ceil(largeurPDF),
                    windowHeight: Math.max(900, zonePDF.scrollHeight)
                },
                jsPDF: { unit: 'mm', format: 'a4', orientation: 'landscape' },
                pagebreak: { mode: ['css', 'legacy'], avoid: ['.bloc', 'tr'] }
            }).from(zonePDF).save();
        } catch (erreur) {
            console.error('Erreur pendant la création du PDF :', erreur);
            alert('Le PDF n’a pas pu être créé. Réessayez après avoir actualisé la page.');
        } finally {
            zonePDF.remove();
        }
    }

    document.addEventListener('click', evenement => {
        const bouton = evenement.target.closest('[data-pdf-element]');
        if (!bouton) return;
        telechargerRecherchePDF(bouton.dataset.pdfElement, bouton.dataset.pdfFilename || 'recherche-utilisateur.pdf');
    });
})();
