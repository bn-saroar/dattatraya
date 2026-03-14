<?php
session_start();

include "common_link.php";

$sql = 'SELECT * FROM `testimonial_section` ORDER by SL DESC';
$result = mysqli_query($con, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <title>code-conduct page</title>
    <!--=======main css=======-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/all-testimonials.css">
</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->
    <!--======= banner start =======-->
    <section class="testiinner-banner">
        <div class="custom-shape-divider-bottom-1761822350">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
            </svg>
        </div>
        <div class="container">
            <h1>testimonial</h1>
        </div>
    </section>
    <!--======= banner end =======-->
    <!--======= main-body start =======-->
    <section class="testimonial-section">

        <div class="container">
            <div class="section-headertes">
                <p>Client Testimonials</p>
                <h2>Testimonials that <span>Speaks to My Results</span></h2>
            </div>


            <div class="testimonial-grid row">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    $a = 1;
                    while ($row = mysqli_fetch_array($result)) {
                        $imgLink = $pubHtml . "images?scope=" . base64_encode(encrypt('client_say_image')) . "&src=" . base64_encode(encrypt($row['Image']));

                ?>
                        <div class="col-lg-4">
                            <div class="testimonial-card">
                                <div class="profile-testimonials">
                                    <img src="<?php echo $imgLink; ?>" alt="">
                                    <div class="info-testimonials">
                                        <h3><?php echo $row['Name']; ?> </h3>
                                        <p><?php echo $row['Gender']; ?></p>
                                    </div>
                                </div>
                                <p class="text" style="overflow-wrap: anywhere;  hyphens: auto;"><?php echo $row['Comments']; ?></p>
                            </div>
                        </div>
                    <?php
                    }
                } else {
                    ?>
                    <div class="card my-5">
                        <h5 py-5 text-center>No Data Found</h5>
                    </div>
                <?php
                }
                mysqli_free_result($result);
                mysqli_close($con);
                ?>
            </div>
        </div>
    </section>

    <!--======= main-body end =======-->
    <!--=======footer start=======-->
    <?php include 'footer.php' ?>
    <!--=======footer end=======-->

    <!--======= js =======-->
    <!--========bootstrap js start=========-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">

    </script>
    <!--========bootstrap js end=========-->


    <!--========header scroll start =========-->
    <script>
        window.addEventListener('scroll', function() {
            const elements = [
                '.navbar',
                '.btn-header',
                '.btn-contact',
                '.responsive-button'
            ];

            elements.forEach(selector => {
                const el = document.querySelector(selector);
                if (!el) return; // skip if not found

                if (window.scrollY > 25) {
                    el.classList.add('scrolled');
                } else {
                    el.classList.remove('scrolled');
                }
            });
        });
    </script>


    <!--========header scroll end=========-->

</body>

</html>