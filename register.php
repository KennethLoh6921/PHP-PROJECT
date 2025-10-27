<?php require 'header.php'; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["username"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];
    if ($password != $confirmPassword) {
        echo "<h5 class='text-danger text-center'>The password does not match!</h5>";
        exit;
    }
    $db = new PDO("mysql:host=localhost;dbname=project", "root");
    $insert = "INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)";
    $statement = $db->prepare($insert);
    $result = $statement->execute(array(
        ':name' => $name,
        ':email' => $email,
        ':role' => 'users',
        ':password' => $password, // Use password_hash($password, PASSWORD_DEFAULT) for real projects
    ));
    if ($result == true) {
        echo "<h5 class='text-success text-center'>User has been added to the Database!</h5>";
        echo "<div class='text-center'><a href='login.php?login=true' class='btn btn-info rounded-pill mt-2'>Login</a></div>";
        exit;
    }
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-3">
            <h2 class="fw-bold mb-0" style="letter-spacing:2px;">MyGeek</h2>
            <small class="text-muted">Green Mini PC Global Leader</small>
        </div>
        <h4 class="text-center mb-4 fw-semibold">Create your account!</h4>
        <form method="post" action="">
            <div class="mb-3">
                <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-pill" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                <input type="email" class="form-control rounded-pill" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control rounded-pill" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                <input type="password" class="form-control rounded-pill" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2 mb-2">REGISTER</button>
            <div class="text-center mt-2">
                Already have an account? <a href="login.php">Login here</a>
            </div>
        </form>
    </div>
</div>

<?php require 'footer.php'; ?>