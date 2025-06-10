<?php
$start = $_GET['start'];
$end = $_GET['end'];
$query = "SELECT * FROM events WHERE event_date BETWEEN '$start' AND '$end'";
$result = mysqli_query($conn, $query);
?>