<?php
include "db2.php";

$result = mysqli_query($connection, "SELECT * FROM users");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2>User List</h2>
            <a href="add2.php" class="btn btn-primary">Add New</a>
        </div>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th >ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Contact</th>
                        <th >Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row= mysqli_fetch_assoc($result)){?>
                    <tr>
                        <td><?=$row['id'];?></td>
                        <td><?=$row['firstname'];?></td>
                        <td><?=$row['lastname'];?></td>
                        <td><?=$row['email'];?></td>
                        <td><?=$row['contact'];?></td>
                         <td>
                           <a href="edit.php?id=<?=$row['id'];?>" class="btn btn-warning btn-sm" >Edit</a>
                           <a href="delete2.php?id=<?=$row['id'];?>" class="btn btn-danger btn-sm">Delete</a>
                            
                        </td>
                    </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>
    </div>
</body>

</html>