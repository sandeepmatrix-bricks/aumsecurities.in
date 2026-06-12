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
        
                
        .main-footer h3 {
            font-size: 18px !important;
        }
        
        /* Global footer text styling */
            .investor-footer-area, .investor-footer-area p, .investor-footer-area a, 
            .investor-footer-area li, .investor-footer-area ul {
                font-size: 14px; /* Adjust this value as needed */
                line-height: 1.6; /* Ensures text has proper spacing */
                
            }
            
            /* Ensure list items have uniform spacing */
            .main-footer-ul li {
                margin-bottom: 10px;
            }
            
            /* Style links */
            .investor-footer-area a {
                text-decoration: none; /* Removes underline */
                color: #0066cc; /* Default link color */
            }
            
            .investor-footer-area a:hover {
                text-decoration: underline; /* Adds underline on hover */
                
            }
            
        /* Parent container for positioning */
        .header-search {
            position: relative; /* Ensure dropdown is positioned below input */
        }
        
        /* Dropdown container */
        #searchResults {
            position: absolute;
            width: 100%; /* Dropdown takes the full width of the input */
            max-height: 200px;
            overflow-y: auto;
            background-color: white;
            border: 1px solid #ddd;
            border-top: none;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
            z-index: 999; /* Make sure it appears above other content */
            display: none; /* Hidden by default */
            margin-top: 5px; /* Adds space between input and dropdown */
            border-radius: 4px; /* Optional: adds rounded corners */
            left: 0;
        }
        
        /* Show the results when there is data */
        #searchResults.show {
            display: block;
        }
        
        /* Individual search result items */
        .search-result-item {
            padding: 8px 12px;
            font-size: 14px;
            cursor: pointer;
            border-bottom: 1px solid #f0f0f0;
        }
        
        /* Hover effect for items */
        .search-result-item:hover {
            background-color: #bbdefb;
        }
        
        /* No results message */
        .no-results {
            padding: 8px 12px;
            font-size: 14px;
            color: #999;
            text-align: center;
        }
        
        .loader1 {
            text-align: center;
            padding: 10px;
            font-size: 14px;
            color: black; 
        }
        
        .loader1::after {
            content: '';
            display: inline-block;
            width: 14px;
            height: 14px;
            margin-left: 8px;
            border: 2px solid black;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 0.8s linear infinite;
        }

        </style>
	</head>
	<body>
		<div class="boxed_wrapper">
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
							 <div class="search-box-outer search-toggler"></div> 
						    <form action="{{ route('search') }}" method="post" class="header-search search-field" onsubmit="return validateSearch();">
                                @csrf
                                <div class="search-container w-100">
                                    <input class="header-search__input w-100" type="text" name="keyword" placeholder="Search Stocks" id="searchKeyword" onkeyup="liveSearch()">
                                    <div id="searchResults" class="search-results-dropdown"></div>
                                </div>
                                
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
			<!-- Menu -->
<div class="header-bottom-lower">
   <div class="container">
      <nav class="navbar navbar-expand-lg navbar-dark p-0">
         <!-- Nav Toggle Button -->
         <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" 
            aria-expanded="false" aria-label="Toggle navigation">
         <span class="navbar-toggler-icon"></span>
         </button>
         <!-- Nav Links -->
         <div class="collapse navbar-collapse lh-lg" id="main_nav">
            <ul class="navbar-nav p-3 p-md-0">
               <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Equity </a>
                  <!-- Dropdown -->
                  <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-news-today">Hot Stocks</a></li>
                     <!-- Dropdown Megasubmenu -->
                     <li  class="dropdown1">
                        <a class="dropdown-item" href="#"> Price Analysis</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/top-gainers-and-losers" class="active">Gainers &amp; Losers</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/outperformers-and-underperformers">Out &amp; Under Performers</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/nse-bse-buyers-and-sellers">Only Buyers &amp; Sellers</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/highest-lowest-stock-price">Highs &amp; Lows</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/advances-and-declines">Advances &amp; Declines</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/five-days-up-and-down">5 Days Up/Down</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/historical-returns-stock-price">Historical Returns</a></li>
                        </ul>
                     </li>
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> Volume Analysis</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/nse-bse-active-volume-analysis">Most Active</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/equity/nse-bse-block-deals">Block Deals</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/equity/nse-bse-bulk-deals">Bulk Deals</a></li>
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/highest-lowest-delivery">Highest/Lowest Delivery</a></li>
                        </ul>
                     </li>
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> Index Analysis</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/nse-bse-live-indices">Live Indices</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/rising-vdp">Rising VDP</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/rise-volume-delivery-and-fall-in-price">Rising VD Price in Price</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/price-shockers-nse-bse">Price Shockers</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/volume-shockers-nse-bse">Volume Shockers</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/delivery-shockers">Delivery Shockers</a></li>
                        </ul>
                     </li>
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> Other Markets</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                             <li><a class="dropdown-item" href="https://aumsecurities.in/equity/fii-investments-trading-activity">FII Investments</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/dii-investments-trading-activity">DII Investments</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/live-world-indices">World Indices</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/equity/adr-prices-stock-market">ADR Prices</a></li>
                                                        <li><a class="dropdown-item" href="https://aumsecurities.in/india-market/nse-bse-stock-market-india">NSE BSE</a></li>
                        </ul>
                     </li>
                     <li><a class="dropdown-item" href="https://aumsecurities.in/fundamental-analysis">Fundamental Analysis</a></li>
                     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/sector-performance">Sector Performance</a></li>
                     <li><a class="dropdown-item" href="https://aumsecurities.in/fundamental-analysis">News Analysis</a></li>
                     <li><a class="dropdown-item" href="https://aumsecurities.in/fundamental-analysis">Corporate Action</a></li>
                
                  </ul>
               </li>
               <!-- Mega Menu -->
               <li class="nav-item dropdown ktm-mega-menu">
                  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"> F&O  </a>
                  <!-- Mega Menu -->
                  <div class="dropdown-menu mega-menu p-3">
                     <div class="row">
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-contracts-bse-nse">Most Active Contracts</a></li>
                                                            <!--<li><a href="http://aumsecurities.in/derivative/all-index-futures-price">All Index Futures</a></li>-->
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/nse-bse-top-gainers">Top Gainers</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-losers">Top Losers</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-value">Top Value</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-volume">Top Volume</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-calls-nse-bse">Most Active Calls</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-puts-bse-nse">Most Active Puts</a></li>
                                                        </ul>
                        
                                                    </div>
                                                    <div class="col-md-6">
                                                        <ul>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/open-interest-live-nse-bse">Open Interest</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/basis-in-futures-nse-bse">Basis In Future</a></li>
                                                            <!--<li><a href="http://aumsecurities.in/derivative/get-quotes">Get Quotes</a></li>
                                                            <li><a href="http://aumsecurities.in/derivative/nse-nifty-futures-india">Nifty Futures</a></li>
                                                            <li><a href="http://aumsecurities.in/derivative/derivative-summary-bse-nse">Derivative Summary</a></li>-->
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/fii-statistics-bse-nse">FII Data</a></li>
                                                            <!--<li><a href="http://aumsecurities.in/derivative/daily-settlement-price-bse-nse">Daily Settlement Price</a></li>
                                                            <li><a href="http://aumsecurities.in/derivative/list-of-underlying-bse-nse">List Of Underlying</a></li>-->
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/f-and-o-news">F&amp;O News</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/put-call-ratio-bse-nse">Put Call Ratio</a></li>
                                                            <!--<li><a href="http://aumsecurities.in/derivative/contracts-available-nse-bse">Contracts Available</a></li>-->
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/comming-soon">MTF</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                  </div>
               </li>
               <!-- Tree Menu -->
               <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">  IPO  </a>
                  <ul class="dropdown-menu">
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> IPO Issues</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/current-issues-ipo-bse-nse">Current Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/forthcoming-ipo-issues">Forthcoming Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/closed-ipo-issues">Closed Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/new-listings-ipo-nse-bse">New Listings</a></li>
                           

                        </ul>
                     </li>
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> Performance</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/best-performers-ipo-nse-bse">Best Performance</a></li>
                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-performance-nse-bse">IPO Performance</a></li>

                        </ul>
                     </li>
                     <li class="dropdown1">
                        <a class="dropdown-item" href="#"> News & Analysis</a>
                        <!-- Drop Down -->
                        <ul class="submenu dropdown-menu">
                                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/nse-bse-ipo-news">IPO News</a></li>
                                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-performance-research">IPO Analysis</a></li>
                                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-draft-prospectus">Draft Prospectus</a></li>
                                           <li><a class="dropdown-item" href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>

                        </ul>
                     </li>
                  </ul>
               </li>
               <li class="nav-item"> <a class="nav-link" href="#">Mutual Funds</a> </li>
                <li class="nav-item"> <a class="nav-link" href="#">InvestGuru</a> </li>
               <li class="nav-item"> <a class="nav-link" href="#">Research</a> </li>
               <li class="nav-item"> <a class="nav-link" href="#">Support Centre</a> </li>
               <li class="nav-item"> <a class="nav-link" href="#">Pricing</a> </li>

            </ul>
         </div>
      </nav>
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
			<div class="menu-box">
