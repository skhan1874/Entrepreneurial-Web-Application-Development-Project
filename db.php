<?php
$db = mysqli_connect("studentdb-maria.gl.umbc.edu", "jxu9", "jxu9", "jxu9");
if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
?>