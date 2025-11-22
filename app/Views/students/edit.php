<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
</head>

<body>

    <h1>Edit student</h1>
    <form action="<?= '/students/update/' . $student['id'] ?>" method="post">

        <label>First Name:</label>
        <input type="text" name="first_name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Career:</label>
        <select name="career" required>
            <option value="">-- Select Career --</option>

            <?php foreach ($careers as $career): ?>
                <option value="<?= $career['name'] ?>">
                    <?= esc($career['name']) ?>
                </option>
            <?php endforeach; ?>

        </select>
        <br><br>


        <button type="submit">Save</button>
    </form>
</body>

</html>