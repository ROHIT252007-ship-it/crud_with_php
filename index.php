<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "credo";

$conn = mysqli_connect($servername, $username, $password, $database);

// Status message
$message = "";




if(isset($_GET['delete'])){
    $no=$_GET['delete'];
    $delete = "  DELETE FROM `credo` WHERE `credo`.`no` = $no;";
    $deletedata = mysqli_query($conn, $delete);
    
    if ($deletedata) {
        header("Location: index.php?status=deleted");
        exit();
    } else {
        $message = "<div class='alert alert-danger'>Error inserting data.</div>";
        header("Location: index.php?status=error");
        exit();
    }
    
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if(isset($_POST['noEdit'])){
        $titel = $_POST["titelEdit"];
        $desc = $_POST["descEdit"];
        $no=$_POST["noEdit"];
        
        $update = "UPDATE `credo` SET `title` = '$titel' , `description` = '$desc' WHERE `credo`.`no` = $no;";
        $updatedata = mysqli_query($conn, $update);
        
        if ($updatedata) {
            // Redirect to avoid resubmission on reload
            header("Location: index.php?status=updated");
            exit();
    } else {
        header("Location: index.php?status=error");
        exit();
    }
}

$titel = $_POST["titel"];
$desc = $_POST["desc"];

$insert = "INSERT INTO `credo` (`title`, `description`) VALUES ('$titel', '$desc')";
$insertdata = mysqli_query($conn, $insert);

if ($insertdata) {
    // Redirect to avoid resubmission on reload
    header("Location: index.php?status=inserted");
        exit();
    } else {
        header("Location: index.php?status=error");
        exit();
    }
}

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CREDO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Update Note</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="/crud_opretion/index.php" method="POST">
                        <input type="hidden" name="noEdit" id="noEdit">
                        <div class="mb-3">
                            <label class="form-label" style="font-size: large;">Update Your Title:</label>
                            <input type="text" name="titelEdit" class="form-control" id="titelEdit"
                                style="border-color: rgb(102, 87, 215);" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" style="font-size: large;">Update Your Description:</label>
                            <textarea name="descEdit" class="form-control" id="descEdit" rows="4"
                                style="border-color: rgb(102, 87, 215);" required></textarea>
                        </div>
                        <button type="submit" class="btn w-100 text-light"
                            style="background-color: rgb(102, 87, 215);">UPDATE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: rgb(102, 87, 215);">
  <div class="container-fluid">
    <a class="navbar-brand" href="#"><b>CREDO</b></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto"> <!-- ms-auto pushes items to the right -->
        <li class="nav-item">
          <a class="nav-link active" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="help.php">Help</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="information.php">Information</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

    <!-- Form and Status Message -->
    <div class="container my-5 col-md-6 col-12">
       <?php
if (isset($_GET['status'])) {
    $status = $_GET['status'];
    if ($status === 'inserted') {
        echo "<div class='alert alert-dismissible fade show' role='alert' style='background: rgb(143, 135, 207);'>
                <b>INSERT </b> Note added successfully!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } elseif ($status === 'updated') {
        echo "<div class='alert  alert-dismissible fade show' role='alert' style='background: rgb(143, 135, 207);'>
                 <b>UPDATE </b>Note updated successfully!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } elseif ($status === 'deleted') {
        echo "<div class='alert  alert-dismissible fade show' role='alert' style='background: rgb(143, 135, 207);'>
                 <b>DELETE </b>Note deleted successfully!
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    } elseif ($status === 'error') {
        echo "<div class='alert alert-danger alert-dismissible fade show' role='alert'>
                Operation failed. Try again.
                <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
              </div>";
    }
}
?>

        <form action="/crud_opretion/index.php" method="POST">
            <div class="mb-3">
                <label class="form-label" style="font-size: large;">Enter Your Title:</label>
                <input type="text" name="titel" class="form-control" id="titel" style="border-color: rgb(102, 87, 215);"
                    required>
            </div>
            <div class="mb-3">
                <label class="form-label" style="font-size: large;">Enter Your Description:</label>
                <textarea name="desc" class="form-control" id="desc" rows="4" style="border-color: rgb(102, 87, 215);"
                    required></textarea>
            </div>
            <button type="submit" class="btn w-100 text-light"
                style="background-color: rgb(102, 87, 215);">SUBMIT</button>
        </form>
    </div>

    <!-- Table -->
    <div class="container my-5 col-md-6 col-12">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>No.</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Action</th>
                </tr>
            </thead>
          
            <tbody>
                <?php 
                $sql = "SELECT * FROM `credo`";
                $fetch = mysqli_query($conn, $sql);
                $i = 1;
                while($data = mysqli_fetch_assoc($fetch)){
                    echo "
                    <tr>
                        <td>".$i++."</td>
                        <td>".htmlspecialchars($data['title'])."</td>
                        <td>".htmlspecialchars($data['description'])."</td>
                        <td>
                            <button type='button' class='edit btn btn-sm text-light' data-bs-toggle='modal' data-bs-target='#exampleModal' id=".$data['no']." style='background-color: rgb(102, 87, 215);' >Edit</button>
                            <button type='button' class='delete btn btn-sm text-light' id=".$data['no']." style='background-color: rgb(102, 87, 215);'>Delete</button>
                            </td>
                    </tr>";  
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        edits = document.getElementsByClassName('edit');
        Array.from(edits).forEach((element) => {
            element.addEventListener("click", (e) => {
                // console.log("edit",e.target);
                tr = e.target.parentNode.parentNode;
                titel = tr.getElementsByTagName("td")[1].innerText;
                descreption = tr.getElementsByTagName("td")[2].innerText;
                titelEdit.value = titel;
                descEdit.value = descreption;
                noEdit.value = e.target.id;
            });
        });

        deletes = document.getElementsByClassName('delete');
        Array.from(deletes).forEach((element) => {
            element.addEventListener("click", (e) => {           
                no = e.target.id;
                if(confirm("You are confirm to delete a nota details.")){
                    console.log("yes"); 
                    window.location=`http://localhost/crud_opretion/index.php?delete=${no}`                 
                }else{
                    console.log("no");                  
                    
                }
            });
        });
    </script>
</body>

</html>