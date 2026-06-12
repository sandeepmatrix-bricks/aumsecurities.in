@extends('layouts.app')
@section('title', 'Insurance Plans – Life, Health & Investment Coverage | AUM Securities')

@section('meta_description', 'Explore a range of insurance plans offering life, health, and investment protection. Compare benefits and choose policies aligned with your financial goals.')

@section('meta')
    <meta name="description" content="Explore a range of insurance plans offering life, health, and investment protection. Compare benefits and choose policies aligned with your financial goals.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Insurance
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('investguru') }}">InvestGuru</a></li>
    						<li><a>Insurance</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Insurance Solutions – Coverage Options & Financial Security</h1>
    
    <section class="platform-style-two alternat-2 investguru-detail">
    	<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-42.png')}});"></div>
    	<div class="container">
    		<div class="upper-box">
    			<div class="sec-title">
    				<!-- <span class="sub-title">About Us</span> -->
    				<h2>Insurance</h2>
    			</div>
    			<section class="discription">
                    <div class="container">
                        <p>
                            Getting started with insurance involves understanding the different types of insurance available, assessing your needs, and selecting the right policies to protect yourself, your family, and your assets. Here’s a step-by-step guide to help you begin:
                        </p>
                    </div>
                </section>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/10297056_4400255.svg')}}" class="investguru-img" alt="Smart Investment Strategies Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Assess Your Needs</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Evaluate Your Risks:</b> Consider the potential risks you face and what you need protection from (e.g., health issues, car accidents, home damage).
    							</p>
    							<p>
    							    <b>Determine Your Priorities:</b> Decide which types of insurance are most important based on your personal situation and financial goals.
    							</p>
    							<p>
    							    <b>Calculate Coverage Amounts:</b> Determine how much coverage you need for each type of insurance.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/24666056_6970107.svg')}}" class="investguru-img" alt="Wealth Management and Savings Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Research and Compare Policies</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Shop Around:</b> Get quotes from multiple insurance providers to compare coverage options and prices.
    							</p>
    							<p>
    							    <b>Read Reviews:</b> Check customer reviews and ratings for different insurance companies.
    							</p>
    							<p>
    							    <b>Understand Policy Details:</b> Read the fine print to understand what is covered, exclusions, deductibles, and policy limits.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12083509_Wavy_Bus-20_Single-11.svg')}}" class="investguru-img" alt="Financial Growth and Investment Planning Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Choose the Right Policies</h4>
    						</div>
    						<div class="text-box">
    						    <p>
    							    <b>Select Reputable Providers:</b> Choose insurance companies with strong financial stability and good customer service.
    							</p>
    							<p>
    							    <b>Customise Coverage:</b> Tailor your insurance policies to meet your specific needs and circumstances.
    							</p>
    							<p>
    							    <b>Consider Bundling:</b> Many insurers offer discounts if you bundle multiple policies (e.g., home and auto insurance).
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12084853_20944027.svg')}}" class="investguru-img" alt="Savings, Returns and Long-Term Investment Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Purchase and Manage Your Insurance</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Complete the Application:</b> Provide accurate information when applying for insurance to ensure proper coverage.
    							</p>
    							<p>
    							    <b>Set Up Payments:</b> Choose a payment plan that fits your budget (e.g., monthly, quarterly or annually).
    							</p>
    							<p>
    							    <b>Keep Records:</b> Maintain records of your policies, including coverage details, payment receipts, and contact information for your insurer.
    							</p>
    							<p>
    							    <b>Review and Update Regularly:</b> Regularly review your insurance coverage to ensure it still meets your needs, and update your policies as your circumstances change (e.g., marriage, home purchase, new job).
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12083057_Wavy_Bus-01_Single-11.svg')}}" class="investguru-img" alt="Smart Investment Decision-Making Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Additional Tips</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Understand Deductibles:</b> The amount you have to pay out of pocket before your insurance begins to pay for a claim is known as a deductible. In the event of a claim, higher deductibles typically result in cheaper premiums but higher out-of-pocket expenses.
    							</p>
    							<p>
    							    <b>Take Advantage of Discounts:</b> Ask about available discounts for things like safe driving, home security systems, or healthy lifestyle choices.
    							</p>
    							<p>
    							    <b>Consult a Professional:</b> If you’re unsure about what coverage you need, consider consulting an insurance agent or financial advisor for personalised advice.
    							</p>
    							<p>
    							    By following these steps and continuously educating yourself about your insurance options, you can ensure that you have the right coverage to protect yourself and your assets effectively.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
@endsection