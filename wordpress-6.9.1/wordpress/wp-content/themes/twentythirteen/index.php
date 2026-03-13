<?php

/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme and one of the
 * two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * For example, it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package WordPress
 * @subpackage Twenty_Thirteen
 * @since Twenty Thirteen 1.0
 */

get_header(); ?>

<!-- HOME PAGE START -->
<section class="home-main">
	<div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
		<div class="carousel-inner">
			<div class="carousel-item active" data-bs-interval="10000">
				<img src="<?php echo get_template_directory_uri(); ?>/img/welcome-banner.avif" class="d-block w-100" alt="welcome">
			</div>
			<div class="carousel-item" data-bs-interval="2000">
				<img src="<?php echo get_template_directory_uri(); ?>/img/modern-second.avif" class="d-block w-100" alt="second">
			</div>
			<div class="carousel-item">
				<img src="<?php echo get_template_directory_uri(); ?>/img/modern-third.avif" class="d-block w-100" alt="third">
			</div>
		</div>
		<button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="prev">
			<span class="carousel-control-prev-icon" aria-hidden="true"></span>
			<span class="visually-hidden">Previous</span>
		</button>
		<button class="carousel-control-next" type="button" data-bs-target="#carouselExampleInterval" data-bs-slide="next">
			<span class="carousel-control-next-icon" aria-hidden="true"></span>
			<span class="visually-hidden">Next</span>
		</button>
	</div>

</section>

<!-- HOME PAGE END -->

<!-- WORK WITH INDUSTRIES START -->
<div class="divider"></div>
<section class="allsection-main">
	<div class="container-section">
		<div class="row align-items-center g-4">
			<div class="col-12 col-md-4 col-lg-4">
				<div class="mb-0">
					<h4 data-aos="fade-right">We Work With<br> Diverse Industries</h4>
				</div>
			</div>
			<div class="col-12 col-md-8 col-lg-8">
				<!-- second row -->
				<div class="row align-items-center g-4">
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/textile-industry.avif" alt="textile">
						</div>
					</div>
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/pharmaceutical-industry.avif" alt="pharmaceutical">
						</div>
					</div>
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/automobile-industry.avif" alt="automobile">
						</div>
					</div>
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/food-beverage-industry.avif" alt="food">
						</div>
					</div>
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/engineering-machinery.avif" alt="engineering">
						</div>
					</div>
					<div class="col-12 col-md-2 col-lg-2">
						<div class="indust-img" data-aos="zoom-in">
							<img src="<?php echo get_template_directory_uri(); ?>/img/logistic-export-industry.avif" alt="logistic">
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="divider"></div>

<!-- WORK WITH INDUSTRIES END -->

<!-- OFFER SECTION START-->
<section class="container-section">
	<div class="allsection-main-offer">
		<div class="offer-main">
			<div class="row justify-content-center align-items-center">

				<div class="col-12 col-md-6 col-lg-6" data-aos="fade-right">
					<div class="offer-content d-flex align-items-center gap-2">
						<div class="offer-content-img">
							<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
						</div>
						<div class="offer-heading">
							<h2 class="">What We Offer</h2>
						</div>
					</div>
					<div class="mb-0">
						<p>At SM Packaging, we deliver complete corrugated packaging solutions designed to provide durability, protection and cost efficiency for every industry.</p>
					</div>
				</div>

				<!-- offer-right -->
				<div class="col-12 col-md-6 col-lg-6" data-aos="fade-left">
					<div class="main-btn text-end sm-main-btn">
						<span>
							<i class="fa-solid fa-file-alt me-2"></i>
							<a class="text-decoration-none text-white" type="submit">Get a quote</a>
						</span>
					</div>
				</div>

			</div>
		</div>
	</div>
</section>

<!-- OFFER SECTION END -->

