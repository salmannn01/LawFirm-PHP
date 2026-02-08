<?php
$conn = mysqli_connect("localhost", "root", "", "e_project");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>JUSTICE</title>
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
    <style>
        h6{
            color: white;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>
    <?php
    $res = mysqli_query($conn, "SELECT * FROM category");
    ?>
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="bg-appointment rounded">
                <div class="row h-100 align-items-center justify-content-center">
                    <div class="col-lg-6 py-5">
                        <div class="rounded p-5 my-5" style="background: rgba(55, 55, 63, .7);">
                            <h1 class="text-center text-white mb-4">Lawyer Register</h1>
                            <form action="" method="post">
                                <div class="form-group">
                                    <input name="name" type="text" class="form-control border-0 p-4" placeholder="Your Name" required="required" />
                                </div>
                                <div class="form-group">
                                    <input name="email" type="email" class="form-control border-0 p-4" placeholder="Your Email" required="required" />
                                </div>
                                <div class="form-group">
                                    <input name="pass" type="text" class="form-control border-0 p-4" placeholder="Your Password" required="required" />
                                </div>
                                <select name="cat" class="form-control">
                                    <?php
                                    while ($row = mysqli_fetch_assoc($res)) {
                                        echo '<option value="' . $row["c_id"] . '">' . $row["c_name"] . '</option>';
                                    }
                                    ?>
                                </select><br>
                                <div class="form-group">
                                    <h6>**Specialy Mention Your Category In ⬇️**</h6>
                                    <input name="desc" type="text" class="form-control border-0 p-4" placeholder="About You" required="required" />
                                </div>
                                <div class="form-group">
                                    <input name="count" type="number" class="form-control border-0 p-4" placeholder="Cases You Have Done" required="required" />
                                </div>
                                <button name="sub" class="btn btn-primary btn-block border-0 py-3" type="submit">Register</button>
                        </div>
                        
                        <div>
                            <center>
                            <a href="Lawlogin.php">Already Logged in??</a>
                            <a href="index.php">Explore without signup?</a>
                            </center>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.bundle.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
<?php
if (isset($_POST["sub"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $pass = $_POST["pass"];
    $cat = $_POST["cat"];
    $desc = $_POST["desc"];
    $count = $_POST["count"];

    echo 'salman';
    $insert = "INSERT INTO lawyer VALUES (NULL,'$name','$email','$pass','$cat','$desc','$count')";
    $Res = mysqli_query($conn, $insert);
    echo '
    <script>
    window.location.href="lawlogin.php";
    </script>
    ';
}
?>