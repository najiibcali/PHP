
<?php

require 'config.php';

function clean($conn, $field){
    return trim($_POST[$field] ?? '');
}


// 1. CREATE STUDENT

function CreateStd($conn){

    $fullname = clean($conn, 'fullname');
    $Password = clean($conn, 'Password');
    $phone = clean($conn, 'phone');

    if($fullname == "" || $Password == "" || $phone == ""){
        return [
            "Status" => false,
            "Message" => "All fields are required"
        ];
    }

    $check = $conn->query(
        "SELECT id FROM students WHERE fullname = '$fullname'"
    );

    if($check->num_rows > 0){
        return [
            "Status" => false,
            "Message" => "Student already exists"
        ];
    }

    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (fullname, passwords, phone)
            VALUES ('$fullname', '$hashedPassword', '$phone')";

    if($conn->query($sql)){
        return [
            "Status" => true,
            "Message" => "Student registered successfully"
        ];
    }

    return [
        "Status" => false,
        "Message" => "Registration failed"
    ];
}


// 2. UPDATE STUDENT

function updatestd($conn){

    $id = (int)($_POST['id'] ?? 0);
    $fullname = clean($conn, 'fullname');
    $Password = clean($conn, 'Password');
    $phone = clean($conn, 'phone');

    if($id <= 0 || $fullname == "" || $Password == "" || $phone == ""){
        return [
            "Status" => false,
            "Message" => "All fields are required"
        ];
    }

    $check = $conn->query(
        "SELECT id FROM students WHERE id = $id"
    );

    if($check->num_rows == 0){
        return [
            "Status" => false,
            "Message" => "Student not found"
        ];
    }

    $hashedPassword = password_hash($Password, PASSWORD_DEFAULT);

    $sql = "UPDATE students
            SET fullname = '$fullname',
                passwords = '$hashedPassword',
                phone = '$phone'
            WHERE id = $id";

    if($conn->query($sql)){
        return [
            "Status" => true,
            "Message" => "Student updated successfully"
        ];
    }

    return [
        "Status" => false,
        "Message" => "Update failed"
    ];
}


// 3. DELETE STUDENT

function deletestd($conn){

    $id = (int)($_POST['id'] ?? 0);

    $check = $conn->query(
        "SELECT id FROM students WHERE id = $id"
    );

    if($check->num_rows == 0){
        return [
            "Status" => false,
            "Message" => "Student not found"
        ];
    }

    $sql = "DELETE FROM students WHERE id = $id";

    if($conn->query($sql)){
        return [
            "Status" => true,
            "Message" => "Student Deleted"
        ];
    }

    return [
        "Status" => false,
        "Message" => "Delete failed"
    ];
}


// 4. READ ONE STUDENT

function readone($conn){

    $id = (int)($_POST['id'] ?? 0);

    $sql = "SELECT id, fullname, phone FROM students WHERE id = $id";

    $result = $conn->query($sql);

    if($result->num_rows == 0){
        return [
            "Status" => false,
            "Message" => "students not found"
        ];
    }

    return [
        "Status" => true,
        "Message" => "Student Found",
        "Data" => $result->fetch_assoc()
    ];
}


// 5. READ ALL STUDENTS

function ReadAll($conn){

    $sql = "SELECT id, fullname, phone FROM students ORDER BY id";

    $results = $conn->query($sql);

    $student = [];

    while($row = $results->fetch_assoc()){
        $student[] = $row;
    }

    return [
        "Status" => true,
        "Message" => "Students Retrieved Successfully",
        "Data" => $student
    ];
}


// 6. FIND STUDENT BY NAME

function readname($conn){

    $fullname = clean($conn, 'fullname');

    $sql = "SELECT id, fullname, phone
            FROM students
            WHERE fullname LIKE '%$fullname%'";

    if($fullname == ""){
    return [
        "Status" => false,
        "Message" => "Please enter student name"
    ];
    }

    $result = $conn->query($sql);

    $student = [];

    while($row = $result->fetch_assoc()){
        $student[] = $row;
    }

    if(count($student) == 0){
        return [
            "Status" => false,
            "Message" => "students not found"
        ];
    }

    return [
        "Status" => true,
        "Message" => "Students Found",
        "Data" => $student
    ];
}


function CountStudents(){

    $result = ReadAll($GLOBALS['conn']);

    $total = 0;

    foreach($result['Data'] as $student){
        $total++;
    }

    return $total;
}


// MAIN POST PART

if($_SERVER["REQUEST_METHOD"] == "POST"){

    header('Content-type: application/json');

    $action = $_POST['action'] ?? '';

    if($action == "createstd"){

        $response = CreateStd($conn);

    }elseif($action == "updatestd"){

        $response = updatestd($conn);

    }elseif($action == "deleteone"){

        $response = deletestd($conn);

    }elseif($action == "readone"){

        $response = readone($conn);

    }elseif($action == "readall"){

        $response = ReadAll($conn);

    }elseif($action == "readname"){

        $response = readname($conn);

    }else{

        $response = [
            "Status" => false,
            "Message" => "Invalid Action"
        ];
    }

    echo json_encode([
        "Response" => $response
    ], JSON_PRETTY_PRINT);

}

?>
