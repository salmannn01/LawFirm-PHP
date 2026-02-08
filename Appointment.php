    <?php
include 'header.php';
?>

<head>
    <meta charset="utf-8">
    <title>JUSTICE - Free Lawyer Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&family=Roboto:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>
<style>
    h2 {
        font-family: 'Times New Roman', Times, serif;
        margin-top: 100px;
        font-weight: bolder;
        text-decoration: underline;
    }
</style>
<?php
$conn = mysqli_connect("localhost", "root", "", "e_project");

$lid = $_GET["lid"];

$sql = "SELECT * FROM lawyer where l_id = '$lid'";

$res = mysqli_query($conn, $sql);
while ($row= mysqli_fetch_assoc($res)) {
    echo '
    <center>
    <div>
    <b><h2 class="m-5">Lawyer Name :' . $row["l_name"] . '</h2></b>
    </center>
    </div>
    ';
}
?>
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-appointment rounded">
            <div class="row h-100 align-items-center justify-content-center">
                <div class="col-lg-6 py-5">
                    <div class="rounded p-5 my-5" style="background: rgba(55, 55, 63, .7);">

                        <h1 class="text-center text-white mb-4">Get An Appointment</h1>
                        <form action="" method="post">
                        <!-- <div class="form-group">
                                <input type="text" name="name" class="form-control border-0 p-4" placeholder="Your Name" required="required" value="<?php echo $row["lname"] ?>" />
                            </div> -->
                            <div class="form-group">
                                <input type="text" name="name" class="form-control border-0 p-4" placeholder="Your Name" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control border-0 p-4" placeholder="Your Email" required="required" />
                            </div>
                            <div class="form-row">
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="date">
                                            <input type="date" name="date" class="form-control border-0 p-4 datetimepicker-input" placeholder="Select Date" data-target="#date" data-toggle="datetimepicker" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="time">
                                            <input type="time" name="time" class="form-control border-0 p-4 datetimepicker-input" placeholder="Select Time" data-target="#time" data-toggle="datetimepicker" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-group">
                                        <div class="time" id="time" >
                                            <input type="text" name="phone" class="form-control border-0 p-4 datetimepicker-input" placeholder="Your Phone Number" data-target="#time" data-toggle="datetimepicker" />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <button name="sub" class="btn btn-primary btn-block border-0 py-3" type="submit">Get An Appointment</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if (isset($_POST["sub"])) {
    $lid = $_GET["lid"];

    $name = $_POST["name"];
    $email = $_POST["email"];
    $date = $_POST["date"];
    $time = $_POST["time"];
    $phone = $_POST["phone"];
    $insert = "INSERT INTO appointment VALUES (null,'$name','$date','$time','$email','$phone',$lid)";
    $res = mysqli_query($conn, $insert);
    echo '<script>
        window.location.href="thankyou.php";
         </script>';
}
?>
<?php
include 'footer.php';
?>