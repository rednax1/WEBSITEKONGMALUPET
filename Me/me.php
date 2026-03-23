<?php
// Connect to database
$pdo = new PDO("mysql:host=localhost;dbname=contacts;charset=utf8", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Fetch all homepage blocks
$stmt = $pdo->query("SELECT * FROM homepage_content ORDER BY id");
$homepageBlocks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>HomePage</title>
    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            height:100vh;
            overflow-x:hidden;		
        }
        .background{
            min-height:100vh;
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
        .profile-card{
            margin: 40px auto;
            background:white;
            width:55%;
            border-radius:30px;
            box-shadow:0 50px 50px rgba(0,0,0,0.15);
            display:flex;
            transition: all 0.3s ease;
            overflow:hidden;
        }
        .profile-card:hover {
            transform: translateY(-30px);
        }
        .profile-card img{
            width:35%; 
            height:auto;           
            object-fit:cover;      
        }
        .profile-info{
            width:65%;
            padding:60px;
            display:flex;
            flex-direction:column;
            justify-content:center;
        }
        .profile-info h4{
            font-family: 'Poppins', sans-serif;
            font-weight: 900;
            color: #555;
            margin-bottom:-10px;
        }
        .profile-info h1{
            font-family: 'Montserrat', sans-serif;
            font-weight: 1000;
            color: #333;
        }
        .tagline {
            margin-top:-10px;
            color:#555;
            font-size:15px;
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

    <?php foreach($homepageBlocks as $block): ?>
    <div class="profile-card">
        <img src="<?= htmlspecialchars($block['image']) ?>" alt="Profile Image">
        <div class="profile-info">
            <h1><?= htmlspecialchars($block['title']) ?></h1>
            <p class="tagline"><?= htmlspecialchars($block['subtitle']) ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>
</body>
</html>