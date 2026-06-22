<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Manager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            background: linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
        }

        .card{
            border:none;
            border-radius:20px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
        }

        .card-header{
            background: linear-gradient(135deg,#4f46e5,#7c3aed);
            color:white;
            padding:20px;
        }

        .table th{
            background:#4f46e5;
            color:white;
            text-align:center;
        }

        .table td{
            vertical-align:middle;
            text-align:center;
        }

        .table tbody tr:hover{
            background:#f8f9fa;
            transition:0.3s;
        }

        .btn-add{
            background:#10b981;
            border:none;
        }

        .btn-add:hover{
            background:#059669;
        }

        .badge-active{
            background:#198754;
        }

        .badge-inactive{
            background:#dc3545;
        }

        .title-icon{
            font-size:35px;
            margin-right:10px;
        }
    </style>
</head>

<body>

<div class="container py-5">

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h2 class="mb-0">
                <i class="bi bi-mortarboard-fill title-icon"></i>
                Student Manager
            </h2>

            <a href="add.php" class="btn btn-light">
                <i class="bi bi-plus-circle"></i> Add Student
            </a>
        </div>

        <div class="card-body">

            <?php
            if (isset($_GET['success'])) {

                if ($_GET['success'] == 'added') {
                    echo "<div class='alert alert-success'>✅ Student added successfully.</div>";
                }

                elseif ($_GET['success'] == 'updated') {
                    echo "<div class='alert alert-info'>✏️ Student updated successfully.</div>";
                }

                elseif ($_GET['success'] == 'deleted') {
                    echo "<div class='alert alert-danger'>🗑️ Student deleted successfully.</div>";
                }
            }
            ?>

            <table class="table table-hover table-bordered">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Grade</th>
                        <th>Age</th>
                        <th>Status</th>
                        <th width="200">Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php
                $res = $conn->query("SELECT * FROM category ORDER BY id DESC");

                if($res->num_rows > 0){

                    while($r = $res->fetch_assoc()){
                ?>

                    <tr>

                        <td><?php echo $r['id']; ?></td>

                        <td>
                            <strong><?php echo $r['name']; ?></strong>
                        </td>

                        <td><?php echo $r['email']; ?></td>

                        <td><?php echo $r['grade']; ?></td>

                        <td><?php echo $r['age']; ?></td>

                        <td>
                            <?php
                            if($r['status']=="Active"){
                                echo "<span class='badge badge-active'>Active</span>";
                            }else{
                                echo "<span class='badge badge-inactive'>Inactive</span>";
                            }
                            ?>
                        </td>

                        <td>

                            <a href="edit.php?id=<?php echo $r['id']; ?>"
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <a href="delete.php?id=<?php echo $r['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Are you sure you want to delete this record?')">

                                <i class="bi bi-trash"></i> Delete
                            </a>

                        </td>

                    </tr>

                <?php
                    }
                }else{
                    echo "<tr>
                            <td colspan='7' class='text-center py-4'>
                                <i class='bi bi-folder-x fs-1'></i>
                                <br>
                                No students found
                            </td>
                          </tr>";
                }
                ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>