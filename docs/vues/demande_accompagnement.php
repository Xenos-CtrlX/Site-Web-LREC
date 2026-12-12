<?php
if (!isset($titre)) {
    header('Location: ../index.php?action=demande_accompagnement');
    exit;
}
$resultat = $resultat ?? false;
$classe = $classe ?? '';
$titreMessage = $titreMessage ?? '';
$messageHtml = $messageHtml ?? '';
?>
<main>
    <section class="De Form text-center py-5 px-3">
        <h1 class="p-2">Demander de l’aide</h1>
        <?php if ($resultat) { ?>
            <div class="Msg <?php echo $classe; ?>">
                <p><strong><?php echo $titreMessage; ?></strong></p>
                <?php echo $messageHtml; ?>
            </div>
            <p><a href="index.php?action=demande_accompagnement">&larr; Retour au formulaire</a></p>
        <?php } else { ?>
            <div class="form-panneau">
                <p class="req-note"><span class="req">*</span> Champs obligatoires</p>
                <form action="index.php?action=demande_accompagnement" method="post" class="form-champs">
                    <!-- Piège à robots : invisible pour les humains -->
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" name="site_web" id="site_web" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="champ">
                        <label for="me">Pour qui est cette demande ? <span class="req" aria-hidden="true">*</span></label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="me" name="personne" value="moi" required>
                            <label class="form-check-label" for="me">Pour moi</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" id="other" name="personne" value="autre" required>
                            <label class="form-check-label" for="other">Pour quelqu'un d'autre</label>
                        </div>
                    </div>
                    <div class="champ ref-only ref-cache">
                        <label for="p_raison">Si vous avez coché la deuxième option : pourquoi le/la référez-vous pour obtenir de l'aide ? <span class="req" aria-hidden="true">*</span></label>
                        <textarea name="p_raison" id="p_raison" class="form-control" rows="4" placeholder="ex. commentaire inquiétant, action inquiétante ou autre" maxlength="3000"></textarea>
                    </div>
                    <div class="champ ref-only ref-cache">
                        <label for="O_nom">Son nom <span class="req" aria-hidden="true">*</span></label>
                        <input type="text" id="O_nom" name="o_nom" class="form-control" placeholder="Son nom" maxlength="80">
                    </div>
                    <div class="champ">
                        <label for="raison">Raison de la demande d'aide <span class="req" aria-hidden="true">*</span></label>
                        <select class="form-select" id="raison" name="raison" required>
                            <option value="aide">Demander de l'aide</option>
                            <option value="intervenant">Parler à un intervenant</option>
                            <option value="accompagner">Demander un accompagnement</option>
                            <option value="referer" class="ref-only">Référer un jeune</option>
                        </select>
                    </div>
                    <div class="champ">
                        <label for="V_nom">Votre nom <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" id="V_nom" name="v_nom" placeholder="Votre nom" maxlength="80" required>
                    </div>
                    <div class="champ">
                        <label for="mail">Votre courriel (ou téléphone) <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="email" id="mail" name="courriel" placeholder="contact@example.com" maxlength="120">
                    </div>
                    <div class="champ">
                        <label for="cell">Votre téléphone (ou courriel) <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="tel" id="cell" name="telephone" placeholder="(000) 000-0000" maxlength="20">
                    </div>
                    <div class="champ">
                        <label for="description">Votre commentaire</label>
                        <textarea class="form-control" rows="4" name="description" id="description" placeholder="ex. pourquoi vous faites cette demande, ou autre question" maxlength="3000"></textarea>
                    </div>
                    <button type="submit" class="btn-envoyer btn-envoyer-bleu">Soumettre</button>
                </form>
            </div>
        <?php } ?>
    </section>
    <script>
        // « Pour qui est cette demande ? »
        // Seulement si « Pour quelqu'un d'autre » est coché : on montre « pourquoi le/la référez-vous »,
        // « Son nom » et l'option « Référer un jeune ». Sinon (rien de coché ou « Pour moi ») : tout est caché.
        (function () {
            var autre = document.getElementById('other');
            var moi = document.getElementById('me');
            var raison = document.getElementById('raison');
            if (!autre || !moi || !raison) return;
            var champs = document.querySelectorAll('.champ.ref-only');
            var optionReferer = raison.querySelector('option[value="referer"]');

            function majReferencement() {
                var pourAutre = autre.checked;
                champs.forEach(function (champ) {
                    champ.classList.toggle('ref-cache', !pourAutre);
                    champ.querySelectorAll('input, textarea').forEach(function (el) {
                        el.required = pourAutre;
                        el.disabled = !pourAutre;
                    });
                });
                // L'option est retirée de la liste (cacher une <option> ne marche pas dans tous les navigateurs).
                if (pourAutre && !optionReferer.parentNode) {
                    raison.appendChild(optionReferer);
                } else if (!pourAutre && optionReferer.parentNode) {
                    if (raison.value === 'referer') raison.value = 'aide';
                    optionReferer.remove();
                }
            }

            autre.addEventListener('change', majReferencement);
            moi.addEventListener('change', majReferencement);
            window.addEventListener('pageshow', majReferencement); // retour arrière : le navigateur peut garder le bouton coché
            majReferencement();
        })();
    </script>
</main>
