<!DOCTYPE html>
<html>
<head>
<title>Submitted Data</title>

	<style>
		*{
			margin:0;
			box-sizing:border-box;
			font-family:Arial,Helvetica,sans-serif
		}
		body{
			height:100vh;
			overflow:hidden
		}
		.background{
			height:100vh;
			background:linear-gradient(to bottom right, #29394E, #2f425c, #314763, #344d6e, #445f82, #038896, #0396A6, #00A6A4, #04BF8A, #04D98B);
			display:flex;
			flex-direction:column
		}
		header{
			padding:60px 100px 30px;
			display:flex;
			justify-content:space-between;
			align-items:center
		}
		.logo{
			color:#fff;
			font-size:24px;
			font-weight:bold;
			letter-spacing:1px;
            text-shadow: 0px 0px 25px #ffffff;
		}
		nav a{
			color:#fff;
			text-decoration:none;
			margin-left:50px;
			font-weight:500
		}
		.result-wrapper{
			flex:1;
			display:flex;
			justify-content:center;
			align-items:center;
			text-align:center
		}
		.result-box{
			width:420px;
			color:white;
			display:flex;
			flex-direction:column;
		h1{
			margin-bottom:20px
		}
		p{
			font-size:18px;
			margin:10px 0;
			line-height:1.6
		}
		strong{
			color:#fff
		}
		.message-text{
			display:block;
			word-wrap:break-word;
			overflow-wrap:break-word;
			white-space:normal;
		}
		button{
			margin-top:25px;
			padding:14px;
			width:100%;
			border:none;
			border-radius:25px;
			font-size:16px;
			font-weight:bold;
			background:white;
			color:#070370;
			cursor:pointer
		}
		button:hover{
			background:#eaeaea
		}		
		.message-box{
			max-height:160px;
			overflow-y:auto;
			padding:14px;
			border-radius:14px;
			background:rgba(255,255,255,0.15);
			backdrop-filter:blur(12px);
			-webkit-backdrop-filter:blur(12px);
			border:1px solid rgba(255,255,255,0.25);
			box-shadow:0 8px 32px rgba(0,0,0,0.2);
			color:#fff;
			word-wrap:break-word;
			overflow-wrap:anywhere;
		}
		.message-box::-webkit-scrollbar{
			width:6px;
		}
		.message-box::-webkit-scrollbar-thumb{
			background:rgba(255,255,255,0.4);
			border-radius:10px;
		}
		.back-btn{
			margin-top:auto;
			padding:14px;
			text-align:center;
			background:white;
			color:#070370;
			border-radius:25px;
			font-weight:bold;
			text-decoration:none;
			transition:.3s
		}
		.back-btn:hover{
			background:#eaeaea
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
		
			<div class="result-wrapper">
				<div class="result-box">
					<h1>Message Sent</h1>
						<p><strong>Name:</strong>
						<?= $_POST['name'] ?? $_GET['name'] ?? 'N/A'; ?></p>
						<p><strong>Email:</strong>
						<?=$_POST['email'] ?? $_GET['email'] ?? 'N/A'; ?></p>
						<p><strong>Message:</strong><br>
					<div class="message-box">
						<?=$_POST['message'] ?? $_GET['message'] ?? 'N/A'; ?>
					</div></p>
							<a href="contactme.php" class="back-btn">Back to Contact</a>
				</div>
			</div>
	</div>

</body>
</html>