<?php
print_r($_POST);
include_once("connection.php");
$stmt=$conn->prepare("INSERT INTO Tblusers
(UserID, Forename, Surname, House, Year, Balance, Password, Role, Username)
VALUES
(NULL, :Forename, :Surname, :House, :Year, :Balance, :Password, :Role, :Username)");
$stmt->bindParam(':Forename', $_POST['forename']);
$stmt->bindParam(':Surname', $_POST['surname']);
$stmt->bindParam(':House', $_POST['house']);
$stmt->bindParam(':Year', $_POST['year']);
$stmt->bindParam(':Balance', $_POST['balance']);
$stmt->bindParam(':Password', $_POST['password']);
#make the role be 0 for student and 1 for staff
#make the username of some sort of combination of the forename and surname
#execute the statement

?>