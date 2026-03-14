<!DOCTYPE html>
<html lang="en">

<head>
    <title>Payment Confirmation</title>
    <?php include("head.php") ?>

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/banking-payment-status.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .banking-payment {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 60px 15px;
            min-height: 100vh;
        }

        .payment-wrap {
            background: #fff;
            padding: 40px 30px;
            text-align: center;
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
            margin: auto;
        }

        .payment-wrap img {
            width: 100px;
            margin-bottom: 20px;
        }

        .payment-wrap p {
            font-size: 18px;
            color: #333;
            margin-top: 20px;
            line-height: 1.5;
        }

        .success-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 20px;
        }

        .back-home {
            background-color: #c3deff;
            color: #002f68;
            padding: 10px;
            border-radius: 5px;
            border: none;
            font-weight: 500;
        }
    </style>
</head>

<body>

    <section class="banking-payment">
        <div class="container" data-aos="zoom-in">
            <div class="payment-wrap">
                <img src="images/logo.png" alt="Logo">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <p><b>Your payment details have been submitted.</b><br>
                    A payment confirmation email will be sent to you after we verify your payment.</p>
                <a href="index">
                    <button type="button" class="back-home">Back To Home</button>
                </a>
            </div>
        </div>
    </section>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script src="https://kit.fontawesome.com/75066f1bbd.js" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

</body>

</html>