<nav class='animated bounceInDown'>
	<ul>
		<li class='sub-menu'><a href='#settings'>Equity <div class='fa fa-caret-down right'></div></a>
			<ul>
				<li><a href='https://aumsecurities.in/stock-market-news-today'>Hot Stocks</a></li>
				<li class='sub-menu'><a href='#settings'>Price Analysis <div class='fa fa-caret-down right'></div></a>
				<ul>
				     <li><a href="https://aumsecurities.in/equity/top-gainers-and-losers">Gainers &amp; Losers</a></li>
                             <li><a href="https://aumsecurities.in/equity/outperformers-and-underperformers">Out &amp; Under Performers</a></li>
                             <li><a href="https://aumsecurities.in/equity/nse-bse-buyers-and-sellers">Only Buyers &amp; Sellers</a></li>
                             <li><a href="https://aumsecurities.in/equity/highest-lowest-stock-price">Highs &amp; Lows</a></li>
                             <li><a href="https://aumsecurities.in/equity/advances-and-declines">Advances &amp; Declines</a></li>
                             <li><a href="https://aumsecurities.in/equity/five-days-up-and-down">5 Days Up/Down</a></li>
                             <li><a href="https://aumsecurities.in/equity/historical-returns-stock-price">Historical Returns</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>Volume Analysis <div class='fa fa-caret-down right'></div></a>
				<ul>
				                                  <li><a href="https://aumsecurities.in/equity/nse-bse-active-volume-analysis">Most Active</a></li>
                            <li><a href="https://aumsecurities.in/equity/nse-bse-block-deals">Block Deals</a></li>
                            <li><a href="https://aumsecurities.in/equity/nse-bse-bulk-deals">Bulk Deals</a></li>
                             <li><a href="https://aumsecurities.in/equity/highest-lowest-delivery">Highest/Lowest Delivery</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>Index Analysis <div class='fa fa-caret-down right'></div></a>
				<ul>
                           <li><a href="https://aumsecurities.in/equity/nse-bse-live-indices">Live Indices</a></li>
                           <li><a href="https://aumsecurities.in/equity/rising-vdp">Rising VDP</a></li>
                        <li><a href="https://aumsecurities.in/equity/rise-volume-delivery-and-fall-in-price">Rising VD Price in Price</a></li>
                          <li><a href="https://aumsecurities.in/equity/price-shockers-nse-bse">Price Shockers</a></li>
                          <li><a href="https://aumsecurities.in/equity/volume-shockers-nse-bse">Volume Shockers</a></li>
                        <li><a href="https://aumsecurities.in/equity/delivery-shockers">Delivery Shockers</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>Other Markets <div class='fa fa-caret-down right'></div></a>
				<ul>
                             <li><a href="https://aumsecurities.in/equity/fii-investments-trading-activity">FII Investments</a></li>
                             <li><a href="https://aumsecurities.in/equity/dii-investments-trading-activity">DII Investments</a></li>
                            <li><a href="https://aumsecurities.in/equity/live-world-indices">World Indices</a></li>
                            <li><a href="https://aumsecurities.in/equity/adr-prices-stock-market">ADR Prices</a></li>
                            <li><a href="https://aumsecurities.in/india-market/nse-bse-stock-market-india">NSE BSE</a></li>
				</ul>
				</li>
                     <li><a href="https://aumsecurities.in/fundamental-analysis">Fundamental Analysis</a></li>
                     <li><a href="https://aumsecurities.in/equity/sector-performance">Sector Performance</a></li>
                     <li><a href="https://aumsecurities.in/fundamental-analysis">News Analysis</a></li>
                     <li><a href="https://aumsecurities.in/fundamental-analysis">Corporate Action</a></li>
			</ul>
		</li>
		<li class='sub-menu'><a href='#settings'>F&O  <div class='fa fa-caret-down right'></div></a>
			<ul>
