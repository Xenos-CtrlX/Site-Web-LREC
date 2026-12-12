<!--Page d'accueil-->
<main class="Ac">

    <!--Héros-->
    <section class="Intro container-fluid px-5 pt-4 pb-4">
        <div class="row align-items-center">
            <div class="col-md-6 pe-md-4">
                <!--<h1 class="Grand-Titre">Bienvenue au Centre LREC</h1>-->
                <div class="text-center">
                    <img src="media/logo/logo_complet_transparent.png" class="Logo_Complet w-100 img-fluid">
                </div>
                <h2 class="Sous-Titre pt-2 fs-6 fw-bold">Apprendre • Bouger • Créer • Réussir</h2>
                <p class="Texte-gris">
                    Le lieu où les jeunes du quartier viennent apprendre, bouger, créer et réussir.
                    Soutien scolaire, robotique, sport, entrepreneuriat : tout est sous le même toit, à deux pas de chez vous.
                    Un lieu sûr qui rend tout le quartier plus fort.
                </p>
                <div class="Btn mt-4 text-center">
                    <a class="btn-sky d-inline-block p-3 mb-2" href="index.php?action=programmes">Découvrir nos programmes</a>
                    <a class="btn-pink d-inline-block p-3 mb-2" href="index.php?action=inscription">Inscrire mon enfant</a>
                </div>
            </div>
            <div class="col-md-6 text-center ps-md-4">
                <img src="media/photos/photo4.jpeg" alt="Enfants qui grimpent dans un module de jeu" class="Photo Accueil-Photo">
            </div>
        </div>
    </section>

    <!--Valeurs-->
    <section class="Ac Valeur Bg-blue row container-fluid text-center p-4">
        <h2 class="my-3 fw-bold">Ici, chaque jeune trouve sa place et son talent</h2>
        <p class="Texte-blanc">
            Au Centre LREC, on ne se contente pas d'occuper les jeunes : on les fait grandir.
            Un cadre structuré, des activités qui allument et une équipe qui croit en eux.
        </p>
        <div class="w-75 mx-auto">
            <div class="row justify-content-center g-3">
                <div class="col-12 col-md-5 d-flex">
                    <div class="Val w-100 p-3 d-flex align-items-center justify-content-center">
                        <p class="m-0"><strong>Éducation:</strong> Reprendre confiance et réussir à l'école</p>
                    </div>
                </div>
                <div class="col-12 col-md-5 d-flex">
                    <div class="Val w-100 p-3 d-flex align-items-center justify-content-center">
                        <p class="m-0"><strong>Technologie:</strong> Coder, construire, imprimer en 3D : le futur, en vrai</p>
                    </div>
                </div>
                <div class="col-12 col-md-5 d-flex">
                    <div class="Val w-100 p-3 d-flex align-items-center justify-content-center">
                        <p class="m-0"><strong>Sport:</strong> Se dépenser, se dépasser, se faire des amis</p>
                    </div>
                </div>
                <div class="col-12 col-md-5 d-flex">
                    <div class="Val w-100 p-3 d-flex align-items-center justify-content-center">
                        <p class="m-0"><strong>Entrepreneuriat:</strong> Transformer une idée en vrai projet, et le vendre</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--Programmes (carrousel Bootstrap 5)-->
    <section class="Ac Prog text-center px-4 py-5">
        <h2 class="Titre-Section p-2 my-2">Nos Programmes</h2>
        <p>
            Découvrez les programmes offerts par le Centre LREC pour accompagner les jeunes dans leur développement
            global
        </p>

        <div class="container" style="max-width: 500px;">
            <div id="carousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">

                    <div class="carousel-item active">
                        <div class="Car Car-Edu d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Programmes éducatifs
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Réussir à l'école, avec confiance
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=educatif">
                                Voir le programme
                            </a>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="Car Car-Tech d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Club Techno
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Le labo des jeunes inventeurs
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=club_techno">
                                Voir le programme
                            </a>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="Car Car-Sport d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Sports et loisirs
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Se dépasser en équipe
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=sport">
                                Voir le programme
                            </a>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="Car Car-Entre d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Entrepreneuriat jeunesse
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Ton idée, ton projet, tes premiers revenus
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=entrepreneuriat">
                                Voir le programme
                            </a>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="Car Car-Camp d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Camps de jour
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Des journées dont on se souvient
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=camp">
                                Voir le programme
                            </a>
                        </div>
                    </div>

                    <div class="carousel-item">
                        <div class="Car Car-Aide d-flex flex-column align-items-center text-center w-100 rounded-4 p-3">
                            <h3 class="d-flex align-items-center justify-content-center mw-100 mx-auto my-0 p-2 fs-5 fw-bold text-nowrap rounded-3">
                                Intervention jeunesse
                            </h3>
                            <p class="d-flex align-items-center justify-content-center flex-grow-1 w-100 m-0 p-3 text-wrap">
                                Accompagnement des jeunes en difficulté sociale ou en lien avec la justice, en
                                collaboration avec des partenaires spécialisés.
                            </p>
                            <a class="mt-auto d-inline-block rounded-3 text-decoration-none fw-bold py-2 px-3" href="index.php?action=accompagnement">
                                Voir le programme
                            </a>
                        </div>
                    </div>
                </div>

                <!--Flèches-->
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded"></span>
                    <span class="visually-hidden">Précédent</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded"></span>
                    <span class="visually-hidden">Suivant</span>
                </button>
            </div>
        </div>
    </section>

    <!--Message-->
    <section class="Ac Mess Bg-sky container-fluid p-4">
        <div class="row align-items-center">
            <div class="col-md-4">
                <img src="media/photos/photo15.jpeg" alt="Deux jeunes qui réalisent un projet au Club Techno" class="Photo Mess-Photo float-md-end">
            </div>
            <div class="col-md-8 px-0 align-items-left text-center px-4 py-3">
                <h3 class="Titre-Section" style="color: var(--lrec-blanc);"> Une idée te trotte dans la tête&nbsp;?<br> Passe à l'action !</h3>
                <p class="Texte-blanc py-3">
                    Imprimante 3D, graveuse laser, robots, matériel de création :
                    au Centre LREC, l'équipement est là, l'équipe aussi. Il ne manque que toi.
                </p>
                <div class="Btn text-center">
                    <a class="btn-green d-inline-block p-3" href="index.php?action=entrepreneuriat">Proposer mon projet</a>
                    <a class="btn-yellow d-inline-block p-3" href="index.php?action=club_techno">Voir le programme</a>
                </div>
            </div>
        </div>
    </section>

    <!--Preuve sociale-->
    <section class="Ac Preuve Bg-blue container-fluid p-4"> <!--Preuve doit etre mit-->
        <div class="row">
            <!--Photos d’activités, Témoignages parents, Réalisations des jeunes-->
            <h3 class="Titre-Section text-center mb-4"> Ils sont venus, ils ont créé, ils sont fiers</h3>
            <div class="container px-md-4">
            <!-- Row 1 -->
            <div class="row justify-content-center align-items-center g-4 mx-auto mb-4">
                <div class="col-12 col-md-4 pe-md-4">
                    <p class="fw-bold text-md-end m-0">
                        "Lorem ipsum dolor sit amet consectetur adipiscing elit facilis deleniti.
                        Non et id do illum laborum voluptate dolore in dignissimos aut voluptate ad. Minus vero
                        consequat eligendi expedita repellendus dignissimos quas et fugiat laboris excepteur. Aliquip
                        dignissimos dignissimos similique accusamus omnis mollit id minus adipiscing. Nihil occaecat
                        et adipiscing accusamus et dolores id esse facere velit molestias. Qui possimus magna amet
                        minus incididunt. Esse sint placeat cum ut quibusdam expedita eu id."
                    </p>
                </div>
                <div class="col-12 col-md-4">
                    <img src="media/photos/photo2.jpeg" alt="Groupe de jeunes du LREC en sortie" class="Photo img-fluid w-100" style="height: 300px; object-fit: cover;">
                </div>
            </div>

            <!-- Row 2 -->
            <div class="row justify-content-center align-items-center g-4 mx-auto mb-4">
                <div class="col-12 col-md-4">
                    <img src="media/photos/photo12.jpeg" alt="Jeunes en canot lors d’une sortie" class="Photo img-fluid w-100" style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-12 col-md-4">
                    <img src="media/photos/photo7.jpeg" alt="Jeunes en randonnée en forêt" class="Photo img-fluid w-100" style="height: 300px; object-fit: cover;">
                </div>
            </div>

            <!-- Row 3 -->
            <div class="row justify-content-center align-items-center g-4 mx-auto mb-44">
                <div class="col-12 col-md-4">
                    <img src="media/photos/photo18.jpeg" alt="Grand groupe de jeunes à l’aréna" class="Photo img-fluid w-100" style="height: 300px; object-fit: cover;">
                </div>
                <div class="col-12 col-md-4 ps-md-4">
                    <p class="fw-bold m-0">
                        "Lorem ipsum dolor sit amet consectetur adipiscing elit facilis deleniti.
                        Non et id do illum laborum voluptate dolore in dignissimos aut voluptate ad. Minus vero
                        consequat eligendi expedita repellendus dignissimos quas et fugiat laboris excepteur. Aliquip
                        dignissimos dignissimos similique accusamus omnis mollit id minus adipiscing. Nihil occaecat
                        et adipiscing accusamus et dolores id esse facere velit molestias. Qui possimus magna amet
                        minus incididunt. Esse sint placeat cum ut quibusdam expedita eu id."
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!--CTA-->
    <section class="Ac CTA container-fluid p-4">
        <div class="row text-center align-items-center">
            <h3 class="Titre-Section">Donnez à votre enfant l'endroit où il a envie d'aller</h3>
            <p>
                Les places partent vite à chaque session.
                Réservez dès aujourd'hui, on s'occupe du reste.
            </p>
            <div class="Btn mt-4">
                <a class="btn-pink d-inline-block p-3 m-2" href="index.php?action=inscription">Inscrire mon enfant</a>
                <a class="btn-sky d-inline-block p-3 m-2" href="index.php?action=contact">Contactez-nous</a>
            </div>
        </div>
    </section>
</main>