<!-- OFFER-CARD START -->
<section class="offer-card-main-section">
	<div class="container-section">
		<div class="row offer-card-overlay g-4">

			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/corrugated-box.avif" alt="corrugated">
					<div class="offer-card-content">
						<h5>Corrugated Box Manufacturing</h5>
						<p>We manufacture high-strength 3 Ply, 5 Ply, 7 Ply and 9 Ply
							corrugated boxes designed for durability and safe transportation.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

			<!-- card-2 -->
			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/printed-corrugated-boxes.avif" alt="printed">
					<div class="offer-card-content">
						<h5>Printed Corrugated Boxes</h5>
						<p>Custom printed cartons tailored to enhance your brand visibility
							while maintaining structural strength and protection.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

			<!-- card-3 -->
			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/custom-packing-solutions.avif" alt="custom-packing">
					<div class="offer-card-content">
						<h5>Custom Packaging Solutions</h5>
						<p>We design and manufacture packaging boxes in customized sizes,
							thickness and specifications as per product requirements.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

			<!-- card-4 -->
			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/corrugated-sheets-pads.avif" alt="corrugated-sheets">
					<div class="offer-card-content">
						<h5>Corrugated Sheets & Pads</h5>
						<p>High-quality corrugated sheets and pads providing additional cushioning and protection for fragile or bulk shipments.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

			<!-- card-5 -->
			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/heavy-duty-export-cartons.avif" alt="heavy-duty">
					<div class="offer-card-content">
						<h5>Heavy Duty Export Cartons</h5>
						<p>Strong multi-ply cartons engineered for export packaging with superior load-bearing capacity and durability.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

			<!-- card-6 -->
			<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="500">
				<div class="offer-card-info shadow">
					<img src="<?php echo get_template_directory_uri(); ?>/img/bulk-production-timely-deliver.avif" alt="bulk-production">
					<div class="offer-card-content">
						<h5>Bulk Production Timely Delivery</h5>
						<p>Equipped with modern machinery and efficient production lines to ensure large-scale orders are delivered on time.</p>
					</div>
					<div class="view-btn">
						<a href="#" class="text-decoration-none">View Details<i class="fa-solid fa-arrow-up-right-from-square"></i></a>
					</div>
				</div>
				<div class="divide-line"></div>
			</div>

		</div>
	</div>
</section>
<!-- OFFER-CARD END -->

<!-- MANUFACTURING SECTION START -->
<section class="manufacture-section">
	<div class="container-section">
		<div class="manufacure-info">

			<div class="text-center" data-aos="fade-down">
				<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
			</div>

			<div class="text-center manufacture-heading py-3" data-aos="fade-up" data-aos-delay="100">
				<span>Delivering Strength with Precision Manufacturing</span>
				<h2>Advanced Manufacturing<br> Powered by Skilled Workforce</h2>
			</div>

			<!-- main-content -->
			<div class="manufacture-content-info">
				<div class="row align-items-center justify-content-center">

					<div class="col-12 col-md-12 col-lg-6" data-aos="fade-right">
						<div class="manufacture-content">
							<img src="<?php echo get_template_directory_uri(); ?>/img/ultrarealistic-wideangle.avif" alt="ultrarealistic">
						</div>
					</div>

					<!-- right-info -->
					<div class="col-12 col-md-12 col-lg-6" data-aos="fade-left">
						<div class="manufacture-content-right">
							<h4>Manufacturing Excellence. Reliable Performance.</h4>
							<p>At SM Packaging, we combine advanced manufacturing technology with a highly skilled workforce to deliver premium corrugated packaging solutions. Our production process is designed to ensure precision, durability, and consistent quality for every order.</p>
						</div>

						<!-- content -->
						<div class="manufacture-point">
							<div class="row">

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="100">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i> High-Quality Kraft Paper Selection</p>
									</div>
								</div>

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="150">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i> Precision Cutting & Die Punching</p>
									</div>
								</div>

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="200">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i>Strict Quality Inspection Process</p>
									</div>
								</div>

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="250">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i>Advanced Printing & Finishing</p>
									</div>
								</div>

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="300">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i>Multi-Ply Heavy-Duty Cartons</p>
									</div>
								</div>

								<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="350">
									<div class="manufacture-point-content">
										<p><i class="fa-solid fa-check"></i>Timely Bulk Order Execution</p>
									</div>
								</div>

								<div class="manufacture-btn" data-aos="zoom-in" data-aos-delay="400">
									<span><i class="fa-solid fa-file-alt me-2"></i><a class="text-decoration-none text-white" type="submit">Explore Our Manufacturing</a></span>
								</div>
							</div>
						</div>

					</div>

				</div>
			</div>

		</div>
	</div>
</section>
<!-- MANUFACTUEING SECTION END -->

