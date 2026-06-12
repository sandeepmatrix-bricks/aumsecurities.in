@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Open Account
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Open Account</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="discription">
        <div class="container">
            
            <h1>
                Open Account
            </h1><br>
                    
            <p style="text-align:center;">“Empower your investment journey with a <b>Demat account online</b> from AUM Securities – your financial growth is just a tap away.”  </p>
        </div>
    </section>
    
    <section class="open-account">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="open-account-info">
                        <h2 class="wow fadeInUp animated">How to Open a Demat Account?</h2>
                        <!--<p>
                            A Demat account helps you to store all your bonds, shares, and other financial securities electronically. That’s why opening a Demat account is a primary step to start your trading career and keep track of all your investment in the share market.
                        </p>
                        <p>
                            AUM Securities offers you to open a Demat account online within minutes. Here are the descriptive steps on how to open a Demat Account and what you need to remember when you are in the process.
                        </p>-->
                        <p>
                            Step-by-Step Procedure to Open a Trading/Demat Account with AUM Securities
                        </p>
                        <ul class="accordion-box">
                            <li class="accordion block active-block">
                                <div class="acc-btn active">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>01</span>
                                    <h4>Visit the Website</h4>
                                </div>
                                <div class="acc-content current">
                                    <div class="text">
                                        <p>
                                            Navigate to the official website: <a href="https://aumsecurities.in" target="_blank">www.aumsecurities.in.</a>
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>02</span>
                                    <h4>Initiate Account Opening</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>
                                            Click on the "Open a Trading and Demat Account" option.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>03</span>
                                    <h4>Enter Personal Details</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Provide the following information:
                                        </p>
                                        <ul class="list-type1">
                                            <li><i class="fa-solid fa-check"></i>Mobile Number</li>
                                            <li><i class="fa-solid fa-check"></i>Email ID</li>
                                            <li><i class="fa-solid fa-check"></i>Full Name</li>
                                            <li><i class="fa-solid fa-check"></i>Date of Birth</li>
                                            <li><i class="fa-solid fa-check"></i>PAN Number</li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>04</span>
                                    <h4>Submit Bank Details</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Enter your bank account details, including the IFSC code.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>05</span>
                                    <h4>Authenticate with Aadhar</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Enter your Aadhar number and authenticate through DIGI locker.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>06</span>
                                    <h4>Update Profile Information</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Fill in your profile details:
                                        </p>
                                        <ul class="list-type1">
                                            <li><i class="fa-solid fa-check"></i>Marital Status</li>
                                            <li><i class="fa-solid fa-check"></i>Occupation</li>
                                            <li><i class="fa-solid fa-check"></i>Annual Income</li>
                                            <li><i class="fa-solid fa-check"></i>Educational Qualification</li>
                                            <li><i class="fa-solid fa-check"></i>Father's Name</li>
                                            <li><i class="fa-solid fa-check"></i>Mother's Name</li>
                                            <li><i class="fa-solid fa-check"></i>Nominee Information</li>
                                            <li><i class="fa-solid fa-check"></i>Upload a copy of your PAN card and signature</li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>07</span>
                                    <h4>Select Trading Segments</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Choose the segments you wish to trade in.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>08</span>
                                    <h4>Upload a Selfie</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Take and upload a clear selfie to complete the In-Person Verification (IPV).
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>09</span>
                                    <h4>Generate PDF</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Generate the PDF file of your application.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>10</span>
                                    <h4>Upload Signature</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Upload your signature for verification.
                                        </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <span>11</span>
                                    <h4>E-Sign the Application</h4>
                                </div>
                                <div class="acc-content" style="">
                                    <div class="text">
                                        <p>
                                            Complete the e-signature process to finalise your application.
                                        </p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="banner-form">
						<h3>Maximise Your Returns with <span>Zero Brokerage*</span></h3>
						<h5>Get started</h5>
						<form action="{{ route('send_account_enquiry') }}" method="post">
						    @csrf
							<div class="row clearfix">
								<div class="col-lg-12 col-md-12 col-sm-12 left-column">
									<div class="left-content">
										<div class="form-group">
											<input type="text" placeholder="Mobile Number*" name="mobile_no" oninput="validate_mobile_number(this);" required>
										</div>
										<!--<div class="form-group">
											<input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
										</div>-->
									</div>
								</div>
							</div>
							<!--<div class="check-box">-->
							<!--	<input class="check" type="checkbox" id="checkbox1" checked>-->
							<!--	<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>-->
							<!--</div>-->
							<div class="message-btn">
								<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An Account</span></button>
							</div>
						</form>
					</div>
                </div>
            </div>
        </div>
    </section>
    <section class="platform-style-two plat-two alternat-2">
        <div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-42.png')}});"></div>
        <div class="container">
            <h2 class="wow fadeInUp animated">Why Choose AUM Securities?</h2>
            <p>
                Each one of us wishes to reap maximum benefits from the investments we make. But taking the right investment decision is what matters the most. At AUM Securities, our experience and expertise over the years can help you gain with investment you make. We believe in creating valuable relationships and providing unparalleled financial services.
            </p>
            <p>
                The AUM Securities Group is recognized as a renowned retail broking house in India, providing an array of financial products and services. Our retail and institutional clients have access to products such as equities, derivatives, commodities, IPOs, insurance, depository services, currency derivatives.
            </p>
        
            <p>
                If you're a beginner or a seasoned trader, our smooth and hassle-free digital process helps you open a trading account and Demat account in just a few steps at your fingertips. With AUM Securities, enjoy a secure platform, expert support, and a range of investment options designed to suit every investor. 
            </p>
            
            <p>
                We aim to work together with integrity and make our customers feel valued
            </p>
            
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <h4><img src="{{asset('public/frontend/images/icons/check-mark.png')}}" alt="">Single Screen With Multi-Segment Trading Platform</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <h4><img src="{{asset('public/frontend/images/icons/check-mark.png')}}" alt="">4,000+ Companies Financial Data</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <h4><img src="{{asset('public/frontend/images/icons/check-mark.png')}}" alt="">Easy Access of Investments Tracker</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <h4><img src="{{asset('public/frontend/images/icons/check-mark.png')}}" alt="">Daily Reports On Equities</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <section class="equity-section py-4">
        <div class="container">

            <h2 class="equity-title text-center mb-4">What is a Demat Account?</h2>
        
            <p class="equity-text">
                A <b>Demat account</b>, short for <b>dematerialised account</b>, is an electronic account that allows investors to hold and manage shares and other securities in digital form. It eliminates the need for physical share certificates, making investing and online trading safer, faster, and more convenient.  
                <br><br>
                With a <b>Demat account online</b>, buying, selling, and transferring securities becomes seamless. It is an essential requirement for anyone looking to participate in stock market trading or long-term investing. 
                <br><br>
                To begin your journey, you can easily <b>open a Demat account online</b> with a registered stockbroker like AUM Securities and link it with a <b>trading account</b> for complete access to the market. 
            </p>
            
            
            <h2 class="equity-title text-center mb-4">Advantages of a Demat Account</h2>
        
            <p class="equity-text">
                A <b>Demat account</b>, offers numerous advantages that simplify investing and trading in the stock market: 
            </p>
            
            <p class="custom-bullet">Securely store your investments in electronic format, reducing the risk of loss or theft. </p>
            <p class="custom-bullet">Convenient and real-time <b>Demat account balance checks</b> through web or mobile platforms. </p>
            <p class="custom-bullet">Quick settlements of trades and access to corporate actions like dividends or bonus shares. </p>
            <p class="custom-bullet">Allows easy linking with a <b>stock brokerage account</b> or <b>online trading account</b> for faster transactions. </p>
            <p class="custom-bullet">Facilitates smooth and paperless <b>trading account opening</b> and maintenance. </p>
            <p class="custom-bullet">Makes portfolio tracking, analysis, and diversification easier for both experienced traders and <b>beginners.</b> </p><br>

            <p class="equity-text">
                These <b>Demat account benefits</b>, apply whether you're trading actively or holding long-term investments.
            </p>
            
        
   
            <h2 class="equity-title text-center mt-4">Terms of a Demat Account</h2><br>
            
            <p class="equity-text">
              Before opening a <b>Demat account online</b>, it's important to understand the basic terms and conditions: 
            </p>
        
            <p class="custom-bullet"><b>Account Maintenance Charges (AMC):</b> Periodic charges for maintaining the Demat account. </p>
            <p class="custom-bullet"><b>Demat Account Login Credentials:</b> Secure login details are provided to access your holdings online. </p>
            <p class="custom-bullet"><b>Trading Account Linking:</b>A <b>Demat account</b> must be linked to a <b>trading account</b> to buy or sell securities. </p>
            <p class="custom-bullet"><b>Power of Attorney (PoA):</b> In some cases, PoA is required for brokers to debit securities on your behalf. </p>
            <p class="custom-bullet"><b>KYC Compliance:</b> PAN, Aadhaar, and bank account details are mandatory for identity verification. </p><br>


            <p class="equity-text">
                AUM Securities ensures these terms are clearly explained during the <b>trading account opening</b> process to make it easy for investors.
            </p>
            
            
            <h2 class="equity-title text-center mt-4">Who Can Open a Demat Account?</h2><br>
            
            <p class="equity-text">
              Anyone interested in investing in the Indian stock market can <b>open a Demat account</b>, including:  
            </p>
            
            <h4 class="equity-subtitle custom-bullet-heading mt-4">Resident Individuals</h4>
            <p>Indian citizens above the age of 18 with valid KYC documents.</p>
    
            <h4 class="equity-subtitle custom-bullet-heading mt-4">Minors</h4>
            <p>A Demat account can be opened in a minor’s name under the guardianship of a parent or guardian.</p>
    
            <h4 class="equity-subtitle custom-bullet-heading mt-4">NRIs (Non-Resident Indians)</h4>
            <p>NRIs can open a <b>Demat account for NRIs</b> with specific regulations, usually via NRE or NRO accounts under the Portfolio Investment Scheme (PIS). </p>
    
            <h4 class="equity-subtitle custom-bullet-heading mt-4">Corporate Entities</h4>
            <p>Companies can also hold securities in a Demat account registered under their business name. </p>

            <p class="equity-text mt-3">
                To get started, users can <b>open trading account online</b> and complete the steps to <b>open a Demat account</b> with proper documentation. 
            </p>
            
            
            <h2 class="equity-title text-center mt-4">Demat Account Portability</h2><br>
            
            <p class="equity-text">
              Want to switch brokers without selling your holdings? <b>Demat account portability</b> allows you to transfer your existing holdings to a new <b>Demat account</b> with another provider. 
            </p>
        
            <h3 class="equity-subtitle mt-4"> How to Transfer a Demat Account:</h3>
            <p class="custom-bullet">Initiate a transfer request through your current Depository Participant (DP).</p>
            <p class="custom-bullet">Submit a Client Master Report (CMR) of the new broker. </p>
            <p class="custom-bullet">Verify and approve the transfer digitally or through Delivery Instruction Slip (DIS). </p><br>


            <p class="equity-text">
                AUM Securities ensures these terms are clearly explained during the <b>trading account opening</b> process to make it easy for investors.
            </p>
            
            
            
            <h2 class="equity-title text-center mt-4">Demat Account for Beginners</h2><br>
            
            <p class="equity-text">
                For new investors, opening a <b>brokerage account for beginners</b> might feel overwhelming — but it doesn't have to be. 
                <br><br>
                AUM Securities makes it easy for beginners to <b>open a Demat account online</b> with guided steps, minimal paperwork, and beginner-friendly tools. As part of the <b>best trading account in India</b>, beginners get access to learning resources, portfolio tips, and reliable customer support. 
                <br><br>
                With features like a simple interface, <b>Demat account balance check</b>, and mobile access, even first-time users can navigate the market confidently. 
            </p>
            
          </div>
    </section>
    
    
    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">Investment options Available </h2>
            
            <p class="equity-text">
                We offer a broad spectrum of investment avenues for your financial growth:  
            </p>
            
            <div class="equi-row">
                <div class="row">
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/12953772_Jan-Business_report_1.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Stocks</h4>
    						</div>
    						<div class="text-box">
    							<p>Invest in shares of top companies.</p>
    						</div>
    					</div>
    				</div>
    			</div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/20289214_6269571.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Mutual Funds</h4>
    						</div>
    						<div class="text-box">
    							<p>Diversify your portfolio easily.</p>
    						</div>
    					</div>
    				</div>
    			    </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/8945193_4042847.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>ETFs</h4>
    						</div>
    						<div class="text-box">
    							<p>Trade index funds like stocks.</p>
    						</div>
    					</div>
    				</div>
    			</div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/8845720_4016345.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>IPOs</h4>
    						</div>
    						<div class="text-box">
    							<p>Apply for upcoming IPOs quickly.</p>
    						</div>
    					</div>
    				</div>
    			    </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/10782761_19197296.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Bonds & Debentures</h4>
    						</div>
    						<div class="text-box">
    							<p>Fixed-income investment options.</p>
    						</div>
    					</div>
    				</div>
    			</div>
                        </div>
                    </div>
                    
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/5544613_54953.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Currency & Commodity</h4>
    						</div>
    						<div class="text-box">
    							<p>Explore additional trading segments.</p>
    						</div>
    					</div>
    				</div>
    			    </div>
                        </div>
                    </div>
                    
                </div>
                
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-6">
                        <div class="equi-col-main">
                            <div class="row align-items-center investguru-details clearfix">
    				    <div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="https://aumsecurities.in/public/frontend/images/investguru/12953779_Jan-Business_team_3.jpg" class="investguru-img" alt=""></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Derivatives</h4>
    						</div>
    						<div class="text-box">
    							<p>Trade in futures and options.</p>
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
    
    <section class="fo-workflow-sec py-5" style="background-color:#cbe0f4;">
      <div class="container">
        <h2 class="text-center mb-5" style="font-size:28px; font-weight:700; background:linear-gradient(90deg,#1C6A9D 0%,#7A356B 98%); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
          How to open a Demat account online 
        </h2>
    
        <div class="timeline-horizontal d-flex flex-wrap justify-content-between align-items-start">
    
          <!-- Step 1 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-user-plus"></i>
            </div>
            <h5>Step 1</h5>
            <p><b>Visit Our Website</b> – Click on the <b>“Open Demat Account”</b> button. </p>
          </div>
    
          <!-- Step 2 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-id-card"></i>
            </div>
            <h5>Step 2</h5>
            <p><b>Fill in Basic Details</b> – Provide your name, mobile number, email, and PAN.</p>
          </div>
    
          <!-- Step 3 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-coins"></i>
            </div>
            <h5>Step 3</h5>
            <p><b>Upload Documents</b> – Submit your KYC documents digitally. </p>
          </div>
    
          <!-- Step 4 -->
          <div class="timeline-step text-center">
            <div class="step-icon mx-auto mb-3">
              <i class="fas fa-lightbulb"></i>
            </div>
            <h5>Step 4</h5>
            <p><b>E-Sign & Verification</b> – Complete verification via Aadhaar e-sign. </p>
          </div>
    
        <p class="mt-5">Once verified, you’ll receive your <b>Demat account login</b> credentials to start investing instantly.  </p>
    
        </div>
      </div>
    </section>


    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">Benefits of Opening a Demat account with AUM securities</h2>
        
            
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Quick and Hassle-Free Online Process</h3>
            <p>With AUM Securities, you can <b>open a Demat account online</b> in just a few steps. The entire <b>trading account opening</b> process is digital, making it fast, paperless, and convenient for both beginners and experienced investors. </p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">All-in-One Investment Access </h3>
            <p>From equity and mutual funds to IPOs, bonds, and derivatives, your <b>Demat and trading account</b> gives you access to a wide range of investment options on a single platform</p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">Easy Demat Account Balance Check </h3>
            <p>Stay updated on your portfolio performance with real-time access. The platform allows you to securely <b>log in to your Demat account</b> and check your holdings, transactions, and balances anytime. </p>
    
            <h3 class="equity-subtitle custom-bullet-heading mt-4">User-Friendly for Beginners</h3>
            <p>AUM Securities is ideal for those new to the stock market. It offers a simple interface, guidance, and reliable tools, making it one of the best choices for a <b>brokerage account for beginners. </b></p>

            <h3 class="equity-subtitle custom-bullet-heading mt-4">Trusted and SEBI-Registered Broker</h3>
            <p>AUM Securities provides a secure, regulated environment for trading. It offers one of the <b>best trading accounts in India</b>, backed by compliance, transparency, and dedicated customer support. </p>


            
          </div>
    </section>

 <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

              <div class="accordion-item">
    <h2 class="accordion-header" id="headingOne2">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne2" aria-expanded="true" aria-controls="collapseOne2">
            How can I open a Demat and trading account online with AUM Securities? 
        </button>
    </h2>
    <div id="collapseOne2" class="accordion-collapse collapse show" aria-labelledby="headingOne2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>Opening a demat or a trading account with AUM Securities is completely digital and hassle-free.  </p>
            <br>
            <p class="custom-bullet">Visit the AUM Securities website and click on Open Demat Account.  </p>
            <p class="custom-bullet">Fill in your basic details like PAN, Aadhaar, email, and mobile number.</p>
            <p class="custom-bullet">Upload KYC documents, complete in-person verification (IPV), and e-sign digitally.</p>
            <p class="custom-bullet">Once verified, you'll receive your demat account login credentials to start trading.</p>
            <p>With AUM Securities, your open demat account online and open trading account online processes are streamlined and beginner friendly.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingTwo2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">
            Is it possible to check my Demat account balance online?
        </button>
    </h2>
    <div id="collapseTwo2" class="accordion-collapse collapse" aria-labelledby="headingTwo2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>Yes, checking your demat account balance online is easy and it can be done any time through AUM Securities.</p>
            <br>
            <p class="custom-bullet">Log in to your demat account login on AUM’s web or mobile platform.</p>
            <p class="custom-bullet">View your current holdings under the ‘Portfolio’ or ‘Holdings’ tab.</p>
            <p class="custom-bullet">You can also track your securities via CDSL or NSDL's online portals using your BO ID.</p>
            <p class="custom-bullet">Periodic statements are sent to your registered email for easy tracking.</p>
            <p>AUM Securities ensures that your demat account balance check is secure, transparent, and always accessible.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingThree2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree2" aria-expanded="false" aria-controls="collapseThree2">
            How do I open a trading account in India if I’m an NRI?
        </button>
    </h2>
    <div id="collapseThree2" class="accordion-collapse collapse" aria-labelledby="headingThree2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>NRIs can open a trading account in India through AUM Securities by following specific regulatory steps.</p>
            <br>
            <p class="custom-bullet">You’ll need an NRE/NRO bank account and permission under the RBI’s Portfolio Investment Scheme (PIS).</p>
            <p class="custom-bullet">Submit documents like your passport, visa, overseas address proof, and PAN.</p>
            <p class="custom-bullet">AUM Securities assists in linking your NRI bank account with your stock brokerage account.</p>
            <p>AUM Securities makes demat account for NRIs and trading account openings simple, compliant, and fully supported.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingFour2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour2" aria-expanded="false" aria-controls="collapseFour2">
            Can I open a Demat account without a PAN card?
        </button>
    </h2>
    <div id="collapseFour2" class="accordion-collapse collapse" aria-labelledby="headingFour2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>No, a PAN card is mandatory to open a demat account in India as per SEBI regulations.</p>
            <br>
            <p class="custom-bullet">PAN helps verify your identity and financial transactions for tax compliance.</p>
            <p class="custom-bullet">Without a valid PAN, your application will be rejected by any broker or depository.</p>
            <p class="custom-bullet">If your PAN is under processing, you must wait until it's issued before applying.</p>
            <p>AUM Securities cannot proceed with demat account online opening without your PAN.</p>
            <p>To proceed with your open demat account online, ensure your PAN is ready and linked to your Aadhaar.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingFive2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive2" aria-expanded="false" aria-controls="collapseFive2">
            What is the difference between an online trading account and a traditional brokerage account?
        </button>
    </h2>
    <div id="collapseFive2" class="accordion-collapse collapse" aria-labelledby="headingFive2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>The key difference lies in how you execute both:</p>
            <br>
            <p class="custom-bullet">An online trading account allows you to buy/sell stocks digitally using apps or websites.</p>
            <p class="custom-bullet">A traditional stock brokerage account may require phone calls, manual slips, or physical presence.</p>
            <p class="custom-bullet">Online accounts are faster, paperless, and ideal for real-time trading and investing.</p>
            <p class="custom-bullet">Traditional setups may involve higher charges and slower execution speeds.</p>
            <p>With AUM Securities, your online trading account provides ease, control and speed while staying safe and affordable.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingSix2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix2" aria-expanded="false" aria-controls="collapseSix2">
            Can I open multiple Demat accounts under one name?
        </button>
    </h2>
    <div id="collapseSix2" class="accordion-collapse collapse" aria-labelledby="headingSix2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>Yes, you can hold multiple demat accounts in your name, even with the same PAN card.</p>
            <br>
            <p class="custom-bullet">You can open accounts with different brokers like AUM Securities for varied investment strategies.</p>
            <p class="custom-bullet">Each account must be opened separately and will have a unique Client ID.</p>
            <p class="custom-bullet">PAN remains the primary identifier across all accounts.</p>
            <p class="custom-bullet">However, managing multiple brokerage account for beginners might require some care.</p>
            <p>AUM Securities helps you manage your demat account online efficiently — whether it's your first or one of many.</p>
        </div>
    </div>
