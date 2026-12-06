
<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

    <h2>Student Registration Form</h2>

    <form method="post" enctype="multipart/form-data">

        <label>Student Name:</label>
        <input type="text" name="name">
        <br><br>

        <label>Age:</label>
        <input type="number" name="age">
        <br><br>

        <label>Gender:</label>
        <input type="radio" name="gender" value="Male"> Male
        <input type="radio" name="gender" value="Female"> Female
        <br><br>

        <label>Hobbies:</label><br>

<input type="checkbox" name="hobbies[]" value="Reading"> Reading

<input type="checkbox" name="hobbies[]" value="Football"> Football

<input type="checkbox" name="hobbies[]" value="Programming"> Programming

<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling

<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming

<br><br>

        <label>Country:</label>
        <select name="country">
            <option value="Somalia">Somalia</option>
            <option value="Kenya">Kenya</option>
            <option value="Ethiopia">Ethiopia</option>
            <option value="Djibouti">Djibouti</option>
        </select>
        <br><br>

        <label>Student Image:</label>
        <input type="file" name="photo">
        <br><br>

        <button type="submit" name="submit">Send</button>

    </form>

    
<?php

if (isset($_POST['submit'])) {

    if (!empty($_POST['name']) &&
        !empty($_POST['age']) &&
        !empty($_POST['gender']) &&
        !empty($_POST['country']) &&
        !empty($_FILES['photo']['name']) &&
        !empty($_POST['hobbies'])) {

        $name = $_POST['name'];
        $age = $_POST['age'];
        $gender = $_POST['gender'];
        $country = $_POST['country'];

        // Get file extension
        $extension = explode(".", $_FILES['photo']['name']);
        $extension = strtolower(end($extension));

        // Allowed extensions
        $allowedExtensions = array("jpg", "jpeg", "png", "pdf");

        if (in_array($extension, $allowedExtensions)) {

            // Check file size (2MB)
            if ($_FILES['photo']['size'] <= 2 * 1024 * 1024) {

                // Move file to destination
                $destination = "uploads/" . $name . "." . $extension;

                if (move_uploaded_file(
                    $_FILES['photo']['tmp_name'],
                    $destination
                )) {

                    echo "<h3>Student Information</h3>";
                    echo "Name: $name <br>";
                    echo "Age: $age <br>";
                    echo "Gender: $gender <br>";
                    echo "Country: $country <br>";

                    echo "Hobbies: ";

                    foreach ($_POST['hobbies'] as $h) {
                        echo $h . ", ";
                    }

                    echo "<br>Photo uploaded successfully.";

                } else {
                    echo "File upload failed.";
                }

            } else {
                echo "File is too big. Maximum size is 2MB.";
            }

        } else {
            echo "Invalid file extension. Only JPG, JPEG, PNG and PDF are allowed.";
        }

    } else {
        echo "Please fill all fields.";
    }
}

?>


</body>
</html>