<!-- WORK SECTION START -->
<section class="work-section-main">
	<div class="container-section">
		<div class="work-main-info text-center">
			<h2 class="fw-bold text-white mb-5" data-aos="fade-right">How We Work at SM Packaging</h2>
			<div class="work-content-main">
				<!-- TOP ROW -->
				<div class="row justify-content-end text-center g-4">
					<div class="col-12 col-md-4 col-lg-4" data-aos="fade-down">
						<div class="work-card line-right">
							<img src="<?php echo get_template_directory_uri(); ?>/img/order-confirmation.png" alt="">
							<h5>Order Confirmation</h5>
							<p>
								We understand your packaging<br> requirements including size
								ply <br>strength and printing specifications.
							</p>
						</div>
					</div>
					<div class="col-12 col-md-4 col-lg-4" data-aos="fade-down">
						<div class="work-card line-right">
							<img src="<?php echo get_template_directory_uri(); ?>/img/material-selection.png" alt="">
							<h5>Material Selection</h5>
							<p>
								Premium quality kraft paper is selected and prepared<br> for corrugation based on required strength and durability.
							</p>
						</div>
					</div>
					<div class="col-12 col-md-4 col-lg-4" data-aos="fade-down">
						<div class="work-card">
							<img src="<?php echo get_template_directory_uri(); ?>/img/production.png" alt="">
							<h5>Corrugation & Production</h5>
							<p>
								Boards are processed through advanced machinery<br> For cutting, slotting, stitching, printing and finishing.
							</p>
						</div>
					</div>
				</div>

				<!-- BOTTOM ROW -->
				<div class="row justify-content-end text-center g-4 mt-4">
					<div class="col-12 col-md-4 col-lg-4" data-aos="fade-up">
						<div class="work-card line-right">
							<img src="<?php echo get_template_directory_uri(); ?>/img/packing-timely-dispatch.png" alt="packing">
							<h5>Packing & Dispatch</h5>
							<p>
								Finished cartons are bundled, palletized and delivered<br> safely to ensure on-time bulk supply.
							</p>
						</div>
					</div>

					<div class="col-12 col-md-4 col-lg-4" data-aos="fade-up">
						<div class="work-card line-hight-2">
							<img src="<?php echo get_template_directory_uri(); ?>/img/quality-inspection.png" alt="quality">
							<h5>Quality Inspection</h5>
							<p>
								Each batch undergoes strict quality checks to ensure<br> load capacity, bonding strength and dimension accuracy.
							</p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- videos-tour -->
	<div class="video-tour text-center d-flex align-items-center ms-4 data-aos=" fade-up-right">
		<div class="video-img" data-aos="flip-left>
                <a href=" #" class="text-decoration-none"><img src="<?php echo get_template_directory_uri(); ?>/img/video-tour.jpeg" alt="video"></a>
		</div>
		<div class="video-content" data-aos="fade-right">
			<p>How it Work? <br> Watch Video tour</p>
		</div>
	</div>

</section>

<!--  WORK SECTION END -->

<!-- CLIENT FEEDBACK START -->
<section class="client-feedback">
	<div class="container-section">
		<div class="client-feedback-info">
			<div class="row">
				<div class="col-12 col-md-12 col-lg-5">
					<div class="offer-content d-flex align-items-center gap-2" data-aos="fade-right">
						<div class="offer-content-img">
							<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
						</div>
						<div class="offer-heading">
							<h2 class="">Client Feedback</h2>
						</div>
					</div>
					<div class="mb-0 clientpara" data-aos="fade-left">
						<p>Trusted by businesses across industries for reliable corrugated packaging solutions.</p>
					</div>
					<div class="client-feedback-card">
						<div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel">
							<div class="carousel-inner position-relative quote-info">
								<i class="fa-solid fa-quote-right quote-icon"></i>
								<div class="carousel-item active">
									<div class="card shadow" data-aos="fade-down">

										<div class="card-info d-flex align-items-center gap-2">
											<img src="<?php echo get_template_directory_uri(); ?>/img/client1.webp" alt="client-1">
											<div class="card-content-info">
												<h5>Rajesh Mehta</h5>
												<p>client-feedback-card</p>
											</div>
										</div>
										<div class="card-body">
											<p>SM Packaging consistently delivers strong and durable corrugated boxes for our bulk textile shipments. The quality, finishing and on-time delivery have helped us streamline our export process without damage or delays.</p>
										</div>
										<!-- footer-info -->
										<div class="client-review-content d-flex align-items-center justify-content-between">
											<div class="client-review-star">
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<p>For customer support</p>
											</div>
											<div class="client-para">
												<p>Rate: 4.95 / 5</p>
											</div>
										</div>
									</div>
								</div>
								<div class="carousel-item">
									<div class="card shadow" data-aos="fade-down">
										<div class="card-info d-flex align-items-center gap-2">
											<img src="<?php echo get_template_directory_uri(); ?>/img/client2.webp" alt="client-1">
											<div class="card-content-info">
												<h5>Rajesh Mehta</h5>
												<p>client-feedback-card</p>
											</div>
										</div>
										<div class="card-body">
											<p>SM Packaging consistently delivers strong and durable corrugated boxes for our bulk textile shipments. The quality, finishing and on-time delivery have helped us streamline our export process without damage or delays.</p>
										</div>
										<!-- footer-info -->
										<div class="client-review-content d-flex align-items-center justify-content-between">
											<div class="client-review-star">
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<p>For customer support</p>
											</div>
											<div class="client-para">
												<p>Rate: 4.95 / 5</p>
											</div>
										</div>
									</div>
								</div>
								<div class="carousel-item">
									<div class="card shadow" data-aos="fade-down">
										<div class="card-info d-flex align-items-center gap-2">
											<img src="<?php echo get_template_directory_uri(); ?>/img/client3.webp" alt="client-1">
											<div class="card-content-info">
												<h5>Rajesh Mehta</h5>
												<p>client-feedback-card</p>
											</div>
										</div>
										<div class="card-body">
											<p>SM Packaging consistently delivers strong and durable corrugated boxes for our bulk textile shipments. The quality, finishing and on-time delivery have helped us streamline our export process without damage or delays.</p>

										</div>
										<!-- footer-info -->
										<div class="client-review-content d-flex align-items-center justify-content-between">
											<div class="client-review-star">
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<i class="fa-regular fa-star"></i>
												<p>For customer support</p>
											</div>
											<div class="client-para">
												<p>Rate: 4.95 / 5</p>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- right section -->
				<div class="col-12 col-md-12 col-lg-7">
					<div class="client-review-img" data-aos="zoom-out-down">
						<img src="<?php echo get_template_directory_uri(); ?>/img/ultrarealistic-professional-photograph-of-indian-w.svg" alt="professional">
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- CLIENT FEEDBACK END -->

