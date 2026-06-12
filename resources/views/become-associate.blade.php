@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Become an Associate
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Become an Associate</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
 <!-- ebook-section -->
 <!-- about-style-two -->
        <section class="about-style-two banner-hero-become contact-section alternat-2">
            <div class="container">
                <div class="row align-items-center clearfix">
                    <div class="col-lg-7 col-md-12 col-sm-12">
                        <div class="content-box">
                            <div class="sec-title">
                                <h2>Join as an Associate Partner </h2>
                                <h4>Unlock the earning potential of <span>₹1 lakh/month</span> and beyond with exclusive benefits and a wealth of opportunities!</h4>
                            </div>
                            <p>Are you considering a rewarding career in the stockbroking industry? At AUM Securities, we’re offering you the chance to step into a dynamic and fulfilling role as an Associate Partner. Formerly referred to as Sub-brokers, Associate Partners bridge the gap between cutting-edge financial solutions and clients seeking expert guidance. This is your opportunity to grow, learn, and achieve financial independence while partnering with one of the most trusted names in the industry. </p>
                        </div>
                    </div>
                     <div class="col-lg-5 col-md-12 col-sm-12 content-column">
                         <form method="post" action="sendemail.php" id="contact-form" novalidate="novalidate"> 
                         <div class="left-content">
                                <div class="form-group">
                                    <input type="text" name="username" placeholder="Your Name" required="" aria-required="true">
                                </div>
                                <div class="form-group">
                                    <input type="email" name="email" placeholder="Email Address" required="" aria-required="true">
                                </div>
                                <div class="form-group">
                                    <input type="text" name="phone" placeholder="Phone" required="" aria-required="true">
                                    
                                </div>
                                <div class="form-group">
                                    <input type="text" name="subject" placeholder="Subject" required="" aria-required="true">
                                </div>
