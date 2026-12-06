<?php

require_once("function.php");

if(!empty($_POST['Book_Title'])){
    echo "Book_Title :" .$_POST['Book_Title'];
}
else {
    echo "Book title is required";
}

if(!empty($_POST['Book_ID'])){
    echo "Book_ID :" .$_POST['Book_ID'];
}
else {
    echo "Book_ID is required";
}

if(!empty($_POST['Author_Name'])){
    echo "Author_Name :" .$_POST['Author_Name'];
}
else {
    echo "Author_Name is required";
}

if(!empty($_POST['Category'])){
    foreach($_POST['Category'] as $category)
    echo "Category :" .$category;
}
else {
    echo "category is required";
}

if(!empty($_POST['price'])){
    echo "price :" .$_POST['price'];
}
else {
    echo "price is required";
}

if(!empty($_POST['Days_Late'])){
    echo "Days_Late :" .$_POST['Days_Late'];
}
else {
    echo "Days_Late is required";
}

if(!empty($_POST['Daily_Late_Fee'])){
    echo "Daily_Late_Fee :" .$_POST['Daily_Late_Fee'];
}
else {
    echo "Daily_Late_Fee is required";
}


?>