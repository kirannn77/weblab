<?php
echo "<h2>Student Registration Form</h2>";
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];
    $course = $_POST['course'];
    $email = $_POST['email'];

    echo "<h3>Registration Successful!</h3>";
    echo "Name: $name <br>";
    echo "Age: $age <br>";
    echo "Course: $course <br>";
    echo "Email: $email";
}
else
{
    echo "<form method='post'>";
    echo "Name: <input type='text' name='name'><br><br>";
    echo "Age: <input type='number' name='age'><br><br>";
    echo "Course: <select name='course'><br><br>";
    echo"<option value='BCA'>BCA</option>";
    echo"<option value='MCA'>MCA</option>";
    echo"<option value='BBA'>BBA</option><br><br>";
    echo"</select><br><br>";
    echo "Email: <input type='email' name='email'><br><br>";
    echo "<input type='submit' name='submit' value='Register'>";
    echo "</form>";
}
?>
