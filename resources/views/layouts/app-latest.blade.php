<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
		<title>AUM Securities</title>
		<link href="{{asset('public/frontend/css/font-awesome-all.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/flaticon.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/owl.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/bootstrap.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/jquery.fancybox.min.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/animate.css')}}" rel="stylesheet">
		{{-- <link href="{{asset('public/frontend/css/nice-select.css')}}" rel="stylesheet"> --}}
		<link href="{{asset('public/frontend/css/style.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/custom.css')}}" rel="stylesheet">
		<link href="{{asset('public/frontend/css/responsive.css')}}" rel="stylesheet">
		<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.css">
    	
    	<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@^1.0.0"></script>
    	<meta name="csrf-token" content="{{ csrf_token() }}">

    	<script>
            //  Disable Right Click
            document.addEventListener('contextmenu', function (e) {
                e.preventDefault();
            });
        
            //  Intercept Source Code
            document.addEventListener('keydown', function (e) {
                if(e.ctrlKey && (e.key === 'u' || e.key === 'U')) 
                {
                    e.preventDefault();
                    return false;
                }
            });
        </script>
        <style>
        .ticker-container {
    width: 100%; /* Full width */
    overflow: hidden; /* Hide overflowing content */
    position: relative;
    background-color: #f5f5f5; /* Optional background color */
}

.news-ticker-h {
    display: flex;
    flex-direction: row;
    list-style-type: none;
    margin: 0;
    padding: 0;
    white-space: nowrap; /* Prevents wrapping */
    animation: ticker-scroll 30s linear infinite; /* Continuous scroll */
}

.news-ticker-h li {
    display: inline-block;
    margin-right: 50px; /* Adjust spacing between list items */
    font-size: 16px; /* Adjust text size */
    padding: 5px; /* Optional padding for spacing */
}

