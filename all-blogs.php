<?php
session_start();

include "common_link.php";
function seoFriendlyUrl($string) {
    // Convert to lowercase
    $string = strtolower($string);
    // Remove special characters
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    // Replace multiple spaces or hyphens with a single hyphen
    $string = preg_replace('/[\s-]+/', '-', $string);
    // Trim hyphens from beginning and end
    $string = trim($string, '-');
    return $string;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include 'head.php' ?>
    <title>view-blog page</title>
    <!--=======main css=======-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/all-blogs.css">
</head>

<body>
    <!--=======header start=======-->
    <?php include 'header.php' ?>
    <!--=======header end=======-->
    <!--=======banner start=======-->
    <section class="allblogs-banner">
     
        <div class="container">
            <h2>our blog</h2>
        </div>
        
    </section>
    <!--=======banner end=======-->
    <section class="blog-content">
        <div class="container">
            <div class="row">
                <!------ left-side start -->
                <div class="col-lg-8">
                    <div class="left-blog">
                        <div class="row">
                             <?php

                        //comment this line in server becuse this is database connection page

                        $selected_category_name = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';


                        $category_id = '';
                        if (!empty($selected_category_name)) {
                            $cat_query = "SELECT Blog_Cat_Id FROM blog_categories WHERE Category = '$selected_category_name'";
                            $cat_result = mysqli_query($con, $cat_query);
                            if (mysqli_num_rows($cat_result) > 0) {
                                $cat_row = mysqli_fetch_assoc($cat_result);
                                $category_id = $cat_row['Blog_Cat_Id'];
                            }
                            mysqli_free_result($cat_result);
                        }


                        // Base query to fetch blogs
                        $fetch_blogsByCat = "SELECT bs.* FROM blog_section bs
                                      JOIN blog_categories bc ON bs.Category = CAST(bc.Blog_Cat_Id AS CHAR)
                                      WHERE bs.Active_sts = 1";

                        // Add category filter if selected
                        if (!empty($category_id)) {
                            $fetch_blogsByCat .= " AND bs.Category = '$category_id'";
                        }

                        $blogs = mysqli_query($con, $fetch_blogsByCat);

                        if ($blogs) {
                            if (mysqli_num_rows($blogs) > 0) 
                            {
                                $baseURL = $pubHtml . "images?scope=" . base64_encode(encrypt('blog_image')) . "&src=";
                                while ($blog = mysqli_fetch_assoc($blogs)) 
                                { 
                                  $link = seoFriendlyUrl($blog['Heading']);
                                  $blog['Blog_Image'] = $baseURL . base64_encode(encrypt($blog['Blog_Image']));
                                //   $blog['Blog_Image'] = './images/contact-background.jpg';
                      ?>
                            <div class="col-lg-6">
                                <a href="blogs-details?q=<?php echo $link ?>&scope=<?php echo base64_encode(encrypt($blog['Blog_ID'])); ?>">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="<?= $blog['Blog_Image']; ?>" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                              <div class="blog-titel text-end">
                                                
                                                <p><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo date('d-m-Y', strtotime($blog['Date'])); ?></p>
                                            </div>
                                            <div class="blog-titels">
                                                
                                                <h5 ><?php echo $blog['Heading']; ?></h5>
                                                
                                            </div>
                                          
                                            <a href="blogs-details?q=<?php echo $link ?>&scope=<?php echo base64_encode(encrypt($blog['Blog_ID'])); ?>" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>

                                    </div>
                                </a>
                            </div>
                              <?php
                                }
                            } else {
                                echo "<div class='col-12 text-center my-5'><h4>No blogs found in this category.</h4></div>";
                            }
                        } else {
                            echo "<div class='col-12'><p>Error fetching blogs: " . mysqli_error($con) . "</p></div>";
                        }
                        mysqli_free_result($blogs);

                        ?>
                            <!-- <div class="col-lg-6">
                                <a href="read-blog">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="images/blog-inner.jpg" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                        <div class="blog-titel">
                                            <h5 >Blog title</h5>
                                            <p><i class="fa fa-calendar" aria-hidden="true"></i> 10-03-2025</p>
                                            </div>
                                          
                                            <p >Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <a href="blogs-details" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="read-blog">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="images/blog-inner.jpg" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                        <div class="blog-titel">
                                            <h5 >Blog title</h5>
                                            <p><i class="fa fa-calendar" aria-hidden="true"></i> 10-03-2025</p>
                                            </div>
                                          
                                            <p >Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <a href="blogs-details" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="read-blog">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="images/blog-inner.jpg" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                        <div class="blog-titel">
                                            <h5 >Blog title</h5>
                                            <p><i class="fa fa-calendar" aria-hidden="true"></i> 10-03-2025</p>
                                            </div>
                                          
                                            <p >Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <a href="blogs-details" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>

                            <div class="col-lg-6">
                                <a href="read-blog">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="images/blog-inner.jpg" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                        <div class="blog-titel">
                                            <h5 >Blog title</h5>
                                            <p><i class="fa fa-calendar" aria-hidden="true"></i> 10-03-2025</p>
                                            </div>
                                          
                                            <p >Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <a href="blogs-details" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <div class="col-lg-6">
                                <a href="read-blog">
                                    <div class="blog-card">
                                        <div class="card-img">
                                            <img src="images/blog-inner.jpg" class="card-img-top" alt="...">
                                        </div>

                                        <div class="card-body">
                                        <div class="blog-titel">
                                            <h5 >Blog title</h5>
                                            <p><i class="fa fa-calendar" aria-hidden="true"></i> 10-03-2025</p>
                                            </div>
                                          
                                            <p >Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                                            <a href="blogs-details" class="button" >
                                                <button class="btn btn-viewread">Read More</button>
                                             
                                            </a>
                                        </div>
                                    </div>
                                </a>
                            </div> -->
                        </div>
                    </div>
                </div>
                <!------ left-side end----->
                <!------ right-side start ---->
                <div class="col-lg-4">
                    <div class="right-blog">
                        <h2>Subscribe to My YouTube Channel</h2>
                        <img src="images/yt-advisory.png" alt="">
                        <p>categories</p>
                        <ul>
                            <?php
                            $countCat = mysqli_query($con, "SELECT 
                                    bc.Category, 
                                    COUNT(CASE WHEN bs.Active_sts = 1 THEN 1 END) AS Category_Count
                                FROM 
                                    blog_categories bc
                                LEFT JOIN 
                                    blog_section bs ON CAST(bc.Blog_Cat_Id AS CHAR) = bs.Category
                                GROUP BY 
                                    bc.Category");
                            if ($countCat) {
                                if (mysqli_num_rows($countCat) > 0) {
                                    while ($data = mysqli_fetch_assoc($countCat)) { ?>
                                   <li>
                                            <a href="?category=<?php echo urlencode($data['Category']); ?>">
                                                <?php echo htmlspecialchars($data['Category']) . ' (' . $data['Category_Count'] . ')'; ?>
                                            </a>
                                        </li>
                            <?php
                                    }
                                }
                            }
                             mysqli_free_result($countCat);
                            mysqli_close($con);
                            ?>
                        </ul>

                    </div>

                </div>
                <!------ right-side end ---->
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
    <script>
        function openTab(event, tabId) {
            // Hide all tab content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });

            // Remove 'active' class from all buttons
            document.querySelectorAll('.tab-button').forEach(button => {
                button.classList.remove('active');
            });

            // Show the selected tab content and add 'active' class to the clicked button
            document.getElementById(tabId).classList.add('active');
            event.currentTarget.classList.add('active');
        }
    </script>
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