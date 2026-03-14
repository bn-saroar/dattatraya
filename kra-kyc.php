<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>KYC Verification</title>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
	<style>
		body {
			background-color: #f8f9fa;
		}

		.container {
			max-width: 500px;
			background: white;
			padding: 20px;
			border-radius: 10px;
			margin-top: 30px;
			box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
		}

		.logo {
			display: block;
			margin: 0 auto 15px;
			max-width: 150px;
		}

		.hidden {
			display: none;
		}


		#overlay {
			position: fixed;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background-color: rgba(0, 0, 0, 0.6);
			z-index: 9999;
			display: flex;
			justify-content: center;
			align-items: center;
			flex-direction: column;
			color: white;
			font-size: 32px;
			font-weight: bold;
			text-align: center;
			opacity: 0;
			visibility: hidden;
			transition: opacity 0.3s ease, visibility 0.3s ease;
		}

		#overlay.show {
			opacity: 1;
			visibility: visible;
		}


		#overlay .spinner {
			border: 4px solid rgba(255, 255, 255, 0.3);
			border-top: 4px solid white;
			border-radius: 50%;
			width: 50px;
			height: 50px;
			animation: spin 1s linear infinite;
			margin-bottom: 20px;
		}

		.swal-button-confirm {
			background-color: #4CAF50;
			color: white;
			padding: 10px 20px;
			font-size: 14px;
			border-radius: 5px;
			border: none;
			cursor: pointer;
			margin-left: 10px;
		}

		.swal-button-cancel {
			background-color: #f44336;
			color: white;
			padding: 10px 20px;
			font-size: 14px;
			border-radius: 5px;
			border: none;
			cursor: pointer;
			margin-right: 10px;
		}

		.form-check-input:focus {
			box-shadow: none;
		}


		.form-check-input {
			border: 1px solid #000 !important;
		}

		.swal-button-confirm:hover {
			background-color: #45a049;
		}

		.swal-button-cancel:hover {
			background-color: #e53935;
		}

		@keyframes spin {
			0% {
				transform: rotate(0deg);
			}

			100% {
				transform: rotate(360deg);
			}
		}

		#overlay .loading-text {
			animation: fadeIn 1s ease-in-out infinite;
		}

		@keyframes fadeIn {
			0% {
				opacity: 0;
			}

			50% {
				opacity: 1;
			}

			100% {
				opacity: 0;
			}
		}


		#loader {
			width: 80px;
			height: 80px;
			margin-bottom: 20px;
		}

		.form-check-input {
			width: 1.5em;
			height: 1.5em;
		}

		.form-check-label {
			font-weight: bold;
		}
	</style>
</head>

