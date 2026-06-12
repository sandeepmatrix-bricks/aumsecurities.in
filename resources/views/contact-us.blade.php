@extends('layouts.app')
@section('title', 'Contact AUM Securities | Reach Our Investment & Trading Experts')

@section('meta_description', 'Get in touch with AUM Securities for queries on investments, trading accounts, or market insights. Our support team is here to assist you with all your financial needs.')

@section('meta')
    <meta name="description" content="Learn about AUM Securities’ surveillance policy designed to detect, prevent, and report suspicious market activity, ensuring transparent and compliant trading practices.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Contact Us
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Contact Us</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Contact Us</h1>
    
    <!-- contact-style-two -->
    <section class="contact-style-two sec-pad pb-0">
    	<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/resource/20289169_6256458.jpg')}});"></div>
    	<div class="container">
    		<div class="row align-items-center clearfix">
    			<div class="col-lg-5 col-md-12 col-sm-12 mb-5 inner-column">
    				<div class="inner-content">
    					<h3>Contact Info</h3>
    					<ul class="info-list clearfix">
    						<li>
    							<div class="icon-box"><img src="{{asset('public/frontend/images/icons/icon-86.png')}}" alt="Investment growth icon symbolizing financial performance."></div>
    							<p>806/807, Kosha Kommercial Komplex, 8th Flr., Poddar Road, Nr. Ram Leela Maidan, Malad (E), Mumbai 400097</p>
    						</li>
    						<li>
    							<div class="icon-box"><img src="{{asset('public/frontend/images/icons/icon-87.png')}}" alt="Market analysis icon representing financial insights."></div>
    							<p><a href="tel:8355843430">+91 8355843430</a></p>
    						</li>
    						<li>
    							<div class="icon-box"><img src="{{asset('public/frontend/images/icons/icon-88.png')}}" alt="Stock market trend icon showing upward and downward movement."></div>
    							<p><a href="mailto:info@aumsecurities.in">info@aumsecurities.in</a></p>
    						</li>
    					</ul>
    					<ul class="social-links clearfix">
    						<li><a href="https://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
    						<li><a href="https://x.com/?lang=en" target="_blank"><i class="fa-brands fa-square-twitter"></i></a></li>
    						<li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
    						<li><a href="https://in.pinterest.com/" target="_blank"><i class="fa-brands fa-square-pinterest"></i></a></li>
    					</ul>
    					<div class="btn-box">
    						<a href="https://maps.app.goo.gl/a9PNwZKP3TUyM54G6" target="_blank" class="theme-btn btn-two"><span>View On Google Map</span></a>
    					</div>
    				</div>
    			</div>
    			<div class="col-lg-7 col-md-12 col-sm-12 mb-5 content-column">
    				<div class="content-box">
    					<div class="sec-title">
    						<span class="sub-title">Need Help</span>
    						<h2>Have a 
    							<span>query?</span>
    						</h2>
    						<p>Our Help Center has answers for most questions. Please feel free to use these articles to address your issues
    						</p>
    					</div>
    					<!-- <div class="row clearfix">
    						<div class="col-lg-6 col-md-6 col-sm-12 info-block">
    						    <div class="info-block-one">
    						        <div class="inner-box">
    						            <div class="icon-box"><img src="assets/images/icons/icon-84.png" alt=""></div>
    						            <h4>Request Call Back</h4>
    						            <p>Just Share your ph num, we will back.</p>
    						            <div class="link-box">
    						                <a href="tel:000000000"><span>Your Ph Num</span></a>
    						            </div>
    						        </div>
    						    </div>
    						</div>
    						<div class="col-lg-6 col-md-6 col-sm-12 info-block">
    						    <div class="info-block-one">
    						        <div class="inner-box">
    						            <div class="icon-box"><img src="assets/images/icons/icon-85.png" alt=""></div>
    						            <h4>Live Chat Support</h4>
    						            <p>Chat live with our forex specialist.</p>
    						            <div class="link-box">
    						                <button><span>Start Chat</span></button>
    						            </div>
    						        </div>
    						    </div>
    						</div>
    						</div> -->
    					<!--<div class="btn-box">
    						<a href="#" class="theme-btn btn-three"><span>Visit Help Center</span></a>
    					</div>-->
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <!-- contact-style-two end -->
    <!-- contact-section -->
    <section class="contact-section alternat-2 sec-pad centred pt-0">
    	<div class="container">
    		<div class="sec-title">
    			<span class="sub-title">Your Path to Financial Success Starts Here</span>
    			<h2>Contact Us Today</h2>
    			<br>
    		</div>
    		<form action="{{ route('send_enquiry') }}" method="POST">
    		    @csrf
    			<div class="row clearfix">
    				<div class="col-lg-6 col-md-6 col-sm-12 left-column">
    					<div class="left-content">
    						<div class="form-group">
                                <input type="text" name="name" placeholder="Your Name *" oninput="this.value = this.value.replace(/[^a-zA-Z\s]/g, '')" required>
                            </div>
    						<div class="form-group">
    							<input type="email" name="email" placeholder="Email Address *" oninput="validate_email(this);" required>
    						</div>
    						<div class="form-group">
    							<input type="text" name="mobile_no" placeholder="Mobile No. *" oninput="validate_mobile_number(this);" required>
    							<!--<div class="language-picker js-language-picker">
    								<label for="language-picker-select"></label>
    								<select id="language-picker-select">
    									<option lang="de" value="deutsch">de</option>
    									<option lang="en" value="english" selected>en</option>
    									<option lang="fr" value="francais">fr</option>
    									<option lang="it" value="italiano">it</option>
    								</select>
    							</div>-->
    						</div>
    						<div class="form-group">
    							<input type="text" name="user_subject" placeholder="Subject *" required>
    						</div>
    					</div>
    				</div>
    				<div class="col-lg-6 col-md-6 col-sm-12 right-column">
    					<div class="right-content">
    						<div class="form-group">
    							<textarea name="user_message" placeholder="Write Your Message Here... *" required></textarea>
    						</div>
    					</div>
    				</div>
    			</div>
    			<!--<div class="check-box">
    				<input type="checkbox" class="check" name="check" id="checkbox1" required>
    				<label for="checkbox1">Agree to our private policies & Conditions.</label>
    			</div>-->
    			<div class="message-btn">
    				<button type="submit" class="theme-btn btn-three"><span>Submit</span></button>
    			</div>
    		</form>
    	</div>
    </section>
    <!--<section class="pricing-section contact-tables">-->
    <!--	<div class="container">-->
    <!--		<div class="table-outer mb-4">-->
    <!--			<table class="pricing-table ">-->
    <!--				<thead class="table-header">-->
    <!--					<tr>-->
    <!--						<th>-->
    <!--							Stock Broker Name-->
    <!--						</th>-->
    <!--						<th>-->
    <!--							Registration Number-->
    <!--						</th>-->
    <!--						<th>-->
    <!--							Registered Office-->
    <!--						</th>-->
    <!--						<th>Branch Address </th>-->
    <!--						<th>Contact Number</th>-->
    <!--						<th>Email Id</th>-->
    <!--					</tr>-->
    <!--				</thead>-->
    <!--				<tbody>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--							AUM SECURITIES PVT. LTD.-->
    <!--						</td>-->
    <!--						<td>INZ000173337</td>-->
    <!--						<td>806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai-->
    <!--							400097-->
    <!--						</td>-->
    <!--						<td>NIL</td>-->
    <!--						<td>8355843430</td>-->
    <!--						<td>info@aumsecurities.in</td>-->
    <!--					</tr>-->
    <!--				</tbody>-->
    <!--			</table>-->
    <!--		</div>-->
    <!--		<div class="table-outer mb-4">-->
    <!--			<table class="pricing-table ">-->
    <!--				<thead class="table-header">-->
    <!--					<tr>-->
    <!--						<th style="width:15%;">Grievance Escalation Matrix</th>-->
    <!--						<th style="width:10%;">Contact Person</th>-->
    <!--						<th style="width:40%;">Address</th>-->
    <!--						<th style="width:10%;">Contact No.</th>-->
    <!--						<th style="width:10%;">Email id</th>-->
    <!--						<th style="width:15%;">Working Hours <br>(All Trading Days)</th>-->
    <!--					</tr>-->
    <!--				</thead>-->
    <!--				<tbody>-->
    <!--					<tr>-->
    <!--						<td>Customer care</td>-->
    <!--						<td>SubaVijila S Nadar</td>-->
    <!--						<td>806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097</td>-->
    <!--						<td>8355843430</td>-->
    <!--						<td>grievances@aumsecurities.in</td>-->
    <!--						<td>09.00 AM to 06.00 PM</td>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--						    Head of Customer care-->
    						
    <!--						</td>-->
    <!--						<td>Mamraj Yogi</td>-->
    <!--						<td></td>-->
    <!--						<td>9892108287</td>-->
    <!--						<td>yogi@aumsecurities.in</td>-->
    <!--						<td>09.00 AM to 06.00 PM</td>-->
    <!--					</tr>-->
    <!--					    					<tr>-->
    <!--						<td>-->
    <!--							Compliance Officer-->
    <!--						</td>-->
    <!--						<td>Renuka Kale</td>-->
    <!--						<td></td>-->
    <!--						<td>8879670929</td>-->
    <!--						<td>renuka@aumsecurities.in</td>-->
    <!--						<td>09.00 AM to 06.00 PM</td>-->
    <!--					</tr>-->

    <!--					<tr>-->
    <!--						<td>-->
    <!--							CEO-->
    <!--						</td>-->
    <!--						<td>Hemal Arunbhai Mehta</td>-->
    <!--						<td></td>-->
    <!--						<td>8691994231 </td>-->
    <!--						<td>mehtah@aumsecurities.in</td>-->
    <!--						<td>09.00 AM to 06.00 PM</td>-->
    <!--					</tr>-->
    <!--				</tbody>-->
    <!--			</table>-->
    <!--		</div>-->
    <!--		<div class="open-account-info ">-->
    <!--			<h2>Names and contact details of all Key Managerial Personnel including the Compliance Officer</h2>-->
    <!--		</div>-->
    <!--		<div class="table-outer mb-4">-->
    <!--			<table class="pricing-table ">-->
    <!--				<thead class="table-header">-->
    <!--					<tr>-->
    <!--						<th>-->
    <!--							Name of the Individual-->
    <!--						</th>-->
    <!--						<th>-->
    <!--							Designation-->
    <!--						</th>-->
    <!--						<th>-->
    <!--							Mobile Number-->
    <!--						</th>-->
    <!--						<th>Email Id</th>-->
    <!--					</tr>-->
    <!--				</thead>-->
    <!--				<tbody>-->
    <!--				    <tr>-->
    <!--						<td>-->
    <!--							Vimal Arunbhai Mehta-->
    <!--						</td>-->
    <!--						<td>Designated Director </td>-->
    <!--						<td>9022028911</td>-->
    <!--						<td>vimal@aumsecurities.in</td>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--							Hemal Arunbhai Mehta-->
    <!--						</td>-->
    <!--						<td>CEO</td>-->
    <!--						<td>8691994231 </td>-->
    <!--						<td>mehtah@aumsecurities.in</td>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--							Hemal Arunbhai Mehta-->
    <!--						</td>-->
    <!--						<td>Whole time director</td>-->
    <!--						<td>8691994231</td>-->
    <!--						<td>mehtah@aumsecurities.in</td>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--							Mihen Halani & Associates-->
    <!--						</td>-->
    <!--						<td>Company Secretary</td>-->
    <!--						<td>022-62360279</td>-->
    <!--						<td>mihenhalani@mha-cs.com</td>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<td>-->
    <!--							Renuka Kale-->
    <!--						</td>-->
    <!--						<td>Compliance officer</td>-->
    <!--						<td>8879670929</td>-->
    <!--						<td>renuka@aumsecurities.in</td>-->
    <!--					</tr>-->
    <!--				</tbody>-->
    <!--			</table>-->
    <!--		</div>-->
    <!--		<div class="open-account-info ">-->
    <!--			<h2>Details of Authorised Persons</h2>-->
    <!--		</div>-->
    <!--		<div class="table-outer mb-4">-->
    	
    <!--			<table class="pricing-table table-bordered border-white">-->
    <!--                <thead class="table-header">-->
    <!--                    <tr>-->
    <!--                        <th rowspan="2">-->
    <!--                            Authorised Person's Name-->
    <!--                        </th>-->
    <!--                        <th rowspan="2">-->
    <!--                            Authorised Person's code (Exchange Wise)-->
    <!--                        </th>-->
    <!--                        <th rowspan="2">-->
    <!--                            Constitution-->
    <!--                        </th>-->
    <!--                        <th rowspan="2">Status (Approved/Cancelled)</th>-->
    <!--                        <th class="text-center" colspan="6">Registered Address</th>-->
    <!--                    </tr>-->
    <!--                    <tr>-->
    <!--                        <th>ADD</th>-->
    <!--                        <th>City</th>-->
    <!--                        <th>State</th>-->
    <!--                        <th>Pincode</th>-->
    <!--                        <th>Terminal allotted (Y/N)</th>-->
    <!--                        <th>No. of Terminals</th>-->
    <!--                    </tr>-->
    <!--                </thead>-->
    <!--                <tbody>-->
                        <!--<tr>-->
                        <!--    <td colspan="10" class="text-center">-->
                        <!--        Not Applicable-->
                        <!--    </td>-->
                        <!--</tr>-->
    <!--                    <tr>-->
    <!--                        <td>Chandreshkumar Mohanbhai Chauhan</td>-->
    <!--                        <td>AP0914000011</td>-->
    <!--                        <td></td></td>-->
    <!--                        <td></td>-->
    <!--                        <td>Office No. 421 Sun Grevitas Shyamal Cross Road Satellite</td>-->
    <!--                        <td>Ahmedabad</td>-->
    <!--                        <td>Gujarat</td>-->
    <!--                        <td>380015</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                    </tr>-->
    <!--                    <tr style="background-color: #f4f4f4;">-->
    <!--                        <td>Laksh Girishchandra Barot</td>-->
    <!--                        <td>AP0914000021</td>-->
    <!--                        <td></td></td>-->
    <!--                        <td></td>-->
    <!--                        <td>100 Tapovan Society Part 2 Anil Starch Road</td>-->
    <!--                        <td>Ahmedabad</td>-->
    <!--                        <td>Gujarat</td>-->
    <!--                        <td>380015</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                    </tr>-->
    <!--                     <tr>-->
    <!--                        <td>Jitendra Kumar Kaler</td>-->
    <!--                        <td>CM-AP0914000031 / FO-AP0914000031</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                        <td>384 Shri Raj Villa, Ward No. 27, Bhagpat Colony, Sikar</td>-->
    <!--                        <td>Sikar</td>-->
    <!--                        <td>Rajasthan</td>-->
    <!--                        <td>332001</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                    </tr>-->
    <!--                    <tr style="background-color: #f4f4f4;">-->
    <!--                        <td>Sapna H Thapa</td>-->
    <!--                        <td>CM-AP0914000041 / FO-AP0914000041</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                        <td>02 Goverdhan Park 2, Chhani Jakatnaka TP 13, Vadodara</td>-->
    <!--                        <td>Vadodara</td>-->
    <!--                        <td>Gujarat</td>-->
    <!--                        <td>390024</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                    </tr>-->
    <!--                    <tr>-->
    <!--                        <td>Zeeshan Usmani</td>-->
    <!--                        <td>CM-AP0914000051 / FO-AP0914000051</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                        <td>Flat No 34 Aashiyan Complex Near Police Chowki Bd A Colony Kohe Fiza</td>-->
    <!--                        <td>Bhopal</td>-->
    <!--                        <td>Madhya Pradesh</td>-->
    <!--                        <td>462001</td>-->
    <!--                        <td></td>-->
    <!--                        <td></td>-->
    <!--                    </tr>-->
    <!--                </tbody>-->
    <!--            </table>-->

    <!--		</div>-->
    <!--		<div class="open-account-info ">-->
    <!--			<h2>Details of Authorised Persons.-->
    <!--			</h2>-->
    <!--		</div>-->
    <!--		<div class="table-outer mb-4">-->
    <!--			<table class="pricing-table  table-bordered border-white">-->
    <!--				<thead class="table-header">-->
    <!--					<tr>-->
    <!--						<th rowspan="2">-->
    <!--							Authorised Person's Name -->
    <!--						</th>-->
    <!--						<th rowspan="2">-->
    <!--							Status-->
    <!--						</th>-->
    <!--						<th rowspan="2">-->
    <!--							Constitution -->
    <!--						</th>-->
    <!--						<th class="text-center" colspan="2">Registered Address	</th>-->
    <!--					</tr>-->
    <!--					<tr>-->
    <!--						<th>ADD</th>-->
    <!--						<th>City</th>-->
    <!--					</tr>-->
    <!--				</thead>-->
    <!--				<tbody>-->
    <!--					<tr>-->
    <!--						<td colspan="10" class="text-center">-->
    <!--							Not Applicable-->
    <!--						</td>-->
    <!--					</tr>-->
    <!--				</tbody>-->
    <!--			</table>-->
    <!--		</div>-->
    <!--	</div>-->
    <!--</section>-->
@endsection