@keyframes ticker-scroll {
    0% {
        transform: translateX(100%); /* Start off-screen to the right */
    }
    100% {
        transform: translateX(-100%); /* Scroll to the left off-screen */
    }
}
        </style>
	</head>
	<body>
		<div class="boxed_wrapper">
		<!-- <div class="loader-wrap">
			<div class="preloader">
			    <div class="preloader-close">x</div>
			    <div id="handle-preloader" class="handle-preloader">
			        <div class="animation-preloader">
			            <div class="spinner"></div>
			            <div class="txt-loading">
			                <span data-text-preloader="A" class="letters-loading">
			                    A
			                </span>
			                <span data-text-preloader="U" class="letters-loading">
			                    U
			                </span>
			                <span data-text-preloader="M" class="letters-loading">
			                    M
			                </span>
			                <span data-text-preloader="" class="letters-loading">
			
			                </span>
			                <span data-text-preloader="" class="letters-loading">
			
			                </span>
			                <span data-text-preloader="S" class="letters-loading">
			                    S
			                </span>
			                <span data-text-preloader="E" class="letters-loading">
			                    E
			                </span>
			                <span data-text-preloader="C" class="letters-loading">
			                    C
			                </span>
			                <span data-text-preloader="U" class="letters-loading">
			                    U
			                </span>
			                <span data-text-preloader="R" class="letters-loading">
			                    R
			                </span>
			                <span data-text-preloader="I" class="letters-loading">
			                    I
			                </span>
			                <span data-text-preloader="T" class="letters-loading">
			                    T
			                </span>
			                <span data-text-preloader="I" class="letters-loading">
			                    I
			                </span>
			                <span data-text-preloader="E" class="letters-loading">
			                    E
			                </span>
			                <span data-text-preloader="S" class="letters-loading">
			                    S
			                </span>
			            </div>
			        </div>
			    </div>
			</div>
		</div> -->
		<header class="main-header">
			<div class="header-lower">
				<div class="container">
					<div class="outer-box">
						<div class="menu-area">
							<div class="logo-box">
								<figure class="logo">
									<a href="{{ route('/') }}"><img src="{{asset('public/frontend/images/logo.png')}}" alt=""></a>
								</figure>
							</div>
							<div class="mobile-nav-toggler">
								<i class="icon-bar"></i>
								<i class="icon-bar"></i>
								<i class="icon-bar"></i>
							</div>
						</div>
						<div class="menu-right-content">
							<!-- <div class="search-box-outer search-toggler"></div> -->
							<form action="{{ route('search') }}" method="post" class="header-search search-field">
								@csrf
								<input class="header-search__input w-100" type="text" name="keyword" placeholder="Search Stocks">
								<button class="btn header-search__btn" type="submit">
									<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-search d-block" viewBox="0 0 16 16">
										<path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
									</svg>
								</button>
							</form>
							<div class="btn-box"><a href="{{ route('open_account') }}" class="theme-btn btn-one"><span>Open Account </span></a>
							</div>
							<!--<div class="clients-box">
								{{-- <div class="icon-box"><img src="{{asset('public/frontend/images/icons/key.png')}}" alt="Awesome Image"></div> --}}
								<a href="#">Login</a>
							</div>-->
						</div>
					</div>
				</div>
			</div>
			<div class="header-bottom-lower">
            	<div class="container">
            		<div class="outer-box">
            			<div class="menu-area">
            				<!--Mobile Navigation Toggler-->
            				<nav class="main-menu navbar-expand-md navbar-light">
            					<div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
            						<ul class="navigation clearfix">
        							    <li class="dropdown"><a href="{{ route('equity') }}">Equity</a>
                                            <ul>
                                                <li><a href="{{ route('stock_market_news_today') }}">Hot Stocks</a></li>
                                                <li class="dropdown"><a href="javascript:void(0);">Price Analysis</a>
                                                    <ul>
                                                        <li><a href="{{ route('top_gainers_and_losers') }}" class="active">Gainers & Losers</a></li>
                                                        <li><a href="{{ route('outperformers_and_underperformers') }}">Out & Under Performers</a></li>
                                                        <li><a href="{{ route('nse_bse_buyers_and_sellers') }}">Only Buyers & Sellers</a></li>
                                                        <li><a href="{{ route('highest_lowest_stock_price') }}">Highs & Lows</a></li>
                                                        <li><a href="{{ route('advances_and_declines') }}">Advances & Declines</a></li>
                                                        <li><a href="{{ route('five_days_up_and_down') }}">5 Days Up/Down</a></li>
                                                        <li><a href="{{ route('historical_returns_stock_price') }}">Historical Returns</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">Volume Analysis</a>
                                                    <ul>
                                                        <li><a href="{{ route('nse_bse_active_volume_analysis') }}">Most Active</a></li>
                                                        <li><a href="{{ route('nse_bse_block_deals') }}">Block Deals</a></li>
                                                        <li><a href="{{ route('nse_bse_bulk_deals') }}">Bulk Deals</a></li>
                                                        <li><a href="{{ route('highest_lowest_delivery') }}">Highest/Lowest Delivery</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">Index Analysis</a>
                                                    <ul>
                                                        <li><a href="{{ route('nse_bse_live_indices') }}">Live Indices</a></li>
                                                        <li><a href="{{ route('rising_vdp') }}">Rising VDP</a></li>
                                                        <li><a href="{{ route('rise_volume_delivery_and_fall_in_price') }}">Rising VD Price in Price</a></li>
                                                        <li><a href="{{ route('price_shockers_nse_bse') }}">Price Shockers</a></li>
                                                        <li><a href="{{ route('volume_shockers_nse_bse') }}">Volume Shockers</a></li>
                                                        <li><a href="{{ route('delivery_shockers') }}">Delivery Shockers</a></li>
                                                    </ul>
                                                </li>
                                                
                                                <!--<li><a href="{{ route('comming_soon') }}">Fundamental Analysis</a></li>-->
                                                <li><a href="{{ route('fundamental_analysis') }}">Fundamental Analysis</a></li>
                                                
                                                <li class="dropdown"><a href="javascript:void(0);">Global Market</a>
                                                    <ul>
                                                        <li><a href="{{ route('fii_investments_trading_activity') }}">FII Investments</a></li>
                                                        <li><a href="{{ route('dii_investments_trading_activity') }}">DII Investments</a></li>
                                                        <li><a href="{{ route('live_world_indices') }}">World Indices</a></li>
                                                        <li><a href="{{ route('adr_prices_stock_market') }}">ADR Prices</a></li>
                                                        <li><a href="{{ route('nse_bse_stock_market_india') }}">NSE BSE</a></li>
                                                    </ul>
                                                </li>
                                                <li><a href="{{ route('sector_performance') }}">Sector Performance</a></li>
                                            </ul>
                                        </li>
                                        
                                        
        								
        								<!--<li><a href="#">Tools</a></li>-->
        								
        								<!--<li class="dropdown"><a href="{{ route('derivatives') }}">F&O</a>
                                            <ul>
                                                <li class="dropdown"><a href="javascript:void(0);">Updates</a>
                                                    <ul>
                                                        <li><a href="{{ route('get_quotes') }}">Get Quotes</a></li>
                                                        <li><a href="{{ route('nse_nifty_futures_india') }}">Nifty Futures</a></li>
                                                        <li><a href="{{ route('derivative_summary_bse_nse') }}">Derivative Summary</a></li>
                                                        <li><a href="{{ route('fii_statistics_bse_nse') }}">FII Statistics</a></li>
                                                        <li><a href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>
                                                        <li><a href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>
                                                        <li><a href="{{ route('put_call_ratio_bse_nse') }}">Put Call Ratio</a></li>
                                                        <li><a href="{{ route('derivative_market_news') }}">Derivative News</a></li>
                                                        <li><a href="{{ route('most_active_calls_nse_bse') }}">Most Active Calls</a></li>
                                                        <li><a href="{{ route('most_active_puts_bse_nse') }}">Most Active Puts</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">Market Report</a>
                                                    <ul>
                                                        <li><a href="{{ route('most_active_contracts_bse_nse') }}">Most Active Contracts</a></li>
                                                        <li><a href="{{ route('all_index_futures_price') }}">All Index Futures</a></li>
                                                        <li><a href="{{ route('nse_bse_top_gainers') }}">Top Gainers</a></li>
                                                        <li><a href="{{ route('top_losers') }}">Top Losers</a></li>
                                                        <li><a href="{{ route('top_value') }}">Top Value</a></li>
                                                        <li><a href="{{ route('top_volume') }}">Top Volume</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">Overview</a>
                                                    <ul>
                                                        <li><a href="{{ route('open_interest_live_nse_bse') }}">Open Interest</a></li>
                                                        <li><a href="{{ route('contracts_available_nse_bse') }}">Contracts Available</a></li>
                                                        <li><a href="{{ route('basis_in_futures_nse_bse') }}">Basis In Futures</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>-->
                                        
                                        <li class="dropdown mega-menu"><a href="{{ route('derivatives') }}">F&O</a>
                                            <ul>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <li><a href="{{ route('most_active_contracts_bse_nse') }}">Most Active Contracts</a></li>
                                                            <!--<li><a href="{{ route('all_index_futures_price') }}">All Index Futures</a></li>-->
                                                            <li><a href="{{ route('nse_bse_top_gainers') }}">Top Gainers</a></li>
                                                            <li><a href="{{ route('top_losers') }}">Top Losers</a></li>
                                                            <li><a href="{{ route('top_value') }}">Top Value</a></li>
                                                            <li><a href="{{ route('top_volume') }}">Top Volume</a></li>
                                                            <li><a href="{{ route('most_active_calls_nse_bse') }}">Most Active Calls</a></li>
                                                            <li><a href="{{ route('most_active_puts_bse_nse') }}">Most Active Puts</a></li>
                                                        </ul>
                        
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <li><a href="{{ route('open_interest_live_nse_bse') }}">Open Interest</a></li>
                                                            <li><a href="{{ route('basis_in_futures_nse_bse') }}">Basis In Future</a></li>
                                                            <!--<li><a href="{{ route('get_quotes') }}">Get Quotes</a></li>
                                                            <li><a href="{{ route('nse_nifty_futures_india') }}">Nifty Futures</a></li>
                                                            <li><a href="{{ route('derivative_summary_bse_nse') }}">Derivative Summary</a></li>-->
                                                            <li><a href="{{ route('fii_statistics_bse_nse') }}">FII Data</a></li>
                                                            <!--<li><a href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>
                                                            <li><a href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>-->
                                                            <li><a href="{{ route('derivative_market_news') }}">F&O News</a></li>
                                                            <li><a href="{{ route('put_call_ratio_bse_nse') }}">Put Call Ratio</a></li>
                                                            <!--<li><a href="{{ route('contracts_available_nse_bse') }}">Contracts Available</a></li>-->
                                                            <li><a href="{{ route('comming_soon') }}">MTF</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </ul>
                                        </li>
                                        
                                        <li class="dropdown"><a href="javascript:void(0);">News</a>
                                            <ul>
                                                <li><a href="{{ route('stock_market_opening_bell') }}">Opening Bell</a></li>
                                                <li><a href="{{ route('stock_market_midday_review') }}">Midday Review</a></li>
                                                <li><a href="{{ route('stock_market_closing_bell') }}">Closing Bell</a></li>
                                                <li><a href="{{ route('other_stock_market_news') }}">Other Market</a></li>
                                                <li><a href="{{ route('stock_market_corporate_news') }}">Corporate News</a></li>
                                                <li><a href="{{ route('stock_market_pulse_news') }}">Market Pulse</a></li>
                                                <li><a href="{{ route('stock_market_economy_news') }}">Economy</a></li>
                                                <li><a href="{{ route('company_quarterly_results') }}">Company Result</a></li>
                                                <li><a href="{{ route('fii_data_trading_nse_bse') }}">FII Position</a></li>
                                                <li><a href="{{ route('global_stock_market_news') }}">Global Markets</a></li>
                                                <li><a href="{{ route('current_affairs_and_political_news') }}">Current Affairs & Politics</a></li>
                                            </ul>
                                        </li>
                                        
                                        <li class="dropdown"><a href="javascript:void(0);">Corporate Action</a>
                                            <ul>
                                                <li><a href="{{ route('bse_corporate_announcements') }}">BSE Announcements</a></li>
                                                <li><a href="{{ route('book_closures') }}">Book Closure</a></li>
                                                <li><a href="{{ route('forthcoming_board_meetings') }}">Board Meetings</a></li>
                                                <li><a href="{{ route('forthcoming_bonus_issues') }}">Bonus Issues</a></li>
                                                <li><a href="{{ route('rights_issues') }}">Right Issues</a></li>
                                                <li><a href="{{ route('split_of_face_value') }}">Split Of Face Value</a></li>
                                                <li><a href="{{ route('dividends_details') }}">Dividend Details</a></li>
                                                <li><a href="{{ route('bse_nse_delisted_companies') }}">Delisted Companies</a></li>
                                                <li><a href="{{ route('company_name_change_list') }}">Change Of Names</a></li>
                                            </ul>
                                        </li>
                                        
        								<!--<li><a href="{{ route('market_turnover') }}">Market Turnover</a></li>-->
        								
        								<li class="dropdown"><a href="{{ route('ipo') }}">IPO</a>
                                            <ul>
                                                <li class="dropdown"><a href="javascript:void(0);">IPO Issues</a>
                                                    <ul>
                                                        <li><a href="{{ route('current_issues_ipo_bse_nse') }}">Current Issues</a></li>
                                                        <li><a href="{{ route('forthcoming_ipo_issues') }}">Forthcoming Issues</a></li>
                                                        <li><a href="{{ route('closed_ipo_issues') }}">Closed Issues</a></li>
                                                        <li><a href="{{ route('new_listings_ipo_nse_bse') }}">New Listings</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">Performance</a>
                                                    <ul>
                                                        <li><a href="{{ route('best_performers_ipo_nse_bse') }}">Best Performance</a></li>
                                                        <li><a href="{{ route('ipo_performance_nse_bse') }}">IPO Performance</a></li>
                                                    </ul>
                                                </li>
                                                <li class="dropdown"><a href="javascript:void(0);">News & Analysis</a>
                                                    <ul>
                                                        <li><a href="{{ route('nse_bse_ipo_news') }}">IPO News</a></li>
                                                        <li><a href="{{ route('ipo_performance_research') }}">IPO Analysis</a></li>
                                                        <li><a href="{{ route('ipo_draft_prospectus') }}">Draft Prospectus</a></li>
                                                        <li><a href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </li>
                                        
        								<!--<li><a href="#">Currency</a></li>
        								<li><a href="#">Pricing</a></li>-->
        								
        								<!--<li class="dropdown"><a href="{{ route('mutual_funds') }}">Mutual Funds</a>-->
        								<li><a href="{{ route('mutual_funds') }}">Mutual Funds</a>
                                            <!--<ul>-->
                                            <!--    <li class="dropdown"><a href="#">About Us</a>-->
                                            <!--        <ul>-->
                                                        <!--<li><a href="{{ route('mutual_fund_about_aum_securities')}}" class="active">About AUM Securities</a></li>-->
                                                        <!--<li><a href="{{ route('comming_soon') }}">Why Associate with Mutual Fund</a></li>-->
                                                        <!--<li><a href="{{ route('comming_soon') }}">Mutual Fund Login</a></li>-->
                                            <!--            <li><a href="{{ route('comming_soon') }}">Mutual Fund Register</a></li>-->
                                            <!--            <li><a href="{{ route('mutual_funds_holidays')}}">Mutual Fund Holidays</a></li>-->
                                            <!--            <li><a href="{{ route('sip_calculator')}}">SIP Calculator</a></li>-->
                                            <!--        </ul>-->
                                            <!--    </li>-->
        
        										
                                            <!--    <li class="dropdown"><a href="#">FAQs</a>-->
                                            <!--        <ul>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund')}}">About Mutual Fund</a></li>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund_kyc')}}">KYC & FATCA</a></li>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund_enrollment')}}">Enrollment Process</a></li>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund_account_opening')}}">Account Opening</a></li>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund_payments')}}">Payments</a></li>-->
                                            <!--            <li><a href="{{ route('faq_mutual_fund_general')}}">General</a></li>-->
                                            <!--        </ul>-->
                                            <!--    </li>-->
        
                                            <!--    <li class="dropdown"><a href="#">Mutual Funds Updates</a>-->
                                            <!--        <ul>-->
                                            <!--            <li><a href="{{ route('fund_industry_profile')}}">Fund Profile</a></li>-->
                                            <!--            <li><a href="{{ route('scheme_profile')}}">Scheme Profile</a></li>-->
                                            <!--            <li><a href="{{ route('daily_nav')}}">Daily NAV</a></li>-->
                                            <!--            <li><a href="{{ route('historical_nav_funds')}}">Historical NAV</a></li>-->
                                            <!--            <li><a href="{{ route('category_returns')}}">Category Returns</a></li>-->
                                            <!--            <li><a href="{{ route('dividend_details')}}">Dividend Details</a></li>-->
                                            <!--            <li><a href="{{ route('mutual_fund_ranking')}}">Fund Ranking</a></li>-->
                                            <!--            <li><a href="{{ route('mutual_fund_activity')}}">MF Activities</a></li>-->
                                            <!--            <li><a href="{{ route('mutual_fund_holdings')}}">All Holdings</a></li>-->
                                            <!--            <li><a href="{{ route('whats_in_and_whats_out')}}">What's In/What's Out</a></li>-->
                                            <!--            <li><a href="{{ route('mutual_funds_annual_returns')}}">Annual Return</a></li>-->
                                            <!--        </ul>-->
                                            <!--    </li>-->
        										
                                            <!--    <li class="dropdown"><a href="javascript:void(0);">Mutual Funds Trends</a>-->
                                            <!--        <ul>-->
                                            <!--            <li><a href="{{ route('mutual_fund_news')}}">Mutual Fund News</a></li>-->
                                            <!--            <li><a href="{{ route('new_mutual_fund_offer')}}">NFO Updates</a></li>-->
                                            <!--        </ul>-->
                                            <!--    </li>-->
                                            <!--</ul>-->
                                        </li>
        								
        								<li><a href="{{ route('investguru') }}">InvestGuru</a></li>
        								
        								<li><a href="{{ route('comming_soon') }}">Research</a></li>
        								
        								<li><a href="{{ route('comming_soon') }}">Support Centre</a></li>
        								
        								<!--<li><a href="{{ route('support') }}">Support Centre</a></li>-->
        								
        								<li><a href="{{ route('pricing') }}">Pricing</a></li>
        							</ul>
            					</div>
            				</nav>
            			</div>
            		</div>
            	</div>
            </div>
            
			<!--sticky Header-->
			<div class="sticky-header">
				<div class="container">
					<div class="outer-box">
						<div class="menu-area">
							<div class="logo-box">
								<figure class="logo">
									<a href="{{ route('/') }}"><img src="{{asset('public/frontend/images/logo.png')}}" alt=""></a>
								</figure>
							</div>
						</div>
						<div class="menu-right-content">
							<form action="{{ route('search') }}" method="post" class="header-search search-field">
							    @csrf
								<input class="header-search__input w-100" type="text" name="keyword" placeholder="Search Stocks">
								<button class="btn header-search__btn" type="submit">
									<svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor"
										class="bi bi-search d-block" viewBox="0 0 16 16">
										<path
											d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0" />
									</svg>
								</button>
							</form>
							<div class="btn-box"><a href="{{ route('open_account') }}" class="theme-btn btn-one"><span>Open Account </span></a></div>
							<!--<div class="clients-box">
								{{-- <div class="icon-box"><img src="{{asset('public/frontend/images/icons/key.png')}}" alt="Awesome Image"></div> --}}
								<a href="https://jan.coderdemo.com/newwp/bullion/contact/">Login</a>
							</div>-->
						</div>
					</div>
				</div>
			</div>
		</header>
	
		<div class="mobile-menu">
			<div class="menu-backdrop"></div>
			<div class="close-btn"><i class="fas fa-times"></i></div>
			<nav class="menu-box">
				<div class="nav-logo"></div>
				<div class="menu-outer">
					<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
				</div>
				<div class="contact-info">
					<h4>Contact Info</h4>
					<ul>
						<li>806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097.</li>
						<li><a href="tel:8355843430">+91 8355843430</a></li>
						<li><a href="mailto:info@aumsecurities.in">info@aumsecurities.in</a></li>
					</ul>
				</div>
				<div class="social-links">
					<ul class="clearfix">
						<li><a href="https://x.com/?lang=en" target="_blank"><span class="fab fa-twitter"></span></a></li>
						<li><a href="https://www.facebook.com" target="_blank"><span class="fab fa-facebook-square"></span></a></li>
						<li><a href="https://in.pinterest.com/" target="_blank"><span class="fab fa-pinterest-p"></span></a></li>
						<li><a href="https://www.instagram.com/" target="_blank"><span class="fab fa-instagram"></span></a></li>
						<li><a href="https://www.youtube.com/" target="_blank"><span class="fab fa-youtube"></span></a></li>
					</ul>
				</div>
			</nav>
		</div>
		<div class="ticker-wrapper-h ticker-container">
  <div class="heading">Updates</div>
    <ul class="news-ticker-h" id="value_data_container">
        <!-- Dynamic data will be inserted here -->
    </ul>
  
