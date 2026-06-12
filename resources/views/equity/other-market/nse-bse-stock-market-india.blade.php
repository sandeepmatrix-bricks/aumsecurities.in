@extends('layouts.app')
@section('title', 'Indian Stock Market – Live NSE & BSE Market Updates | AUM Securities')

@section('meta_description', 'Stay informed with real-time updates from NSE and BSE, covering stock prices, indices, and trading activity. Track market trends to guide your investment strategy.')

@section('meta')
    <meta name="description" content="Stay informed with real-time updates from NSE and BSE, covering stock prices, indices, and trading activity. Track market trends to guide your investment strategy.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					NSE BSE
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">home</a></li>
    						<li><a>Equity</a></li>
                            <li><a>Other Market</a></li>
    						<li><a>NSE BSE</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">NSE & BSE Stock Market India – Live Market Overview</h1>
    
    <section class="discription">
        <div class="container">
            <p>Get comprehensive updates on the National Stock Exchange (NSE) and the Bombay Stock Exchange (BSE). This section provides information on key indices, top gainers and losers, and overall market performance, helping you stay informed about the domestic market landscape.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'fii_investments_trading_activity' ? 'active' : '' }}" href="{{ route('fii_investments_trading_activity') }}">FII Investments</a></li>
                <li><a class="{{ Route::currentRouteName() == 'dii_investments_trading_activity' ? 'active' : '' }}" href="{{ route('dii_investments_trading_activity') }}">DII Investments</a></li>
                <li><a class="{{ Route::currentRouteName() == 'live_world_indices' ? 'active' : '' }}" href="{{ route('live_world_indices') }}">World Indices</a></li>
                <li><a class="{{ Route::currentRouteName() == 'adr_prices_stock_market' ? 'active' : '' }}" href="{{ route('adr_prices_stock_market') }}">ADR Prices</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_stock_market_india' ? 'active' : '' }}" href="{{ route('nse_bse_stock_market_india') }}">NSE BSE</a></li>
            </ul>
        </div>
    </section>
    
    <section class="strock-info-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-md-8">
    				<section class="platform-style-two four-boxes shanpshot-box">
    					<h2>NSE BSE Stock Market</h2>
    					<div class="row">
    						<div class="col-md-12">
    							<div class="date-sec">
    								<p>
    								    The Indian capital market witnessed nascence about 135 years ago with the formation of a broking firm what is today called the <strong>BSE (Bombay Stock Exchange).</strong> This bourse played an instrumental role in elevating the status of the Indian economy as well as growth of some of the honchos of the industry. Another bourse that has equally carved a niche is the NSE (National Stock Exchange). There are a number of other stock exchanges in the country but it is the NSE BSE that holds prominence and attention at the national and global level. No market news is complete without mention of the nifty and the sensex, both indices of the NSE BSE respectively.
    								</p>
    							</div>
    						</div>
    					</div>
    				</section>
    				<div class="row mT50">
    					<div class="col-md-12">
    						<div class="company-info-wrap">
    							<h3 class="title-box">Simplification Of Trading In The NSE BSE Market</h3>
    							<div class="about-company">
    								<p>
    								    Initially shares and stocks of the NSE BSE did not attract investors as in the current scenario. The complex processes involved and the lack of easy access to information, updates, stock tips, guidance, etc. were the key drawbacks. With online trading and with all inconveniences negated, the investor count increased rapidly. Today, companies listed in the NSE and BSE sell thousands of shares each day to the public, raising money for further expansion and related activities.
    								</p>
    							</div>
    						</div>
    					</div>
    				</div>
    				<div class="row mT50">
    					<div class="col-md-12">
    						<div class="company-info-wrap">
    							<h3 class="title-box">Swimming Against Volatility Of NSE BSE Market</h3>
    							<div class="about-company">
    								<p>
    								    The Indian stock market is often interpreted as the NSE BSE market. Investments are subject to market risks; it is the volatility that determines the rising and falling prices of stocks. Here, you can have access to the A-Z of information related to the NSE and BSE. Our commitment is to serve you and guide you towards achieving your trading goals.
    								</p>
    							</div>
    						</div>
    					</div>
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
							<div class="check-box">
								<input class="check" type="checkbox" id="checkbox1" checked>
								<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>
							</div>
							<div class="message-btn">
								<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An Account</span></button>
							</div>
						</form>
					</div>
    			</div>
    		</div>
    	</div>
    </section>
@endsection