      <?php
    include 'header.php';
    $res = mysqli_query($conn, "SELECT * FROM category");

    ?>
  <style>
        button {
            display: inline-block;
            margin-top: 20px;
            margin-left: 330px;
            box-shadow: 5px 5px black;
            background-color: #b49c73;
            color: white;
            border: 4px solid white;
            font-family: 'Times New Roman', Times, serif;
            font-size: 20px;
            width: 50%;

        }

        button:hover {
            background-color: white;
            color: black;
            font-weight: bolder;
            border: 5px solid black;
            box-shadow: 6px 6px #b49c73;
            border-radius: 15px;
        }

        label {
            display: block;
            padding-left: 550px;
            margin-bottom: 10px;
            font-size: 50px;
            font-family: 'Times New Roman', Times, serif;
            color: #b49c73;
            background-color: white;
            font-weight: bolder;
        }

        #input {
            border: 3px solid black;
            margin: 2px;
            color: black;
            font-weight: bold;
            text-align: center;
            background-color: #b49c73;
            border-radius: 10px;

      }
  </style>
  <!-- Page Header Start -->
  <div class="container-fluid bg-page-header" style="margin-bottom: 90px;">
      <div class="container">
          <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
              <h3 class="display-3 text-white text-uppercase">Attorney</h3>
              <div class="d-inline-flex text-white">
                  <p class="m-0 text-uppercase"><a class="text-white" href="">Home</a></p>
                  <i class="fa fa-angle-double-right pt-1 px-3"></i>
                  <p class="m-0 text-uppercase">Attorney</p>
              </div>
          </div>
      </div>
  </div>
  <!-- Page Header End -->

  <div class="from-group mb-3">
      <br>

      <form action="" method="POST">
          <label for="">Category :</label>
          <select id="input" name="cat" class="form-control">
              <?php
                while ($row = mysqli_fetch_assoc($res)) {
                    echo '<option value="' . $row["c_id"] . '">' . $row["c_name"] . '</option>';
                }
                ?>
          </select>
          <button class="subbtn1" name="sub" type="submit">Submit</button>

      </form>

      <?php

        if (isset($_POST["cat"])) {
            $id = $_POST["cat"];
            $select = "SELECT * FROM lawyer WHERE cat_id = $id";
        } else {

            $select = "SELECT * FROM lawyer ";
        }
        echo '<div class="container-fluid py-5">
<div class="container py-5">
    <div class="text-center pb-2">
        <h6 class="text-uppercase">Our Attorneys</h6>
        <h1 class="mb-4">Meet Our Attorneys</h1>
    </div><div class="row">
    <div class="col-12">
        <div class="bg-primary rounded" style="height: 200px;"></div>
        <div class="owl-carousel team-carousel position-relative" style="margin-top: -97px; padding: 0 30px;">';
        $Res = mysqli_query($conn, $select);
        while ($row = mysqli_fetch_assoc($Res)) {
            echo '<div> <div class="team-item text-center bg-white rounded overflow-hidden pt-4">
  <h3 class="mb-2 px-4">' . $row["l_name"] . '</h5>
  <h5 class="mb-2 px-4">' . $row["l_desc"] . '</h5>
  <h6 class="mb-2 px-4">' . $row["proj_count"] . '</h5>
  <a class="btn btn-dark" href="Lawprof.php?lid=' . $row["l_id"] . '">View Profile</a>
  </div>
</div>
';
        }
        ?>
  </div>
  </div>
  </div>
  </div>


  <?php
    include 'footer.php';
    ?>