<li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-contracts-bse-nse">Most Active Contracts</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/nse-bse-top-gainers">Top Gainers</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-losers">Top Losers</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-value">Top Value</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/top-volume">Top Volume</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-calls-nse-bse">Most Active Calls</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/most-active-puts-bse-nse">Most Active Puts</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/open-interest-live-nse-bse">Open Interest</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/basis-in-futures-nse-bse">Basis In Future</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/fii-statistics-bse-nse">FII Data</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/f-and-o-news">F&amp;O News</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/put-call-ratio-bse-nse">Put Call Ratio</a></li>
                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/comming-soon">MTF</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>IPO <div class='fa fa-caret-down right'></div></a>
			<ul>
				<li class='sub-menu'><a href='#settings'>IPO Issues <div class='fa fa-caret-down right'></div></a>
				<ul>
				     <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/current-issues-ipo-bse-nse">Current Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/forthcoming-ipo-issues">Forthcoming Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/closed-ipo-issues">Closed Issues</a></li>
                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/new-listings-ipo-nse-bse">New Listings</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>Performance <div class='fa fa-caret-down right'></div></a>
				<ul>
				                                                            <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/best-performers-ipo-nse-bse">Best Performance</a></li>
                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-performance-nse-bse">IPO Performance</a></li>
				</ul>
				</li>
				<li class='sub-menu'><a href='#settings'>News & Analysis<div class='fa fa-caret-down right'></div></a>
				<ul>
                                                                      <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/nse-bse-ipo-news">IPO News</a></li>
                                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-performance-research">IPO Analysis</a></li>
                                           <li><a class="dropdown-item" href="https://aumsecurities.in/ipo/ipo-draft-prospectus">Draft Prospectus</a></li>
                                           <li><a class="dropdown-item" href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>
				</ul>
				</li>
			</ul>
		</li>
<li><a href="https://aumsecurities.in/mutual-funds">Mutual Funds</a></li>
<li><a href="https://aumsecurities.in/investguru">InvestGuru</a></li>
<li><a href="https://aumsecurities.in/comming-soon">Research</a></li>
<li><a href="https://aumsecurities.in/comming-soon">Support Centre</a></li>
<li><a href="https://aumsecurities.in/pricing">Pricing</a></li>
	</ul>
</nav>
				<!--<div class="contact-info">-->
				<!--	<h4>Contact Info</h4>-->
				<!--	<ul>-->
				<!--		<li>806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097.</li>-->
				<!--		<li><a href="tel:8355843430">+91 8355843430</a></li>-->
				<!--		<li><a href="mailto:info@aumsecurities.in">info@aumsecurities.in</a></li>-->
				<!--	</ul>-->
				<!--</div>-->
				<!--<div class="social-links">-->
				<!--	<ul class="clearfix">-->
				<!--		<li><a href="https://x.com/?lang=en" target="_blank"><span class="fab fa-twitter"></span></a></li>-->
				<!--		<li><a href="https://www.facebook.com" target="_blank"><span class="fab fa-facebook-square"></span></a></li>-->
				<!--		<li><a href="https://in.pinterest.com/" target="_blank"><span class="fab fa-pinterest-p"></span></a></li>-->
				<!--		<li><a href="https://www.instagram.com/" target="_blank"><span class="fab fa-instagram"></span></a></li>-->
				<!--		<li><a href="https://www.youtube.com/" target="_blank"><span class="fab fa-youtube"></span></a></li>-->
				<!--	</ul>-->
				<!--</div>-->
			</div>
		</div>
<!--		<div class="ticker-wrapper-h">-->
<!--  <div class="heading">News</div>-->