</div>

<div class="accordion-item">
    <h2 class="accordion-header" id="headingSeven2">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven2" aria-expanded="false" aria-controls="collapseSeven2">
            How secure is my personal data when I open a Demat account online?
        </button>
    </h2>
    <div id="collapseSeven2" class="accordion-collapse collapse" aria-labelledby="headingSeven2" data-bs-parent="#riskFaqs">
        <div class="accordion-body">
            <p>Your data privacy and account security are top priorities when you open a demat account with AUM Securities.</p>
            <br>
            <p class="custom-bullet">All information is encrypted and securely transmitted through verified platforms.</p>
            <p class="custom-bullet">KYC documents and signatures are protected using secure cloud infrastructure.</p>
            <p class="custom-bullet">AUM follows SEBI guidelines and uses multi-level authentication for logins.</p>
            <p class="custom-bullet">Personal data is never shared or used without your consent.</p>
            <p>When you choose AUM Securities for your demat account online, you choose a platform that puts security first.</p>
        </div>
    </div>
</div>

	    </div>
	    </div>
    </section>


    <!--<section class="awards-section">-->
    <!--    <div class="container">-->
    <!--        <div class="sec-title mr-0">-->
    <!--            <h2>We're Proud of Our <span>Awards</span></h2>-->
    <!--        </div>-->
    <!--        <div class="three-item-carousel owl-carousel owl-theme">-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Global Forex <br />Broker of the Year</h3>-->
    <!--                    <p>Global Forex Awards <br />Mar, 2021</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Most Transparent <br />FX Broker</h3>-->
    <!--                    <p>The Forex Expo USA <br />Dec, 2018</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Best Forex Rewards <br />Program</h3>-->
    <!--                    <p>Global Forex Awards <br />Jun, 2016</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Global Forex <br />Broker of the Year</h3>-->
    <!--                    <p>Global Forex Awards <br />Mar, 2021</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Most Transparent <br />FX Broker</h3>-->
    <!--                    <p>The Forex Expo USA <br />Dec, 2018</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Best Forex Rewards <br />Program</h3>-->
    <!--                    <p>Global Forex Awards <br />Jun, 2016</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Global Forex <br />Broker of the Year</h3>-->
    <!--                    <p>Global Forex Awards <br />Mar, 2021</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Most Transparent <br />FX Broker</h3>-->
    <!--                    <p>The Forex Expo USA <br />Dec, 2018</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--            <div class="awards-block-one">-->
    <!--                <div class="inner-box">-->
    <!--                    <div class="shape" style="background-image: url({{asset('public/frontend/images/shape/shape-21.png')}});"></div>-->
    <!--                    <div class="icon-box"><img src="{{asset('public/frontend/images/icons/medal.png')}}" alt=""></div>-->
    <!--                    <h3>Best Forex Rewards <br />Program</h3>-->
    <!--                    <p>Global Forex Awards <br />Jun, 2016</p>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
@endsection