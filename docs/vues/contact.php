<?php
if (!isset($titre)) {
    header('Location: ../index.php?action=contact');
    exit;
}
$resultat = $resultat ?? false;
$classe = $classe ?? '';
$titreMessage = $titreMessage ?? '';
$messageHtml = $messageHtml ?? '';
?>
<main>
    <!-- Coordonnées + carte -->
    <section class="Co Intro container py-5">
        <div class="text-center mb-5">
            <h1 class="Grand-Titre">Nous contacter</h1>
            <h2 class="Sous-Titre pt-2 fs-6 fw-bold">Une question ? Notre équipe est là pour vous</h2>
            <p class="Co-Text Texte-gris text-justify mx-auto">
                Une question sur nos programmes ou nos activités ? Notre équipe est là pour vous
                accompagner. N’hésitez pas à nous contacter pour obtenir plus d’informations ou pour
                discuter de vos besoins.
            </p>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="Co-Carte p-4">
                            <h3><i class="bi bi-geo-alt-fill"></i> Adresse</h3>
                            <address class="Co-Adresse">
                                <span>110-1170, boulevard</span>
                                <span>Curé&#8209;Labelle</span>
                                <span>Laval (Québec)</span>
                                <span>H7V&nbsp;2V5</span>
                            </address>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="Co-Carte p-4">
                            <h3><i class="bi bi-telephone-fill"></i> Téléphone</h3>
                            <p><a href="tel:4509343313">450-934-3313</a></p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="Co-Carte p-4">
                            <h3><i class="bi bi-envelope-fill"></i> Courriel</h3>
                            <p><a href="mailto:infos@centre-lrec.com">infos@centre-lrec.com</a></p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="Co-Carte p-4">
                            <h3><i class="bi bi-clock-fill"></i> Horaires</h3>
                            <p><a href="index.php?action=horaire">Voir les horaires</a></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="Co-Map h-100">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d5588.548310678483!2d-73.75568292327709!3d45.54481022805623!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4cc923a85e919c1f%3A0x4990f3138dfe68c!2s1170%20Bd%20Cur%C3%A9-Labelle%2C%20Laval%2C%20QC%20H7V%202V5!5e0!3m2!1sen!2sca!4v1794218810471!5m2!1sen!2sca" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- Formulaire -->
    <section class="Co Form Co-Form text-center py-5 px-3">
        <h2 class="p-2">Envoyez-nous un message</h2>
        <?php if ($resultat) { ?>
            <div class="Msg <?php echo $classe; ?>">
                <p><strong><?php echo $titreMessage; ?></strong></p>
                <?php echo $messageHtml; ?>
            </div>
            <p><a href="index.php?action=contact">&larr; Retour au formulaire</a></p>
        <?php } else { ?>
            <div class="form-panneau">
                <p class="req-note"><span class="req">*</span> Champs obligatoires</p>
                <form action="index.php?action=contact" method="post" class="form-champs">
                    <!-- Piège à robots : invisible pour les humains -->
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" name="site_web" id="site_web" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="champ">
                        <label for="raison">Raison du message <span class="req" aria-hidden="true">*</span></label>
                        <select class="form-select" id="raison" name="raison" required>
                            <option value="question">Question</option>
                            <option value="projet">Proposition de projet</option>
                            <option value="erreur">Erreur possible</option>
                            <option value="collab">Collaboration</option>
                            <option value="partenaria">Proposition de partenariat</option>
                        </select>
                    </div>
                    <div class="champ">
                        <label for="nom">Votre nom <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" id="nom" name="nom" placeholder="Votre nom" maxlength="80" required>
                    </div>
                    <div class="champ">
                        <label for="mail">Votre courriel <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="email" id="mail" name="courriel" placeholder="contact@example.com" maxlength="120" required>
                    </div>
                    <div class="champ">
                        <label for="cell">Votre téléphone</label>
                        <input class="form-control" type="tel" id="cell" name="telephone" placeholder="(000) 000-0000" maxlength="20">
                    </div>
                    <div class="champ">
                        <label for="description">Votre commentaire <span class="req" aria-hidden="true">*</span></label>
                        <textarea class="form-control" rows="4" name="description" id="description" placeholder="Votre commentaire" maxlength="3000" required></textarea>
                    </div>
                    <button type="submit" class="btn-envoyer">Soumettre</button>
                </form>
            </div>
        <?php } ?>
    </section>
</main>
