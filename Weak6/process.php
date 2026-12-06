<?php

// Include salary calculation functions.
require_once "functions.php";

// Make sure the form was submitted using POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

// Retrieve form information.
$fullName = trim($_POST["full_name"] ?? "");
$employeeId = trim($_POST["employee_id"] ?? "");
$gender = $_POST["gender"] ?? "";
$department = $_POST["department"] ?? "";
$basicInput = $_POST["basic_salary"] ?? "";
$allowanceInput = $_POST["allowance"] ?? "";
$deductionInput = $_POST["deduction"] ?? "";

// Initialize validation error message.
$errors = "";

// Validate employee full name.
if (empty($fullName)) {
    $errors .= "Employee Full Name is required.<br>";
}

// Validate employee ID.
if (empty($employeeId)) {
    $errors .= "Employee ID is required.<br>";
}

// Validate gender.
if (
    !isset($_POST["gender"]) ||
    ($gender !== "Male" && $gender !== "Female")
) {
    $errors .= "Please select a valid gender.<br>";
}

// Validate department.
if (
    empty($department) ||
    (
        $department !== "Human Resources" &&
        $department !== "Finance" &&
        $department !== "Information Technology" &&
        $department !== "Administration"
    )
) {
    $errors .= "Please select a valid department.<br>";
}

// Validate basic salary.
if (
    $basicInput === "" ||
    !is_numeric($basicInput) ||
    (is_numeric($basicInput) && (float)$basicInput <= 0)
) {
    $errors .= "Basic Salary must be greater than zero.<br>";
}

// Validate allowance.
if (
    $allowanceInput === "" ||
    !is_numeric($allowanceInput) ||
    (is_numeric($allowanceInput) && (float)$allowanceInput < 0)
) {
    $errors .= "Allowance is required and cannot be negative.<br>";
}

// Validate deduction.
if (
    $deductionInput === "" ||
    !is_numeric($deductionInput) ||
    (is_numeric($deductionInput) && (float)$deductionInput < 0)
) {
    $errors .= "Deduction is required and cannot be negative.<br>";
}

// Check whether a document was selected.
if (
    !isset($_FILES["document"]) ||
    $_FILES["document"]["error"] === UPLOAD_ERR_NO_FILE
) {
    $errors .= "Please select an employee document.<br>";
}

// Calculate salaries only when salary inputs are valid.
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

if ($salaryInputsValid) {

    $basicSalary = (float)$basicInput;
    $allowance = (float)$allowanceInput;
    $deduction = (float)$deductionInput;

    $grossSalary = calculateGrossSalary(
        $basicSalary,
        $allowance
    );

    $bonus = calculateBonus($basicSalary);

    // Deduction must not exceed gross salary plus bonus.
    if ($deduction > ($grossSalary + $bonus)) {
        $errors .=
            "Deduction must not exceed Gross Salary plus Bonus.<br>";
    } else {
        $netSalary = calculateNetSalary(
            $grossSalary,
            $bonus,
            $deduction
        );

        $salaryStatus = checkSalaryStatus($netSalary);
    }
}

// Initialize upload information.
$documentName = "";
$fileType = "";
$fileSize = 0;
$uploadStatus = "Not uploaded";
$uploadSuccess = false;

// Process the document if it was selected successfully.
if (
    isset($_FILES["document"]) &&
    $_FILES["document"]["error"] === UPLOAD_ERR_OK
) {
    $originalName = basename($_FILES["document"]["name"]);
    $temporaryFile = $_FILES["document"]["tmp_name"];
    $fileSize = (int)$_FILES["document"]["size"];

    // Reject files larger than 2 MB.
    if ($fileSize > 2 * 1024 * 1024) {
        $errors .= "Document must not exceed 2 MB.<br>";
    }

    // Check whether the temporary file is a genuine upload.
    if (!is_uploaded_file($temporaryFile)) {
        $errors .= "The uploaded document is invalid.<br>";
    }

    // Check for duplicate filenames without overwriting files.
    $uploadDirectory = __DIR__ . "/uploads/";

    if (
        is_dir($uploadDirectory) &&
        file_exists($uploadDirectory . $originalName)
    ) {
        $errors .= "A document with this name already exists.<br>";
    }

    // Save the file only when all validations pass.
    if ($errors === "") {

        if (!is_dir($uploadDirectory)) {
            $errors .= "The uploads folder does not exist.<br>";
        } elseif (
            move_uploaded_file(
                $temporaryFile,
                $uploadDirectory . $originalName
            )
        ) {
            $documentName = $originalName;
            $fileType = mime_content_type(
                $uploadDirectory . $originalName
            );
            $uploadStatus = "Uploaded Successfully";
            $uploadSuccess = true;
        } else {
            $errors .= "Failed to upload the document.<br>";
        }
    }
} elseif (
    isset($_FILES["document"]) &&
    $_FILES["document"]["error"] !== UPLOAD_ERR_NO_FILE &&
    $_FILES["document"]["error"] !== UPLOAD_ERR_OK
) {
    $errors .= "Document upload failed. Error code: "
        . (int)$_FILES["document"]["error"] . "<br>";
}

// Helper for safely displaying user-supplied text.
function safeOutput($value)
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        "UTF-8"
    );
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration Results</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 25px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px #00000015;
        }

        h1 {
            color: #1e3a8a;
            text-align: center;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 6px;
            line-height: 1.8;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 12px;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #1e3a8a;
            color: white;
        }

        tr:nth-child(even) {
            background: #f8fafc;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Employee Registration Results</h1>

    <?php if ($errors !== ""): ?>

        <div class="error">
            <strong>Please correct the following errors:</strong>
            <br>
            <?php echo $errors; ?>
        </div>

        <a class="back" href="index.html">
            Return to Registration Form
        </a>

    <?php elseif ($uploadSuccess): ?>

        <div class="success">
            Employee registered successfully.
            Document uploaded successfully.
        </div>

        <div class="table-wrapper">
        <table>
            <thead>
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
            </thead>

            <tbody>
                <tr>
                    <td><?php echo safeOutput($fullName); ?></td>
                    <td><?php echo safeOutput($employeeId); ?></td>
                    <td><?php echo safeOutput($gender); ?></td>
                    <td><?php echo safeOutput($department); ?></td>

                    <td><?php echo number_format($basicSalary, 2); ?></td>
                    <td><?php echo number_format($allowance, 2); ?></td>
                    <td><?php echo number_format($grossSalary, 2); ?></td>
                    <td><?php echo number_format($bonus, 2); ?></td>
                    <td><?php echo number_format($deduction, 2); ?></td>
                    <td><?php echo number_format($netSalary, 2); ?></td>

                    <td><?php echo safeOutput($salaryStatus); ?></td>
                    <td><?php echo safeOutput($documentName); ?></td>
                    <td><?php echo safeOutput($fileType); ?></td>

                    <td>
                        <?php
                        echo number_format($fileSize / 1024, 2)
                            . " KB";
                        ?>
                    </td>

                    <td><?php echo safeOutput($uploadStatus); ?></td>
                </tr>
            </tbody>
        </table>
        </div>

        <a class="back" href="index.html">
            Register Another Employee
        </a>

    <?php endif; ?>

</div>
</body>
</html>