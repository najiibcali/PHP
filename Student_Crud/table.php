
<?php

require 'crud.php';

$result = ReadAll($conn);

$total = CountStudents($result['Data']);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Students Table</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <p>Total Students: <?php echo $total; ?></p>

    <table>

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Phone</th>
        </tr>

        <?php

        foreach($result['Data'] as $student){

        ?>

        <tr>
            <td><?php echo $student['id']; ?></td>
            <td><?php echo $student['fullname']; ?></td>
            <td><?php echo $student['phone']; ?></td>
        </tr>

        <?php

        }

        ?>

    </table>

</body>

</html>
