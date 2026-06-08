<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="./variables.php" method="POST">
<label for="firstname"> Firstname</label>
<input id="firstname" type="text" name ="firstname" placeholder="First Name">
<br>
    <br>
<label for="lastname"> Last Name</label>
<input id="lastname" type="text" name ="lastname" placeholder="Last Name">
<br>
    <br>
<label for="favouritepet">Favourite Pet</label>
<select id="favouritepet" name="favouritepet">
	<option value = "none"> None</option>
	<option value = "cat"> Cat </option>
	<option value = "dog"> Dog </option>
    <br>
    <br>
    <br>
    <br>
<input type="submit"/>
</form>

</body>
</html>