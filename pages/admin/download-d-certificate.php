<?php
namespace Dompdf;
require_once 'dompdf/autoload.inc.php';
ob_start();
$con=mysqli_connect("localhost", "root", "", "obdcmsdb");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Certificat de Décès</title>
<style>
table, td, th {
  border: 1px solid;

}
th, td {
  padding: 15px;
}

table {
  width: 100%;
  border-collapse: collapse;
}
</style>
</head>
<body>
<h2 align="center">Détails du Certificat de Décès</h2>
<hr />

	<?php 

$dcid=intval($_GET['dcid']);
	$ret=mysqli_query($con,"SELECT tbldeathcertificate.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tbldeathcertificate join  tbluser on tbldeathcertificate.userId=tbluser.ID where tbldeathcertificate.id='$dcid'");

while ($row=mysqli_fetch_array($ret)) { ?>
<h3>Numéro de Certificat: <?php  echo $row['registrationNumber'];?></h3>
<table  align="center" border="1" width="100%">

 <tr>
    <th scope>Nom du Défunt</th>
    <td><?php  echo $row['deceasedFullName'];?></td>
    <th scope>Nom du Père/Mère/Mari</th>
    <td><?php  echo $row['dnameofFMH'];?></td>
  </tr>
   <tr>
    <th scope>Genre</th>
    <td><?php  echo $row['dgender'];?></td>
    <th scope>Âge</th>
    <td><?php  echo $row['dAge'];?></td>
  </tr>
  <tr>
    <th scope>État Civil</th>
    <td><?php  echo $row['dMaritialStatus'];?></td>
       <th scope>Date du Décès</th>
    <td><?php  echo $row['dateofDeath'];?></td>

  </tr>
   <tr>
<th scope>Heure du Décès</th>
    <td><?php  echo $row['timeofDeath'];?></td>
    <th scope>Lieu du Décès</th>
    <td><?php  echo $row['placeofDeath'];?></td>

  </tr>
   <tr>
        <th scope>Adresse Permanente du Défunt</th>
    <td><?php  echo $row['dpAddress'];?></td>
    <th scope>Cause du Décès</th>
    <td><?php  echo $row['causeofDeath'];?></td>

  </tr>


</table>

<table  align="center" border="1" width="100%" style="margin-top:3%;">
<tr>
	    <th width="150">Numéro de Certificat</th>
    <td><?php  echo $row['registrationNumber'];?></td>
    <th >Date de la Demande</th>
    <td><?php  echo $row['regDate'];?></td>

  </tr>
   <tr>
    <th width="150">Date de Délivrance</th>
    <td colspan="3"><?php  echo $row['updationDate'];?></td>
  </tr>
</table>

<?php } ?>

<p>CECI EST UN CERTIFICAT GÉNÉRÉ PAR ORDINATEUR. </p>
</body>
</html>
<?php
$html = ob_get_clean();
$dompdf->setPaper('A4', 'landscape');
$dompdf->load_html($html);
$dompdf->render();
//For view
//$dompdf->stream("",array("Attachment" => false));
// for download
$dompdf->stream("Certificat-de-Décès.pdf");
?>