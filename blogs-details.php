<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include "common_link.php";

if (isset($_GET['scope'])) {
    $BlogId = decrypt(base64_decode(trim(mysqli_real_escape_string($con, $_GET['scope']))));
    $sql = "SELECT  Heading , Blog_Image  FROM blog_section where Blog_ID = '$BlogId'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($result);

    $baseURL = $pubHtml . "images?scope=" . base64_encode(encrypt('blog_image')) . "&src=";

    $row['Blog_Image'] = $baseURL . base64_encode(encrypt($row['Blog_Image']));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <title>read-blog</title>
    <!--=======main css=======-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/blogs-details.css">
</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->
    <!--=======banner start=======-->
    <section class="read-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="blogread-img">
                        <img src="<?= $row['Blog_Image']; ?>" class="card-img-top" alt="...">
                    </div>

                </div>
                <div class="col-lg-6" style="margin: auto;">
                    <div class="read-text">
                        <h2><?php echo $row['Heading']; ?></h2>
                    </div>
                </div>
            </div>

        </div>

    </section>
    <!--=======banner end=======-->
    <section class="blog-content">
        <div class="container">
            <div class="row">
                <!----------box-one start---------->
                <div class="col-lg-12">
                    <?php
                    mysqli_free_result($result);
                    $sql2 = "SELECT  *  FROM blog_contain_section where Blog_ID = '$BlogId'";
                    $result = mysqli_query($con, $sql2);
                    if (mysqli_num_rows($result) > 0) {
                        while ($rows = mysqli_fetch_array($result)) {
                            $imgUrl = $baseURL . base64_encode(encrypt($rows['Blog_Image']))
                    ?>
                            <div class="box-one px-2">
                                <p style="display: flex; flex-flow: row-reverse; color:#cc2751; margin-right:20px;">
                                        <?php echo date('d-m-Y', strtotime($rows['Date'])) ?>
                                    <i style="margin-right:5px;" class="fa-solid fa-calendar-week"></i>
                                </p>
                                <?php echo $rows['Paragraph']; ?>
                                <?php
                                if ($rows['Blog_Image'] !== '') {
                                ?>
                                    <div class="image text-center" style="max-width: 800px; margin:0 auto; ">
                                        <img class="text-center my-2" style="width:100%; max-height:400px; object-fit:contain;" src="<?php echo $imgUrl ?>" alt="image">
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                        <?php
                        }
                    } else {
                        ?>
                        <div class="cool p-5 text-center my-3">
                            <h5>No Content Available</h5>
                        </div>
                    <?php
                    }
                    ?>
                </div>
                <!----------box-one end---------->
            </div>
        </div>
    </section>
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
                if (!el) return;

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