<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exam revison</title>
</head>
<body>

    <?php
    $x = 18;
    $y = 19;

    // $x < $y ? print "x less then y" : print "x greather then y";


    // echo "hello abdi" , "welcome back";

    // echo '$x';

    // echo "$x";

    //sigle line comment

    #single line comment 

    /*
    multiple line comment 
    */

    $message = "this is string";

    print strlen($message);

    print str_word_count($message);

    $fruites = array("Apple","banan","mango");

    echo $fruites[0];

    $info = array(
        "id" => 101,
        "name" => "ahmed",
        "age" => 20 ,
        "location" => "hodan"
    );


    print_r($info);

    echo $info["name"];

    foreach($info as $n) {
        echo $n;
    };

    foreach($info as $k => $v) {
        echo ("[$k] : $v");
    }

    $studentinfo = array(
        array("ahmed",1990,"hodan","613935156"),
        array("ali",1995,"deyniile","612897654"),
        array("hasan",2003,"waaberi","615652866")
    )
    ?>

    <table border = 1>
        <thead>
            <tr>
                <th>Name</th>
                <th>Year of birth</th>
                <th>address</th>
                <th>number</th>
            </tr>
        </thead>
        <tbody>
            <?php

            foreach($studentinfo as $row){
                echo "<tr>";
                foreach($row as $data){
                    echo "<td>$data</td>";
                }
                echo "</tr>";
            }


            ?>
        </tbody>
    </table>
    
</body>
</html>