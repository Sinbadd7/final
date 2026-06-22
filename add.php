<?php
include 'db.php';

if(isset($_POST['save']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $grade = $_POST['grade'];
    $age = $_POST['age'];
    $status = $_POST['status'];

    $conn->query("INSERT INTO category(name,email,grade,age,status)
    VALUES('$name','$email','$grade','$age','$status')");

    header("Location: index.php?success=added");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>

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
            backdrop-filter: blur(10px);
            box-shadow:0 10px 30px rgba(0,0,0,0.2);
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

        .form-control,
        .form-select{
            border-radius:12px;
            padding:12px;
        }

        .form-control:focus,
        .form-select:focus{
            box-shadow:0 0 10px rgba(79,70,229,0.3);
            border-color:#4f46e5;
        }

        .btn-save{
            background:#10b981;
            border:none;
            padding:10px 25px;
            border-radius:10px;
        }

        .btn-save:hover{
            background:#059669;
        }

        .btn-back{
            padding:10px 25px;
            border-radius:10px;
        }

        .icon{
            font-size:40px;
            margin-bottom:10px;
        }

    </style>

</head>
<body>

<div class="card">

    <div class="card-header">
        <i class="bi bi-person-plus-fill icon"></i>
        <h2>Add New Student</h2>
        <p class="mb-0">Fill in the student information below</p>
    </div>

    <div class="card-body p-4">

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-person-fill"></i> Student Name
                </label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="Enter student name"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-envelope-fill"></i> Email
                </label>
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Enter email address"
                       required>
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="bi bi-award-fill"></i> Grade
                    </label>
                    <input type="text"
                           name="grade"
                           class="form-control"
                           placeholder="Grade"
                           required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">
                        <i class="bi bi-calendar-fill"></i> Age
                    </label>
                    <input type="number"
                           name="age"
                           class="form-control"
                           placeholder="Age"
                           required>
                </div>

            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-check-circle-fill"></i> Status
                </label>

                <select name="status" class="form-select">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
            </div>

            <div class="text-center">

                <button type="submit"
                        name="save"
                        class="btn btn-save text-white">

                    <i class="bi bi-save-fill"></i>
                    Save Student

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
```