</div>


		
		@yield('content')
		
		<footer class="main-footer">
			<div class="widget-section">
				<div class="container">
					<div class="row clearfix">
					    
						<div class="col-lg-4 col-md-6 col-sm-12 footer-column">
							<div class="footer-widget contact-widget">
								<div class="widget-title">
									<h3>Our Community</h3>
								</div>
								<div class="widget-content">
									<!--<p>Here you'll find regular market updates, expert tips & stories.</p>
									<form action="#" method="post">
										<div class="form-group">
											<input type="email" name="email" placeholder="Email address..." required>
											<button type="submit"><img src="{{asset('public/frontend/images/icons/icon-27.png')}}" alt=""></button>
										</div>
									</form>-->
									<h3>Follow us</h3>
									<ul class="social-links clearfix">
										<li><a href="https://www.facebook.com" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>
										<li><a href="https://x.com/?lang=en" target="_blank"><i class="fa-brands fa-square-twitter"></i></a></li>
										<li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>
										<li><a href="https://in.pinterest.com/" target="_blank"><i class="fa-brands fa-square-pinterest"></i></a></li>
									</ul>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-6 col-sm-12 footer-column">
							<div class="footer-widget links-widget">
								<div class="widget-title">
									<h3>Useful Links</h3>
								</div>
								<div class="widget-content">
									<div class="row clearfix">
										<div class="col-lg-6 col-md-6 col-sm-12 links-column">
											<ul class="links-list clearfix">
												<li><a href="{{ route('about_us') }}">About Us</a></li>
												<li><a href="{{ route('contact_us') }}">Contact Us</a></li>
												<!--<li><a href="#">Trade</a></li>
												<li><a href="#">Tools</a></li>
												<li><a href="#">Pricing</a></li>-->
												<li><a href="{{ route('comming_soon') }}">Support</a></li>
												<!--<li><a href="{{ route('support') }}">Support</a></li>-->
											</ul>
										</div>
										<!--<div class="col-lg-6 col-md-6 col-sm-12 links-column">
											<ul class="links-list clearfix">
												<li class="dropdown"><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>

												<li><a href="#">Sovereign Gold Bond</a></li>
												<li><a href="#">Futures & Options</a></li>
												<li><a href="#">Commodities</a></li>
												<li><a href="#">Calculators</a></li>
												<li><a href="#">Currency Convertor</a></li>
											</ul>
										</div>-->
									</div>
								</div>
							</div>
						</div>
						<!--<div class="col-lg-4 col-md-6 col-sm-12 footer-column">
							<div class="footer-widget assistance-widget">
								<div class="widget-content">
									<h3>Need assistance?</h3>
									<p>Live chat with our service team for information & assistance.</p>
									<div class="assistance-box">
										<figure class="assistance-thumb"><img src="{{asset('public/frontend/images/resource/assistance-1.jpg')}}" alt=""></figure>
										<h5>Live Chat With</h5>
										<div class="link-box"><a href="#"><span>Expert</span></a></div>
									</div>
								</div>
							</div>
						</div>-->
						<div class="col-lg-4 col-md-6 col-sm-12 footer-column">
							<div class="footer-widget links-widget">
								<div class="widget-title">
									<h3>Other Links</h3>
								</div>
								<div class="widget-content">
									<div class="row clearfix">
										<div class="col-lg-8 col-md-8 col-sm-12 links-column">
											<ul class="links-list clearfix">
												<li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
												<li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
												<li><a href="{{ route('terms_of_use') }}">Terms Of Use</a></li>
												<li><a href="{{ route('rules_and_regulations') }}">Rules & Regulations</a></li>
												<li><a href="{{ route('disclosure') }}">Disclosure</a></li>
												<li><a href="{{ route('grievances') }}">Grievances</a></li>
												<li><a href="{{ route('sebi_scores') }}">SEBI Scores</a></li>
											</ul>
										</div>
										<!--<div class="col-lg-6 col-md-6 col-sm-12 links-column">
											<ul class="links-list clearfix">
												<li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
												<li><a href="#">Sovereign Gold Bond</a></li>
												<li><a href="#">Futures & Options</a></li>
												<li><a href="#">Commodities</a></li>
												<li><a href="#">Calculators</a></li>
												<li><a href="#">Currency Convertor</a></li>
											</ul>
										</div>-->
									</div>
								</div>
							</div>
						</div>
						<!--<div class="col-lg-3 col-md-6 col-sm-12 footer-column">
						    <img style="width: 100px; background-color: #fff" src="https://zeevector.com/wp-content/uploads/SEBI-Logo-Vector.png"/>
						</div>-->
					</div>
					<div class="sub-bottom-investor">
						<ul class="investor-listing">
							<li><a href="https://www.nseindia.com/" target="_blank">NSE</a></li>
							<li><a href="https://www.bseindia.com/" target="_blank">BSE</a></li>
							<li><a href="https://www.sebi.gov.in/" target="_blank">SEBI</a></li>
							<li><a href="https://www.cdslindia.com/index.html" target="_blank">CDSL</a></li>
							<li><a href="https://scores.sebi.gov.in/" target="_blank">SCORES</a></li>
							<li><a href="https://www.evotingindia.com/ " target="_blank">EVOTING</a></li>
							<li><a href="https://smartodr.in/login " target="_blank">SMARTODR</a></li>
						</ul>
					</div>
					<div class="row clearfix">
						<div class="col-lg-12 col-md-12 col-sm-12 investor-footer-col">
							<div class="footer-widget contact-widget investor-footer-area">
								<h3>ATTENTION INVESTORS</h3>
								<p>Stock Brokers can accept securities as margin from clients only by way of pledge in the depository system w.e.f. September 1, 2020.
								</p>
								<p>Update your mobile number & email Id with your stock broker/depository participant and receive OTP directly from depository on your email id and/or mobile number to create pledge.</p>
								<p>Pay 20% or "var + elm" whichever is higher as upfront margin of the transaction value to trade in cash market segment.</p>
								<p>Investors may please refer to the Exchange's Frequently Asked Questions (FAQs) issued vide circular reference NSE/INSP/45191 dated July 31, 2020 and NSE/INSP/45534 dated August 31, 2020 and other guidelines issued from time to time in this regard.
								</p>
								<p>Check your Securities /MF/ Bonds in the consolidated account statement issued by NSDL/CDSL every month.</p>
								<p>For voluntary freezing / blocking & closing of trading account please send mail to <a href="mailto:support@aumsecurities.in">support@aumsecurities.in</a> from your registered email address.</p>
							</div>
						</div>
						<div class="col-lg-12 col-md-12 col-sm-12 footer-column investor-footer-col">
							<div class="footer-widget contact-widget investor-footer-area">
								<h3>DISCLAIMER</h3>
								<div class="widget-content">
									<ul class="main-footer-ul mt-0">
										<li>Investments in securities market are subject to market risk, read all the related documents carefully before investing.</li>
										<li>We collect, retain, and use your contact information for legitimate business purposes only, to contact you and to provide you information & latest updates regarding our products & services. We do not sell or rent your contact information to third parties.</li>
										<li>Please note that by submitting the above-mentioned details, you are authorising us to Call/SMS you even though you may be registered under DND. We shall Call/SMS you for a period of 12 months.</li>
										<!--<li>AUM Securities, Registered Office: 806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097. Tel: xxxxxxxx. CIN:U99999MH1993PTCI37979, SEBI Regn. No.:INZ000173337-BSE Cash/F&O/CD (Member ID:xxx), NSE Cash/F&O/CD (Member ID:xxxxx), MSEI Cash/F&O/CD (Member ID: xxxxx), MCX Commodity Derivatives (Member ID:xxxxx) and NCDEX Commodity Derivatives (Member ID:xxx), CDSL Regn. No.: xx-xx-xxx-xxxx, PMS Regn. No.: xxxxxxxxxxxx, Research Analyst SEBI Regn. No.: xxxxxxxxxxxx, Investment Adviser SEBI Regn. No.: xxxxxxxxxxxx, AMFI Regn. No.: XXX-xxxxx, PFRDA Registration No.xxxxxxxx. Compliance officer: Mr. Mamraj Yogi, Mobile No.: <a href="tel:9892108287">9892108287</a> Email: <a href="mailto:yogi@aumsecurities.in">yogi@aumsecurities.in</a>.</li>-->
										<li>AUM Securities, Registered Office: 806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097. Tel: 9892108287 CIN: U99999MH1993PTCI37979, SEBI Regn. No: INZ000173337; BSE Member ID:3300, NSE Member ID: 08066, Mutual Fund ARN: 295791, Compliance officer: Mr. Mamraj Yogi, Mobile No.: 9892108287. Email: yogi@aumsecurities.in.</li>
										<li>For issues related to cyber attacks, call us at <a href="tel:8355843430">+91-8355843430</a> or email us at <a href="mailto:info@aumsecurities.in">info@aumsecurities.in</a>. Brokerage will not exceed the SEBI prescribed limit.</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
					<div class="sub-bottom-investor">
						<ul class="investor-listing">
							<!--<li><a href="">Research Disclaimer</a></li>
							<li><a href="">Regulatory Content</a></li>-->
							<li><a href="{{ route('policies_and_procedures') }}">Policies & Procedures</a></li>
							<!--<li><a href="">Scores</a></li>-->
							<li><a href="{{ route('dos_and_donts') }}">Dos and Don'ts While Dealing With Investment Advisor</a></li>
							<!--<li><a href="">FAQs</a></li>
							<li><a href="">T&C Apply</a></li>
							<li><a href="">Privacy Policy</a></li>
							<li><a href="">Digital Lending - Privacy Policy</a></li>
							<li><a href="">Refer & Earn</a></li>
							<li><a href="">Investor Charter</a></li>
							<li><a href="">Advisory for Investors</a></li>
							<li><a href="">CDSL eVoting</a></li>
							<li><a href="">NSDL eVoting</a></li>
							<li><a href="">ODR Portal</a></li>
							<li><a href="">Caution for Investors</a></li>-->
							<li><a href="{{ route('rights_and_obligations') }}">Rights & Obligations</a></li>
							<li><a href="{{ route('risk_management_policy') }}">Risk Management Policy</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="container">
					<div class="bottom-inner">
						<div class="copyright text-center">
							<p>&copy; Copyright {{ date('Y') }} <span>AUM Securities</span> All Rights Reserved | Design &
								Developed by <a href="https://www.matrixbricks.com/" target="_blank">Matrix Bricks.</a>
							</p>
						</div>
					</div>
				</div>
			</div>
		</footer>

		<div class="stickyrightmenus">
			<!--<div class="applysticky">
				<a class="masterlogin" data-bs-toggle="modal" data-bs-target="#exampleModal" href="#" target="_blank"><img src="{{asset('public/frontend/images/icons/Apply.png')}}"><span>Apply</span></i>
				</a>
			</div>-->
			<div class="applysticky1">
				<a class="masterlogin" href="https://web.whatsapp.com/" target="_blank"><img src="{{asset('public/frontend/images/icons/Whatsapp.png')}}"><span>Chat</span></i>
				</a>
			</div>
			<div class="applysticky2">
				<a class="masterlogin" href="#" target="_blank"><img src="{{asset('public/frontend/images/icons/Exquire.png')}}"><span>Enquire</span></i>
				</a>
			</div>
			<div class="applysticky3">
				<a class="masterlogin" href="#" target="_blank"><img src="{{asset('public/frontend/images/icons/Exquire.png')}}"><span>Notification</span></i>
				</a>
			</div>
		</div>

		<!-- Modal -->
		<div class="modal fade apply-now" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabel">Apply Now</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="banner-form-1">
							<form method="post" action="#" id="contact-form" novalidate="novalidate">
								<div class="row clearfix">
									<div class="col-lg-12 col-md-12 col-sm-12 left-column">
										<div class="left-content">
											<div class="form-group">
												<input type="text" name="mobile" placeholder="Mobile Number*
													" required="" aria-required="true">
											</div>
											<div class="form-group">
												<input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
											</div>
										</div>
									</div>
								</div>
								<!-- <div class="check-box">
									<input class="check" type="checkbox" id="checkbox1">
									<label for="checkbox1">By proceeding, you agree&nbsp;to&nbsp;all&nbsp;T&amp;C*</label>
									</div> -->
								<div class="message-btn">
									<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open an Account</span></button>
								</div>
							</form>
						</div>
					</div>
					<!-- <div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
						<button type="button" class="btn btn-primary">Save changes</button>
					</div> -->
				</div>
			</div>
		</div>
		
		<div class="modal fade apply-now-home" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        	<div class="modal-dialog modal-lg">
        		<div class="modal-content">
        			<div class="modal-header">
        			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        			</div>
        			
        			<h2 class="text-center text-white">Zero Charges on All Trades*</h2>
        			<h4 class="text-center text-white">Open Your Account Today</h4>
        			
        			<div class="modal-body">
        				<div class="row align-items-center">
        					<div class="col-4">
        						<div class="popup-img">

        							<img class="text-center" src="{{asset('public/frontend/images/zero.png')}}"/>
        						</div>
        					</div>
        					<div class="col-8">
        						<ul class="list-sec-popup">
        							<li>Account Opening</li>
        							<li>Equity Delivery</li>
        							<li>Mutual Funds</li>
        							<li>F & O</li>
        							<li>Intraday</li>
        						</ul>
        						<form action="{{ route('send_account_enquiry') }}" method="post" class="form-inline">
        					        @csrf
        						    <div class="row clearfix">
        								<div class="col-lg-12 col-md-12 col-sm-12 left-column">
        									<div class="left-content">
        										<div class="form-group">
        											<input type="text" placeholder="Mobile No" name="mobile_no" oninput="validate_mobile_number(this);" required>
        										</div>
        									</div>
        									<div class="message-btn">
        										<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Submit</span></button>
        									</div>
        								</div>
        								<div class="col-lg-3 col-md-5 col-sm-5 left-column"></div>
        							</div>
        							<!-- <div class="check-box">
        								<input class="check" type="checkbox" id="checkbox1">
        								<label for="checkbox1">By proceeding, you agree&nbsp;to&nbsp;all&nbsp;T&amp;C*</label>
        							</div> -->
        						</form>
        						<a href="{{ route('pricing') }}" target="_blank">*T&C Applied</a>
        					</div>
        				</div>
        			</div>
        			<!-- <div class="modal-footer">
        				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        				<button type="button" class="btn btn-primary">Save changes</button>
        			</div> -->
        		</div>
        	</div>
        </div>

		<button class="scroll-top scroll-to-target" data-target="html">
			<i class="flaticon-up-arrow"></i>
		</button>

		</div>
		
		<script src="{{asset('public/frontend/js/jquery.js')}}"></script>
		<script src="{{asset('public/frontend/js/popper.min.js')}}"></script>
		<script src="{{asset('public/frontend/js/bootstrap.min.js')}}"></script>
		<script src="{{asset('public/frontend/js/owl.js')}}"></script>
		<script src="{{asset('public/frontend/js/wow.js')}}"></script>
		<script src="{{asset('public/frontend/js/validation.js')}}"></script>
		<script src="{{asset('public/frontend/js/jquery.fancybox.js')}}"></script>
		<script src="{{asset('public/frontend/js/appear.js')}}"></script>
		<script src="{{asset('public/frontend/js/scrollbar.js')}}"></script>
		<script src="{{asset('public/frontend/js/isotope.js')}}"></script>
		<!-- <script src="{{asset('public/frontend/js/jquery.nice-select.min.js')}}"></script> -->
		<script src="{{asset('public/frontend/js/script.js')}}"></script>
		
		<!-- DataTable -->
    	<link href="https://cdn.datatables.net/v/dt/dt-1.13.6/datatables.min.css" rel="stylesheet">
        <script src="https://cdn.datatables.net/v/dt/dt-1.13.6/datatables.min.js"></script>
        
        {{-- Datepicker --}}
		<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    	<script src="https://cdnjs.cloudflare.com/ajax/libs/clockpicker/0.0.7/bootstrap-clockpicker.min.js"></script>
		<script>
			$(document).ready(function(){
				$(".datepicker").datepicker({
					dateFormat: 'dd-M-yy',
					changeMonth: true,
					changeYear: true,
					yearRange: "-74:+26"
				});
			});
		</script>
		<script>
