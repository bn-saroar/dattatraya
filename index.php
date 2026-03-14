<?php
  session_start();
  include "common_link.php";
  ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "head.php" ?>


    <!--=======main css=======-->
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <!--=======header start=======-->
    <?php include "header.php" ?>
    <!--=======header end=======-->

    <!--=======banner start=======-->
    <?php include "banner.php" ?>
    <!--=======banner end=======-->

    <!--======= about start=======-->
    <?php include "about.php" ?>
    <!--======= about end=======-->

    <!--======= why-choose start=======-->
    <?php include "why-choose.php" ?>
    <!--======= why-choose end=======-->

    <!--======= subscribe start=======-->
    <?php include "subscribe.php" ?>
    <!--======= subscribe end=======-->

    <!--======= about-ra start=======-->
    <?php include "about-ra.php" ?>
    <!--======= about-ra end=======-->

    <!--======= plan start=======-->
    <?php include "plan.php" ?>
    <!--======= plan end=======-->

    <!--======= blog start=======-->
    <?php //include "blog.php" 
    ?>
    <!--======= blog end=======-->

    <!--======= social start=======-->
    <?php include "social.php" ?>
    <!--======= social end=======-->

    <!--======= testimonial start=======-->
    <?php include "testimonial.php" ?>
    <!--======= testimonial end=======-->

    <!--======= faq start=======-->
    <?php include "faq.php" ?>
    <!--======= faq end=======-->

    <!--======= contact start=======-->
    <?php include "contact.php" ?>
    <!--======= contact end=======-->


    <!--======= footer start=======-->
    <?php include "footer.php" ?>
    <!--======= footer end=======-->



    <!--------------  ------------->
    <!--======== js  start ========-->
    <!-------------  -------------->



    <!--========bootstrap cdn js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

    <!--========aos js start=========-->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>
    <!--========aos js end=========-->

    <!-- ---js link ---  -->
    <script src="js/script.js"></script>
</body>

</html>
<?php
    mysqli_close($con);
?>