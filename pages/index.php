<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>E-Certificat SN</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="css/styles.css" rel="stylesheet" />
    </head>
    <body>
        <!-- Responsive navbar-->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container px-5">
            <a class="navbar-brand" href="#!">
                 <img src="img/SN.png" alt="Drapeau Sénégal" width="30" height="20" class="align-middle">
                  SN
            </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="#!">Accueil</a></li>
                        <li class="nav-item"><a class="nav-link active" href="utilisateur/search.php">Vérifier un acte de naissance</a></li>
                        <li class="nav-item"><a class="nav-link active" href="utilisateur/search-dc.php">Vérifier un acte de deces</a></li>
                         <li class="nav-item"><a class="nav-link active" href="utilisateur/login.php">Utilisateur</a></li>
                          <li class="nav-item"><a class="nav-link active" href="admin/login.php">Admin  </a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- Header-->
        <header class="bg-dark py-5">
            <div class="container px-5">
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-6">
                        <div class="text-center my-5">
                            <h1 class="display-5 fw-bolder text-white mb-2">E-Certificat SN</h1><br /><br />

                            <div class="d-grid gap-5 d-sm-flex justify-content-sm-center">
                                <a class="btn btn-primary btn-lg px-4 me-sm-3" href="utilisateur/login.php"> acte de naissance</a>
                                <a class="btn btn-outline-light btn-lg px-4" href="utilisateur/login.php"> acte de deces</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Features section-->
        <section class="py-5 border-bottom" id="features">
            <div class="container px-5 my-5">
                <div class="row gx-5">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-collection"></i></div>
                        <h2 class="h4 fw-bolder">Acte de naissance/décès</h2>
                        <p>Chaque utilisateur doit s’enregistrer. Une fois inscrit, il peut soumettre une demande de certificat de naissance ou de décès.</p>
                        <a class="text-decoration-none" href="utilisateur/login.php">
                        Demander un certificat
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="feature bg-primary bg-gradient text-white rounded-3 mb-3"><i class="bi bi-files"></i></div>
                        <h2 class="h4 fw-bolder">Vérifier l'acte de naissance ou de décès</h2>
                        <p>Toute personne peut vérifier en ligne un certificat de naissance ou de décès en utilisant le numéro de téléphone portable et le numéro de certificat.</p>
                        <a class="text-decoration-none" href="utilisateur/search.php" target="_blank">
                             Vérification d'une acte de naissance
                            <i class="bi bi-arrow-right"></i>
                        </a><br /><br />


                                                <a class="text-decoration-none" href="utilisateur/search-dc.php" target="_blank">
                                                Vérification d'une acte de deces
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
          
                </div>
            </div>
        </section>

    
        <!-- Footer-->
        <footer class="py-5 bg-dark">
            <div class="container px-5"><p class="m-0 text-center text-white">E-Certificat SN</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="js/scripts.js"></script>
        <script src="https://cdn.startbootstrap.com/sb-forms-latest.js"></script>
    </body>
</html>
