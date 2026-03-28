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
 <div class="content-inner-all">
            <div class="header-top-area">
                <div class="fixed-header-top">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <div class="admin-logo logo-wrap-pro">
                                    <a href="#"><img src="img/logo/log.png" alt="" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-1 col-sm-1 col-xs-12">
                                <div class="header-top-menu tabl-d-n">
                                    <ul class="nav navbar-nav mai-top-nav">
                                        <li class="nav-item"><a href="dashboard.php" class="nav-link">Accueil</a>
                                        </li>
                                        <li class="nav-item"><a href="all-applications.php" class="nav-link">Certificats de naissance</a>
                                        </li>
                                        <li class="nav-item"><a href="all-d-certificates.php" class="nav-link">Certificats de décès</a>
                                        </li>
                                       
                                        <li class="nav-item"><a href="search.php" class="nav-link">Rechercher un certificat de naissance</a>
                                        </li>
                                         <li class="nav-item"><a href="search-dc.php" class="nav-link">Rechercher un certificat de décès</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="header-right-info">
                                    <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                 <?php 
                        $sql ="SELECT * from  tblapplication where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworder=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-birth-application.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de naissance <?php echo htmlentities($totneworder);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="all-applications.php?viewid=<?php echo htmlentities($row->ID);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->ApplicationID;?></h2>
                                                                <p><?php echo $row->Dateofapply;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-applications.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>


                      <?php  $sql ="SELECT * from  tbldeathcertificate where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworderdeath=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-d-certificates.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de décès <?php echo htmlentities($totneworderdeath);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="death-certificate-details.php?viewid=<?php echo htmlentities ($row->id);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->registrationNumber;?></h2>
                                                                <p><?php echo $row->regDate;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-d-certificates.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>











                                        <li class="nav-item">
                                            <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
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
                                                <span class="adminpro-icon adminpro-user-rounded header-riht-inf"></span>
                                                <span class="admin-name"><?php  echo $row->AdminName;?></span>
                                                <span class="author-project-icon adminpro-icon adminpro-down-arrow"></span><?php $cnt=$cnt+1;}} ?>
                                            </a>
                                            <ul role="menu" class="dropdown-header-top author-log dropdown-menu animated flipInX">
                                                
                                                <li><a href="profile.php"><span class="adminpro-icon adminpro-user-rounded author-log-ic"></span>Mon profil</a>
                                                </li>
                                                 <li><a href="change-password.php"><span class="adminpro-icon adminpro-settings author-log-ic"></span>Paramètres</a>
                                                </li>
                                                <li><a href="logout.php"><span class="adminpro-icon adminpro-locked author-log-ic"></span>Se déconnecter</a>
                                                </li>
                                            </ul>
                                        </li>
                                   
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><?php }  ?>SESSION['obcsaid']) || empty(<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (!isset($_SESSION['obcsaid']) || empty($_SESSION['obcsaid'])) {
  header('location:logout.php');
  } else{



  ?>
 <div class="content-inner-all">
            <div class="header-top-area">
                <div class="fixed-header-top">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <div class="admin-logo logo-wrap-pro">
                                    <a href="#"><img src="img/logo/log.png" alt="" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-1 col-sm-1 col-xs-12">
                                <div class="header-top-menu tabl-d-n">
                                    <ul class="nav navbar-nav mai-top-nav">
                                        <li class="nav-item"><a href="dashboard.php" class="nav-link">Accueil</a>
                                        </li>
                                        <li class="nav-item"><a href="all-applications.php" class="nav-link">Certificats de naissance</a>
                                        </li>
                                        <li class="nav-item"><a href="all-d-certificates.php" class="nav-link">Certificats de décès</a>
                                        </li>
                                       
                                        <li class="nav-item"><a href="search.php" class="nav-link">Rechercher un certificat de naissance</a>
                                        </li>
                                         <li class="nav-item"><a href="search-dc.php" class="nav-link">Rechercher un certificat de décès</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="header-right-info">
                                    <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                 <?php 
                        $sql ="SELECT * from  tblapplication where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworder=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-birth-application.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de naissance <?php echo htmlentities($totneworder);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="all-applications.php?viewid=<?php echo htmlentities($row->ID);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->ApplicationID;?></h2>
                                                                <p><?php echo $row->Dateofapply;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-applications.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>


                      <?php  $sql ="SELECT * from  tbldeathcertificate where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworderdeath=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-d-certificates.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de décès <?php echo htmlentities($totneworderdeath);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="death-certificate-details.php?viewid=<?php echo htmlentities ($row->id);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->registrationNumber;?></h2>
                                                                <p><?php echo $row->regDate;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-d-certificates.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>











                                        <li class="nav-item">
                                            <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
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
                                                <span class="adminpro-icon adminpro-user-rounded header-riht-inf"></span>
                                                <span class="admin-name"><?php  echo $row->AdminName;?></span>
                                                <span class="author-project-icon adminpro-icon adminpro-down-arrow"></span><?php $cnt=$cnt+1;}} ?>
                                            </a>
                                            <ul role="menu" class="dropdown-header-top author-log dropdown-menu animated flipInX">
                                                
                                                <li><a href="profile.php"><span class="adminpro-icon adminpro-user-rounded author-log-ic"></span>Mon profil</a>
                                                </li>
                                                 <li><a href="change-password.php"><span class="adminpro-icon adminpro-settings author-log-ic"></span>Paramètres</a>
                                                </li>
                                                <li><a href="logout.php"><span class="adminpro-icon adminpro-locked author-log-ic"></span>Se déconnecter</a>
                                                </li>
                                            </ul>
                                        </li>
                                   
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><?php }  ?>SESSION['obcsaid'])) {
  header('location:logout.php');
  } else{



  ?>
 <div class="content-inner-all">
            <div class="header-top-area">
                <div class="fixed-header-top">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-1 col-md-6 col-sm-6 col-xs-12">
                                <button type="button" id="sidebarCollapse" class="btn bar-button-pro header-drl-controller-btn btn-info navbar-btn">
                                    <i class="fa fa-bars"></i>
                                </button>
                                <div class="admin-logo logo-wrap-pro">
                                    <a href="#"><img src="img/logo/log.png" alt="" />
                                    </a>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-1 col-sm-1 col-xs-12">
                                <div class="header-top-menu tabl-d-n">
                                    <ul class="nav navbar-nav mai-top-nav">
                                        <li class="nav-item"><a href="dashboard.php" class="nav-link">Accueil</a>
                                        </li>
                                        <li class="nav-item"><a href="all-applications.php" class="nav-link">Certificats de naissance</a>
                                        </li>
                                        <li class="nav-item"><a href="all-d-certificates.php" class="nav-link">Certificats de décès</a>
                                        </li>
                                       
                                        <li class="nav-item"><a href="search.php" class="nav-link">Rechercher un certificat de naissance</a>
                                        </li>
                                         <li class="nav-item"><a href="search-dc.php" class="nav-link">Rechercher un certificat de décès</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                <div class="header-right-info">
                                    <ul class="nav navbar-nav mai-top-nav header-right-menu">
                                 <?php 
                        $sql ="SELECT * from  tblapplication where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworder=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-birth-application.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de naissance <?php echo htmlentities($totneworder);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="all-applications.php?viewid=<?php echo htmlentities($row->ID);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->ApplicationID;?></h2>
                                                                <p><?php echo $row->Dateofapply;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-applications.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>


                      <?php  $sql ="SELECT * from  tbldeathcertificate where Status is null || Status=''";
$query = $dbh -> prepare($sql);
$query->execute();
$results=$query->fetchAll(PDO::FETCH_OBJ);
$totneworderdeath=$query->rowCount();
?>
                                        <li class="nav-item"><a href="new-d-certificates.php" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle"><i class="fa fa-bell-o" aria-hidden="true"></i><span class="indicator-nt"></span></a>
                                            <div role="menu" class="notification-author dropdown-menu animated flipInX">
                                                <div class="notification-single-top">
                                                    <h1>Notifications de certificats de décès <?php echo htmlentities($totneworderdeath);?></h1>
                                                </div>
                                                <ul class="notification-menu">
                                                    <?php
foreach($results as $row)
{ ?>
                                                    <li>
                                                        <a href="death-certificate-details.php?viewid=<?php echo htmlentities ($row->id);?>">

                                                           
                                                            <div class="notification-content">
                                                                
                                                                
                                                                <h2><?php echo $row->registrationNumber;?></h2>
                                                                <p><?php echo $row->regDate;?>.</p>
                                                                
                                                            </div>
                                                        </a>
                                                    </li>
                                               <?php  } ?>
                                                </ul>
                                                <div class="notification-view">
                                                    <a href="all-d-certificates.php">Voir toutes les notifications</a>
                                                </div>
                                            </div>
                                        </li>











                                        <li class="nav-item">
                                            <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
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
                                                <span class="adminpro-icon adminpro-user-rounded header-riht-inf"></span>
                                                <span class="admin-name"><?php  echo $row->AdminName;?></span>
                                                <span class="author-project-icon adminpro-icon adminpro-down-arrow"></span><?php $cnt=$cnt+1;}} ?>
                                            </a>
                                            <ul role="menu" class="dropdown-header-top author-log dropdown-menu animated flipInX">
                                                
                                                <li><a href="profile.php"><span class="adminpro-icon adminpro-user-rounded author-log-ic"></span>Mon profil</a>
                                                </li>
                                                 <li><a href="change-password.php"><span class="adminpro-icon adminpro-settings author-log-ic"></span>Paramètres</a>
                                                </li>
                                                <li><a href="logout.php"><span class="adminpro-icon adminpro-locked author-log-ic"></span>Se déconnecter</a>
                                                </li>
                                            </ul>
                                        </li>
                                   
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div><?php }  ?>