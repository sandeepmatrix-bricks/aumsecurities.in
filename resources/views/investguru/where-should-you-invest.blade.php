@extends('layouts.app')
@section('title', 'Where Should You Invest? Smart Investment Options in India | AUM Securities')

@section('meta_description', 'Find the best investment avenues for your financial goals. Compare mutual funds, equities, bonds, and IPOs to make informed and profitable investment decisions.')

@section('meta')
    <meta name="description" content="Find the best investment avenues for your financial goals. Compare mutual funds, equities, bonds, and IPOs to make informed and profitable investment decisions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Where Should You Invest?
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('investguru') }}">InvestGuru</a></li>
    						<li><a>Where Should You Invest?</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Where Should You Invest? Smart Investment Options for Every Goal</h1>
    
    <section class="platform-style-two alternat-2 investguru-detail">
    	<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-42.png')}});"></div>
    	<div class="container">
    		<div class="upper-box">
    			<div class="sec-title">
    				<!-- <span class="sub-title">About Us</span> -->
    				<h2>Where Should You Invest?</h2>
    			</div>
    			<section class="discription">
                    <div class="container">
                        <p>Naturally, it is not a wise idea to invest in a single asset type. Determining asset allocation is therefore essential. There are various asset categories, such as stocks, bonds, real estate, gold, and cash. The right asset allocation for you depends on several factors, including your risk tolerance, time horizon, and financial goals. Here are some general guidelines to help you determine your asset allocation:</p>
                    </div>
                </section>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/12291109_Wavy_Tech-23_Single-05.svg')}}" class="investguru-img" alt="Technology and Finance Concept Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Risk Tolerance</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Aggressive:</b> If you're comfortable with higher risk and volatility for the potential of higher returns, you might allocate a larger portion of your portfolio to stocks and real estate.
    							</p>
    							<p>
    							    <b>Moderate:</b> If you prefer a balance between risk and return, you might choose a mix of stocks, bonds, and real estate.
    							</p>
    							<p>
    							    <b>Conservative:</b> If you have a low risk tolerance and prioritise capital preservation, you might allocate more to bonds and cash equivalents.
    							</p>
    							<p>
    							    <b>Sample Asset Allocations:</b>
    							</p>
    							<p>
    							    <b>1) Aggressive (Higher Risk, Higher Potential Return) Age: 25-45</b>
    							</p>
    							<div class="list-b">
    							<p>
    							    Stocks: 70-90%
    							</p>
    							<p>
    							    Bonds: 10-20%
    							</p>
    							<p>
    							    Real Estate: 0-10%
    							</p>
    							<p>
    							    Gold: 0-5%
    							</p>
    							<p>
    							    Cash: 0-5%
    							</p>
    							</div>
    							<p>
    							    <b>2) Moderate (Balanced Risk and Return) Age: 45-55</b>
    							</p>
    							<div class="list-b">
    							<p>
    							    Stocks: 50-70%
    							</p>
    							<p>
    							    Bonds: 20-40%
    							</p>
    							<p>
    							    Real Estate: 0-20%
    							</p>
    							<p>
    							    Gold: 0-5%
    							</p>
    							<p>
    							    Cash: 0-5%
    							</p>
    							</div>
    							<p>
    							    <b>3) Conservative (Lower Risk, Lower Potential Return) Age: 55-75</b>
    							</p>
    							<div class="list-b">
    							<p>
    							    Stocks: 20-40%
    							</p>
    							<p>
    							    Bonds: 50-70%
    							</p>
    							<p>
    							    Real Estate: 0-10%
    							</p>
    							<p>
    							    Gold: 0-10%
    							</p>
    							<p>
    							    Cash: 0-10%
    							</p>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/5168236_2730426.svg')}}" class="investguru-img" alt="Financial Planning Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Time Horizon</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    Long-term (10+ years): Since you have more time to weather market volatility, you may afford to take on greater risk. A larger percentage of stocks and real estate could be suitable.
    							</p>
    							<p>
    							    Medium-term (5-10 years): A balanced approach with a mix of stocks, bonds, and real estate could be appropriate.
    							</p>
    							<p>
    							    Short-term (0-5 years): You may want to prioritise capital preservation and liquidity, so a higher allocation to bonds and cash equivalents is recommended.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="row align-items-center investguru-details clearfix">
    				<div class="col-lg-2 col-md-12 col-sm-12 image-column">
    					<div class="image-box">
    						<figure class="image"><img src="{{asset('public/frontend/images/investguru/4725503_45064.svg')}}" class="investguru-img" alt="Investment Advisory Illustration"></figure>
    					</div>
    				</div>
    				<div class="col-lg-10 col-md-12 col-sm-12 content-column">
    					<div class="content-box">
    						<div class="sec-title">
    							<!-- <span class="sub-title">About Us</span> -->
    							<h4>Financial Goals</h4>
    						</div>
    						<div class="text-box">
    							<p>
    							    <b>Retirement:</b> Your asset allocation should align with your retirement timeline. Generally, younger investors can be more aggressive, while those nearing retirement should be more conservative.
    							</p>
    							<p>
    							    <b>Major Purchases (e.g., buying a home):</b> If you plan to make a major purchase soon, consider a conservative allocation to ensure the funds are available when needed.
    							</p>
    							<p>
    							    <b>Education:</b> When saving for education, consider how long it will take until the money is needed and adjust your budget accordingly.
    							</p>
    						</div>
    					</div>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
@endsection