<body>
	<?php
	include("common_link.php");
	include(__DIR__ . "/common/getSelf.php");

	$scope = '';
	if ($_SERVER['REQUEST_METHOD'] === 'GET') {
		$scope = isset($_GET['scopeId']) ? htmlspecialchars(trim($_GET['scopeId']), ENT_QUOTES, 'UTF-8') : '';
		if ($scope == '' || $scope == null) {
			echo "<script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Link',
                        text: 'KYC Link is not valid!',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'index';
                    });
                });
            </script>";
			mysqli_close($con);
			exit;
		} else {
			$toPayment = false;
			if (isset($_SESSION['link'])) {
				$toPayment = $_SESSION['link'] != '' ?  true : false;
			}

			$userId = decrypt(base64_decode($scope));
			$data1['link'] = $userId;
			$jsonData = json_encode($data1);
			$jsonData = encrypt($jsonData);

			$calhttp = new httpCall("fetch_kycUploadLink_Api.php", $jsonData);
			$httpReturn = $calhttp->httpPost();

			$decryptHttp = decrypt($httpReturn);
			$retData = json_decode($decryptHttp, true);
			if (!$retData['success']) {
				echo "<script>
                  $(document).ready(function() {
                      Swal.fire({
                          icon: 'error',
                          title: 'Invalid Link',
                          text: 'Link is not valid!',
                          allowOutsideClick: false
                      }).then(() => {
                          window.location.href = 'index';
                      });
                  });
              </script>";
				mysqli_close($con);
				exit;
			}

			$data = $retData['data'];
			$configData = $retData['config'];
			$TnCBefore = $configData['TnC_Before'];
			$kycBefore = $configData['KYC_Before'];

			$kraStatus = $data['KRA_Verified'];
			$kraAttempt = $data['KRA_Attemped'];
			$kycStatus = $data['Kyc_Uploaded'];
			$TnCStatus = $data['TnC_Agreed'];

			if ($toPayment) {
				if ($kycBefore == 1) {
					if ($kraStatus == 1 && $kycStatus == 1) {
						if ($TnCBefore == 1 && $TnCStatus == 0) {
							$destination = "accept-terms-and-conditions?scopeId=" . $scope;
						} else {
							$destination = "payment-redirect?link=" . $_SESSION['link'];
						}
						echo "<script>window.location.href = '" . $pubHtml . $destination . "';</script>";
						exit;
					}
				} else {
					if ($TnCBefore == 1 && $TnCStatus == 0) {
						$destination = "accept-terms-and-conditions?scopeId=" . $scope;
					} else {
						$destination = "payment-redirect?link=" . $_SESSION['link'];
					}
					echo "<script>window.location.href = '" . $pubHtml . $destination . "'</script>";
					mysqli_close($con);
					exit;
				}
			} else {
				if ($kraStatus == 1 && $kycStatus == 1) {
					if ($TnCStatus == 0) {
						$destination = "accept-terms-and-conditions?scopeId=" . $scope;
					} else {
						$destination = "complete-verification";
					}

					echo "<script>window.location.href = '" . $pubHtml . $destination . "'</script>";
					exit;
				}
			}


			$name = $data['Subscriber_Name'];
			$address = $data['Permanent_Address'];
	?>
			<form id="reload-form" action="kra-kyc" method="get">
				<input type="hidden" name="secret" id="secret">
				<input type="hidden" name="scopeId" value="<?php echo $scope ?>">
			</form>
		<?php
		}
	} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
		$userId = isset($_POST['user_id']) ? htmlspecialchars(trim($_POST['user_id']), ENT_QUOTES, 'UTF-8') : '';
		$planId = isset($_POST['plan_id']) ? htmlspecialchars(trim($_POST['plan_id']), ENT_QUOTES, 'UTF-8') : '';
		$couponCode = isset($_POST['coupon_code']) ? htmlspecialchars(trim($_POST['coupon_code']), ENT_QUOTES, 'UTF-8') : '';

		if (empty($userId) || empty($planId) || !isset($_SESSION['user']) || $userId != $_SESSION['user']) {
			echo "<script>
                $(document).ready(function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong, Please Try Again!',
                        allowOutsideClick: false
                    }).then(() => {
                        window.location.href = 'logout';
                    });
                });
            </script>";
			mysqli_close($con);
			exit;
		}

		$data2['userId'] = $userId;
		$data2['planId'] = $planId;

		$jsonData = json_encode($data2);
		$jsonData = encrypt($jsonData);

		$calhttp = new httpCall("fetch_plan_purchase_Api.php", $jsonData);
		$httpReturn = $calhttp->httpPost();

		$decryptHttp = decrypt($httpReturn);
		$retData = json_decode($decryptHttp, true);

		// print_r($retData);

		$configData = $retData['configData'];
		$kycBefore = $configData['KYC_Before'];
		$TnCBefore = $configData['TnC_Before'];

		$data = $retData['userData'];

		$kraStatus = $data['KRA_Verified'];
		$kraAttempt = $data['KRA_Attemped'];
		$kycStatus = $data['Kyc_Uploaded'];

		$TnCStatus = $data['TnC_Agreed'];
		// if ($kraStatus == 1 && $kycStatus == 1) {
		// 	header("Location: index");
		// 	exit;
		// }

		if ($TnCBefore == 1 && $TnCStatus == 0) {
			$destination = "accept-terms-and-conditions";
		} elseif ($TnCBefore == 0 || $TnCStatus == 1) {
			$destination = "buyPlan";
		} else {
			$destination = "index";
		}

		$name = $data['Subscriber_Name'];
		$address = $data['Permanent_Address'];

		$scope = 'postMethod';
		?>
		<form id="next-form" action="<?php echo $destination ?>" method="post">
			<input type="hidden" name="secret" id="secret">
			<input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo $userId ?>">
			<input type="hidden" name="plan_id" value="<?php echo $planId ?>">
			<input type="hidden" name="coupon_code" value="<?php echo $couponCode ?>">
		</form>
		<form id="reload-form" action="kra-kyc" method="post">
			<input type="hidden" name="secret" id="secret">
			<input type="hidden" name="user_id" id="hidden-user-id" value="<?php echo $userId ?>">
			<input type="hidden" name="plan_id" value="<?php echo $planId ?>">
			<input type="hidden" name="coupon_code" value="<?php echo $couponCode ?>">
		</form>
	<?php
	} else {
		echo "<script>
            $(document).ready(function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Something went wrong, Please Try Again!',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = 'logout';
                });
            });
        </script>";
		mysqli_close($con);
		exit;
	}

	if ($scope != '') {
		$getlocal = mysqli_query($con, "select * from state_list"); //new getLocal();
		$states = [];
		while ($row = mysqli_fetch_assoc($getlocal)) {
			$states[] = $row;
		}
		usort($states, function ($a, $b) {
			$specialStates = ["OTHER TERRITORY", "OTHER COUNTRY"];

			if (in_array($a['State_Name'], $specialStates) && in_array($b['State_Name'], $specialStates)) {
				return 0;
			}

			if (in_array($a['State_Name'], $specialStates)) {
				return 1;
			}

			if (in_array($b['State_Name'], $specialStates)) {
				return -1;
			}

			return strcasecmp($a['State_Name'], $b['State_Name']);
		});



		//print_r($states);
	?>
		<div id="overlay">
			<div class="spinner"></div>
			<div class="loading-text">Please Wait...</div>
		</div>
		<div class="container">
			<img src="images/logo.png" alt="Company Logo" class="logo">
			<h4 class="text-center">KYC Verification</h4>
			<input type="hidden" id="menu-id" value="<?php echo $userId; ?>">
			<form id="kycForm">
				<?php if ($kraStatus == 1) {
				?>
					<!-- Only show Name and extraFields if kraStatus is 1 -->
					<div class="mb-3">
						<label for="name" class="form-label">Name</label>
						<input type="text" class="form-control" id="usr_name" value="<?php echo $name ?>" disabled readonly>
					</div>
					<!-- Show extra fields section -->
					<div id="extraFields" class="mt-4">
						<div class="mb-3">
							<label class="form-label">Fetched Address</label>
							<textarea class="form-control" id="fetchedAddress" disabled readonly><?php echo $address; ?></textarea>
						</div>
						<div class="mb-3">
							<label for="panImage" class="form-label">Upload PAN Image</label>
							<input type="file" class="form-control" id="panImage" accept=".jpg, .jpeg, .png">
							<small class="form-text text-danger text-muted">Allowed file types: .jpg, .jpeg, .png (Max size: 5 MB)</small>
						</div>
						<div class="mb-3">
							<label for="gstNumber" class="form-label">GST Number <small>(*Optional)</small></label>
							<input type="text" class="form-control" id="gstNumber" placeholder="Enter GST Number">
						</div>
						<div class="mb-3 form-check">
							<input type="checkbox" class="form-check-input" id="customAddressCheck">
							<label style="margin-left: 10px;" class="form-check-label" for="customAddressCheck">Current address is different from above.</label>
						</div>
						<div id="customAddressFields" class="hidden">
							<div class="mb-3">
								<label for="customAddress" class="form-label">Enter Current Address</label>
								<textarea class="form-control" id="customAddress" placeholder="Enter Your current Address"></textarea>
							</div>
							<div class="mb-3">
								<label for="pinCode" class="form-label">Pincode</label>
								<input type="text" class="form-control" id="pinCode" maxlength="6" placeholder="Enter Pin Code">
							</div>

							<div class="mb-3">
								<label for="state" class="form-label">State</label>
								<select name="state" id="state" name="state" class="require form-select info-select">
									<option value="" class="dropdown-menu">Select State</option>
									<?php
									foreach ($states as $state) {
										echo '<option value="' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '"' . '>' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '</option>';
									}
									?>
								</select>
							</div>
							<div class="mb-3">
								<label for="addressProof" class="form-label">Address Proof</label>
								<input type="file" class="form-control" id="addressProof" accept=".jpg, .jpeg, .png">
								<small class="form-text text-danger text-muted">Allowed file types: .jpg, .jpeg, .png (Max size: 5 MB)</small>
							</div>
						</div>
						<button type="button" id="submit-kyc" class="btn btn-success w-100">Submit</button>
					</div>
				<?php } elseif ($kraStatus == 0 && $kraAttempt > 1) {
				?>
					<!-- If kraStatus is 0 and kraAttempt > 1, show only the message -->
					<div class="mb-3">
						<label for="name" class="form-label">Name</label>
						<input type="text" class="form-control" id="usr_name" value="<?php echo $name; ?>" disabled readonly>
					</div>
					<div class="alert alert-danger" role="alert">
						You have reached maximum attempt.
					</div>
				<?php } else {
				?>
					<!-- If kraStatus is 0 and kraAttempt <= 1, show PAN and DOB fields -->
					<div class="mb-3">
						<label for="name" class="form-label">Name</label>
						<input type="text" class="form-control" id="usr_name" value="<?php echo $name; ?>" disabled readonly>
					</div>
					<div class="mb-3">
						<label for="pan" class="form-label">PAN Number</label>
						<input type="text" class="form-control" id="pan" placeholder="Enter PAN Number" required>
					</div>
					<div class="mb-3">
						<label for="dob" class="form-label">Date of Birth</label>
						<input type="date" class="form-control" id="dob" required>
					</div>
					<button type="button" id="verifyPanBtn" class="btn btn-primary w-100">Verify PAN</button>
					<div id="extraFields" class="hidden mt-4">
						<div class="mb-3">
							<label class="form-label">Fetched Address</label>
							<textarea class="form-control" id="fetchedAddress" disabled readonly></textarea>
						</div>
						<div class="mb-3">
							<label for="panImage" class="form-label">Upload PAN Image</label>
							<input type="file" class="form-control" id="panImage" accept=".jpg, .jpeg, .png">
							<small class="form-text text-muted">Allowed file types: .jpg, .jpeg, .png (Max size: 5 MB)</small>
						</div>
						<div class="mb-3">
							<label for="gstNumber" class="form-label">GST Number <small>(*Optional)</small></label>
							<input type="text" class="form-control" id="gstNumber" placeholder="Enter GST Number">
						</div>
						<div class="mb-3 form-check">
							<input type="checkbox" class="form-check-input" id="customAddressCheck">
							<label class="form-check-label" for="customAddressCheck">Current address is different from above.</label>
						</div>
						<div id="customAddressFields" class="hidden">
							<div class="mb-3">
								<label for="customAddress" class="form-label">Enter Current Address</label>
								<textarea class="form-control" id="customAddress" placeholder="Enter Your Current Address"></textarea>
							</div>
							<div class="mb-3">
								<label for="pinCode" class="form-label">Pincode</label>
								<input type="text" class="form-control" id="pinCode" maxlength="6" placeholder="Enter Pin Code">
							</div>
							<div class="mb-3">
								<label for="state" class="form-label">State</label>
								<select name="state" id="state" name="state" class="form-select info-select">
									<option value="" class="dropdown-menu">Select State</option>
									<?php
									foreach ($states as $state) {
										echo '<option value="' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '"' . '>' . htmlspecialchars($state['State_Name'], ENT_QUOTES) . '</option>';
									}
									?>
								</select>
							</div>
							<div class="mb-3">
								<label for="addressProof" class="form-label">Address Proof</label>
								<input type="file" class="form-control" id="addressProof" accept=".jpg, .jpeg, .png">
								<small class="form-text text-muted">Allowed file types: .jpg, .jpeg, .png (Max size: 5 MB)</small>
							</div>
						</div>
						<button type="button" id="submit-kyc" class="btn btn-success w-100">Submit</button>
					</div>
				<?php }
				?>
			</form>
		</div>

		<!-- Include the js file link here inside php condition -->

		<script>
			function autoResizeTextarea($textarea) {
				$textarea.height(0);
				$textarea.height($textarea[0].scrollHeight);
			}

			function convertToUpperCaseAndLimit(input) {
				var upperCaseInput = input.toUpperCase();
				if (upperCaseInput.length > 10) {
					upperCaseInput = upperCaseInput.substring(0, 10);
				}
				return upperCaseInput;
			}

			function showLoading() {
				document.getElementById('overlay').classList.add('show');
			}

			function hideLoading() {
				document.getElementById('overlay').classList.remove('show');
			}

			// Function to compress an image file
			function compressImage(file, maxSizeMB, quality = 0.7) {
				return new Promise((resolve, reject) => {
					if (!file || !file.type.match('image.*')) {
						reject('Not an image file');
						return;
					}

					if (file.size <= maxSizeMB * 1024 * 1024) {
						resolve({
							file: file,
							size: file.size / (1024 * 1024),
							quality: 1.0
						});
						return;
					}

					const reader = new FileReader();

					reader.onload = function(e) {
						const img = new Image();
						img.src = e.target.result;

						img.onload = function() {
							const canvas = document.createElement('canvas');

							let width = img.width;
							let height = img.height;

							let currentQuality = quality;

							const getImageSize = (dataUrl) => {
								return Math.round((dataUrl.length * 3) / 4) - 22;
							};

							const compressWithQuality = (startQuality) => {
								if (width > 2000 || height > 2000) {
									const scaleFactor = Math.min(2000 / width, 2000 / height);
									width = Math.floor(width * scaleFactor);
									height = Math.floor(height * scaleFactor);
								}

								canvas.width = width;
								canvas.height = height;

								const ctx = canvas.getContext('2d');
								ctx.fillStyle = '#fff';
								ctx.fillRect(0, 0, canvas.width, canvas.height);
								ctx.drawImage(img, 0, 0, width, height);

								const dataUrl = canvas.toDataURL('image/jpeg', startQuality);

								const maxSizeBytes = maxSizeMB * 1024 * 1024;
								const currentSize = getImageSize(dataUrl);

								if (currentSize <= maxSizeBytes || startQuality <= 0.1) {
									const binaryString = atob(dataUrl.split(',')[1]);
									const bytes = new Uint8Array(binaryString.length);
									for (let i = 0; i < binaryString.length; i++) {
										bytes[i] = binaryString.charCodeAt(i);
									}

									const blob = new Blob([bytes], {
										type: 'image/jpeg'
									});

									const compressedFile = new File([blob], file.name.replace(/\.[^/.]+$/, "") + "_compressed.jpg", {
										type: 'image/jpeg',
										lastModified: Date.now()
									});

									resolve({
										file: compressedFile,
										size: currentSize / (1024 * 1024),
										quality: startQuality
									});
								} else {
									const newQuality = Math.max(startQuality - 0.1, 0.1);
									compressWithQuality(newQuality);
								}
							};

							compressWithQuality(currentQuality);
						};

						img.onerror = function() {
							reject('Error loading image');
						};
					};

					reader.onerror = function() {
						reject('Error reading file');
					};

					reader.readAsDataURL(file);
				});
			}

			$(document).ready(function() {
				autoResizeTextarea($('#fetchedAddress'));
				$('#customAddress').on('input', function() {
					autoResizeTextarea($(this));
				});

				$('#pan').on('input', function() {
					var pan = $(this).val().trim();
					var panConverted = convertToUpperCaseAndLimit(pan);
					$(this).val(panConverted);
				});

				var userId = $('#menu-id').val().trim();

				$('#verifyPanBtn').click(function() {
					let pan = $("#pan").val().toUpperCase();
					let dob = $("#dob").val();

					var isValid = true;

					if (pan == "" && dob == "") {
						$("#pan, #dob").css("border-color", "red");
						isValid = false;
						return;
					} else {
						var panRegex = /^[A-Z]{5}[0-9]{4}[A-Z]{1}$/;
						if (pan === '') {
							$("#pan").css("border-color", "red");
							isValid = false;
						} else if (!panRegex.test(pan)) {
							$("#pan").css("border-color", "red");
							isValid = false;
						}

						if (dob === '') {
							$("#dob").css("border-color", "red");
							isValid = false;
						}
					}

					if (isValid) {
						showLoading();
						$.ajax({
							url: 'fetchPanData',
							type: 'POST',
							data: {
								id: userId,
								pan: pan,
								dob: dob
							},
							success: function(response) {
								// console.log(response);
								hideLoading();
								returnData = JSON.parse(response);
								if (returnData.status) {
									const subscriberData = returnData.data[0];
									var nameMatch = subscriberData.Name_Match;
									var nameErrorMsg = '';

									<?php if ($TnCStatus == 1) { ?>

										if (nameMatch == '0') {
											nameErrorMsg = `
												<p style="color: #d32f2f; font-weight: bold; margin-top: 10px;">
													⚠️ Warning: Your account name doesn’t match the name on your PAN card.
												</p>
												<p>
													To continue, please <strong>Accept using the PAN-registered name</strong>.
													<br>
													<span style="color: #d32f2f; font-weight: bold;">
														This will void your current Terms & Conditions, and you’ll need to re-sign them.
													</span>
												</p>
											`;
										}

									<?php } ?>

									Swal.fire({
										title: `<h3 style="color: #4CAF50;">${returnData.message}</h3>`,
										html: `<div style="text-align: left; font-size: 16px; line-height: 1.5;">
                                        <p><strong>Name:</strong> ${subscriberData.KRA_Approved_Name}</p>
                                        <p><strong>Father's Name:</strong> ${subscriberData.KRA_Approved_Father_Name}</p>
										${nameErrorMsg}
                                    </div>`,
										icon: "success",
										showCancelButton: true,
										confirmButtonText: '<span style="color: white;">Accept</span>',
										cancelButtonText: '<span style="color: white;">Decline</span>',
										buttonsStyling: false,
										customClass: {
											confirmButton: "swal-button-confirm",
											cancelButton: "swal-button-cancel",
										},
										reverseButtons: true,
										allowOutsideClick: false,
									}).then((result) => {
										const decision = result.isConfirmed ? "1" : "0";

										showLoading();
										$.post("panConfirm", {
											subs_id: subscriberData.Subscriber_ID,
											action: decision
										}, function(response) {
											hideLoading();
											retResp = JSON.parse(response);
											if (retResp.status) {
												var address = decision == "1" ? retResp.data : "";
												var usrName = decision == "1" ? retResp.name : "";
												$("#fetchedAddress").val(address); // Set Address
												$("#usr_name").val(usrName);
												$("#pan, #dob").prop("disabled", true);
												$("#verifyPanBtn").hide();

												$("#extraFields").removeClass("hidden");
												Swal.fire({
													title: decision == "1" ? "Accepted" : "Declined",
													text: retResp.message,
													icon: decision == "1" ? "success" : "info",
												}).then(() => {
													$("#reload-form").submit();
												});
											} else {
												Swal.fire({
													title: "Failed",
													text: retResp.message,
													icon: "error"
												});
											}
										});
									});
								} else {
									Swal.fire({
										title: "Verification Failed",
										text: returnData.message,
										icon: "error",
										buttons: false,
									}).then(function() {
										//location.reload();
										$("#reload-form").submit();
									})
								}
							},
							error: function(xhr, status, error) {
								hideLoading();
								Swal.fire({
									title: "Error",
									text: error,
									icon: "warning",
									buttons: false,
								}).then(function() {
									//location.reload();
									$("#reload-form").submit();
								})
							}
						});
					}
				});

				$("#customAddressCheck").change(function() {
					if ($(this).is(":checked")) {
						$("#customAddressFields").removeClass("hidden");
					} else {
						$("#customAddressFields").addClass("hidden");
					}
				});

				// Fetch State Name from Pincode
				$("#pinCode").on("input", function() {
					let pin = $(this).val();
					if (pin.length == 6) {
						showLoading();
						$.ajax({
							url: "https://api.postalpincode.in/pincode/" + pin,
							type: "GET",
							success: function(data) {
								hideLoading();
								if (data[0].Status == "Success") {
									var stateFromApi = data[0].PostOffice[0].State.toUpperCase();
									var stateExists = false;
									$("#state option").each(function() {
										if ($(this).val().toUpperCase() === stateFromApi) {
											stateExists = true;
											return false;
										}
									});
									if (stateExists) {
										$("#state").val(stateFromApi);
										$("#state").css("border-color", "");
										$("#pinCode").css("border-color", "");
									} else {
										$("#state").val('');
									}
								} else {
									$("#state").val('');
									$("#pinCode").css("border-color", "red");
								}
							},
							error: function() {
								hideLoading();
								$("#state").val('');
								$("#pinCode").css("border-color", "red");
							}
						});
					}
				});

				$('#submit-kyc').click(function() {
					var isValid = true;
					var formData = new FormData();
					formData.append('userId', userId);

					var panImage = $('#panImage')[0].files[0];
					if (!panImage) {
						isValid = false;
						$('#panImage').css('border-color', 'red');
					} else {
						var panImageExt = panImage.name.split('.').pop().toLowerCase();
						var allowedExtensions = ['jpg', 'jpeg', 'png'];
						if ($.inArray(panImageExt, allowedExtensions) == -1) {
							isValid = false;
							$('#panImage').css('border-color', 'red');
						} else if (panImage.size > 10 * 1024 * 1024) {
							isValid = false;
							$('#panImage').css('border-color', 'red');
							Swal.fire({
								icon: 'error',
								title: 'File Size Error',
								text: 'PAN Image size should not exceed 10 MB',
								allowOutsideClick: false
							});
						}
					}

					var gstNumber = $('#gstNumber').val().trim();
					if (gstNumber != '') {
						var gstRegex = /^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[A-Z0-9]{3}$/;
						if (!gstRegex.test(gstNumber)) {
							isValid = false;
							$('#gstNumber').css('border-color', 'red');
						} else {
							formData.append('gstNumber', gstNumber);
						}
					}

					var hasCustomAddress = $('#customAddressCheck').is(':checked');
					var addressProof = hasCustomAddress ? $('#addressProof')[0].files[0] : null;

					if (hasCustomAddress) {
						var customAddress = $('#customAddress').val().trim();
						var pinCode = $('#pinCode').val().trim();
						var state = $('#state').val();

						if (customAddress == '') {
							isValid = false;
							$('#customAddress').css('border-color', 'red');
						} else {
							formData.append('customAddress', customAddress);
						}

						if (pinCode == '' || pinCode.length != 6) {
							isValid = false;
							$('#pinCode').css('border-color', 'red');
						} else {
							formData.append('pinCode', pinCode);
						}

						if (state == '') {
							isValid = false;
							$('#state').css('border-color', 'red');
						} else {
							formData.append('state', state);
						}

						if (!addressProof) {
							isValid = false;
							$('#addressProof').css('border-color', 'red');
						} else {
							var addressProofExt = addressProof.name.split('.').pop().toLowerCase();
							var allowedExtensions = ['jpg', 'jpeg', 'png'];
							if ($.inArray(addressProofExt, allowedExtensions) == -1) {
								isValid = false;
								$('#addressProof').css('border-color', 'red');
							} else if (addressProof.size > 10 * 1024 * 1024) {
								isValid = false;
								$('#addressProof').css('border-color', 'red');
								Swal.fire({
									icon: 'error',
									title: 'File Size Error',
									text: 'Address Proof Image size should not exceed 10 MB',
									allowOutsideClick: false
								});
							}
						}
					}

					if (isValid) {
						showLoading();
						const compressionPromises = [];

						if (panImage) {
							if (panImage.size <= 0.95 * 1024 * 1024) { // If image size is already <= 0.95 MB
								formData.append('panImage', panImage);
							} else {
								compressionPromises.push(
									compressImage(panImage, 0.95) // Compress only if size exceeds 0.95 MB
									.then(result => {
										formData.append('panImage', result.file);
										//console.log(`PAN image compressed from ${panImage.size / (1024 * 1024)} MB to ${result.size} MB with quality ${result.quality}`);
									}).catch(err => {
										// console.error('Error compressing PAN image:', err);
										formData.append('panImage', panImage);
									})
								)
							}
						}

						if (hasCustomAddress && addressProof) {
							if (addressProof.size <= 0.95 * 1024 * 1024) { // If image size is already <= 0.95 MB
								formData.append('addressProof', addressProof);
							} else {
								compressionPromises.push(
									compressImage(addressProof, 0.95)
									.then(result => {
										formData.append('addressProof', result.file);
										//console.log(`Address proof compressed from ${addressProof.size / (1024 * 1024)} MB to ${result.size} MB with quality ${result.quality}`);
									}).catch(err => {
										// console.error('Error compressing address proof:', err);
										formData.append('addressProof', addressProof);
									})
								)
							}
						}

						Promise.all(compressionPromises)
							.then(() => {
								$.ajax({
									url: 'submit-kyc',
									type: 'POST',
									data: formData,
									contentType: false,
									processData: false,
									success: function(response) {
										hideLoading();
										var retResp = JSON.parse(response);
										if (retResp.status) {
											Swal.fire({
												title: 'Success',
												text: 'KYC submitted successfully!',
												icon: 'success',
												showConfirmButton: false,
												allowOutsideClick: false,
												timer: 3000
											}).then(() => {
												<?php if ($scope == 'postMethod') { ?>
													$('#next-form').submit();
												<?php } else { ?>
													$("#reload-form").submit();
												<?php } ?>
											});
										} else {
											Swal.fire({
												title: 'Error',
												text: retResp.message,
												icon: 'error',
												showConfirmButton: false,
												allowOutsideClick: false,
												timer: 3000
											}).then(() => {
												$("#reload-form").submit();
											});
										}
									},
									error: function(xhr, status, error) {
										hideLoading();
										Swal.fire({
											title: 'Error',
											text: 'Something went wrong. Please try again.',
											icon: 'error',
											showConfirmButton: false,
											allowOutsideClick: false,
											timer: 3000
										}).then(() => {
											$("#reload-form").submit();
										});
									}
								});
							})
							.catch(err => {
								hideLoading();
								// console.error('Error in image compression:', err);
								Swal.fire({
									title: 'Error',
									text: 'Error processing images. Please try again with smaller images.',
									icon: 'error',
									showConfirmButton: false,
									allowOutsideClick: false,
									timer: 3000
								});
							});
					}
				});

				$('input, textarea, select').on('focus', function() {
					$(this).css('border-color', '');
				});
			});
		</script>

		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	<?php
	}
	mysqli_close($con);
	?>
</body>

</html>