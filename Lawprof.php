<?php 
include 'header.php';
?>

<?php

$lid = $_GET["lid"];

$sql = "SELECT * FROM lawyer where l_id = '$lid'";

$res = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($res)) {
    echo '
    <center>
    <div>
    <b><h1 class="m-5">' . $row["l_name"] . '</h1></b>
    <I><b><p class="m-5">' . $row["l_desc"] . '</p></b></I>
    <h2 class="m-5">' . $row["proj_count"] . '</h2>
    <a href="appointment.php?lid=' . $row["l_id"] . '"><input class="btn btn-danger m-5" type="button" value="Book An Apointment"></a>
    </center>
    </div>
    ';
}
?>
<?php 
include 'footer.php';
?>