<!--  <ul class="news-ticker-h">-->
<!--    <li><a href="http://aumsecurities.in/company/swiggy/293862">Swiggy | 430.70</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/hdfc-bank/100180">HDFC Bank | 1692.75</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/zomato/252306">Zomato | 269.66</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/reliance-industries/100325">Reliance Industries | 1267.60</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/hindustan-aeron/219494">Hindustan Aeron | 4087.05</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/hindustan-aeron/219494">Eicher Motors | 4883.70</a></li>-->
<!--    <li><a href="http://aumsecurities.in/company/jio-financial-serv/229365">JIO Financial Serv. | 318.35</a></li>-->
<!--  </ul>-->
<!--</div>-->
		
		@yield('content')
		
		<footer class="main-footer">
			<div class="widget-section">
				<div class="container">
					
					<div class="row clearfix">
                        <!-- Useful Links -->
                        <div class="col-lg-3 col-md-3 col-sm-3 footer-column">
                            <div class="footer-widget links-widget">
                                <div class="widget-title">
                                    <h3>Information & Assistance</h3>
                                </div>
                                <div class="widget-content">
                                    <div class="row clearfix">
                                        <div class="col-lg-6 col-md-6 col-sm-12 links-column">
                                            <ul class="links-list clearfix">
                                                <li><a href="{{ route('about_us') }}">About Us</a></li>
                                                <li><a href="{{ route('contact_us') }}">Contact Us</a></li>
                                                <li><a href="{{ route('comming_soon') }}">Support</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        <!-- Other Links -->
                        <div class="col-lg-3 col-md-3 col-sm-6 footer-column">
                            <div class="footer-widget links-widget">
                                <div class="widget-title">
                                    <h3>Legal & Regulatory</h3>
                                </div>
                                <div class="widget-content">
                                    <div class="row clearfix">
                                        <div>
                                            <ul class="links-list clearfix">
                                                <li><a href="{{ route('disclaimer') }}">Disclaimer</a></li>
                                                <li><a href="{{ route('terms_of_use') }}">Terms Of Use</a></li>
                                                <li><a href="{{ route('rules_and_regulations') }}">Rules & Regulations</a></li>
                                                <li><a href="{{ route('disclosure') }}">Disclosure</a></li>
                                                <li><a href="{{ route('grievances') }}">Grievances</a></li>
                                                <li><a href="{{ route('sebi_scores') }}">SEBI Scores</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        <!-- Policies -->
                        <div class="col-lg-3 col-md-3 col-sm-6 footer-column">
                            <div class="footer-widget links-widget">
                                <div class="widget-title">
                                    <h3>Policies</h3>
                                </div>
                                <div class="widget-content">
                                    <div class="row clearfix">
                                        <div>
                                            <ul class="links-list clearfix">
                                                <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                                                <li><a href="{{ route('client_acceptance_policy') }}">Client Acceptance Policy</a></li>
                                                <li><a href="{{ route('inactive_trading_account_policy') }}">Inactive Trading Account Policy</a></li>
                                                <li><a href="{{ route('client_code_modification_policy') }}">Client Code Modification Policy</a></li>
                                                <li><a href="{{ route('sorm_policy') }}">SORM Policy</a></li>
                                                <li><a href="{{ route('pre_funded_policy') }}">Pre Funded Policy</a></li>
                                                <li><a href="{{ route('risk_management_policy') }}">Risk Management Policy</a></li>
                                                <li><a href="{{ route('voluntary_freeze_policy') }}">Voluntary Freeze Policy</a></li>
                                                <li><a href="{{ route('kyc_aml_policy') }}">KYC AML Policy</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    
                        <!-- Our Community -->
                        <div class="col-lg-3 col-md-3 col-sm-3 footer-column">
                            <div class="footer-widget contact-widget">
                                <div class="widget-title">
                                    <h3>Our Community</h3>
                                </div>
                                <div class="widget-content">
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
								<p>> Stock Brokers can accept securities as margin from clients only by way of pledge in the depository system w.e.f. September 1, 2020.
								</p>
								<p>> Update your mobile number & email Id with your stock broker/depository participant and receive OTP directly from depository on your email id and/or mobile number to create pledge.</p>
								<p>> Pay 20% or "var + elm" whichever is higher as upfront margin of the transaction value to trade in cash market segment.</p>
								<p>> Investors may please refer to the Exchange's Frequently Asked Questions (FAQs) issued vide circular reference NSE/INSP/45191 dated July 31, 2020 and NSE/INSP/45534 dated August 31, 2020 and other guidelines issued from time to time in this regard.
								</p>
								<p>> Check your Securities /MF/ Bonds in the consolidated account statement issued by NSDL/CDSL every month.</p>
								<p> > For voluntary freezing / blocking & closing of trading account please send mail to <a href="mailto:support@aumsecurities.in">support@aumsecurities.in</a> from your registered email address.</p>
							</div>
						</div>&nbsp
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
			<!--<div class="applysticky1">-->
			<!--	<a class="masterlogin" href="https://web.whatsapp.com/" target="_blank"><img src="{{asset('public/frontend/images/icons/Whatsapp.png')}}"><span>Chat</span></i>-->
			<!--	</a>-->
			<!--</div>-->
			<!--<div class="applysticky2">-->
			<!--	<a class="masterlogin" href="#" target="_blank"><img src="{{asset('public/frontend/images/icons/Exquire.png')}}"><span>Enquire</span></i>-->
			<!--	</a>-->
			<!--</div>-->
			<!--<div class="applysticky3">-->
			<!--	<a class="masterlogin" href="#" target="_blank"><img src="{{asset('public/frontend/images/icons/Exquire.png')}}"><span>Ask Us</span></i>-->
			<!--	</a>-->
			<!--</div>-->
		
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
												<input type="text" name="mobile" placeholder="Type Phone Number Here" required="" aria-required="true">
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
        			
        		
        			
        			<div class="modal-body">

        					
        				<div class="row align-items-center">
        				    <div class="col-md-6">
        				        	<h2 class="text-white">Zero Brokerage</br> on All Trades</h2>
        			<p class="six-month">*for first 6 months</p>
        			<p class="signup-text">Sign up now and claim this </br>limited-time exclusive deal</p>

        					</div>
        					<div class="col-md-6">
        						<div class="popup-img">
        						   	<img class="rupees" src="{{asset('public/frontend/images/rupees.png')}}"/>
        							<img class="text-center" src="{{asset('public/frontend/images/zero.png')}}"/>
        						</div>
        					</div>
        				</div>
        				<div class="row">
        				    <div class="col-md-12 form-popup">
        				                						<form action="{{ route('send_account_enquiry') }}" method="post" class="form-inline">
        					        @csrf
        						    <div class="row clearfix">
        								<div class="col-lg-12 col-md-12 col-sm-12 left-column">
        									<div class="left-content">
        										<div class="form-group">
        											<input type="text" placeholder="Type Phone Number Here" name="mobile_no" oninput="validate_mobile_number(this);" required>
        										</div>
        									</div>
        									<div class="message-btn">
        										<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Sign Up</span></button>
        									</div>
        								</div>
        								<div class="col-lg-3 col-md-5 col-sm-5 left-column"></div>
        							</div>
        							<!-- <div class="check-box">
        								<input class="check" type="checkbox" id="checkbox1">
        								<label for="checkbox1">By proceeding, you agree&nbsp;to&nbsp;all&nbsp;T&amp;C*</label>
        							</div> -->
        						</form>
