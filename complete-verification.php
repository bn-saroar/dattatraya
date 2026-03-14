<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Completed</title>
    <!--=======font awasome=======-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <!--=======bootstrape css=======-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!--=======main css=======-->
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            margin: 0;
        }

        /* Logo Design */
        .logo {
            display: flex;
            align-items: center;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 40px;
        }
        .logo-icon {
            height: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 10px;
           
        }

        /* Card Design */
        .card {
            width: 300px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px 4px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            text-align: center;
        }
        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .card-content {
            padding: 15px;
        }
        .card-title {
            font-size: 20px;
            margin: 10px 0;
            color: #333;
        }
        .card-description {
            font-size: 14px;
            font-weight: bold;
            color:black;
            margin-bottom: 15px;
        }
        
        .card-button {
            display: inline-block;
            padding: 10px 20px;
            margin-bottom: 15px;
            background: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }
        .card-button:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>
 <!-- Logo -->
 	<div class="logo">
        <div class="logo-icon">
          <img src="images/logo.png" alt="" style="max-height:100px">
      	</div>
   </div>
     
 

    <!-- Card -->
    <div class="card">
        <img src="images/check.gif" alt="Card Image">
        <div class="card-content">
            <p class="card-description">Your verification has been completed. You can now avail all our services.
            </p>
            <a href="index" class="card-button">Back to Home</a>
        </div>
    </div>
      <!--========bootstrap js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">

    </script>
    <!--========bootstrap js end=========-->
</body>
</html>