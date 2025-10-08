<?php
$insert = false;
$servename = 'localhost';
$username = 'root';
$pass = "";
$dbname = "todolist";

$conn = mysqli_connect($servename, $username, $pass, $dbname);
if (!$conn) {
    die("error to connect with db");
}
//insert the record
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $title = $_POST['title'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    $sql = "INSERT INTO `todo` (`title`, `description`, `date`, `status`) VALUES ('$title', '$desc', '$date', '$status')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $insert = true;
        header("Location: TodoList.php");
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>
    <?php
    include 'navbar.php';
    ?>
    <div class="container my-4">
        <h3>Add a note.</h3>
        <form class="my-3" action="/CodeWithSusheel/CrudProject/addTodo.php" method="post">
            <div class="mb-3">
                <label for="title" class="form-label">ToDo Title</label>
                <input type="text" class="form-control" name="title" id="title" aria-describedby="emailHelp">
            </div>
            <div class="mb-3">
                <label for="desc" class="form-label">ToDo Description</label>
                <textarea class="form-control" id="desc" name="desc" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label for="desc" class="form-label">ToDo Start Date</label>
                <input type="date" class="form-control" name="date" id="date" aria-describedby="emailHelp">
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="complete" value="completed">
                <label class="form-check-label" for="complete">
                    Completed
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="status" id="pending" value="pending" checked>
                <label class="form-check-label" for="pending">
                    Pending
                </label>
            </div>
            <button type="submit" class="btn btn-primary">Add Todo</button>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>