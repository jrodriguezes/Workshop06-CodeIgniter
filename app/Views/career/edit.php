<!DOCTYPE html>
<html>

<head>
    <title>Edit Career</title>
</head>

<body>

    <h1>Edit career</h1>
    <form action="<?= '/career/update/' . $career['id'] ?>" method="post">
        
        <label>Name:</label>
        <input type="text" name="name" required><br><br>
        <button type="submit">Save</button>
    </form>
</body>

</html>