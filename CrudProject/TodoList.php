<?php
$insert = false;
$update = false;
$delete = false;
$completed = false;
//connection forthe db
$servename = 'localhost';
$username = 'root';
$pass = "";
$dbname = "todolist";

$conn = mysqli_connect($servename, $username, $pass, $dbname);
if (!$conn) {
    die("error to connect with db");
}
$sql = "CREATE TABLE IF NOT EXISTS `todo` (
    `sno` INT(6) NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT NOT NULL,
    `date` DATE NOT NULL,
    PRIMARY KEY (`sno`)
)";
//check for the table creation
$result = mysqli_query($conn, $sql);
$sql = "ALTER TABLE `todo` ADD COLUMN IF NOT EXISTS `status` ENUM('pending', 'completed') NOT NULL DEFAULT 'pending'";
$result = mysqli_query($conn, $sql);
if ($result) {
    if (isset($_GET['delete'])) {
        $sno = $_GET['delete'];
        $sql = $sql = "DELETE FROM `todo` WHERE `todo`.`sno` = $sno";;
        $result = mysqli_query($conn, $sql);
        $delete = true;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (isset($_POST['snoEdit'])) {
            //update the record
            $sno = $_POST['snoEdit'];
            $title = $_POST['titleEdit'];
            $desc = $_POST['descEdit'];
            $date = $_POST['dateEdit'];
            $status = $_POST['statusEdit'];
            $sql = "UPDATE `todo` SET `title` = '$title', `description` = '$desc', `date` = '$date', `status` = '$status' WHERE `todo`.`sno` = $sno;";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                $update = true;
            }
        }
    }
    if (isset($_GET['complete'])) {
        $sno = $_GET['complete'];
        $sql = "UPDATE `todo` SET `status` = 'completed' WHERE `sno` = $sno";
        $result = mysqli_query($conn, $sql);
        $completed = true;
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
                    <h1 class="modal-title fs-5" id="editmodal">Edit this Todo</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="my-3" action="/CodeWithSusheel/CrudProject/TodoList.php" method="post">
                        <input type="hidden" name="snoEdit" id="snoEdit">
                        <div class="mb-3">
                            <label for="title" class="form-label">ToDo Title</label>
                            <input type="text" class="form-control" name="titleEdit" id="titleEdit" aria-describedby="emailHelp">
                        </div>
                        <div class="mb-3">
                            <label for="desc" class="form-label">ToDo Description</label>
                            <textarea class="form-control" id="descEdit" name="descEdit" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="desc" class="form-label">ToDo Start Date</label>
                            <input type="date" class="form-control" name="dateEdit" id="dateEdit" aria-describedby="emailHelp">
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="statusEdit" id="complete" value="completed">
                            <label class="form-check-label" for="complete">
                                Completed
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="statusEdit" id="pending" value="pending">
                            <label class="form-check-label" for="pending">
                                Pending
                            </label>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="Submit" class="btn btn-primary">Save changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php 
    include 'navbar.php';
    ?>
    <?php
    if ($insert) {
        echo '<div class="alert alert-success" role="alert">
    Your ToDo inserted successfully!
</div>';
    }
    ?>
    <?php
    if ($update) {
        echo '<div class="alert alert-success" role="alert">
    Your ToDo update successfully!
</div>';
    }
    ?>
    <?php
    if ($delete) {
        echo '<div class="alert alert-success" role="alert">
    Your ToDo deleted successfully!
</div>';
    }
    ?>
    <?php
    if ($completed) {
        echo '<div class="alert alert-success" role="alert">
    Your ToDo completed successfully!
</div>';
    }
    ?>
    <div class="container my-5">
        <table class="table" id="myTable">
            <thead>
                <tr>
                    <th scope="col">sno</th>
                    <th scope="col">Title</th>
                    <th scope="col">Description</th>
                    <th scope="col">Start Date</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $sql = "SELECT * FROM `todo`";
                $result = mysqli_query($conn, $sql);
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";

                    echo "<td>" . $no . "</td>";
                    echo "<td>" . $row['title'] . "</td>";
                    echo "<td>" . $row['description'] . "</td>";
                    echo "<td>" . $row['date'] . "</td>";

                    // ✅ Status column with Complete button or badge
                    echo "<td>";
                    if ($row['status'] == 'pending') {
                        echo "<a href='TodoList.php?complete=" . $row['sno'] . "' class='btn btn-danger btn-sm'>Pending</a>";
                    } else {
                        echo "<span class='badge bg-success'>Completed</span>";
                    }
                    echo "</td>";

                    // ✅ Edit + Delete actions
                    echo "<td>
                        <a type='button' class='edit btn btn-primary btn-sm' data-bs-toggle='modal' data-bs-target='#editmodal' id='" . $row['sno'] . "'>Edit</a>
                        <button type='button' class='delete btn btn-danger btn-sm' id='d" . $row['sno'] . "'>Delete</button>
                        </td>";

                    echo "</tr>";
                    $no++;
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
                // e.target.parentNode refers to the immediate parent of the clicked element.
                tr = e.target.parentNode.parentNode;
                console.log(tr)
                title = tr.getElementsByTagName('td')[1].innerText;
                console.log(title)
                desc = tr.getElementsByTagName('td')[2].innerText;
                console.log(desc)
                date = tr.getElementsByTagName('td')[3].innerText;
                console.log(date)
                titleEdit.value = title;
                descEdit.value = desc;
                dateEdit.value = date;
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
                    window.location = `TodoList.php?delete=${sno}`
                }
            })
        })
    </script>
</body>

</html>