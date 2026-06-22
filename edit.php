<?php
include 'db.php';

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM category WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $grade = $_POST['grade'];
    $age = $_POST['age'];
    $status = $_POST['status'];

    $conn->query("UPDATE category SET
        name='$name',
        email='$email',
        grade='$grade',
        age='$age',
        status='$status'
        WHERE id=$id");

    header("Location: index.php?success=updated");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            background: linear-gradient(135deg,#667eea,#764ba2);
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .card{
            width:100%;
            max-width:700px;
            border:none;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 15px 35px rgba(0,0,0,0.25);
        }

        .card-header{
            background:linear-gradient(135deg,#4f46e5,#7c3aed);
            color:white;
            text-align:center;
            padding:25px;
        }

        .card-header h2{
            margin:0;
            font-weight:bold;
        }

        .icon{
            font-size:45px;
            margin-bottom:10px;
        }

        .card-body{
            padding:35px;
            background:white;
        }

        .form-label{
            font-weight:600;
        }

        .form-control,
        .form-select{
            border-radius:12px;
            padding:12px;
        }

        .form-control:focus,
        .form-select:focus{
            border-color:#4f46e5;
            box-shadow:0 0 10px rgba(79,70,229,0.3);
        }

        .btn-update{
            background:#10b981;
            border:none;
            padding:10px 25px;
            border-radius:10px;
        }

        .btn-update:hover{
            background:#059669;
        }

        .btn-back{
            border-radius:10px;
            padding:10px 25px;
        }

    </style>

</head>

<body>

<div class="card">

    <div class="card-header">

        <i class="bi bi-pencil-square icon"></i>

        <h2>Edit Student</h2>

        <p class="mb-0">
            Update student information
        </p>

    </div>

    <div class="card-body">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person-fill"></i>
                    Student Name
                </label>

                <input type="text"
                       name="name"
                       class="form-control"
                       value="<?php echo $row['name']; ?>"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-envelope-fill"></i>
                    Email
                </label>

                <input type="email"
                       name="email"
                       class="form-control"
                       value="<?php echo $row['email']; ?>"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="bi bi-award-fill"></i>
                        Grade
                    </label>

                    <input type="text"
                           name="grade"
                           class="form-control"
                           value="<?php echo $row['grade']; ?>"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-fill"></i>
                        Age
                    </label>

                    <input type="number"
                           name="age"
                           class="form-control"
                           value="<?php echo $row['age']; ?>"
                           required>
                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    <i class="bi bi-check-circle-fill"></i>
                    Status
                </label>

                <select name="status" class="form-select">

                    <option value="Active"
                        <?php if($row['status']=="Active") echo "selected"; ?>>
                        Active
                    </option>

                    <option value="Inactive"
                        <?php if($row['status']=="Inactive") echo "selected"; ?>>
                        Inactive
                    </option>

                </select>

            </div>

            <div class="text-center">

                <button type="submit"
                        name="update"
                        class="btn btn-update text-white">

                    <i class="bi bi-save-fill"></i>
                    Update Student

                </button>

                <a href="index.php"
                   class="btn btn-secondary btn-back">

                    <i class="bi bi-arrow-left-circle-fill"></i>
                    Back

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>