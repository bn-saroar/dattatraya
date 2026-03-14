<section class="subscription" id="plan">
    <div class="container">
      <h2 class="subs-head">Our Subscription <span> Plans</span></h2>
      <p class="subs-para">Unlock Premium benefits—Subscribe to our plan today!</p>
      <?php

          $fetchProgramQry = mysqli_query($con, "SELECT
          pm.`Program_ID`,
          pm.`Program_Name`,
          pm.`Program_Short_Details`,
          pm.`Program_Description`,
          pm.`Image_Link`,
          ppp.`Discounted_Price` AS `price`,
          ppp.`Actual_Price`,
          ppp.`GST_Applied`,
          ppp.`GST_Percent`
          FROM
          `program_master` pm
          INNER JOIN(
          SELECT
              ppp1.`Program_ID`,
              ppp1.`Discounted_Price`,
              ppp1.`Actual_Price`,
              ppp1.`GST_Applied`,
              ppp1.`GST_Percent`
          FROM
              `program_plan_pricing` ppp1
          INNER JOIN(
              SELECT
                  `Program_ID`,
                  MIN(`Discounted_Price`) AS `Min_Discounted_Price`
              FROM
                  `program_plan_pricing`
              WHERE
                  `Plan_Active` = 1
              GROUP BY
                  `Program_ID`
          ) ppp2
          ON
          ppp1.`Program_ID` = ppp2.`Program_ID` AND ppp1.`Discounted_Price` = ppp2.`Min_Discounted_Price`
          ) ppp
          ON
          pm.`Program_ID` = ppp.`Program_ID`
          WHERE
          pm.`Plan_Active` = 1
          ORDER BY
          pm.SL ASC");

        $response = [];
        
        if (mysqli_num_rows($fetchProgramQry) > 0) 
        {
            while ($programData = mysqli_fetch_assoc($fetchProgramQry)) 
            {
              
                $response[] = $programData;
            }
        } 
        else 
        {
            $response[] = false;
        }

        //print_r($response);

       
        $fadeEffects = ["fade-down", "fade-up", "fade-down"];
      ?>

<div class="row">
    <?php foreach ($response as $index => $program): 
      
        $programId = $program['Program_ID'];
        $encProgramId = encrypt($programId);

        $programName = htmlspecialchars($program['Program_Name'], ENT_QUOTES, 'UTF-8');
        $shortDetails = ($program['Program_Short_Details']);
        $description = ($program['Program_Description']);
        $price = htmlspecialchars($program['price'], ENT_QUOTES, 'UTF-8');
        $gstApplied = $program['GST_Applied'];
        $gstPercent = $program['GST_Percent'];

        if ($gstApplied == 1) 
        {
            $gstAmount = ($price * $gstPercent) / 100;
            $finalPrice = $price + $gstAmount;
        } 
        else 
        {
            $finalPrice = $price;
        }

        $finalPrice = floor($finalPrice);
        //$colorClass = $colors[$index % count($colors)];
      ?>
        <div class="col-lg-4">
          <div class="plan" data-aos="<?php echo $fadeEffects[$index % count($fadeEffects)]; ?>" data-aos-duration="1000">
            <div class="plan-box">
              <div class="plan-img">
                <h2><?php echo $programName; ?></h2>
                <h6><?php echo $shortDetails; ?> </h6>
                <p class="plan-rs"> <span><?php echo $finalPrice; ?></span> /Per Month</p>
              </div>
              <div class="plan-body" id="body-<?php echo $index + 1; ?>">
                <ul>
                  <li><i class="fa fa-check-circle" aria-hidden="true"></i><?php echo $description; ?></li>
                </ul>
                    <a href="plan-details?scope=<?php echo base64_encode($encProgramId); ?>">
                        <button class="btn">subscribe now</button>
                    </a>
              </div>
            </div>
          </div>
        </div>
    <?php endforeach; ?>
</div>
    </div>

  </section>