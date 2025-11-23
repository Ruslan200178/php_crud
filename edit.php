<?php
include "db.php";

$id = $_GET['id'];
$result = mysqli_query($connection, "SELECT * FROM users WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fn = $_POST['firstname'];
    $ln = $_POST['lastname'];
    $email = $_POST['email'];
    $contact = $_POST['contact'];

    mysqli_query(
        $connection,
        "UPDATE users SET 
         firstname='$fn',
            lastname='$ln',
            email='$email',
            contact='$contact'
         WHERE id=$id"
    );

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow col-md-6 mx-auto">
            <div class="card-body">

                <h3 class="mb-4">Edit User</h3>

                <form method="post">

                    <div class="mb-3">
                        <label class="form-label">First Name</label>
                        <input type="text" name="firstname" value="<?= $data['firstname']; ?>" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Last Name</label>
                        <input type="text" name="lastname" value="<?= $data['lastname']; ?>" class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="<?= $data['email']; ?>" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Contact</label>
                        <input type="text" name="contact" value="<?= $data['contact']; ?>" class="form-control"
                            required>
                    </div>

                    <button class="btn btn-warning">Update</button>
                    <a href="index.php" class="btn btn-secondary">Back</a>

                </form>

            </div>
        </div>
    </div>

</body>

</html>