<!-- CLIENT-CARASUELS START -->
<section class="client-carousel">
	<div class="container-section">

		<div class="swiper mySwiper" data-aos="fade-up">

			<div class="swiper-wrapper">

				<!-- CARD 1 -->
				<div class="swiper-slide" data-aos="fade-up">
					<div class="product-card text-center shadow">
						<div class="icon-box">
							<img src="<?php echo get_template_directory_uri(); ?>/img/3ply.avif" alt="3ply">
						</div>

						<h5>3 Ply Corrugated Boxes</h5>

						<p>
							Lightweight yet durable cartons suitable for standard packaging,
							storage and local transportation needs.
						</p>
					</div>
					<div class="swiper-divider"></div>
				</div>

				<!-- CARD 2 -->
				<div class="swiper-slide" data-aos="fade-up" data-aos-delay="150">
					<div class="product-card text-center shadow">
						<div class="icon-box">
							<img src="<?php echo get_template_directory_uri(); ?>/img/5ply.avif" alt="">
						</div>

						<h5>5 Ply Corrugated Boxes</h5>

						<p>
							Stronger multi-layer cartons offering better load-bearing capacity
							and enhanced product protection.
						</p>
					</div>
					<div class="swiper-divider"></div>
				</div>

				<!-- CARD 3 -->
				<div class="swiper-slide" data-aos="fade-up" data-aos-delay="300">
					<div class="product-card text-center shadow">
						<div class="icon-box">
							<img src="<?php echo get_template_directory_uri(); ?>/img/7ply-heavy.avif" alt="">
						</div>

						<h5>7 Ply & Heavy Duty Boxes</h5>

						<p>
							Customized size, thickness and branding options tailored to meet
							your exact packaging requirements.
						</p>
					</div>
					<div class="swiper-divider"></div>
				</div>

				<!-- CARD 4 -->
				<div class="swiper-slide" data-aos="fade-up" data-aos-delay="450">
					<div class="product-card text-center shadow">
						<div class="icon-box">
							<img src="<?php echo get_template_directory_uri(); ?>/img/printed-custom.avif" alt="printed">
						</div>

						<h5>Printed & Custom Boxes</h5>

						<p>
							Customized size, thickness and branding options tailored to meet
							your exact packaging requirements.
						</p>
					</div>
					<div class="swiper-divider"></div>
				</div>

				<!-- CARD 5 -->
				<div class="swiper-slide" data-aos="fade-up" data-aos-delay="600">
					<div class="product-card text-center shadow">
						<div class="icon-box">
							<img src="<?php echo get_template_directory_uri(); ?>/img/7ply.avif" alt="7ply">
						</div>

						<h5>Printed & Custom Boxes</h5>

						<p>
							Customized size, thickness and branding options tailored to meet
							your exact packaging requirements.
						</p>
					</div>
					<div class="swiper-divider"></div>
				</div>

			</div>

			<!-- dots -->
			<div class="swiper-pagination"></div>

		</div>

	</div>
</section>

<!-- CLIENT-CARASUELS END -->

