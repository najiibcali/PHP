go<?php

require_once "functions.php";

// Retrieve form information.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$fullName = trim($_POST["full_name"] ?? "");
$employeeId = trim($_POST["employee_id"] ?? "");
$gender = $_POST["gender"] ?? "";
$department = $_POST["department"] ?? "";
$basicInput = $_POST["basic_salary"] ?? "";
$allowanceInput = $_POST["allowance"] ?? "";
$deductionInput = $_POST["deduction"] ?? "";

$errors = "";

// Validate employee information.
if (empty($fullName)) {
    $errors .= "Employee Full Name is required.<br>";
}

if (empty($employeeId)) {
    $errors .= "Employee ID is required.<br>";
}

if ($gender !== "Male" && $gender !== "Female") {
    $errors .= "Please select Gender.<br>";
}

if (
    $department !== "Human Resources" &&
    $department !== "Finance" &&
    $department !== "Information Technology" &&
    $department !== "Administration"
) {
    $errors .= "Please select a valid Department.<br>";
}

// Validate salary inputs.
if (
    $basicInput === "" ||
    !is_numeric($basicInput) ||
    (is_numeric($basicInput) && (float)$basicInput <= 0)
) {
    $errors .= "Basic Salary must be greater than zero.<br>";
}

if (
    $allowanceInput === "" ||
    !is_numeric($allowanceInput) ||
    (is_numeric($allowanceInput) && (float)$allowanceInput < 0)
) {
    $errors .= "Allowance is required and cannot be negative.<br>";
}

if (
    $deductionInput === "" ||
    !is_numeric($deductionInput) ||
    (is_numeric($deductionInput) && (float)$deductionInput < 0)
) {
    $errors .= "Deduction is required and cannot be negative.<br>";
}

// Calculate salaries when all salary inputs are valid.
$salaryInputsValid =
    $basicInput !== "" &&
    $allowanceInput !== "" &&
    $deductionInput !== "" &&
    is_numeric($basicInput) &&
    is_numeric($allowanceInput) &&
    is_numeric($deductionInput) &&
    (float)$basicInput > 0 &&
    (float)$allowanceInput >= 0 &&
    (float)$deductionInput >= 0;

$grossSalary = 0;
$bonus = 0;
$netSalary = 0;
$salaryStatus = "";

if ($salaryInputsValid) {
    $basicSalary = (float)$basicInput;
    $allowance = (float)$allowanceInput;
    $deduction = (float)$deductionInput;

    $grossSalary = calculateGrossSalary(
        $basicSalary,
        $allowance
    );

    $bonus = calculateBonus($basicSalary);

    if ($deduction > ($grossSalary + $bonus)) {
        $errors .= "Deduction cannot exceed Gross Salary plus Bonus.<br>";
    } else {
        $netSalary = calculateNetSalary(
            $grossSalary,
            $bonus,
            $deduction
        );

        $salaryStatus = checkSalaryStatus($netSalary);
    }
}

// Initialize document information.
$documentName = "";
$fileType = "";
$fileSize = 0;
$uploadStatus = "Not uploaded";
$uploadSuccess = false;

// Validate document selection.
if (!isset($_FILES["document"])) {
    $errors .= "Employee document is required.<br>";
} elseif ($_FILES["document"]["error"] === UPLOAD_ERR_NO_FILE) {
    $errors .= "Please select an employee document.<br>";
}

// Process the uploaded document.
if (
    isset($_FILES["document"]) &&
    $_FILES["document"]["error"] === UPLOAD_ERR_OK
) {
    $documentName = basename($_FILES["document"]["name"]);
    $temporaryFile = $_FILES["document"]["tmp_name"];
    $fileSize = (int)$_FILES["document"]["size"];

    $uploadDirectory = __DIR__ . "/uploads/";
    $destination = $uploadDirectory . $documentName;

    // Reject files larger than 2 MB.
    if ($fileSize > 2 * 1024 * 1024) {
        $errors .= "Document must not exceed 2 MB.<br>";
    }

    // Verify the uploaded file.
    if (!is_uploaded_file($temporaryFile)) {
        $errors .= "Invalid uploaded document.<br>";
    }

    // Check folder and duplicate filename.
    if (!is_dir($uploadDirectory)) {
        $errors .= "The uploads folder does not exist.<br>";
    } elseif (file_exists($destination)) {
        $errors .= "A document with this name already exists.<br>";
    }

    // Save document only when validation succeeds.
    if ($errors === "") {
        if (move_uploaded_file($temporaryFile, $destination)) {
            $fileType = mime_content_type($destination);
            $uploadStatus = "Uploaded Successfully";
            $uploadSuccess = true;
        } else {
            $errors .= "Document upload failed.<br>";
        }
    }
}

// Safely display text.
function safeOutput($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Results</title>
</head>
<body>

<h1>Employee Registration Results</h1>

<?php if ($errors !== ""): ?>

    <h2>Validation Errors</h2>
    <p><?php echo $errors; ?></p>

    <a href="index.html">Return to Registration Form</a>

<?php elseif ($uploadSuccess): ?>

    <h2>Employee Registered Successfully</h2>
    <p>Document uploaded successfully.</p>

    <table border="1" cellpadding="8">
        <tr>
            <th>Employee Full Name</th>
            <th>Employee ID</th>
            <th>Gender</th>
            <th>Department</th>
            <th>Basic Salary</th>
            <th>Allowance</th>
            <th>Gross Salary</th>
            <th>Bonus</th>
            <th>Deduction</th>
            <th>Net Salary</th>
            <th>Salary Status</th>
            <th>Uploaded Document Name</th>
            <th>File Type</th>
            <th>File Size</th>
            <th>Upload Status</th>
        </tr>

        <tr>
            <td><?php echo safeOutput($fullName); ?></td>
            <td><?php echo safeOutput($employeeId); ?></td>
            <td><?php echo safeOutput($gender); ?></td>
            <td><?php echo safeOutput($department); ?></td>
            <td><?php echo number_format((float)$basicInput, 2); ?></td>
            <td><?php echo number_format((float)$allowanceInput, 2); ?></td>
            <td><?php echo number_format($grossSalary, 2); ?></td>
            <td><?php echo number_format($bonus, 2); ?></td>
            <td><?php echo number_format((float)$deductionInput, 2); ?></td>
            <td><?php echo number_format($netSalary, 2); ?></td>
            <td><?php echo safeOutput($salaryStatus); ?></td>
            <td><?php echo safeOutput($documentName); ?></td>
            <td><?php echo safeOutput($fileType); ?></td>
            <td><?php echo number_format($fileSize / 1024, 2); ?> KB</td>
            <td><?php echo safeOutput($uploadStatus); ?></td>
        </tr>
    </table>

    <br>
    <a href="index.html">Register Another Employee</a>

<?php endif; ?>

</body>
</html>