<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>ACQ London - Terms and Conditions</title>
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
				<h1>ACQ London – Terms and Conditions</h1>
				<p class="mb-5">
					These Terms and Conditions (“Terms”) govern your use of ACQ London’s
					website, online learning platforms, and all programmes or services
					offered by the institution. By enrolling in a course, registering on
					our website, or accessing our digital learning environment, you agree
					to comply fully with these Terms. If you do not accept them, you
					should not proceed with enrolment or use of our services.
				</p>
			</div>
		</section>
		<section class="terms-conditions py-5">
			<div class="container">
				<h2 class="text-center mb-4 fw-bold"></h2>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">
						1. Use of Educational Content
					</h4>
					<ul>
						<li>
							All course materials, including lectures, videos, assessments,
							handouts, and digital resources, remain the intellectual property
							of ACQ London or its instructors.
						</li>
						<li>
							Students are granted a limited, non-transferable licence to access
							and use these materials solely for personal educational purposes.
						</li>
						<li>
							Any unauthorised reproduction, sharing, resale, or public
							distribution of ACQ London content is strictly prohibited.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">2. Student Responsibilities</h4>
					<p>Students enrolled at ACQ London are expected to:</p>
					<ul>
						<li>
							Provide accurate and truthful personal and academic information
							during the enrolment process.
						</li>
						<li>
							Engage actively in courses by meeting attendance, participation,
							and assessment requirements.
						</li>
						<li>
							Uphold academic integrity by avoiding plagiarism, collusion, or
							other forms of misconduct.
						</li>
						<li>
							Communicate respectfully with tutors, staff, and fellow learners
							in all environments, including forums, chats, and group projects.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">3. Rights of ACQ London</h4>
					<ul>
						<li>
							Update, improve, or amend course content, instructors, schedules,
							and delivery methods when necessary.
						</li>
						<li>
							Suspend or terminate access to courses or platforms if a student
							breaches these Terms, fails to meet payment obligations, or
							engages in inappropriate behaviour.
						</li>
						<li>
							Modify these Terms periodically. Updates will be published on our
							website, and continued use of our services will indicate
							acceptance of the revised Terms.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">4. Payment and Fees</h4>
					<ul>
						<li>
							Tuition fees and any additional charges must be paid in line with
							ACQ London’s Payment Terms policy.
						</li>
						<li>
							Access to courses may be withheld in cases of non-payment or late
							payment.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">5. Limitation of Liability</h4>
					<ul>
						<li>
							While ACQ London strives to provide continuous, high-quality
							learning, we cannot guarantee uninterrupted access to our
							platforms due to factors beyond our control, such as internet
							outages or third-party system failures.
						</li>
						<li>
							ACQ London is not responsible for loss of data, income, or
							business opportunities resulting from technical interruptions.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">6. Termination of Access</h4>
					<ul>
						<li>
							ACQ London may suspend or permanently remove access to its
							services where students are found in breach of these Terms or
							where serious academic misconduct has occurred.
						</li>
						<li>
							Students may also voluntarily withdraw from courses, subject to
							the conditions set out in our Refund Policy.
						</li>
					</ul>
				</div>

				<div class="policy-section mb-4">
					<h4 class="fw-semibold text-primary">7. Governing Law</h4>
					<p>
						These Terms and Conditions are governed by and construed in
						accordance with the laws of England and Wales. Any disputes arising
						under these Terms will be subject to the exclusive jurisdiction of
						the UK courts.
					</p>
				</div>

				<div class="policy-section text-center mt-5">
					<h4 class="fw-bold">Acknowledgement</h4>
					<p>
						By registering for a course or accessing ACQ London’s learning
						platforms, you confirm that you have read, understood, and agree to
						be bound by these Terms and Conditions.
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
