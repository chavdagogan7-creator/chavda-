<?php
$name= "Dipa";
$email = "test@gmail.com";
$url = "https://example.com";

if (empty($name)) {
    echo "Name is required<br>";
} elseif (!preg_match("/^[a-zA-Z]*$/", $name)) {
    echo "Invalid name<br>";
} else {
    echo "Valid Name<br>";
}

if (empty($email)) {
    echo "Email is required<br>";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid Email<br>";
} else {
    echo "Valid Email<br>";
}

if (empty($url)) {
    echo "URL is required<br>";
} elseif (!filter_var($url, FILTER_VALIDATE_URL)) {
    echo "Invalid URL<br>";
} else {
    echo "Valid URL<br>";
}
?>