<!-- PORTFOLIO SECTION START -->
<section class="portfolio-main">
	<div class="container-section">
		<div class="offer-content d-flex align-items-center gap-2" data-aos="fade-up">
			<div class="offer-content-img">
				<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
			</div>
			<div class="offer-heading">
				<h2>Our Work Portfolio</h2>
			</div>
		</div>

		<div class="mb-0 portfolio-para" data-aos="fade-up" data-aos-delay="150">
			<p>
				Take a look at some of the industries and packaging projects successfully completed by SM Packaging
			</p>
		</div>

		<!-- content -->
		<div class="portfolio-card-section" data-aos="fade-up" data-aos-delay="200">

			<div id="portfolioCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">

				<div class="carousel-inner">

					<!-- SLIDE 1 -->
					<div class="carousel-item active">
						<div class="row align-items-center g-4">

							<!-- CARD 1 -->
							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/textile-export-img.avif" alt="textile-exports">
									<div class="portfolio-bg">
										<div class="portfolio-content-main">
											<div class="portfolio-card-content">
												<h5>Textile Export Cartons</h5>
												<p>
													Heavy-duty multi-ply corrugated boxes designed for bulk garment shipments and long-distance export transportation.
												</p>
											</div>
											<div class="view-btn-info">
												<a href="#" class="text-decoration-none">
													View Details <i class="fa-solid fa-arrow-up-right-from-square"></i>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- CARD 2 -->
							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/pharmaceutical-export.avif">
									<div class="portfolio-bg">
										<div class="portfolio-content-main">
											<div class="portfolio-card-content">
												<h5>Pharmaceutical Carton Supply</h5>
												<p>
													High-strength corrugated cartons engineered for safe storage and secure transport of pharmaceutical products.
												</p>
											</div>
											<div class="view-btn-info">
												<a href="#">
													View Details <i class="fa-solid fa-arrow-up-right-from-square"></i>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- CARD 3 -->
							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/e-commerce-export.avif">
									<div class="portfolio-bg">
										<div class="portfolio-content-main">
											<div class="portfolio-card-content">
												<h5>E-Commerce Shipping Boxes</h5>
												<p>
													Durable and customized corrugated packaging solutions built for high-volume online shipping and distribution.
												</p>
											</div>
											<div class="view-btn-info">
												<a href="#">
													View Details <i class="fa-solid fa-arrow-up-right-from-square"></i>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>

							<!-- CARD 4 -->
							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/heavy-duty.avif">
									<div class="portfolio-bg">
										<div class="portfolio-content-main">
											<div class="portfolio-card-content">
												<h5>Heavy-Duty Industrial Cartons</h5>
												<p>
													Multi-layer export-grade cartons designed to handle heavy engineering goods and machinery components.
												</p>
											</div>
											<div class="view-btn-info">
												<a href="#">
													View Details <i class="fa-solid fa-arrow-up-right-from-square"></i>
												</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<!-- Slide-2 -->
					<div class="carousel-item">
						<div class="row">

							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/heavy-duty.avif">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/e-commerce-export.avif">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/pharmaceutical-export.avif">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-3" data-aos="fade-up">
								<div class="portfolio-card-info shadow position-relative">
									<img src="<?php echo get_template_directory_uri(); ?>/img/textile-export-img.avif">
								</div>
							</div>

						</div>
					</div>

				</div>

				<!-- Arrows -->
				<button class="carousel-control-prev" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="prev">
					<span class="carousel-control-prev-icon"></span>
				</button>

				<button class="carousel-control-next" type="button" data-bs-target="#portfolioCarousel" data-bs-slide="next">
					<span class="carousel-control-next-icon"></span>
				</button>

			</div>

		</div>
	</div>
</section>
<!-- PORTFOLIO SECTION END -->

<!-- TRUSTED SECTION START -->
<section class="trusted-main">
	<div class="container-section">
		<div class="text-center text-white trusted-heading" data-aos="fade-up">
			<h2>Trusted by Industries Across<br> India</h2>
			<p>SM Packaging has consistently delivered high-strength corrugated packaging solutions<br> with precision, reliability and on-time execution.</p>
		</div>
		<div class="trusted-card-info">
			<div class="row align-items-center g-4">
				<div class="col-12 col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
					<div class="trusted-content">
						<div class="card text-center shadow">
							<div class="card-icon">
								<i class="fa-solid fa-box-open"></i>
							</div>
							<div class="card-body">
								<h4>+5,00,000</h4>
								<h6>Cartons Manufactured</h6>
							</div>
						</div>
					</div>
				</div>

				<!-- card-2 -->
				<div class="col-12 col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
					<div class="trusted-content">
						<div class="card text-center shadow">
							<div class="card-icon">
								<i class="fa-solid fa-globe"></i>
							</div>
							<div class="card-body">
								<h4>+1200</h4>
								<h6>Businesses Served</h6>
							</div>
						</div>
					</div>
				</div>

				<!-- card-3 -->
				<div class="col-12 col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
					<div class="trusted-content">
						<div class="card text-center shadow">
							<div class="card-icon">
								<i class="fa-solid fa-user-tie"></i>
							</div>
							<div class="card-body">
								<h4>+15</h4>
								<h6>Industries Catered</h6>
							</div>
						</div>
					</div>
				</div>

				<!-- card-4 -->
				<div class="col-12 col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
					<div class="trusted-content">
						<div class="card text-center shadow">
							<div class="card-icon">
								<i class="fa-solid fa-shield-halved"></i>
							</div>
							<div class="card-body">
								<h4>100%</h4>
								<h6>Commitment to Quality</h6>
							</div>
						</div>
					</div>
				</div>

			</div>
		</div>
	</div>
