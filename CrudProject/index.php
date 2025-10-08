<?php
$insert = false;
$update = false;
$delete = false;
//connection forthe db
$servename = 'localhost';
$username = 'root';
$pass = "";
$dbname = "todo";

$conn = mysqli_connect($servename, $username, $pass, $dbname);
if (!$conn) {
  die("error to connect with db");
}
if (isset($_GET['delete'])) {
  $sno = $_GET['delete'];
  $sql = $sql = "DELETE FROM `notes` WHERE `notes`.`SNo.` = $sno";;
  $result = mysqli_query($conn, $sql);
  $delete = true;
}
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  if (isset($_POST['snoEdit'])) {
    //update the record
    $sno = $_POST['snoEdit'];
    $title = $_POST['titleEdit'];
    $desc = $_POST['descEdit'];
    $sql = "UPDATE `notes` SET `title` = '$title', description = '$desc' WHERE `notes`.`SNo.` = $sno;";
    $result = mysqli_query($conn, $sql);
    if ($result) {
      $update = true;
    }
  } else {
    //insert the record
    $title = $_POST['title'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $sql = "INSERT INTO `notes` (`title`, `description`) VALUES ('$title', '$desc')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
      $insert = true;
    }
  }
}

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
  <link rel="stylesheet" href="//cdn.datatables.net/2.3.1/css/dataTables.dataTables.min.css">
</head>
<style>
  a {
    text-decoration: none;
    color: black;
  }

  a:hover {
    color: gray;
  }
</style>

<body>
  <!-- Modal -->
  <div class="modal fade" id="editmodal" tabindex="-1" aria-labelledby="editmodal" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="editmodal">Edit this note</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form class="my-3" action="/CodeWithSusheel/CrudProject/index.php" method="post">
            <input type="hidden" name="snoEdit" id="snoEdit">
            <div class="mb-3">
              <label for="title" class="form-label">Note Title</label>
              <input type="text" value="" class="form-control" name="titleEdit" id="titleEdit" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
              <label for="desc" class="form-label">Note Description</label>
              <textarea class="form-control" id="descEdit" name="descEdit" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update Note</button>
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Save changes</button>
        </div>
      </div>
    </div>
  </div>
  <nav class="navbar navbar-expand-lg navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">iNotes</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Contact US</a>
          </li>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Dropdown
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="#">Action</a></li>
              <li><a class="dropdown-item" href="#">Another action</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#">Something else here</a></li>
            </ul>
          </li>
          <li class="nav-item">
            <a class="nav-link disabled" aria-disabled="true">Disabled</a>
          </li>
        </ul>
        <form class="d-flex" role="search">
          <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
          <button class="btn btn-outline-success" type="submit">Search</button>
        </form>
      </div>
    </div>
  </nav>
  <?php
  if ($insert) {
    echo '<div class="alert alert-success" role="alert">
    Your note inserted successfully!
</div>';
  }
  ?>
  <?php
  if ($update) {
    echo '<div class="alert alert-success" role="alert">
    Your note update successfully!
</div>';
  }
  ?>
  <?php
  if ($delete) {
    echo '<div class="alert alert-success" role="alert">
    Your note deleted successfully!
</div>';
  }
  ?>
  <div class="container my-4">
    <h3>Add a note.</h3>
    <form class="my-3" action="/CodeWithSusheel/CrudProject/index.php" method="post">
      <div class="mb-3">
        <label for="title" class="form-label">Note Title</label>
        <input type="text" class="form-control" name="title" id="title" aria-describedby="emailHelp">
      </div>
      <div class="mb-3">
        <label for="desc" class="form-label">Note Description</label>
        <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-primary">Add Note</button>
    </form>
  </div>
  <div class="container my-5">
    <table class="table" id="myTable">
      <thead>
        <tr>
          <th scope="col">SNo.</th>
          <th scope="col">Title</th>
          <th scope="col">Description</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $sql = "SELECT * FROM `notes`";
        $result = mysqli_query($conn, $sql);
        while ($row = mysqli_fetch_assoc($result)) {
          echo "
          <tr>
          <td>" . $no . "</td>
          <td>" . $row['title'] . "</td>
          <td>" . $row['description'] . "</td>
          <td>
          <a type='button' class='edit btn btn-primary' data-bs-toggle='modal' data-bs-target='#editmodal' id=" . $row['SNo.'] . ">edit</a>
           <button type='button' class='delete  btn btn-primary' id= d" . $row['SNo.'] . ">delete</button>
          </td>
          </tr>";
          $no += 1;
        }
        ?>
      </tbody>
    </table>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4=" crossorigin="anonymous"></script>
  <script src="//cdn.datatables.net/2.3.1/js/dataTables.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#myTable').DataTable();
    });
  </script>
  <script>
    edits = document.getElementsByClassName('edit');
    Array.from(edits).forEach((element) => {
      element.addEventListener('click', (e) => {
        console.log("edit");
        tr = e.target.parentNode.parentNode;
        title = tr.getElementsByTagName('td')[1].innerText;
        desc = tr.getElementsByTagName('td')[2].innerText;
        titleEdit.value = title;
        descEdit.value = desc;
        snoEdit.value = e.target.id;
        $('#editmodal').modal('toggle')
      })
    })
    deletes = document.getElementsByClassName('delete');
    Array.from(deletes).forEach((element) => {
      element.addEventListener('click', (e) => {
        console.log("edit");
        sno = e.target.id.substr(1, );

        if (confirm('Are you sure you want to delete this note? ')) {
          window.location = `index.php?delete=${sno}`
        }
      })
    })
  </script>
</body>

</html>