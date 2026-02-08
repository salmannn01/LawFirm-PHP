<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>

<style>
    body {
        background-color: black;
        color: white;
        border: 3px double white;
        margin: 2px;
    }
    h1,h2{
       text-align: center;
       text-shadow: 1.5px 1.5px white;
       font-family: 'Times New Roman', Times, serif;
       margin: 5px;
       margin-top: 5px;
    }
</style>

<center>
    <H1>THIS IS ADMIN DASHBOARD</H1>
    <br><br>
    <h2>-- Users --</h2>
    <br><br>
</center>

<?php
$conn = mysqli_connect("localhost", "root", "", "e_project");
$select = "SELECT * FROM users";
$res = mysqli_query($conn, $select);

echo '<table id="tab1" class="table table-bordered table-dark table-striped m-10">
<thead>
<div>
  <tr>
    <th scope="col">ID</th>
    <th scope="col">NAME</th>
    <th scope="col">USERNAME</th>
    <th scope="col">EMAIL</th>
    <th scope="col">PASSWORD</th>
  </tr>
  </div>
</thead>
<tbody>';

while ($row = mysqli_fetch_assoc($res)) {
    echo '<tr>
    <th scope="row">' . $row["u_id"] . '</th>
    <td>' . $row["u_name"] . '</td>
    <td>' . $row["user_n"] . '</td>
    <td>' . $row["u_email"] . '</td>
    <td>' . $row["u_pass"] . '</td>
  </tr>';
}

echo ' </tbody>
</table>';

echo '<br><center><H2>-- Lawyers --</H2></center><br><br>';

$select = "SELECT * FROM Lawyer";
$res2 = mysqli_query($conn, $select);

echo '<table class="table table-bordered table-dark table-striped m-10">
<thead>
  <tr>
    <th scope="col">ID</th>
    <th scope="col">NAME</th>
    <th scope="col">EMAIL</th>
    <th scope="col">PASSWORD</th>
    <th scope="col">CATEGORY</th>
    <th scope="col">DESCRIPTION</th>
    <th scope="col">PROJECT COUNT</th>
  </tr>
</thead>
<tbody>';

while ($row = mysqli_fetch_assoc($res2)) {
    echo '<tr>
    <th scope="row">' . $row["l_id"] . '</th>
    <td>' . $row["l_name"] . '</td>
    <td>' . $row["l_email"] . '</td>
    <td>' . $row["l_pass"] . '</td>
    <td>' . $row["cat_id"] . '</td>
    <td>' . $row["l_desc"] . '</td>
    <td>' . $row["proj_count"] . '</td>
  </tr>';
}

echo ' </tbody>
</table>
';

echo '<br><center><H2>-- Reviews --</H2></center><br><br>';

$select = "SELECT * FROM contacts";
$res2 = mysqli_query($conn, $select);

echo '<table class="table table-bordered table-dark table-striped m-10">
<thead>
  <tr>
    <th scope="col">ID</th>
    <th scope="col">NAME</th>
    <th scope="col">EMAIL</th>
    <th scope="col">MESSAGE</th>
  </tr>
</thead>
<tbody>';

while ($row = mysqli_fetch_assoc($res2)) {
    echo '<tr>
    <th scope="row">' . $row["co_id"] . '</th>
    <td>' . $row["co_name"] . '</td>
    <td>' . $row["co_email"] . '</td>
    <td>' . $row["co_mess"] . '</td>
  </tr>';
}

echo ' </tbody>
</table>';

echo ' </tbody>
</table>
';

echo '<br><center><H2>-- Reviews --</H2></center><br><br>';

$select = "SELECT * FROM appointment";
$res2 = mysqli_query($conn, $select);

echo '<table class="table table-bordered table-dark table-striped m-10">
<thead>
  <tr>
    <th scope="col">ID</th>
    <th scope="col">NAME</th>
    <th scope="col">DATE</th>
    <th scope="col">TIME</th>
    <th scope="col">EMAIL</th>
    <th scope="col">PHONE</th>
    <th scope="col">LAWYER ID#</th>
  </tr>
</thead>
<tbody>';

while ($row = mysqli_fetch_assoc($res2)) {
    echo '<tr>
    <th scope="row">' . $row["ap_id"] . '</th>
    <td>' . $row["ap_name"] . '</td>
    <td>' . $row["ap_date"] . '</td>
    <td>' . $row["ap_time"] . '</td>
    <td>' . $row["ap_email"] . '</td>
    <td>' . $row["ap_phone"] . '</td>
    <td>' . $row["ap_lawyer"] . '</td>
  </tr>';
}

echo ' </tbody>
</table>
<br><br><br>';
?>