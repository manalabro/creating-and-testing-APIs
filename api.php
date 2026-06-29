<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header("Content-Type: application/json");

// ================= DATABASE CONNECTION =================
$host = "localhost";
$user = "root";
$password = "";
$database = "api_demo";
$port = 3307; // Change if your MySQL uses a different port

$conn = new mysqli($host, $user, $password, $database, $port);

if ($conn->connect_error) {
    die(json_encode([
        "status" => false,
        "message" => "Connection failed: " . $conn->connect_error
    ]));
}

// ================= GET REQUEST METHOD =================
$method = $_SERVER['REQUEST_METHOD'];

// ================= SWITCH CASE =================
switch ($method) {

    // ================= GET =================
    case "GET":

    if (isset($_GET['id'])) {

        $id = $_GET['id'];
        $sql = "SELECT * FROM students WHERE id = '$id'";

    } else {

        $sql = "SELECT * FROM students";
    }

    $result = $conn->query($sql);

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    echo json_encode([
        "status" => true,
        "data" => $students
    ]);

    break;

    // ================= POST =================
    case "POST":

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'];
        $email = $data['email'];
        $course = $data['course'];

        $sql = "INSERT INTO students (name, email, course)
                VALUES ('$name', '$email', '$course')";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => true,
                "message" => "Student Added Successfully"
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Insertion Failed: " . $conn->error
            ]);
        }

        break;

    // ================= PUT =================
    case "PUT":

        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];
        $name = $data['name'];
        $email = $data['email'];
        $course = $data['course'];

        $sql = "UPDATE students
                SET name='$name',
                    email='$email',
                    course='$course'
                WHERE id='$id'";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => true,
                "message" => "Student Updated Successfully"
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Update Failed: " . $conn->error
            ]);
        }

        break;

    // ================= DELETE =================
    case "DELETE":

        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'];

        $sql = "DELETE FROM students WHERE id='$id'";

        if ($conn->query($sql)) {
            echo json_encode([
                "status" => true,
                "message" => "Student Deleted Successfully"
            ]);
        } else {
            echo json_encode([
                "status" => false,
                "message" => "Deletion Failed: " . $conn->error
            ]);
        }

        break;

    // ================= INVALID METHOD =================
    default:

        echo json_encode([
            "status" => false,
            "message" => "Invalid Request Method"
        ]);
}

$conn->close();
?>