</section>

<!-- TRUSTED SECTION END -->

<!-- REQUEST SECTION START -->
<section class="request-main-section" data-aos="fade-up">
	<div class="container-section shadow p-4">
		<div class="offer-content d-flex align-items-center gap-2" data-aos="fade-right">
			<div class="offer-content-img">
				<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
			</div>
			<div class="offer-heading">
				<h2 class="">Request a Packaging Quote</h2>
			</div>
		</div>

		<div class="mb-0 portfolio-para" data-aos="fade-up" data-aos-delay="100">
			<p>"Fill in your packaging requirements and our team will provide a customized quotation tailored to your needs."</p>
		</div>

		<!-- main content -->
		<div class="request-main-content">
			<div class="row align-items-center g-4">

				<div class="col-12 col-md-12 col-lg-8" data-aos="fade-right">
					<form action="" class="form-content">

						<div class="row">

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up">
								<div class="mb-3">
									<select class="form-select">
										<option selected>Select Box Type</option>
										<option value="1">One</option>
										<option value="2">Two</option>
										<option value="3">Three</option>
									</select>
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="100">
								<div class="mb-3">
									<input type="text" class="form-control" placeholder="Box Dimensional">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="200">
								<div class="mb-3">
									<select class="form-select">
										<option selected>Quantity Required</option>
										<option value="1">One</option>
										<option value="2">Two</option>
										<option value="3">Three</option>
									</select>
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="300">
								<div class="mb-3">
									<select class="form-select">
										<option selected>Printing Required</option>
										<option value="1">One</option>
										<option value="2">Two</option>
										<option value="3">Three</option>
									</select>
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="400">
								<div class="mb-3">
									<input type="text" class="form-control" placeholder="Delivery Location">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="500">
								<div class="mb-3">
									<input type="email" class="form-control" placeholder="Urgency Level">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-up" data-aos-delay="600">
								<div class="mb-3">
									<textarea class="form-control" placeholder="Additional Notes" rows="5"></textarea>
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="fade-left" data-aos-delay="700">
								<h6>Extra Services</h6>
								<div class="request-form-conent d-flex justify-content-between">
									<div class="mb-3 form-check">
										<input type="checkbox" class="form-check-input">
										<p>Custom Printing</p>
										<input type="checkbox" class="form-check-input">
										<p>Special Reinforcement</p>
									</div>

									<div class="request -form-left">
										<div class="mb-3 form-check">
											<input type="checkbox" class="form-check-input">
											<p>Export-Grade Strength</p>
										</div>
									</div>
								</div>
							</div>

							<div class="col-12" data-aos="zoom-in" data-aos-delay="800">
								<div class="request-btn d-flex align-items-center gap-3">
									<div class="request-btn-info">
										<span><i class="fa-solid fa-file-alt me-2"></i><a class="text-decoration-none text-white" type="submit">Get Quotation</a></span>
									</div>
									<div class="request-btn-contact">
										<span><a class="text-decoration-none text-white" type="submit">Contat Us <i class="fa-solid fa-arrow-right me-2"></i></a></span>
									</div>
								</div>
							</div>

						</div>
					</form>
				</div>

				<div class="col-12 col-md-12 col-lg-4" data-aos="zoom-in-left">
					<div class="request-img">
						<img src="<?php echo get_template_directory_uri(); ?>/img/professional-indian-warehouse-staff-member-wearing.avif" alt="">
					</div>
				</div>

			</div>
		</div>
	</div>
</section>
<!-- REQUEST SECTION END -->