<div class="form-group">
                                    <input type="text" name="City" placeholder="City" required="" aria-required="true">
                                </div>
                            </div>
                                                            <div class="check-box">
                        <input class="check" type="checkbox" id="checkbox1">
                        <label for="checkbox1">Agree to our private policies &amp; Conditions.</label>
                    </div>
                    <div class="message-btn">
                        <button type="submit" class="theme-btn btn-three" name="submit-form"><span>Submit</span></button>
                    </div>
                            </form>
                         </div>
                </div>
            </div>
        </section>
        <!-- about-style-two end -->
  <!-- markets-style-two -->
        <section class="markets-style-two">
            <div class="container">
                <div class="inner-container">
                    <div class="row align-items-center clearfix">
                        <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                            <div class="content-box">
                                <div class="sec-title light">
                                    <h2>What is an Associate Partner? </h2>
                                </div>
                                <div class="text-box">
                                    <p>An Associate Partner plays a key role in connecting clients with the financial services offered by AUM Securities. Acting as a trusted advisor and intermediary, you’ll guide clients through various investment opportunities, build long-term relationships, and contribute to their financial success. This role is perfect for those who have an entrepreneurial mindset and a passion for helping others achieve their goals. </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                            <figure class="image-box"><img src="https://mbihosting.in/aumsecurities_live/public/frontend/images/Agreement.png" alt=""></figure>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- markets-style-two end -->
        <section class="ebook-section role-res">
            <div class="container">
                <div class="row align-items-center clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 image-column">
                        <div class="image-box">
                            <!--<div class="image-shape" style="background-image: url(https://mbihosting.in/aumsecurities_live/public/frontend/images/aum-shape.png);"></div>-->
                            <figure class="image"><img src="https://mbihosting.in/aumsecurities_live/public/frontend/images/Business-deal-pana.png" alt=""></figure>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title">
                                <h2>Roles and Responsibilities </h2>
                            </div>
                            <ul class="list-item clearfix">
                                <li>Identifying and building strategic partnerships to grow the client base. </li>
                                <li>Collaborating with the broking company to design customised solutions for high-net-worth clients. </li>
                                <li>Guiding clients on investment opportunities across diverse asset classes. </li>
                                <li>Monitoring the performance of client portfolios and offering periodic reviews. </li>
                                <li>Ensuring adherence to compliance norms and maintaining the brand’s reputation. </li>
                                <li>Staying updated with market trends and regulatory changes to provide informed advice. </li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="pricing-section pt-sec">
            <div class="container">
                <div class="sec-title">
                                <h2>Key Differences Between Authorised Person and Stockbroker </h2>
                                <p><b>Note:</b> The term “Sub-broker” is no longer officially used. Any reference to Sub-brokers is actually a reference to “Authorised Persons” (formerly known as Sub-brokers). </p>
                            </div>
                            <table class="pricing-table">
                                    <thead class="table-header">
                                        <tr>
                                            <th>Aspect </th>
                                            <th>Authorised Person</th>
                                            <th>Stockbroker </th>
 
                                        </tr>    
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Roles Played</p>
                                                </div>
                                            </td>
                                            <td>
                                                Acts as an intermediary between the client and the stockbroker, ensuring seamless utilisation of services. 
                                            </td>
                                            <td>
                                                Operates independently and can act as a depository participant (DP) with CDSL or NSDL. 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Registration </p>
                                                </div>
                                            </td>
                                            <td>
                                              Registered with the stock exchange and broker, but not SEBI.  
                                            </td>
                                            <td>
                                                Registered with SEBI, the depository, and the exchanges.
                                            </td>
                                        </tr>
                                         <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Revenue Potential</p>
                                                </div>
                                            </td>
                                            <td>
                                              Offers a stable and attractive revenue-sharing model, providing consistent earnings with minimal risk.  
                                            </td>
                                            <td>
                                               Potential for higher revenue but comes with increased operational costs and responsibilities. 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Compliance Support </p>
                                                </div>
                                            </td>
                                            <td>
                                              Lower compliance responsibilities as the stockbroker manages most regulatory obligations, allowing focus on client acquisition and servicing.  
                                            </td>
                                            <td>
                                               Requires comprehensive compliance management, including filings and regulatory adherence. 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Flexibility </p>
                                                </div>
                                            </td>
                                            <td>
                                             Enables a balance between entrepreneurial growth and structured support from the stockbroker.   
                                            </td>
                                            <td>
                                              Operates independently, requiring significant investment in infrastructure and manpower. 
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div class="name-box">
                                                    <p>Business Focus </p>
                                                </div>
                                            </td>
                                            <td>
                                             Ideal for individuals who want to focus on building client relationships and growing their client base.  
                                            </td>
                                            <td>
                                              Demands operational oversight, infrastructure management, and compliance adherence in addition to client servicing. 
                                            </td>
                                        </tr>
                                    </tbody>    
                                </table>
            </div>
        </section>
                <!-- apps-section -->
        <section class="apps-section ben-sec  bg-color-1">
            <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-7.png);"></div>
            <div class="container">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content-box">
                            <div class="sec-title">
                                <h2>Benefits of Becoming an Associate Partner with AUM Securities </h2>
                            </div>
                            <div class="inner-box">
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Brand Association: <span>Leverage the reputation and trust associated with AUM Securities.</span></h3>
                                </div>
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Comprehensive Training: <span>Gain access to industry-leading training and development programmes. </span></h3>
                                </div>
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Advanced Technology: <span>Utilise cutting-edge trading platforms and tools.</span></h3>
                                </div>
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Diverse Product Portfolio: <span>Offer clients a wide range of investment options, including equities, derivatives, mutual funds, and more. </span></h3>
                                </div>
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Dedicated Support: <span>Benefit from operational, marketing, and compliance support.</span></h3>
                                </div>
                                <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Networking Opportunities: <span>Connect with industry leaders and professionals to expand your business.</span></h3>
                                </div>
                                 <div class="single-item">
                                    <div class="icon-box"></div>
                                    <h3>Flexible Work Model: <span>Enjoy the freedom to work independently while leveraging the resources and expertise of AUM Securities.</span></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
            <!-- Our Consultancy Section Start -->
    <div class="our-consultancy">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-12">
                    <!-- Our Consultancy Content Start -->
                    <div class="our-consultancy-content">
                        <!-- Section Title Start -->
                            <div class="sec-title">
                                <h2>How to Become an Associate Partner with AUM Securities </h2>
                            </div>
                        <!-- Section Title End -->

                        <!-- Our Consultancy Box Start -->
                        <div class="our-consultancy-box tab-content" id="myTabContent">
                            <!-- Sidebar Our Consultancy Nav start -->
                            <div class="our-consultancy-nav wow fadeInUp" data-wow-delay="0.4s">
                                <ul class="nav nav-tabs" id="myTab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="apply-tab" data-bs-toggle="tab" data-bs-target="#apply" type="button" role="tab" aria-selected="true">Eligibility Criteria</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="important-tab" data-bs-toggle="tab" data-bs-target="#important" type="button" role="tab" aria-selected="false">Steps to Join</button>
                                    </li>
                                </ul>
                            </div>
                            <!-- Sidebar Our Consultancy Nav End -->

                            <!-- Our Consultancy Item Start -->
                            <div class="consultancy-tab-item tab-pane fade show active" id="apply" role="tabpanel">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <!-- Service Tab Image Start -->
                                        <div class="consultancy-tab-image">
                                            <figure  class="image-anime">
                                                <img src="https://mbihosting.in/aumsecurities_live/public/frontend/images/Checklist-rafiki.png" alt="">
                                            </figure>
                                        </div>
                                        <!-- Service Tab Image End -->
                                    </div>

                                    <div class="col-md-6">
                                        <!-- Service Tab Content Start -->
                                        <div class="consultancy-tab-content">
                                            <div class="sec-title">
				<h3>Eligibility Criteria</h3>
				
			</div>
                                            <ul>
                                                <li>Minimum age of 18 years. </li>
                                                <li>Basic understanding of financial markets and investment products. </li>
                                                <li>Entrepreneurial mindset with a client-centric approach. </li>
                                                <li>No prior experience required; however, a background in finance or sales is an added advantage. </li>
                                            </ul>                                    
                                        </div>
                                        <!-- Service Tab Content End -->
                                    </div>                                    
                                </div>
                            </div>
                            <!-- Our Consultancy Item End -->

                            <!-- Our Consultancy Item Start -->
                            <div class="consultancy-tab-item tab-pane fade" id="important" role="tabpanel">
                                <div class="row align-items-center">
                                    <div class="col-md-6">
                                        <!-- Service Tab Image Start -->
                                        <div class="consultancy-tab-image">
                                            <figure  class="image-anime">
                                                <img src="https://mbihosting.in/aumsecurities_live/public/frontend/images/Team.png" alt="">
                                            </figure>
                                        </div>
                                        <!-- Service Tab Image End -->
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <!-- Service Tab Content Start -->
                                        <div class="consultancy-tab-content">
                                            <div class="sec-title">
				<h3>Steps to Join</h3>
				
			</div>
                                            <ul>
                                                <li><b>Submit an application:</b> Fill out our online form or contact our support team to express your interest. </li>
                                                <li><b>Initial Screening:</b> Our team will review your profile and conduct an initial discussion. </li>
                                                <li><b>Documentation:</b> Provide the necessary documents, including identity proof, address proof, and educational qualifications. </li>
                                                <li><b>Registration:</b> Complete the registration process with the relevant authorities, if applicable. </li>
                                                <li><b>Training and Onboarding:</b> Attend our comprehensive training sessions to understand our products, services, and operational processes. </li>
                                                <li><b>Start Your Journey:</b> Begin acquiring clients and building your business with the full support of AUM Securities. </li>
                                            </ul>                                    
                                        </div>
                                        <!-- Service Tab Content End -->
                                    </div>                                    
                                </div>
                            </div>
                            <!-- Our Consultancy Item End -->

                        </div>
                    </div>
                    <!-- Our Consultancy Content End -->
                </div>
            </div>
        </div>
    </div>
    <section class="platform-section why-choose sec-pad">
		<div class="container">
			<div class="row align-items-center">
				<div class="col-lg-10 col-md-12 col-sm-12 content-column offset-lg-1">
					<div class="content-box text-center">
						<div class="sec-title">
							
							<h2 class="wow fadeInUp"><span>Why Choose AUM Securities? </h2>
						</div>
						<div class="text-box">
							<p>
							At AUM Securities, we’re not just offering you a role—we’re inviting you to be part of a legacy built on trust, innovation, and excellence. As an Associate Partner, you’ll have access to the tools, resources, and support you need to thrive in the dynamic world of stockbroking. Whether you’re just starting out or looking to take your career to the next level, we’re here to help you succeed. 
							</p>
							<p>By partnering with us, you’ll be part of a community that values growth, collaboration, and client success. </p>
						</div>
						
					</div>
				</div>
			</div>
		</div>
	</section>
	        <!-- cta-section -->
        <section class="cta-section cta-sec-1 centred">
            <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-22.png);"></div>
            <div class="container">
                <div class="inner-box">
                    <h2>Ready to Start? </h2>
                    <p>Take the first step towards a fulfilling career in the stock broking industry. </p><p>Contact us today to learn more about becoming an Associate Partner with AUM Securities. </p>
                    <a href="#" class="theme-btn btn-one"><span>Contact Us</span></a>
                </div>
            </div>
        </section>
        <!-- cta-section end -->
    <!-- Our Consultancy Section End -->
        <!-- apps-section end -->
        <!-- ebook-section end -->

@endsection