\        				    </div>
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
		
		<!---- for modal display functionality---->
		 <script>
            window.onload = () => {
              let modalShown = false;

              setTimeout(function () {
                if (!modalShown) {
                  $('#exampleModal1').modal('show');
                  modalShown = true;
                }
              }, 10000);
            };
          </script>
  
  
  		<!---- to manage the display of the search box option----->
		<script>
			document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.getElementById('searchKeyword');
            const searchResults = document.getElementById('searchResults');
        
            // Function to hide dropdown when clicking outside
            document.addEventListener('click', (event) => {
                if (!searchInput.contains(event.target) && !searchResults.contains(event.target)) {
                    searchResults.style.display = 'none';
                }
            });
        
            // Show dropdown when typing
            searchInput.addEventListener('focus', () => {
                if (searchResults.childElementCount > 0) {
                    searchResults.style.display = 'block';
                }
            });
        });
        
		</script>

        <!----- for live search option---->
        <script>
        function liveSearch() {
            var keyword = document.getElementById('searchKeyword').value;
        
            if (keyword.length < 2) {
                document.getElementById('searchResults').innerHTML = ''; 
                document.getElementById('searchResults').classList.remove('show'); // Hide dropdown
                return;
            }
            
            searchResults.innerHTML = '<div class="loader1">Searching...</div>';
            searchResults.classList.add('show');
        
            fetch(`/search/live?keyword=${keyword}`)
                .then(response => response.json())
                .then(data => {
                    let resultsHtml = '';
                    if (data.length > 0) {
                        data.forEach(item => {
                            resultsHtml += `<div class="search-result-item" onclick="selectResult('${item.name}')">${item.name}</div>`; 
                        });
                        document.getElementById('searchResults').classList.add('show'); 
                    } else {
                        resultsHtml = '<div class="no-results">No results found</div>';
                        document.getElementById('searchResults').classList.add('show');
                    }
                    document.getElementById('searchResults').innerHTML = resultsHtml;
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            }
            
            function selectResult(name) {
                document.getElementById('searchKeyword').value = name; 
                document.getElementById('searchResults').innerHTML = ''; 
                document.getElementById('searchResults').classList.remove('show'); 
            }
    
    
    </script>

		
		<script>
		
            // Validate the search form to ensure input is not empty
            function validateSearch() {
                var keyword = document.getElementById('searchKeyword').value.trim();
                if (keyword === "") {
                    alert("Please enter a keyword to search.");
                    return false; 
                }
                return true; 
            }
        </script>


		<script>
    		function validate_email(input) 
    		{
    			const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    			
    			const disallowedChars = /[$?&*^%#+\/<>|\\{}[\]`!;:"']/;
    			
    			if(!regex.test(input.value.trim()) || disallowedChars.test(input.value) || input.value.includes('@@')) 
    			{
    				input.setCustomValidity('Please enter a valid email address');
    			} 
    			else 
    			{
    				input.setCustomValidity('');
    			}
    		}
    
    		function validate_mobile_number(input) 
    		{
    			const numericInput = input.value.replace(/[^0-9]/g, '');
    			
    			const regex = /^[6789]\d{9}$/;
    			
    			if(!regex.test(numericInput)) 
    			{
    				input.setCustomValidity('Please enter a valid mobile number');
    			} 
    			else 
    			{
    				input.setCustomValidity('');
    			}
    		}
    	</script>
		
		
		@if(Route::currentRouteName() == '/')
		    <!--Home Page Chart-->
		    <script>
                const apiUrls = 
            	{
            		NSE: {
            			'1D': "https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=I&FINCODE=123&DateOption=&DateCount=&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'1M': "https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=H&FINCODE=123&DateOption=M&DateCount=1&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'3M': "https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=H&FINCODE=123&DateOption=M&DateCount=3&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'1Y': "https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=H&FINCODE=123&DateOption=Y&DateCount=1&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'3Y': "https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=H&FINCODE=123&DateOption=Y&DateCount=3&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX"
            		},
            		BSE: {
            			'1D': "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=I&FINCODE=1&DateOption=&DateCount=&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'1M': "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=1&DateOption=M&DateCount=1&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'3M': "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=1&DateOption=M&DateCount=3&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'1Y': "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=1&DateOption=Y&DateCount=1&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            			'3Y': "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=1&DateOption=Y&DateCount=3&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX"
            		}
            	};
            
            	const marketApis = 
            	{
            		NSE: "https://stock.accordwebservices.com/NSEStock/GetSectoralIndicesData?ExCode=NE83D51S&IndexCodes=123&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX",
            		BSE: "https://stock.accordwebservices.com/BSEStockXV/GetSectoralIndicesData?ExCode=BE49H6S&IndexCodes=1&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX"
            	};
            
            	let currentMarket = 'NSE';
            	let currentDateOption = '1D';
            	let chart;
            
            	$(document).ready(function () {
            		fetch_data_and_render_chart();
            		fetch_market_details();
            	});
            
            	function switch_market(market) 
            	{
            		currentMarket = market;
            		update_market_index();
            		$('.mkttopul .act').removeClass('act');
            		$('#' + market).addClass('act');
            		fetch_data_and_render_chart();
            		fetch_market_details();
            	}
            
            	function update_market_index() 
            	{
            		if(currentMarket === 'NSE') 
            		{
            			$('#market_index').html('<span>NIFTY</span><b>22147.00</b><em>151.15(0.69%)</em>');
            		} 
            		else 
            		{
            			$('#market_index').html('<span>S&P BSE SENSEX</span><b>80716.55</b><em>51.69(0.06%)</em>');
            		}
            	}
            
            	function get_equity_period(period) 
            	{
            		currentDateOption = period;
            		$('.mkttopvalue ul .act').removeClass('act');
            		$('.li_' + period).addClass('act');
            		fetch_data_and_render_chart();
            	}
            
            	function fetch_data_and_render_chart() 
            	{
            		const apiUrl = apiUrls[currentMarket][currentDateOption];
            		
            		$.get(apiUrl, function (data) {
            			const chartData = process_data(data.Table);
            			render_chart(chartData);
            		});
            	}
            
            	function process_data(data) 
            	{
            		const labels = data.map(entry => entry.Date);
            		const prices = data.map(entry => parseFloat(entry.price).toFixed(2));
            		return {
            			labels: labels,
            			datasets: [{
            				label: 'Price',
            				data: prices,
            				borderColor: 'rgba(171,199,62,1.000)',
            				backgroundColor: 'rgba(171,199,62,1.000)',
            				fill: false,
            				lineTension: 0,
            				pointRadius: 0,
            				borderWidth: 2
            			}]
            		};
            	}
            
            	function render_chart(chartData) 
            	{
            		const ctx = document.getElementById('nse_bse_price_chart').getContext('2d');
            		
            		if(chart) 
            		{
            			chart.destroy();
            		}
            		
            		// Set time unit and display format based on the selected period
            		let timeUnit, displayFormat;
            		
            		if(currentDateOption === '1D') 
            		{
            			timeUnit = 'hour';
            			displayFormat = 'HH:mm';
            		} 
            		else if(currentDateOption === '1M') 
            		{
            			timeUnit = 'day';
            			displayFormat = 'DD-MMM';
            		} 
            		else 
            		{
            			timeUnit = 'month';
            			displayFormat = 'MMM-YY';
            		}
            		
            		chart = new Chart(ctx, {
            			type: 'line',
            			data: chartData,
            			options: {
            				responsive: true,
            				maintainAspectRatio: false,
            				plugins: {
            					legend: {
            						display: false
            					},
            					tooltip: {
            						enabled: true,
            						mode: 'index',
            						intersect: false,
            						callbacks: {
            							label: function (context) {
            								return ` ${context.raw} at ${context.label}`;
            							},
            							title: function (context) {
            								return ``;
            							}
            						},
            						backgroundColor: 'rgba(0, 0, 0, 0.7)',
            						titleFont: {
            							size: 0
            						},
            						bodyFont: {
            							size: 12
            						},
            						displayColors: false
            					}
            				},
            				scales: {
            					x: {
            						type: 'time',
            						time: {
            							unit: timeUnit,
            							tooltipFormat: displayFormat,
            							displayFormats: {
            								hour: 'HH:mm',
            								day: 'DD-MMM',
            								month: 'MMM-YY'
            							}
            						},
            						ticks: {
            							maxTicksLimit: 11,
            							autoSkip: true,
            							maxRotation: 0,
            							minRotation: 0,
            							font: {
            								size: 10
            							}
            						},
            						grid: {
            							display: false
            						}
            					},
            					y: {
            						ticks: {
            							maxTicksLimit: 6,
            							font: {
            								size: 10
            							},
            							callback: function (value) {
            								return value.toFixed(2);
            							}
            						},
            						grid: {
            							color: 'rgba(200, 200, 200, 0.2)'
            						}
            					}
            				}
            			}
            		});
            	}
            
            	function fetch_market_details() 
            	{
            		const apiUrl = marketApis[currentMarket];
            
            		$.get(apiUrl, function (data) {
            			
            			if(data.Table && data.Table.length > 0) 
            			{
            				const details = data.Table[0];
            				update_market_details(details);
            			}
            		});
            	}
            
            	function update_market_details(details) 
            	{
            		const todays_high = parseFloat(details.HIGH).toFixed(2);
            		const todays_low = parseFloat(details.LOW).toFixed(2);
            		const text_class = details.PER_CHANGE >= 0 ? "text-success" : "text-danger";
            
            		$('#market_index').html(`<span>${details.INDEX_NAME}</span><b>${details.CLOSE}</b><em class="${text_class}">${details.CHANGE}(${details.PER_CHANGE}%)</em>`);
            		$('#todays_high').html(`Today's High<b>${todays_high}</b>`);
            		$('#todays_low').html(`Today's Low<b>${todays_low}</b>`);
            		$('#advances').html(`Advances <b><em class="arrowup"></em>968</b>`);
            		$('#declines').html(`Declines <b><em class="arrowdown"></em>1298</b>`);
            		$('#unchanged').html(`Unchanged <b><em class="arroweqal"></em>61</b>`);
            	}
            </script>
            
            
            <!--Home Page: Nifty50, Nifty Bank & Sensex Values-->
            <script>
                async function fetch_stock_data(url, elementId) 
                {
                    try 
                    {
                        const response = await fetch(url);
                        const data = await response.json();
                        const indexData = data.Table[0];
                        const indexValue = indexData.CLOSE;
                        const change = indexData.CHANGE;
                        const changePercent = indexData.PER_CHANGE;
                        
                        const arrow_class = changePercent >= 0 ? 'arrowup' : 'arrowdown';
                        const global_class = changePercent >= 0 ? 'globalup' : 'globaldown';
        
                        document.getElementById(elementId).innerHTML = `
                            <h5><a href="javascript:void(0);">${elementId.split('-')[0].toUpperCase()}</a></h5>
							<p><span>LTP (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${indexValue}</b></p>
							<p><span>CHG (<i class="fa fa-inr"></i>)</span><b>${change}</b></p>
							<p><span>CHG (%)</span><b class="${global_class}">${changePercent}</b></p>
                        `;
                    } 
                    catch (error) 
                    {
                        console.error('Error fetching data:', error);
                    }
                }
        
                const nifty50Url = "https://stock.accordwebservices.com/NSEStock/GetSectoralIndicesData?ExCode=NE83D51S&IndexCodes=123&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
                const sensexUrl = "https://stock.accordwebservices.com/BSEStockXV/GetSectoralIndicesData?ExCode=BE49H6S&IndexCodes=1&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
                const niftyBankUrl = "https://stock.accordwebservices.com/NSEStock/GetSectoralIndicesData?ExCode=NE83D51S&IndexCodes=127&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
        
                fetch_stock_data(nifty50Url, 'nifty50-data');
                fetch_stock_data(sensexUrl, 'sensex-data');
                fetch_stock_data(niftyBankUrl, 'niftybank-data');
            </script>
            
            
            <!--Home Page: NASDAQ & Dow Jones-->
            <script>
                async function fetch_other_stock_data(url, elementId) 
                {
                    try 
                    {
                        const response = await fetch(url);
                        const data = await response.json();
                        const indexData = data.Table[0];
                        const indexValue = parseFloat(indexData.PREVIOUS).toFixed(2);
                        const change = parseFloat(indexData.CHANGE).toFixed(2);
                        const changePercent = parseFloat(indexData.perChg).toFixed(2);
                        
                        const arrow_class = changePercent >= 0 ? 'arrowup' : 'arrowdown';
                        const global_class = changePercent >= 0 ? 'globalup' : 'globaldown';
        
                        document.getElementById(elementId).innerHTML = `
                            <h5><a href="javascript:void(0);">${elementId.split('-')[0].toUpperCase()}</a></h5>
							<p><span>LTP (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${indexValue}</b></p>
							<p><span>CHG (<i class="fa fa-inr"></i>)</span><b>${change}</b></p>
							<p><span>CHG (%)</span><b class="${global_class}">${changePercent}</b></p>
                        `;
                    } 
                    catch (error) 
                    {
                        console.error('Error fetching data:', error);
                    }
                }
        
                const nasdaqUrl = "https://stock.accordwebservices.com/OtherMarket/GetWorldIndices_Selected?opt=indxyz1&IndexId=13&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
                const dowjonesUrl = "https://stock.accordwebservices.com/OtherMarket/GetWorldIndices_Selected?opt=indxyz1&IndexId=2&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
        
                fetch_other_stock_data(nasdaqUrl, 'nasdaq-data');
                fetch_other_stock_data(dowjonesUrl, 'dowjones-data');
            </script>
            
            
            <!--Differenct Types Of Stocks-->
    		<script>
    			document.addEventListener("DOMContentLoaded", function() {
    			    //  Fetch Top Gainer/Looser Stocks Based On Selection
    					const topSelection = document.getElementById('top_selection');
    					const exchangeSelection = document.getElementById('exchange_selection');
    					const stockDataContainer = document.getElementById('stock_data_container');
    				
    					function fetchData() 
    					{
    						const type = topSelection.value;
    						const exchange = exchangeSelection.value;
    						
    						let api_url;
    				
    						if(exchange === 'NSE') 
    						{
    							api_url = `https://stock.accordwebservices.com/NSEStock/GetGainersnLosers?ExCode=NE83D51S&Group=&Type=${type}&Indices=123&Option=&Period=Daily&PageNo=1&Pagesize=5&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						} 
    						else if(exchange === 'BSE') 
    						{
    							api_url = `https://stock.accordwebservices.com/BSEStockXV/GetGainersnLosers?ExCode=BE49H6S&Group=&Type=${type}&Indices=2&Option=&Period=Daily&PageNo=1&Pagesize=5&SortExpression=&SortDirect=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						}
    						
    						fetch(api_url)
    						.then(response => response.json())
    						.then(data => {
    							const stocks = data.Table;
    			
    			                if(stocks.length > 0)
		                        {
        							const stocksHTML = stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        const arrow_class = stock.PERCHG >= 0 ? 'arrowup' : 'arrowdown';
                                        const global_class = stock.PERCHG >= 0 ? 'globalup' : 'globaldown';
                                    
        							    return `
                								<div class="clearfix">
                									<h5><a href="${company_details_url}" title="${stock.COMPNAME}">${stock.COMPNAME}</a></h5>
                									<p><span>LTP (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.CLOSE_PRICE}</b></p>
                									<p><span>CHG (<i class="fa fa-inr"></i>)</span><b>${stock.NETCHG}</b></p>
                									<p><span>CHG (%)</span><b class="${global_class}">${stock.PERCHG}</b></p>
                								</div>
                						`;
        							}).join('');
        			
        							stockDataContainer.innerHTML = stocksHTML;
		                        }
		                        else
		                        {
		                            stockDataContainer.innerHTML = `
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
    				
    					fetchData();
    				
    					topSelection.addEventListener('change', fetchData);
    					exchangeSelection.addEventListener('change', fetchData);
    
    				
    			    //	Only Buyers/Sellers
    					//  Fetch Buyers/Sellers Stocks Based On Selection
    					/*const buyers_sellers_selection = document.getElementById('buyers_sellers_selection');
    					const buyers_sellers_exchange_selection = document.getElementById('buyers_sellers_exchange_selection');
    					const buyers_sellers_data_container = document.getElementById('buyers_sellers_data_container');
    				
    					function fetch_buyers_sellers_data() 
    					{
    						const buyers_sellers_option = buyers_sellers_selection.value;
    						const buyers_sellers_exchange = buyers_sellers_exchange_selection.value;
    						
    						let buyers_sellers_api_url;
    				
    						if(buyers_sellers_exchange === 'NSE') 
    						{
    							buyers_sellers_api_url = `https://stock.accordwebservices.com/NSEStock/GetOnlyBuyernSellers?ExCode=NE83D51S&Group=&SectorCode=&IndexCode=123&Option=${buyers_sellers_option}&Top=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						} 
    						else if(buyers_sellers_exchange === 'BSE') 
    						{
    							buyers_sellers_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetOnlyBuyernSellers?ExCode=BE49H6S&Group=&SectorCode=&IndexCode=2&Option=${buyers_sellers_option}&Top=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						}
    						
    						fetch(buyers_sellers_api_url)
    						.then(response => response.json())
    						.then(data => {
    							const buyers_sellers_stocks = data.Table;
    			
    			                if(buyers_sellers_stocks.length > 0)
		                        {
        							const buyers_sellers_stocksHTML = buyers_sellers_stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        const arrow_class = stock.PerChng >= 0 ? 'arrowup' : 'arrowdown';
                                        const global_class = stock.PerChng >= 0 ? 'globalup' : 'globaldown';
                                        
        							    return `
            								<div class="clearfix">
            									<h5><a href="${company_details_url}" title="${stock.S_NAME}">${stock.S_NAME}</a></h5>
            									<p><span>CURRENT (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.Volume}</b></p>
            									<p style="float:right;"><span>CHG (%)</span><b class="${global_class}">${stock.PerChng}</b></p>
            								</div>
            							`
        							}).join('');
        			
        							buyers_sellers_data_container.innerHTML = buyers_sellers_stocksHTML;
		                        }
        						else
        						{
        						    buyers_sellers_data_container.innerHTML = `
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
    				
    					fetch_buyers_sellers_data();
    				
    					buyers_sellers_selection.addEventListener('change', fetch_buyers_sellers_data);
    					buyers_sellers_exchange_selection.addEventListener('change', fetch_buyers_sellers_data);*/
    
    
    			    //	Most Active Value
    					//  Fetch Value Stocks Based On Selection
    					const value_selection = document.getElementById('value_selection');
    					const value_exchange_selection = document.getElementById('value_exchange_selection');
    					const value_data_container = document.getElementById('value_data_container');
    				
    					function fetch_value_volume_data() 
    					{
    						const value_option = value_selection.value;
    						const value_exchange = value_exchange_selection.value;
    						
    						let value_api_url;
    				
    						if(value_option == "Active Value")
    						{
    							if(value_exchange === 'NSE') 
    							{
    								value_api_url = `https://stock.accordwebservices.com/NSEStock/GetValueToppers?ExCode=NE83D51S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							} 
    							else if(value_exchange === 'BSE') 
    							{
    								value_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetValueToppers?ExCode=BE49H6S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							}
    						}
    						else if(value_option == "Active Volume")
    						{
    							if(value_exchange === 'NSE') 
    							{
    								value_api_url = `https://stock.accordwebservices.com/NSEStock/GetVolumeToppers?ExCode=NE83D51S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							} 
    							else if(value_exchange === 'BSE') 
    							{
    								value_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetVolumeToppers?ExCode=BE49H6S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							}
    						}
    						
    						fetch(value_api_url)
    						.then(response => response.json())
    						.then(data => {
    							const value_stocks = data.Table;
    							
    							if(value_stocks.length > 0)
		                        {
        							const value_stocksHTML = value_stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        const arrow_class = stock.PerChange >= 0 ? 'arrowup' : 'arrowdown';
                                        const global_class = stock.PerChange >= 0 ? 'globalup' : 'globaldown';
                                        
        							    return `
            								<div class="clearfix">
            									<h5><a href="${company_details_url}" title="${stock.S_NAME}">${stock.S_NAME}</a></h5>
            									<p><span>CURRENT (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.Volume}</b></p>
            									<p style="float:right;"><span>CHG (%)</span><b class="${global_class}">${stock.PerChange}</b></p>
            								</div>
            							`
        							}).join('');
        			
        							value_data_container.innerHTML = value_stocksHTML;
		                        }
		                        else
		                        {
		                            value_data_container.innerHTML = `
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
    				
    					fetch_value_volume_data();
    				
    					value_selection.addEventListener('change', fetch_value_volume_data);
    					value_exchange_selection.addEventListener('change', fetch_value_volume_data);
    					
    					
    				//	Most Active Volume
    					//  Fetch Volume Stocks Based On Selection
    					const volume_selection = document.getElementById('volume_selection');
    					const volume_exchange_selection = document.getElementById('volume_exchange_selection');
    					const volume_data_container = document.getElementById('volume_data_container');
    				
    					function fetch_volume_data() 
    					{
    						const volume_option = volume_selection.value;
    						const volume_exchange = volume_exchange_selection.value;
    						
    						let volume_api_url;
    				
    						if(volume_option == "Active Value")
    						{
    							if(volume_exchange === 'NSE') 
    							{
    								volume_api_url = `https://stock.accordwebservices.com/NSEStock/GetValueToppers?ExCode=NE83D51S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							} 
    							else if(volume_exchange === 'BSE') 
    							{
    								volume_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetValueToppers?ExCode=BE49H6S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							}
    						}
    						else if(volume_option == "Active Volume")
    						{
    							if(volume_exchange === 'NSE') 
    							{
    								volume_api_url = `https://stock.accordwebservices.com/NSEStock/GetVolumeToppers?ExCode=NE83D51S&Group=&IndexCode=123&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							} 
    							else if(volume_exchange === 'BSE') 
    							{
    								volume_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetVolumeToppers?ExCode=BE49H6S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    							}
    						}
    						
    						fetch(volume_api_url)
    						.then(response => response.json())
    						.then(data => {
    							const volume_stocks = data.Table;
    							
    							if(volume_stocks.length > 0)
		                        {
        							const volume_stocksHTML = volume_stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        const arrow_class = stock.PerChange >= 0 ? 'arrowup' : 'arrowdown';
                                        const global_class = stock.PerChange >= 0 ? 'globalup' : 'globaldown';
                                        
        							    return `
            								<div class="clearfix">
            									<h5><a href="${company_details_url}" title="${stock.S_NAME}">${stock.S_NAME}</a></h5>
            									<p><span>CURRENT (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.Volume}</b></p>
            									<p style="float:right;"><span>CHG (%)</span><b class="${global_class}">${stock.PerChange}</b></p>
            								</div>
            							`
        							}).join('');
        			
        							volume_data_container.innerHTML = volume_stocksHTML;
		                        }
		                        else
		                        {
		                            volume_data_container.innerHTML = `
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
    				
    					fetch_volume_data();
    				
    					volume_selection.addEventListener('change', fetch_volume_data);
    					volume_exchange_selection.addEventListener('change', fetch_volume_data);
    
    
    			    //	52 Week High/Low
    					//  Fetch 52 Week High/Low Stocks Based On Selection
    					/*const highs_lows_selection = document.getElementById('highs_lows_selection');
    					const highs_lows_exchange_selection = document.getElementById('highs_lows_exchange_selection');
    					const highs_lows_data_container = document.getElementById('highs_lows_data_container');
    				
    					function fetch_highs_lows_data() 
    					{
    						const highs_lows_option = highs_lows_selection.value;
    						const highs_lows_exchange = highs_lows_exchange_selection.value;
    						
    						let highs_lows_api_url;
    				
    						if(highs_lows_exchange === 'NSE') 
    						{
    							highs_lows_api_url = `https://stock.accordwebservices.com/NSEStock/GetHighsnLows?ExCode=NE83D51S&Group=&IndexCode=123&Option=52WEEK&HighOrLow=${highs_lows_option}&Top=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						} 
    						else if(highs_lows_exchange === 'BSE') 
    						{
    							highs_lows_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetHighsnLows?ExCode=BE49H6S&Group=&IndexCode=2&Option=52WEEK&HighOrLow=${highs_lows_option}&Top=&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						}
    						
    						fetch(highs_lows_api_url)
    						.then(response => response.json())
    						.then(data => {
    							const highs_lows_stocks = data.Table;
    			
    			                if(highs_lows_stocks.length > 0)
		                        {
        							const highs_lows_stocksHTML = highs_lows_stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        if(highs_lows_option == "High")
                                        {
                                            var arrow_class = 'arrowup';
                                            var global_class = 'globalup';
                                        }
                                        else if(highs_lows_option == "Low")
                                        {
                                            var arrow_class = 'arrowdown';
                                            var global_class = 'globaldown';
                                        }
                                        
        							    return `
            								<div class="clearfix">
            									<h5><a href="${company_details_url}" title="${stock.COMPNAME}">${stock.COMPNAME}</a></h5>
            									<p><span>Days High</span><b class="${global_class}">${stock.HighPrice}</b></p>
            									<p style="float:right;"><span>CURRENT (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.Volume}</b></p>
            								</div>
            							`
        							}).join('');
        			
        							highs_lows_data_container.innerHTML = highs_lows_stocksHTML;
		                        }
		                        else
		                        {
		                            highs_lows_data_container.innerHTML = `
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
    				
    					fetch_highs_lows_data();
    				
    					highs_lows_selection.addEventListener('change', fetch_highs_lows_data);
    					highs_lows_exchange_selection.addEventListener('change', fetch_highs_lows_data);*/
    
    
    			    //	5 Days Up/Down
    					//  Fetch 5 Days Up/Down Stocks Based On Selection
    					/*const days_up_down_selection = document.getElementById('days_up_down_selection');
    					const days_up_down_exchange_selection = document.getElementById('days_up_down_exchange_selection');
    					const days_up_down_data_container = document.getElementById('days_up_down_data_container');
    				
    					function fetch_days_up_down_data() 
    					{
    						const days_up_down_option = days_up_down_selection.value;
    						const days_up_down_exchange = days_up_down_exchange_selection.value;
    						
    						let days_up_down_api_url;
    				
    						if(days_up_down_exchange === 'NSE') 
    						{
    							days_up_down_api_url = `https://stock.accordwebservices.com/NSEStock/GetFiveDaysUpsnDowns?ExCode=NE83D51S&Group=&IndexCode=123&Top=&Option=${days_up_down_option}&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						} 
    						else if(days_up_down_exchange === 'BSE') 
    						{
    							days_up_down_api_url = `https://stock.accordwebservices.com/BSEStockXV/GetFiveDaysUpsnDowns?ExCode=BE49H6S&Group=&IndexCode=2&Top=&Option=${days_up_down_option}&PageNo=1&Pagesize=5&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    						}
    						
    						fetch(days_up_down_api_url)
    						.then(response => response.json())
    						.then(data => {
    							const days_up_down_stocks = data.Table;
    			                
    			                if(days_up_down_stocks.length > 0)
		                        {
        							const days_up_down_stocksHTML = days_up_down_stocks.map(stock => {
        							    
        							    const generate_slug = (text) => {
                                            return text.toString().toLowerCase()
                                                .replace(/\s+/g, '-')           
                                                .replace(/[^\w\-]+/g, '')       
                                                .replace(/\-\-+/g, '-')         
                                                .replace(/^-+/, '')             
                                                .replace(/-+$/, '');            
                                        };
                        
                                        const base_url = "{{ url('/') }}";
                                        const slug = generate_slug(stock.S_NAME);
                                        const fin_code = stock.FINCODE;
                                        
                                        const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                        
                                        const arrow_class = stock.PerChange >= 0 ? 'arrowup' : 'arrowdown';
                                        const global_class = stock.PerChange >= 0 ? 'globalup' : 'globaldown';
                                        
        							    return `
            								<div class="clearfix">
            									<h5><a href="${company_details_url}" title="${stock.S_NAME}">${stock.S_NAME}</a></h5>
            									<p><span>CURRENT (<i class="fa fa-inr"></i>)</span><em class="${arrow_class}"></em><b>${stock.VOLUME}</b></p>
            									<p style="float:right;"><span>CHG (%)</span><b class="${global_class}">${stock.PerChange}</b></p>
            								</div>
            							`
        							}).join('');
        			
        							days_up_down_data_container.innerHTML = days_up_down_stocksHTML;
		                        }
        						else
        						{
        						    days_up_down_data_container.innerHTML = `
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
    				
    					fetch_days_up_down_data();
    				
    					days_up_down_selection.addEventListener('change', fetch_days_up_down_data);
    					days_up_down_exchange_selection.addEventListener('change', fetch_days_up_down_data);*/
    			});
    		</script>
    	@endif
	</body>
</html>