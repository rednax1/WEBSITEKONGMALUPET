<?php
	try {
		$pdo = new PDO("mysql:host=localhost;dbname=contacts;charset=utf8", "root", "");
		$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

		$stmt = $pdo->prepare("SELECT title, description, image FROM hobbies_content ORDER BY id");
		$stmt->execute();
		$hobbies = $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
			catch (PDOException $e) {
			die("Database error: " . $e->getMessage());
			}
?>
<!DOCTYPE html>
<html>
<head>
   <title>Hobbies</title>

<head>
<title>Hobbies</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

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
            padding:60px 100px;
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
        .card-container{
            display:flex;
            justify-content:center;
            gap:60px;
            padding:10px 100px;
			margin-top:-20px;
        }
        .profile-card{
            background:white;
            width:400px;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 25px 50px rgba(0,0,0,0.25);
            text-align:center;
			transition: all 0.3s ease;
        }
        .profile-card:hover{
            transform:translateY(-30px);
        }
        .profile-card img{
            width:100%;
            height:260px;
            object-fit:cover;
        }
        .profile-info{
            padding:30px;
        }
        .profile-info h1{
            margin:10px 0;
            font-size:24px;
        }
        .profile-info p{
            font-size:18px; 
            color:#555;
            line-height:1.6;
            margin-top:10px;
        }

		/* MOBILE ADJUSTMENTS */
		@media (max-width:600px){

			header{
				flex-direction:column;
				text-align:center;
			}

			nav{
				justify-content:center;
			}

			.profile-card:hover{
				transform:none; /* disable big hover lift on small screens */
			}
		}
		</style>
</head>

<body>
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

    <div class="card-container">
        <?php foreach ($hobbies as $row): ?>
        <div class="profile-card">
            <img src="<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>">
            <div class="profile-info">
                <h1><?= htmlspecialchars($row['title']) ?></h1>
                <p><?= htmlspecialchars($row['description']) ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</div>
</body>
</html>