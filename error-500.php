<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error - Page Not Found</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: #f8f9fa;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            flex-direction: column;
        }

        .error-container {
            max-width: 500px;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin: 0 20px;
        }

        .go-home {
            background-color: #e8d8c4;
            border-bottom: 2px solid #6d2932;
            color: #6d2932;
            font-weight: 600;
        }

        .go-home:hover {
            background-color: #561c24;
            color: #fff;
        }

        .go-home i {
            margin-right: 5px;
        }

        .logo {
            width: 10%;
            margin-bottom: 20px;
        }

        @media (max-width: 800px) {
            .logo {
                width: 30%;
            }
        }
    </style>
</head>

<body>
    <?php
		include "common_link.php";

        $contentText = isset($_GET['q']) && $_GET['q'] != '' ? decrypt(base64_decode($_GET['q'])) : "The page you're looking for doesn't exist or an error occurred.";
		mysqli_close($con);
    ?>
    <a href="index"><img class="logo" src="images/logo.png" alt=""></a>
    <div class="error-container">
        <img src="images/error.gif" alt="">
        <h1 class="text-danger">Oops!</h1>
        <p class="lead"><?php echo $contentText ?></p>
        <a href="index" class="btn go-home mt-3"><i class="fa-solid fa-backward"></i>Go Home</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>