<?php
session_start();
if (isset($_SESSION['email'])) {
?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>User Information Table</title>
        <link rel="stylesheet" href="../assets/css/style.css">
    </head>

    <body>
        <?php
        include_once "../view/header.php";
        require_once "../model/teacher_model.php";
        $teachers = fetchAllTeachers();
         //print_r($teachers);
        ?>
        <div class="container">
            <div class="table-responsive">
            <input type="search" name="searchteacher" id="searchteacher" placeholder="Search teachers...">

            <table id="teacherTable">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Educational Qualification</th>
                        <th>Subject Expert</th>
                        <th>Profile Picture</th>
                        <th>Document</th>
                        <th>Bio</th>
                    </tr>
                </thead>

                <?php if (!empty($teachers)) { ?>
                    <tbody>
                        <?php foreach ($teachers as $teacher) { ?>
                            <tr>
                                <td><?= htmlspecialchars($teacher['name'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['email'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['phone'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['gender'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['dob'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['educational_qualification'] ?? '') ?></td>
                                <td><?= htmlspecialchars($teacher['subject_expert'] ?? '') ?></td>
                                <td><img src="<?= htmlspecialchars($teacher['profile_picture'] ?? '') ?>" alt="Profile Picture" width="50"></td>
                                <td><img src="<?= htmlspecialchars($teacher['document'] ?? '') ?>" alt="document" width="50"></td>
                                <td><?= htmlspecialchars($teacher['bio'] ?? '') ?></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                <?php } ?>
            </table>
          </div>
        </div>
        <?php include_once "../view/footer.php"; ?>
    </body>
    <script src="../assets/js/script.js"></script>
    </html>
<?php
}

?>