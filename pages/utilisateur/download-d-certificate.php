<?php
namespace Dompdf;
require_once '../admin/dompdf/autoload.inc.php';
ob_start();
$con=mysqli_connect("localhost", "root", "", "mouha");
if(mysqli_connect_errno()){
echo "Connection Fail".mysqli_connect_error();
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Certificat de décès</title>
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
<h2 align="center"> Certificat de décès</h2>
<hr />

	<?php 

$dcid=intval($_GET['dcid']);
	$ret=mysqli_query($con,"SELECT tbldeathcertificate.*,tbluser.FirstName,tbluser.LastName,tbluser.MobileNumber,tbluser.Address from  tbldeathcertificate join  tbluser on tbldeathcertificate.userId=tbluser.ID where tbldeathcertificate.id='$dcid'");

while ($row=mysqli_fetch_array($ret)) { ?>
<h3> Numéro du certificat : <?php  echo $row['registrationNumber'];?></h3>
<table  align="center" border="1" width="100%">

 <tr>
    <th scope>Nom du défunt</th>
    <td><?php  echo $row['deceasedFullName'];?></td>
    <th scope>Nom du père/de la mère/du mari</th>
    <td><?php  echo $row['dnameofFMH'];?></td>
  </tr>
   <tr>
    <th scope>Genre</th>
    <td><?php  echo $row['dgender'];?></td>
    <th scope>Age</th>
    <td><?php  echo $row['dAge'];?></td>
  </tr>
  <tr>
    <th scope>Etat Civil</th>
    <td><?php  echo $row['dMaritialStatus'];?></td>
       <th scope>Date du décès</th>
    <td><?php  echo $row['dateofDeath'];?></td>

  </tr>
   <tr>
<th scope>Heure du décès</th>
    <td><?php  echo $row['timeofDeath'];?></td>
    <th scope>Lieu du décès</th>
    <td><?php  echo $row['placeofDeath'];?></td>

  </tr>
   <tr>
        <th scope>Adresse permanente du défunt</th>
    <td><?php  echo $row['dpAddress'];?></td>
    <th scope>Cause du décès</th>
    <td><?php  echo $row['causeofDeath'];?></td>

  </tr>


</table>

<table  align="center" border="1" width="100%" style="margin-top:3%;">
<tr>
	    <th width="150">Numéro du certificat</th>
    <td><?php  echo $row['registrationNumber'];?></td>
    <th >Date de demande</th>
    <td><?php  echo $row['regDate'];?></td>

  </tr>
   <tr>
    <th width="150">Date d'émission</th>
    <td colspan="3"><?php  echo $row['updationDate'];?></td>
  </tr>
</table>

<?php } ?>

<p>Ceci est un certificat généré par ordinateur. </p>
</body>
</html>
<?php
$html = ob_get_clean();
$dompdf = new DOMPDF();
$dompdf->setPaper('A4', 'landscape');
$dompdf->load_html($html);
$dompdf->render();
//For view
//$dompdf->stream("",array("Attachment" => false));
// for download
$dompdf->stream("Death-Certificate.pdf");
?>