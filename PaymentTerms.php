<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>ACQ London – Payment Terms</title>
		<link
			href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
			rel="stylesheet"
			integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
			crossorigin="anonymous" />
		<link
			rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
			integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
			crossorigin="anonymous"
			referrerpolicy="no-referrer" />
		<link
			rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
		<link
			rel="stylesheet"
			href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
		<link
			rel="stylesheet"
			href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
			integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
			crossorigin="anonymous"
			referrerpolicy="no-referrer" />
		<link rel="stylesheet" href="./assests/css/stylesheet.css" />
		<style>
			.hero-section {
				position: relative;
				background-image: url("./assests/images/books.jpg");
				/* your image */
				background-size: cover;
				background-position: center;
				height: 60vh;
				display: flex;
				justify-content: center;
				align-items: center;
				text-align: center;
				color: white;
				overflow: hidden;
			}
			.here-content {
				width: 100%;
				z-index: 2;
				display: flex;
				max-width: 1200px;
				padding: 20px;
				display: flex;
				flex-direction: column;
			}
			.hero-section .overlay {
				position: absolute;
				top: 0;
				left: 0;
				height: 100%;
				width: 100%;
				background-color: rgba(0, 0, 0, 0.5);
				/* Black with 50% opacity */
				z-index: 1;
			}

			.hero-section h1 {
				z-index: 2;
				position: relative;
				font-size: 3rem;
				font-weight: bold;
				text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.7);
			}
			.hero-section > .here-content > p {
				margin-top: 15px;
				z-index: 2;
				position: relative;
				color: rgba(255, 255, 255, 0.821) !important;
			}
			@media screen and (max-width: 1250px) {
				.hero-content {
					max-width: 800px;
				}
				.hero-section h2 {
					font-size: 1.5rem;
				}
			}
			@media screen and (max-width: 768px) {
				.hero-section h1 {
					font-size: 1.7rem;
				}
				.hero-section > .here-content > p {
					font-size: 16px;
				}
				.hero-section h2 {
					font-size: 1.5rem;
				}
			}
		</style>
	</head>
	<body>
		<section class="Navbar">
			<div class="site-navbar-wrap">
				<div class="site-navbar-top">
					<div class="container py-2">
						<div
							class="d-flex link_con align-items-start justify-content-between gap-4 flex-wrap justify-content-between">
							<div class="">
								<div
									class="d-flex link_cont flex-wrap gap-3 justify-content-start w-auto">
									<a href="#" class="d-flex flex-wrap align-items-center mr-4">
										<i class="fa-solid fa-envelope me-2"></i>
										<span class="">edu@acqlondon.co.uk</span>
									</a>
									<a href="#" class="d-flex align-items-center mr-auto">
										<i class="fa-solid fa-phone me-2"></i>
										<span class="">+44 7539 314443</span>
									</a>
									<a href="#" class="d-flex align-items-center mr-auto">
										<i class="fa-solid fa-circle-info me-2"></i>
										<span class="">Request info</span>
									</a>
								</div>
							</div>
							<div class="">
								<div class="d-flex flex-wrap justify-content-end img-social">
									<img
										src="./assests/images/snapchat.png"
										class="img-fluid"
										alt=""
										style="width: 29px" />
									<img src="./assests/images/twitter.png" alt="" />
									<img src="./assests/images/instagram.png" alt="" />
									<a href="https://web.facebook.com/AcqLondon"
										><img src="./assests/images/Facebook.png" alt=""
									/></a>
									<img src="./assests/images/Youtube.png" alt="" />
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<nav class="navbar navbar-expand-lg shadow bg-white">
				<div class="container">
					<a class="navbar-brand me-0" href="index.html">
						<!-- <img class="logo-nav" src="assests/images/Erc-logo.png" alt="" /> -->
						<img class="logo-nav" src="assests/images/logo.png" alt="" />
					</a>

					<button
						class="navbar-toggler"
						type="button"
						data-bs-toggle="offcanvas"
						data-bs-target="#offcanvasMenu"
						aria-controls="offcanvasMenu"
						aria-expanded="false"
						aria-label="Toggle navigation">
						<i class="fa-solid fa-bars text-white"></i>
					</button>

					<div
						class="offcanvas offcanvas-end"
						tabindex="-1"
						id="offcanvasMenu"
						aria-labelledby="offcanvasMenuLabel">
						<div class="offcanvas-header">
							<h5 class="offcanvas-title" id="offcanvasMenuLabel">
								<a class="navbar-brand me-0" href="index.php">
									<img class="logo-nav" src="assests/images/logo.png" alt="" />
								</a>
							</h5>

							<button
								type="button"
								class="btn-close text-reset"
								data-bs-dismiss="offcanvas"
								aria-label="Close"></button>
						</div>

						<div class="offcanvas-body justify-content-end">
							<ul class="navbar-nav" style="width: 87%">
								<li class="about nav-item active lg:me-1 me-0">
									<a class="nav-link cool-link" href="about_acq.html"
										>About Us</a
									>
								</li>
								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="/course_detail.html"
										>Courses</a
									>
								</li>
								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="study.html">Study</a>
								</li>
								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="admission.html"
										>Admission</a
									>
								</li>

								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="enroll_now.html"
										>Enroll Now</a
									>
								</li>
								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="student_support.html"
										>Student Support</a
									>
								</li>
								<li class="about nav-item me-1">
									<a class="nav-link cool-link" href="contact_us.html"
										>Contact</a
									>
								</li>
							</ul>

							<a href="login.html" class="btn btn-p btn-ou me-0 lg:me-2"
								>Login to LMS</a
							>
						</div>
					</div>
				</div>
			</nav>
		</section>
		<section class="hero-section flex-column">
			<div class="overlay"></div>
			<div class="here-content">
				<h1>ACQ London – Payment Terms</h1>
				<p class="lead mb-5">
					This Payment Terms Policy sets out the conditions under which tuition
					fees and other charges must be paid to ACQ London. Clear and
					transparent payment arrangements are essential to ensure smooth
					enrolment, continued access to learning, and fairness to all students.
					By enrolling on a course, you agree to comply with these Payment Terms
					in full.
				</p>
			</div>
		</section>
		<section class="terms-conditions py-5">
			<div class="container">
				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">
						1. Currency and Accepted Payment Methods
					</h4>
					<ul>
						<li>
							All tuition fees are quoted and payable in GBP (£) unless
							otherwise stated.
						</li>
						<li>We accept payments via:</li>
						<li>Debit or credit card (Visa, MasterCard, American Express)</li>
						<li>Bank transfer</li>
						<li>
							Approved third-party payment platforms (e.g., PayPal, Stripe, or
							other secure providers)
						</li>
						<li>
							Students are responsible for ensuring that payments are made using
							secure, authorised channels.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">2. Payment Deadlines</h4>
					<ul>
						<li>
							Tuition fees must be paid in full before the start date of the
							course unless a written instalment plan has been agreed in
							advance.
						</li>
						<li>
							Where instalment plans are offered, payments must be made on the
							agreed dates.
						</li>
						<li>
							Failure to meet payment deadlines may result in restricted access
							to the learning platform until outstanding balances are cleared.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">3. Instalment Plans</h4>
					<ul>
						<li>
							Selected courses may offer instalment options to support
							affordability.
						</li>
						<li>
							Instalment plans must be arranged prior to enrolment and approved
							by the Finance Department.
						</li>
						<li>
							If a student defaults on an instalment, the full outstanding
							balance will become immediately payable.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">4. Late or Non-Payment</h4>
					<ul>
						<li>
							ACQ London reserves the right to suspend or terminate course
							access where tuition fees remain unpaid.
						</li>
						<li>
							Late payment charges may apply if fees are overdue by more than 14
							days.
						</li>
						<li>
							Students who are persistently in arrears may be permanently
							withdrawn from their course and will remain liable for any
							outstanding balance.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">
						5. Sponsored or Employer-Funded Students
					</h4>
					<ul>
						<li>
							If a student’s tuition fees are being paid by an employer,
							government body, or other sponsor, written confirmation of
							sponsorship must be provided before enrolment is confirmed.
						</li>
						<li>
							Responsibility for payment ultimately remains with the student
							should the sponsor fail to make payment.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">6. Additional Costs</h4>
					<ul>
						<li>
							Tuition fees cover standard course materials and online access.
						</li>
						<li>
							Some courses may incur additional costs, such as examination fees,
							optional workshops, or printed materials. Any such costs will be
							clearly communicated in advance.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">7. Refunds</h4>
					<ul>
						<li>
							Refunds are governed by ACQ London’s Refund Policy, which sets out
							eligibility and timeframes.
						</li>
						<li>
							Students should consult this policy for detailed guidance before
							requesting a refund.
						</li>
					</ul>
				</div>
				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">8. Confirmation of Payment</h4>
					<ul>
						<li>
							Once a payment is received, students will be issued with a
							confirmation email and receipt.
						</li>
						<li>
							Students are advised to retain proof of payment for their records.
						</li>
					</ul>
				</div>

				<div class="policy-section text-center mt-5">
					<h4 class="fw-bold">Conclusion</h4>
					<p>
						These Payment Terms are designed to provide transparency,
						accountability, and clarity for all students. By enrolling at ACQ
						London, you acknowledge that you understand and accept these terms
						and that you are responsible for ensuring timely payment of all
						tuition fees and related charges.
					</p>
				</div>
			</div>
		</section>
		<footer class="bg-gre py-5" style="background-color: #d3e0e9">
			<div class="container">
				<div
					class="d-flex flex-wrap gap-5 justify-content-between align-items-start">
					<div class="content_footer_links">
						<h6>Explore</h6>

						<ul>
							<li><a href="course_detail.html"> Courses</a></li>
							<li><a href="about_acq.html"> About US</a></li>
						</ul>
					</div>
					<div class="content_footer_links">
						<h6>FAQ</h6>

						<ul>
							<li><a href="#"> lms related </a></li>
							<li><a href="#"> lms related </a></li>
							<li><a href="#"> lms related </a></li>
							<li><a href="#"> lms related </a></li>
						</ul>
					</div>
					<div class="content_footer_links">
						<h6>Policies</h6>
						<ul>
							<li><a href="./TermsandConditions.html"> T & C </a></li>
							<li>
								<a href="./AdmissionPolicies.html"> Admission Policies </a>
							</li>
							<li>
								<a href="./CertificationPolicy.html">
									Certification Policies
								</a>
							</li>
							<li><a href="./PaymentTerms.html"> Payment Terms </a></li>
							<li><a href="./RefundPolicies.html"> Refund Policies </a></li>
							<li>
								<a href="./ConflictResolution.html"> Conflict Resolution </a>
							</li>
						</ul>
					</div>
					<div class="content_footer_links">
						<h6>Connect</h6>
						<ul>
							<li><a href="#"> Email: Edu@acqlondon.co.uk </a></li>
							<li><a href="#"> Telephone: +44 7539 314443</a></li>
							<li><a href="#"> Social Media </a></li>
						</ul>
					</div>
					<div class="content_footer_links">
						<h6>Collaboration</h6>
						<ul>
							<li><a href="#"> OTHM </a></li>
							<li><a href="#"> ECET-Sri Lanka </a></li>
							<!-- <li><a href="#"> Social Media </a></li> -->
						</ul>
					</div>
					<div class="content_footer_links">
						<h6>Social media</h6>
						<ul>
							<li>
								<a href="#">
									<div class="d-flex align-items-center gap-2">
										<img src="./assests/images/snapchat.png" alt="" />
										<p class="mb-0">Snapchat</p>
									</div>
								</a>
							</li>
							<li>
								<a href="#">
									<div class="d-flex align-items-center gap-2">
										<img src="./assests/images/twitter.png" alt="" />
										<p class="mb-0">Twitter</p>
									</div>
								</a>
							</li>
							<li>
								<a href="https://web.facebook.com/AcqLondon">
									<div class="d-flex align-items-center gap-2">
										<img src="./assests/images/Facebook.png" alt="" />
										<p class="mb-0">Facebook</p>
									</div>
								</a>
							</li>
							<li>
								<a href="#">
									<div class="d-flex align-items-center gap-2">
										<img src="./assests/images/Youtube.png" alt="" />
										<p class="mb-0">Youtube</p>
									</div>
								</a>
							</li>
							<li>
								<a href="#">
									<div class="d-flex align-items-center gap-2">
										<img src="./assests/images/instagram.png" alt="" />
										<p class="mb-0">Instagram</p>
									</div>
								</a>
							</li>
							<!-- <li><a href="#"> ECET-Sri Lanka </a></li> -->
							<!-- <li><a href="#"> Social Media </a></li> -->
						</ul>
					</div>
					<div class="content_footer_links last_picutre_img d-none flex-column">
						<img src="./assests/images/footer_l;ast_pic.png" alt="" srcset="" />
					</div>
				</div>
			</div>
		</footer>
	</body>
</html>
