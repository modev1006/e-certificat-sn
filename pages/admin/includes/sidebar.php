<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset(<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['obcsaid']) || empty($_SESSION['obcsaid'])) {
  header('location:logout.php');
  } else{



  ?>
  <div class="left-sidebar-pro">
            <nav id="sidebar">
                <div class="sidebar-header">
                    <a href="#"><img src="img/message/avatar.jpg" alt="" />
                    </a>
                    <?php
$aid=$_SESSION['obcsaid'];
$sql="SELECT AdminName,Email from  tbladmin where ID=:aid";
$query = $dbh -> prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                    <h3> <?php  echo $row->AdminName;?></h3>
                    <p> <?php  echo $row->Email;?></p>
                  <?php $cnt=$cnt+1;}} ?>
                </div>
                <div class="left-custom-menu-adp-wrap">
                    <ul class="nav navbar-nav left-sidebar-menu-pro">
                        <li class="nav-item">
                            <a href="dashboard.php" role="button" aria-expanded="false"><i class="fa big-icon fa-home"></i> <span class="mini-dn">Accueil</span> </a>
                            
                        </li>
                       
                       
                      
                       
                        <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert naiss</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-applications.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-application.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-applications.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-applications.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>

    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert dec</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-d-certificates.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-d-certificates.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-d-certificates.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-d-certificates.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-table"></i> <span class="mini-dn">Rapports</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="between-dates-report.php" class="dropdown-item">Certificat de naissance</a>
                                <a href="bw-dates-dc.php" class="dropdown-item">Certificat de décès</a>
            
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-search"></i> <span class="mini-dn">Rechercher cert...</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="search.php" class="dropdown-item"> Certificat de naissance</a>
                                <a href="search-dc.php" class="dropdown-item"> Certificat de décès</a>
            
                            </div>
                        </li>


                             <li class="nav-item">
                            <a href="registered-users.php" role="button" aria-expanded="false"><i class="fa fa-users"></i> <span class="mini-dn">Uti enregistrés</span> </a>
                            
                        </li>
                   
                      
                    </ul>
                </div>
            </nav>
        </div>
        <?php }  ?>SESSION['obcsaid']) || empty(<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['obcsaid']) || empty($_SESSION['obcsaid'])) {
  header('location:logout.php');
  } else{



  ?>
  <div class="left-sidebar-pro">
            <nav id="sidebar">
                <div class="sidebar-header">
                    <a href="#"><img src="img/message/avatar.jpg" alt="" />
                    </a>
                    <?php
$aid=$_SESSION['obcsaid'];
$sql="SELECT AdminName,Email from  tbladmin where ID=:aid";
$query = $dbh -> prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                    <h3> <?php  echo $row->AdminName;?></h3>
                    <p> <?php  echo $row->Email;?></p>
                  <?php $cnt=$cnt+1;}} ?>
                </div>
                <div class="left-custom-menu-adp-wrap">
                    <ul class="nav navbar-nav left-sidebar-menu-pro">
                        <li class="nav-item">
                            <a href="dashboard.php" role="button" aria-expanded="false"><i class="fa big-icon fa-home"></i> <span class="mini-dn">Accueil</span> </a>
                            
                        </li>
                       
                       
                      
                       
                        <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert naiss</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-applications.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-application.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-applications.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-applications.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>

    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert dec</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-d-certificates.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-d-certificates.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-d-certificates.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-d-certificates.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-table"></i> <span class="mini-dn">Rapports</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="between-dates-report.php" class="dropdown-item">Certificat de naissance</a>
                                <a href="bw-dates-dc.php" class="dropdown-item">Certificat de décès</a>
            
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-search"></i> <span class="mini-dn">Rechercher cert...</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="search.php" class="dropdown-item"> Certificat de naissance</a>
                                <a href="search-dc.php" class="dropdown-item"> Certificat de décès</a>
            
                            </div>
                        </li>


                             <li class="nav-item">
                            <a href="registered-users.php" role="button" aria-expanded="false"><i class="fa fa-users"></i> <span class="mini-dn">Uti enregistrés</span> </a>
                            
                        </li>
                   
                      
                    </ul>
                </div>
            </nav>
        </div>
        <?php }  ?>SESSION['obcsaid'])) {
  header('location:logout.php');
  } else{



  ?>
  <div class="left-sidebar-pro">
            <nav id="sidebar">
                <div class="sidebar-header">
                    <a href="#"><img src="img/message/avatar.jpg" alt="" />
                    </a>
                    <?php
$aid=$_SESSION['obcsaid'];
$sql="SELECT AdminName,Email from  tbladmin where ID=:aid";
$query = $dbh -> prepare($sql);
$query->bindParam(':aid',$aid,PDO::PARAM_STR);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$cnt=1;
if($query->rowCount() > 0)
{
foreach($results as $row)
{               ?>
                    <h3> <?php  echo $row->AdminName;?></h3>
                    <p> <?php  echo $row->Email;?></p>
                  <?php $cnt=$cnt+1;}} ?>
                </div>
                <div class="left-custom-menu-adp-wrap">
                    <ul class="nav navbar-nav left-sidebar-menu-pro">
                        <li class="nav-item">
                            <a href="dashboard.php" role="button" aria-expanded="false"><i class="fa big-icon fa-home"></i> <span class="mini-dn">Accueil</span> </a>
                            
                        </li>
                       
                       
                      
                       
                        <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert naiss</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-applications.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-application.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-applications.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-applications.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>

    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-files-o"></i> <span class="mini-dn">Demandes cert dec</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="new-d-certificates.php" class="dropdown-item">Nouvelles demandes</a>
                                <a href="verified-d-certificates.php" class="dropdown-item">Demandes vérifiées</a>
                                <a href="rejected-d-certificates.php" class="dropdown-item">Demandes rejetées</a>
                                <a href="all-d-certificates.php" class="dropdown-item">Toutes les demandes</a>
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-table"></i> <span class="mini-dn">Rapports</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="between-dates-report.php" class="dropdown-item">Certificat de naissance</a>
                                <a href="bw-dates-dc.php" class="dropdown-item">Certificat de décès</a>
            
                            </div>
                        </li>


    <li class="nav-item"><a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa big-icon fa-search"></i> <span class="mini-dn">Rechercher cert...</span> <span class="indicator-right-menu mini-dn"><i class="fa indicator-mn fa-angle-left"></i></span></a>
                            <div role="menu" class="dropdown-menu left-menu-dropdown animated flipInX">
                                <a href="search.php" class="dropdown-item"> Certificat de naissance</a>
                                <a href="search-dc.php" class="dropdown-item"> Certificat de décès</a>
            
                            </div>
                        </li>


                             <li class="nav-item">
                            <a href="registered-users.php" role="button" aria-expanded="false"><i class="fa fa-users"></i> <span class="mini-dn">Uti enregistrés</span> </a>
                            
                        </li>
                   
                      
                    </ul>
                </div>
            </nav>
        </div>
        <?php }  ?>