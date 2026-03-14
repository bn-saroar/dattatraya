<?php
session_start();
include "common_link.php";

function trim_words($text, $limit = 10, $suffix = '...')
{
    $words = explode(' ', strip_tags($text));
    if (count($words) <= $limit) {
        return implode(' ', $words);
    }
    return implode(' ', array_slice($words, 0, $limit)) . $suffix;
}

function generateDynamicDescription($page)
{
    $stats = $page['content_stats'];
    $title = $page['Title'];

    $descriptions = [];

    // Add content type information
    if ($stats['total_content'] > 0) {
        $contentTypes = [];
        if ($stats['total_video'] > 0) $contentTypes[] = $stats['total_video'] . ' video' . ($stats['total_video'] > 1 ? 's' : '');
        if ($stats['total_pdf'] > 0) $contentTypes[] = $stats['total_pdf'] . ' PDF' . ($stats['total_pdf'] > 1 ? 's' : '');
        if ($stats['total_image'] > 0) $contentTypes[] = $stats['total_image'] . ' image' . ($stats['total_image'] > 1 ? 's' : '');
        if ($stats['total_text'] > 0) $contentTypes[] = $stats['total_text'] . ' text content' . ($stats['total_text'] > 1 ? 's' : '');

        if (!empty($contentTypes)) {
            $descriptions[] = "Includes " . implode(', ', $contentTypes);
        }
    }

    // Add section information
    if ($stats['total_sections'] > 0) {
        $descriptions[] = "Organized in " . $stats['total_sections'] . ' section' . ($stats['total_sections'] > 1 ? 's' : '');
    }

    // Add free content info
    if ($stats['free_content'] > 0) {
        $descriptions[] = $stats['free_content'] . " free content" . ($stats['free_content'] > 1 ? 's' : '') . " available";
    } else {
        $descriptions[] = "Premium content only";
    }

    return !empty($descriptions) ? implode('. ', $descriptions) . '.' : "Comprehensive content collection.";
}

if (isset($_SESSION['attr'])) {
    unset($_SESSION['attr']);
}

$calhttp = new httpCall("all-premium-contents-API.php", '');
$httpReturn = $calhttp->httpPost();

$decryptHttp = decrypt($httpReturn);
$responseData = json_decode($decryptHttp, true);

if (!$responseData || !$responseData['status']) {
    header("Location: index");
    mysqli_close($con);
    exit();
}

$pages = $responseData['pages'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!--  head start-->
    <?php include('head.php') ?>
    <link rel="stylesheet" href="./css/style.css">
    <link rel="stylesheet" href="./css/all-premium_contents.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" />
	<style>
  .prm-cnt-txt{
    color: #ff6c00;
    font-weight: 600;
  }
    </style>
</head>

<body>
    <!--  header start-->
    <?php include('header.php') ?>
    <section class="premium-banner">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="banner-premium-bx">
                        <h1>Premium Content</h1>

                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="our-premium" id="premium">
        <div class="container">
            <div class="row gy-4 justify-content-center">
                <div class="row">
                    <?php foreach ($pages as $page) { ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <a href="premium-wcontent?scope=<?php echo base64_encode(encrypt($page['Page_ID'])); ?>" class="text-decoration-none">
                                <div class="premium-box card shadow-sm h-100 border-0">
                                    <div class="premium-top p-3">
                                        <div class="banner-images mb-3">
                                            <img src="<?php echo htmlspecialchars($page['banner_image']); ?>"
                                                alt="<?php echo htmlspecialchars($page['Title']); ?>"
                                                class="img-fluid rounded"
                                                style="width: 100%; height: 200px; object-fit: cover;"
                                                onerror="this.src='https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?w=600&h=400&fit=crop'">
                                        </div>

                                        <h5 class="text-dark fw-bold mb-2">
                                            <?php echo htmlspecialchars($page['Title']); ?>
                                        </h5>

                                        <p class="text-muted mb-3" style="font-size: 0.9rem; line-height: 1.4;">
                                            <?php echo trim_words($page['Description'], 20); ?>
                                        </p>

                                        <!-- Content Stats -->
                                        <div class="item-count d-flex align-items-center flex-wrap gap-3 mb-3">
                                            <?php if ($page['content_stats']['total_image'] > 0) { ?>
                                                <span class="d-flex align-items-center text-secondary" title="Images">
                                                    <i class="fa-solid fa-image me-1" style="color:#4e73df;font-size:1.2rem;"></i>
                                                    <small style="font-weight:600;"><?php echo $page['content_stats']['total_image']; ?></small>
                                                </span>
                                            <?php } ?>

                                            <?php if ($page['content_stats']['total_pdf'] > 0) { ?>
                                                <span class="d-flex align-items-center text-secondary" title="PDFs">
                                                    <i class="fas fa-file-pdf me-1" style="color:#e74c3c;font-size:1.2rem;"></i>
                                                    <small style="font-weight:600;"><?php echo $page['content_stats']['total_pdf']; ?></small>
                                                </span>
                                            <?php } ?>

                                            <?php if ($page['content_stats']['total_video'] > 0) { ?>
                                                <span class="d-flex align-items-center text-secondary" title="Videos">
                                                    <i class="fas fa-video me-1" style="color:#1cc88a;font-size:1.2rem;"></i>
                                                    <small style="font-weight:600;"><?php echo $page['content_stats']['total_video']; ?></small>
                                                </span>
                                            <?php } ?>

                                            <?php if ($page['content_stats']['total_text'] > 0) { ?>
                                                <span class="d-flex align-items-center text-secondary" title="Text Content">
                                                    <i class="fas fa-file-text me-1" style="color:#f6c23e;font-size:1.2rem;"></i>
                                                    <small style="font-weight:600;"><?php echo $page['content_stats']['total_text']; ?></small>
                                                </span>
                                            <?php } ?>
                                        </div>

                                        <!-- Section and Content Summary -->
                                        <div class="content-summary mb-3">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-layer-group me-1"></i>
                                                    <?php echo $page['content_stats']['total_sections']; ?> Section<?php echo $page['content_stats']['total_sections'] != 1 ? 's' : ''; ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-list me-1"></i>
                                                    <?php echo $page['content_stats']['total_content']; ?> Content<?php echo $page['content_stats']['total_content'] != 1 ? 's' : ''; ?>
                                                </small>
                                            </div>

                                            <?php if ($page['content_stats']['free_content'] > 0) { ?>
                                                <div class="free-content-indicator">
                                                    <small class="text-success d-flex align-items-center">
                                                        <i class="fas fa-unlock me-1"></i>
                                                        <?php echo $page['content_stats']['free_content']; ?> Free Content<?php echo $page['content_stats']['free_content'] != 1 ? 's' : ''; ?> Available
                                                    </small>
                                                </div>
                                            <?php } else { ?>
                                                <div class="premium-only-indicator">
                                                    <small class="prm-cnt-txt d-flex align-items-center">
                                                        <i class="fas fa-crown me-1"></i>
                                                        Premium Content Only
                                                    </small>
                                                </div>
                                            <?php } ?>
                                        </div>

                                        <!-- View Button -->
                                        <div class="read-more-btn mt-auto">
                                            <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center">
                                                <i class="fas fa-eye me-2"></i>View Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php } ?>

                    <?php if (empty($pages)) { ?>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No Premium Content Available</h5>
                                <p class="text-muted">Check back later for new premium content.</p>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>

        </div>
    </section>
    <!-- footer -->
    <?php include('footer.php') ?>

    <!-- bootstrap link -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>