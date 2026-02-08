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
<div class="container-fluid py-5">
    <div class="container py-5">
        <div class="bg-appointment rounded">
            <div class="row h-100 align-items-center justify-content-center">
                <div class="col-lg-6 py-5">
                    <div class="rounded p-5 my-5" style="background: rgba(55, 55, 63, .7);">

                        <h1 class="text-center text-white mb-4">Get An Appointment</h1>
                        <form action="" method="post">
                            <div class="form-group">
                                <input type="text" name="name" class="form-control border-0 p-4" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="email" class="form-control border-0 p-4" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="pass" class="form-control border-0 p-4" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="desc" class="form-control border-0 p-4" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="pc" class="form-control border-0 p-4" />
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
include 'footer.php';
?>