function fetch_value_volume_data() {
    const value_api_url = `https://stock.accordwebservices.com/NSEStock/GetValueToppers?ExCode=NE83D51S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=10&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;

    fetch(value_api_url)
        .then(response => response.json())
        .then(data => {
            console.log(data); // Log the response to check the structure

            const value_stocks = data.Table;
            const tickerContainer = document.getElementById('value_data_container');

            if (value_stocks && value_stocks.length > 0) {
                // Dynamically generate the HTML for the ticker
                const value_stocksHTML = value_stocks.map(stock => {
                    const generate_slug = (text) => text.toString().toLowerCase().replace(/\s+/g, '-').replace(/[^\w\-]+/g, '');
                    const company_details_url = `{{ url('/') }}/company/${generate_slug(stock.S_NAME)}/${stock.FINCODE}`;

                    const arrow_class = stock.PerChange >= 0 ? 'arrowup' : 'arrowdown';
                    const global_class = stock.PerChange >= 0 ? 'globalup' : 'globaldown';

                    return `
                        <li>
                            <h5><a href="${company_details_url}" title="${stock.S_NAME}">${stock.S_NAME}</a></h5>
                            <p><em class="${arrow_class}"></em><b>${stock.Volume}</b></p>
                        </li>
                    `;
                }).join('');

                // Insert the data into the ticker list
                tickerContainer.innerHTML = value_stocksHTML;
            } else {
                tickerContainer.innerHTML = `
                    <div class="clearfix">
                        <h5 class="text-center"><a href="javascript:void(0);">No Data Found</a></h5>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
}

// Start the data fetch immediately when the page loads
window.addEventListener('load', () => {
    fetch_value_volume_data();
});
</script>
		
        
	</body>
</html>