<!-- QUESTION SECTION START -->
<section class="question-main" data-aos="fade-up">
	<div class="container-section">
		<!-- main-content -->
		<div class="question-main-content">
			<div class="row g-4">

				<div class="col-12 col-md-6 col-lg-6" data-aos="fade-right">
					<div class="offer-content d-flex align-items-center gap-2" data-aos="fade-right">
						<div class="offer-content-img">
							<img src="<?php echo get_template_directory_uri(); ?>/img/trade-sm.avif" alt="trade-sm">
						</div>
						<div class="offer-heading">
							<h2 class="">Got Questions</h2>
						</div>
					</div>

					<div class="mb-0 portfolio-para" data-aos="fade-up" data-aos-delay="100">
						<p>Find quick answer to common queries about our corrugated packaging solution,<br> production process and delivery.</p>
					</div>

					<div class="question-img" data-aos="zoom-in" data-aos-delay="200">
						<img src="<?php echo get_template_directory_uri(); ?>/img/wideangle-image-of-corrugated-cartons-stacked-neat__95391.avif" alt="wideangle-img">
					</div>

					<!-- another-row -->
					<div class="question-more-img">
						<div class="row g-3">
							<div class="col-12 col-md-6 col-lg-6" data-aos="zoom-in" data-aos-delay="300">
								<div class="question-img">
									<img src="<?php echo get_template_directory_uri(); ?>/img/shipping-container-is-being-loaded-with-brown-co__95392.avif" alt="shipping-img">
								</div>
							</div>

							<div class="col-12 col-md-6 col-lg-6" data-aos="zoom-in" data-aos-delay="400">
								<div class="question-img">
									<img src="<?php echo get_template_directory_uri(); ?>/img/brown-corrugated-cartons-are-being-loaded-into-a-s__95393.avif" alt="brown-img">
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- right section -->
				<div class="col-12 col-md-6 col-lg-6" data-aos="fade-left">
					<div class="question-tab">
						<div class="accordion" id="accordionPanelsStayOpenExample">

							<!-- 1 -->
							<div class="accordion-item" data-aos="fade-up">
								<h2 class="accordion-header" id="headingOne">
									<button class="accordion-button" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										What types of corrugated boxes do you manufacture?
									</button>
								</h2>
								<div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne">
									<div class="accordion-body">
										<p>We manufacture 3 Ply, 5 Ply, 7 Ply and heavy-duty multi-ply corrugated boxes, including printed and fully customized packaging solutions.</p>
									</div>
								</div>
							</div>

							<!-- 2 -->
							<div class="accordion-item" data-aos="fade-up" data-aos-delay="100">
								<h2 class="accordion-header" id="headingTwo">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
										Can you customize box size and printing?
									</button>
								</h2>
								<div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo">
									<div class="accordion-body">
										<p>Yes, we provide fully customized sizes, designs, and printing according to customer requirements.</p>
									</div>
								</div>
							</div>

							<!-- 3 -->
							<div class="accordion-item" data-aos="fade-up" data-aos-delay="200">
								<h2 class="accordion-header" id="headingThree">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
										What is your minimum order quantity?
									</button>
								</h2>
								<div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree">
									<div class="accordion-body">
										<p>The minimum order quantity depends on box size and design. Please contact us for details.</p>
									</div>
								</div>
							</div>

							<!-- 4 -->
							<div class="accordion-item" data-aos="fade-up" data-aos-delay="300">
								<h2 class="accordion-header" id="headingFour">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
										Do you provide export-quality packaging?
									</button>
								</h2>
								<div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour">
									<div class="accordion-body">
										<p>Yes, we manufacture export-quality corrugated boxes that meet international packaging standards.</p>
									</div>
								</div>
							</div>

							<!-- 5 -->
							<div class="accordion-item" data-aos="fade-up" data-aos-delay="400">
								<h2 class="accordion-header" id="headingFive">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
										What is your delivery timeline?
									</button>
								</h2>
								<div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive">
									<div class="accordion-body">
										<p>Delivery usually takes 5–10 working days depending on order quantity and customization.</p>
									</div>
								</div>
							</div>

							<!-- 6 -->
							<div class="accordion-item" data-aos="fade-up" data-aos-delay="500">
								<h2 class="accordion-header" id="headingSix">
									<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
										data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
										How can I request a quotation?
									</button>
								</h2>
								<div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix">
									<div class="accordion-body">
										<p>You can request a quotation by contacting us via phone, email, or through our website contact form.</p>
									</div>
								</div>
							</div>

						</div>
					</div>

					<!-- button -->
					<div class="accordin-btn" data-aos="zoom-in" data-aos-delay="600">
						<h2>Need More Information?</h2>
						<div class="accordin-btn-info d-flex align-items-center gap-3">
							<div class="btn-accordin">
								<a href="#">Contact Us</a>
							</div>
							<div class="btn-accordin-second">
								<a href="#">Contact Us <i class="fa-solid fa-arrow-right me-2"></i></a>
							</div>
						</div>
					</div>

				</div>

			</div>
		</div>
	</div>
</section>

<!-- QUESTION SECTION END -->

