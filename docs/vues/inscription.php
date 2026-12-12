<?php
/**
 * @var string $titre
 * @var bool $resultat
 * @var string $classe
 * @var string $titreMessage
 * @var string $messageHtml
 * @var array<int, string> $programmes
 * @var int $programmeChoisi
 * @var bool $connexionRequise
 * @var ?array<string, mixed> $attente
 * @var bool $estConnecte
 */
require_once __DIR__ . '/../coeur/form_helpers.php';

if (!isset($titre)) {
    header('Location: ../index.php?action=inscription');
    exit;
}
?>
<main>
    <section class="Co Form text-center py-5 px-3">
        <h1 class="p-2">Inscrire votre enfant</h1>
        <?php if ($connexionRequise && $attente) { ?>
            <!-- Inscription envoyée hors connexion : il faut se connecter pour la sauvegarder -->
            <div class="Msg Msg-attente form-panneau">
                <p><strong>Il reste une étape : connectez-vous pour sauvegarder l’inscription</strong></p>
                <p>
                    L’inscription de <strong><?= escapeHtml($attente['prenom_enfant'] . ' ' . $attente['nom_enfant']) ?></strong>
                    au programme <strong><?= escapeHtml($attente['programme_nom']) ?></strong> est prête,
                    mais elle n’est pas encore enregistrée. Connectez-vous à votre espace (ou créez un compte) :
                    elle sera sauvegardée automatiquement dans votre compte.
                </p>
                <div class="Btn mt-3">
                    <a class="btn-envoyer d-inline-block px-4 py-2 m-1 text-decoration-none" href="#" data-bs-toggle="modal" data-bs-target="#fenetreConnexion">Se connecter</a>
                    <a class="btn-sky d-inline-block px-4 py-2 m-1 text-decoration-none" href="gestion/gestion-creer_compte.php">Créer un compte</a>
                </div>
            </div>
            <p class="mt-3"><a href="index.php?action=inscription">&larr; Modifier le formulaire</a></p>
            <script>
                // Ouvre directement la fenêtre de connexion
                document.addEventListener('DOMContentLoaded', function () {
                    var f = document.getElementById('fenetreConnexion');
                    if (f && window.bootstrap) bootstrap.Modal.getOrCreateInstance(f).show();
                });
            </script>
        <?php } elseif ($resultat) { ?>
            <div class="Msg <?php echo $classe; ?>">
                <p><strong><?php echo $titreMessage; ?></strong></p>
                <?php echo $messageHtml; ?>
            </div>
            <p><a href="index.php?action=inscription">&larr; Retour au formulaire</a></p>
        <?php } else { ?>
            <div class="form-panneau">
                <?php if (!$estConnecte) { ?>
                    <p class="info-connexion">Vous devrez vous connecter (ou créer un compte) après l’envoi pour que l’inscription soit sauvegardée dans votre espace.</p>
                <?php } ?>
                <p class="req-note"><span class="req">*</span> Champs obligatoires</p>
                <form action="index.php?action=inscription" method="post" class="form-champs">
                    <!-- Piège à robots : invisible pour les humains -->
                    <div style="position:absolute;left:-9999px;" aria-hidden="true">
                        <label for="site_web">Ne pas remplir</label>
                        <input type="text" name="site_web" id="site_web" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="row g-0 column-gap-0">
                        <div class="col-md-6 pe-md-2">
                            <div class="champ">
                                <label for="K-nom">Nom de l'enfant <span class="req" aria-hidden="true">*</span></label>
                                <input class="form-control" type="text" id="K-nom" name="nom_enfant" placeholder="Le nom de l'enfant" maxlength="80" required>
                            </div>
                        </div>
                        <div class="col-md-6 ps-md-2">
                            <div class="champ">
                                <label for="K-prenom">Prénom de l'enfant <span class="req" aria-hidden="true">*</span></label>
                                <input class="form-control" type="text" id="K-prenom" name="prenom_enfant" placeholder="Le prénom de l'enfant" maxlength="80" required>
                            </div>
                        </div>
                    </div>
                    <div class="champ">
                        <label for="prog">Choisir un programme <span class="req" aria-hidden="true">*</span></label>
                        <select id="prog" name="programme" class="form-select" required>
                            <?php if (empty($programmes)) { ?>
                                <option value="">Aucun programme disponible</option>
                            <?php } ?>
                            <?php foreach ($programmes as $value => $label) { ?>
                                <?php $value = (int) $value; ?>
                                <option value="<?php echo $value; ?>" <?php echo $value === (int) $programmeChoisi ? ' selected' : ''; ?>>
                                    <?php echo htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="champ">
                        <label for="mail">Votre courriel <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="email" id="mail" name="courriel" placeholder="contact@example.com" maxlength="120" required>
                    </div>
                    <div class="champ">
                        <label for="cell">Votre téléphone <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="tel" id="cell" name="telephone" placeholder="(000) 000-0000" maxlength="20" required>
                    </div>
                    <div class="champ">
                        <label for="P-nom">Votre nom <span class="req" aria-hidden="true">*</span></label>
                        <input class="form-control" type="text" id="P-nom" name="nom_parent" placeholder="Votre nom" maxlength="80" required>
                    </div>
                    <div class="champ">
                        <label for="information">Informations pertinentes</label>
                        <textarea class="form-control" rows="4" name="information" id="information" placeholder="Allergie, habitude ou autre" maxlength="2000"></textarea>
                    </div>
                    <button type="submit" class="btn-envoyer">Soumettre</button>
                </form>
            </div>
        <?php } ?>
    </section>
</main>
