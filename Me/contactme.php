<?php
session_start();
include "../admin/db.php";
include "../admin/log_function.php";

// Check if user is logged in
$user_id = $_SESSION['user_id'] ?? null;
$user_name = $_SESSION['user_name'] ?? "Guest";
$role = 'user'; // role is 'user' for regular users

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? $user_name);
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if(!empty($name) && !empty($email) && !empty($message)){
        // Insert message into database
        $stmt = $conn->prepare("INSERT INTO contactme (name, email, message, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->bind_param("sss", $name, $email, $message);
        $stmt->execute();
        $message_id = $stmt->insert_id;
        $stmt->close();

        // Log the action
        add_log($conn, $user_id, $user_name, $role, "Sent message ID $message_id", null, 'MESSAGE_SENT');

        // Redirect or show success
        header("Location: contactme.php?success=1");
        exit();
    } else {
        $error = "All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
   <title>Me</title>
   <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            height:100vh;
            overflow:hidden;		
        }
        .background{
            height:100vh;
            background:linear-gradient(to bottom right, #29394E, #2f425c, #314763, #344d6e, #445f82, #038896, #0396A6, #00A6A4, #04BF8A, #04D98B);
            display:flex;
            flex-direction:column;
        }
        header{
            padding:60px 100px 30px;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        .logo{
            color:white;
            font-size:24px;
            font-weight:bold;
            letter-spacing:1px;
            text-shadow: 0px 0px 25px #ffffff;
        }
        nav a{
            color:white;
            text-decoration:none;
            margin-left:50px;
            font-weight:500;
        }
        nav a:hover{
            opacity:0.7;
        }
        .form-wrapper{
            flex:1;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
        }
        form{
            margin-top:-60px;
            width:420px;
        }
        h1{
            color:white;
            margin-bottom:10px;
        }
        p{
            color:rgba(255,255,255,0.85);
            font-size:15px;
            margin-bottom:25px;
            line-height:1.6;
        }
        input, textarea{
            width:100%;
            padding:14px;
            margin-bottom:16px;
            border:none;
            border-radius:10px;
            font-size:16px;
            outline:none;
        }
        textarea{
            height:120px;
            resize:none;
        }
        button{
            width:100%;
            padding:14px;
            border:none;
            border-radius:25px;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
            background:white;
            color:#070370;
            transition:0.3s;
        }
        button:hover{
            background:#c2c2c2;
        }
        .success{
            color:white;
            text-align:center;
            margin-top:10px;
        }
   </style>
</head>

<body>
<?php
			try {
				$pdo = new PDO("mysql:host=localhost;dbname=contacts;charset=utf8", "root", "");
				$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
			} catch(PDOException $e) {
				die("Database Connection Failed: " . $e->getMessage());
			}

				$nameError = $emailError = $messageError = '';
				$name = $email = $message = '';
				$success = '';

		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$name = trim($_POST['name']);
			$email = trim($_POST['email']);
			$message = trim($_POST['message']);

			if (!preg_match("/^[A-Za-z][A-Za-z\s]*$/", $name)) {
				$nameError = "<span style='color: #ad0202;'>Name must start with a letter and contain only letters and spaces.</span>";
			}
			if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$emailError = "<span style='color: #ad0202;'>Please enter a valid email address.</span>";
			}
			if ($message === '') {
				$messageError = "<span style='color: #ad0202;'>Message cannot be empty.</span>";
			}
			if (!$nameError && !$emailError && !$messageError) {

				$stmt = $pdo->prepare(
					"INSERT INTO contactme (name, email, message)
					 VALUES (:name, :email, :message)"
				);

				$stmt->execute([
					':name' => $name,
					':email' => $email,
					':message' => $message
				]);

				$success = header("Location: display.php?name=".urlencode($name)."&email=".urlencode($email)."&message=".urlencode($message));
			}
		}
?>

		<div class="background">
			<header>
				<div class="logo">MY PAGE</div>
				<nav>
					<a href="index.php">Home</a>
					<a href="aboutme.php">About Me</a>
					<a href="hobbies.php">Hobbies</a>
					<a href="contactme.php">Contact Me</a>
				</nav>
			</header>

			<div class="form-wrapper">
				<form method="post">
					<h1>Contact Me</h1>
					<p>
						Got a question? I'd love to hear from you.
						Send me a message and I'll respond as soon as possible.
					</p>

					<input type="text" name="name" placeholder="Your Name"
						   value="<?= htmlspecialchars($name) ?>" required>
					<div style="color:white"><?= $nameError ?></div>

					<input type="email" name="email" placeholder="Your Email Address"
						   value="<?= htmlspecialchars($email) ?>" required>
					<div style="color:white"><?= $emailError ?></div>

					<textarea name="message" placeholder="Your Message"
							  required><?= htmlspecialchars($message) ?></textarea>
					<div style="color:white"><?= $messageError ?></div>

					<button type="submit">Send Message</button>

					<div class="success"><?= $success ?></div>
				</form>
			</div>
		</div>

</body>
</html>