<!-- SOLUTION SECTION START -->
<section class="solution-main" data-aos="fade-up">
	<div class="container-section">
		<div class="row align-items-center justify-content-center">

			<div class="col-12 col-md-8 col-lg-9" data-aos="fade-right">
				<div class="solution-content">
					<h5 data-aos="fade-up" data-aos-delay="100">Looking for Reliable Packaging Solutions?</h5>
					<h2 data-aos="fade-up" data-aos-delay="200">
						Build Stronger Packaging for Your Business with
						SM Packaging
					</h2>
				</div>
			</div>

			<div class="col-12 col-md-4 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
				<div class="solution-btn text-end">
					<span>
						<i class="fa-solid fa-file-alt me-2 fs-4"></i>
						<a class="text-decoration-none text-white" type="submit">Get a quote</a>
					</span>
				</div>
			</div>

		</div>
	</div>
</section>
<!-- SOLUTION SECTION END -->

<!-- BLOG SECTION START -->
<section class="blog-main" data-aos="fade-up">
	<div class="container-section">

		<div class="blog-title text-center" data-aos="fade-up">
			<h5>| Blog</h5>
		</div>

		<div class="text-center heading-blog" data-aos="fade-up" data-aos-delay="100">
			<h2>Packaging Insights & Industry Updates</h2>
			<p>Stay updated with the latest trends, best practices and innovations<br>
				in corrugated packaging and manufacturing.</p>
		</div>

		<div class="blog-content">
			<div class="row align-items-center g-4">

				<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
					<div class="blog-card">
						<div class="card shadow">
							<div class="blog-img">
								<img src="<?php echo get_template_directory_uri(); ?>/img/closeup-professional-photograph-of-different-ply-c__95395.avif" class="card-img-top" alt="closeup">
							</div>

							<div class="blog-content-info">
								<div class="blog-user-main d-flex align-items-center justify-content-between">
									<div class="blog-card-user">
										<span><i class="fa-regular fa-user ms-3"></i> sm packing</span>
									</div>

									<div class="blog-card-user">
										<h6>March 21 2023</h6>
									</div>
								</div>

								<div class="card-body">
									<h5 class="card-title">How To Choose The Right Ply For Your Corrugated Boxes</h5>
									<p>Delve into the challenges of last-mile delivery
										How to Choose the Right Ply for Your..</p>

									<div class="blog-card-btn">
										<a href="#" class="text-decoration-none">Read More<i class="fa-solid fa-arrow-right me-2"></i></a>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

				<!-- card-2 -->
				<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
					<div class="blog-card">
						<div class="card shadow">
							<div class="blog-img">
								<img src="<?php echo get_template_directory_uri(); ?>/img/exportready-corrugated-cartons-stacked-on-pallets-__95396.avif" class="card-img-top" alt="exportready">
							</div>

							<div class="blog-content-info">
								<div class="blog-user-main d-flex align-items-center justify-content-between">
									<div class="blog-card-user">
										<span><i class="fa-regular fa-user ms-3"></i> sm packing</span>
									</div>

									<div class="blog-card-user">
										<h6>March 21 2024</h6>
									</div>
								</div>

								<div class="card-body">
									<h5 class="card-title">Why Quality Corrugated Packaging Matters For Exports</h5>
									<p>Discover how heavy-duty multi-ply cartons protect goods during long-dist..</p>

									<div class="blog-card-btn">
										<a href="#" class="text-decoration-none">Read More<i class="fa-solid fa-arrow-right me-2"></i></a>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

				<!-- card-3 -->
				<div class="col-12 col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="400">
					<div class="blog-card">
						<div class="card shadow">
							<div class="blog-img">
								<img src="<?php echo get_template_directory_uri(); ?>/img/printed-corrugated-boxes-with-custom-branding.avif" class="card-img-top" alt="corrugated">
							</div>

							<div class="blog-content-info">
								<div class="blog-user-main d-flex align-items-center justify-content-between">
									<div class="blog-card-user">
										<span><i class="fa-regular fa-user ms-3"></i> sm packing</span>
									</div>

									<div class="blog-card-user">
										<h6>March 21 2025</h6>
									</div>
								</div>

								<div class="card-body">
									<h5 class="card-title">Benefits Of Customized Printed Corrugated Boxes</h5>
									<p>Learn how branded and customized cartons enhance product visibility while maintai..</p>

									<div class="blog-card-btn">
										<a href="#" class="text-decoration-none">Read More<i class="fa-solid fa-arrow-right me-2"></i></a>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>

			</div>
		</div>

	</div>
</section>
<!-- BLOG SECTION END -->

<!-- MAP SECTION START -->
<!-- MAP SECTION START -->
<section class="map-main" data-aos="fade-up">
	<div class="container-section">
		<div class="map-info" data-aos="zoom-in" data-aos-delay="100">
			<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501850.5812007682!2d72.76853261716379!3d31.004623755381242!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x391964aa569e7355%3A0x8fbd263103a38861!2sPunjab!5e0!3m2!1sen!2sin!4v1773142693192!5m2!1sen!2sin"
				width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<!-- MAP SECTION END -->
<?php get_footer(); ?>