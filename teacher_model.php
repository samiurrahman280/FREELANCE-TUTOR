
<?php 
require_once '../model/db.php';
function fetchAllTeachers(){
    $conn = getConnection();
    $sql = "SELECT * FROM teachers";
    $result = mysqli_query($conn, $sql);

    $users = [];

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    return $users;
}


function fetchTeacherByEmail($teacher) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $teacher['email']);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) == 1) {
        return mysqli_fetch_assoc($result);
    }
    return false;
}

function insertTeacher($teacher) {
    // email must be unique
    if (fetchTeacherByEmail($teacher)) {
        return false;
    }

    $conn = getConnection();
    $sql = "INSERT INTO teachers (
        name, email, phone, gender, dob, educational_qualification, subject_expert, bio, password, profile_picture, document, created_at, updated_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssssssss",
        $teacher['name'],
        $teacher['email'],
        $teacher['phone'],
        $teacher['gender'],
        $teacher['dob'],
        $teacher['educational_qualification'],
        $teacher['subject_expert'],
        $teacher['bio'],
        $teacher['password'],
        $teacher['profile_picture'],
        $teacher['document'],
        $teacher['created_at'],
        $teacher['updated_at']
    );
    return mysqli_stmt_execute($stmt);
}

function updateTeacher($teacher) {
    $conn = getConnection();
    $sql = "UPDATE teachers SET
        `name` = ?,
        `phone` = ?,
        `dob` = ?,
        `gender` = ?,
        `educational_qualification` = ?,
        `subject_expert` = ?,
        `bio` = ?,
        `updated_at` = ?,
        `profile_picture` = ?,
        `document` = ?
     WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssssss",
        $teacher['name'],
        $teacher['phone'],
        $teacher['dob'],
        $teacher['gender'],
        $teacher['educational_qualification'],
        $teacher['subject_expert'],
        $teacher['bio'],
        $teacher['updated_at'],
        $teacher['profile_picture'],
        $teacher['document'],
        $teacher['email']
    );
    return mysqli_stmt_execute($stmt);
}

function deleteTeacherFromDB($teacher) {
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM teachers WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $teacher['email']);
    return mysqli_stmt_execute($stmt);
}

function getAllStudents() {
    $conn = getConnection();
    $sql = "SELECT student_id, name, email, phone, gender, country, dob, class, profile_picture FROM students ORDER BY name ASC";
    $result = mysqli_query($conn, $sql);

    $students = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $students[] = $row;
        }
    }
    return $students;
}

