<?php require 'header.php'; ?>
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];
    try {
        $db = new PDO("mysql:host=localhost;dbname=project", "root");
        $query = "SELECT * FROM users WHERE email = :email";
        $statement = $db->prepare($query);
        $statement->execute([':email' => $email]);
        $result = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            echo "<h5 class='text-danger text-center'>The email does not exist.</h5>";
        } elseif ($password == $result["password"]) { // For real projects, use password_hash!
            $_SESSION["email"] = $email;
            $_SESSION['role'] = $result['role'];
            $_SESSION['user_id'] = $result['id'];
            header("Location: index.php");
            exit;
        } else {
            echo "<h5 class='text-danger text-center'>Incorrect password.</h5>";
        }
    } catch (PDOException $e) {
        echo "<h5 class='text-danger text-center'>Database error: " . $e->getMessage() . "</h5>";
    }
}


?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
        <div class="text-center mb-3">
            <h2 class="fw-bold mb-0" style="letter-spacing:2px;">MyGeek</h2>
            <small class="text-muted">Green Mini PC Global Leader</small>
        </div>
        <h4 class="text-center mb-4 fw-semibold">Great to see you here!</h4>
        <form method="post" action="">
            <div class="mb-3">
                <label for="email" class="form-label">Email address <span class="text-danger">*</span></label>
                <input type="email" class="form-control rounded-pill" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" class="form-control rounded-pill" id="password" name="password" required>
                    <span class="input-group-text bg-white border-0" onclick="togglePassword()" style="cursor:pointer;">
                    </span>
                </div>
            </div>

            <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold py-2 mb-2">LOG IN</button>
            <div class="text-center mt-2">
                Already got an account? <a href="register.php">Sign in here</a>
            </div>
        </form>
    </div>
</div>


<?php require 'footer.php'; ?>