<!doctype html>
<html lang="en">
	<head>
	    <style>
/* Submenu positioning */
.dropdown-submenu {
  position: relative;
}

.dropdown-submenu > .dropdown-menu {
  top: 0;
  left: 100%;
  margin-top: -1px;
}

.bg-dark {
    --bs-bg-opacity: 1;
    background: linear-gradient(90deg, #1C6A9D 0%, #7A356B 98%);
}

h1, h2, h3, h4, h5, h6 {
    position: relative;
    font-family: var(--title-font);
    font-weight: 400;
    color: #ffffff;
    margin: 0px;
    transition: all 500ms ease;
}
</style>


	  <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-MF5VGHFD');</script>
    <!-- End Google Tag Manager -->
	    	
	<!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-Z3YEDCR4CD"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());re
      gtag('config', 'G-Z3YEDCR4CD');
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="google-site-verification" content="LMHWxSfFTPa3vwxQVVfZ7aFNlEbhw34e6oVrWLF8wgU" />
    
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title>@yield('title')</title>
<meta name="description" content="@yield('meta_description')">
		<link rel="icon" type="image/png" href="{{ asset('public/assets/images/favicon.png') }}" sizes="32x32" />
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
    	<!-- Canonical & Alternate Links -->
        <link rel="canonical" href="@yield('canonical', url()->current())" />
        <!--<link rel="alternate" href="@yield('alternate_en', url()->current())" hreflang="en-IN" />-->
        <!--<link rel="alternate" href="@yield('alternate_default', url()->current())" hreflang="x-default" />-->
    	<script src="https://cdn.jsdelivr.net/npm/moment@2.29.1/moment.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment@^1.0.0"></script>
    	<meta name="csrf-token" content="{{ csrf_token() }}">

        <!--Disbale right click-->
     	<script>
            document.addEventListener('contextmenu', function (e) {
                e.preventDefault();
            });
        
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
            width: 42% !important;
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
        .goog-te-gadget .goog-te-combo {
          margin: 4px 0;
          border: 1px solid !important;
        }
        
        .equity-drop-menu {
            columns: 3;
            -webkit-columns: 3;
            -moz-columns: 3;
            column-gap: 15px;
            width: 850px;
            padding: 15px;
        }

        .equity-drop-menu li {
            break-inside: avoid;
        }

        .equity-drop-menu a {
            white-space: nowrap;
            display: block;
        }
        
        @media (min-width: 992px) {
            .investguru-drop-menu {
                width: 20rem;
            }
            
            .mutual-funds-drop-menu {
                width: 15rem;
            }
            
            .hybird-fund-drop-menu {
                width: 18rem;
            }
            
            .sectoral-funds-drop-menu {
                width: 20rem;
            }
            
            .navbar-expand-lg .navbar-collapse {
                justify-content: center;
            }
        }

        </style>
        
        
        <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
        
        
        <!-- Google tag (gtag.js) --> <script async src="https://www.googletagmanager.com/gtag/js?id=G-B2XVKQLQR2"></script> <script>   window.dataLayer = window.dataLayer || [];   function gtag(){dataLayer.push(arguments);}   gtag('js', new Date());   gtag('config', 'G-B2XVKQLQR2'); </script>
        <script>
!function(f,b,e,v,n,t,s)
{if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};
if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];
s.parentNode.insertBefore(t,s)}(window, document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '24893485290272343');
fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
src="https://www.facebook.com/tr?id=24893485290272343&ev=PageView&noscript=1"
/></noscript>
	</head>

	<body>
	    
	    <!-- Google Tag Manager (noscript) -->
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MF5VGHFD"
        height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        <!-- End Google Tag Manager (noscript) -->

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
									<a href="{{ route('/') }}"><img src="{{asset('public/frontend/images/logo.png')}}" alt="AUM Securities Logo"></a>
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

							
							<!--<div class="btn-box"><a href="{{ route('open_account') }}" class="theme-btn btn-one"><span>Open Account </span></a>-->
							<div class="btn-box"><a href="https://spike.aumsecurities.in/" target="_blank" class="theme-btn btn-one"><span>Login / Sign in </span></a>
							</div>
							<div id="google_translate_element"></div>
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
                  <nav class="navbar navbar-expand-lg navbar-dark p-0">
                     <!-- Nav Toggle Button -->
                     <button class="navbar-toggler my-2" type="button" data-bs-toggle="collapse" data-bs-target="#main_nav" 
                        aria-expanded="false" aria-label="Toggle navigation">
                     <span class="navbar-toggler-icon"></span>
                     </button>
                     <!-- Nav Links -->
                     <div class="collapse navbar-collapse lh-lg" id="main_nav">
                        <ul class="navbar-nav p-3 p-md-0">
                            
                            <li class="nav-item"> <a class="nav-link" href="#">Equity</a></li>
                            <li class="nav-item"> <a class="nav-link" href="#">F&O</a></li>
                            <li class="nav-item"> <a class="nav-link" href="#">IPO</a></li>
                            <li class="nav-item"> <a class="nav-link" href="#">Mutual Funds</a></li>
                            
                            
                            <!--Disable on 30-04-206-->
                           <!--<li class="nav-item dropdown">-->
                           <!--   <a class="nav-link dropdown-toggle" href="{{ route('equity') }}">Equity </a>-->
                              <!-- Dropdown -->
                           <!--   <ul class="dropdown-menu equity-drop-menu">-->
                           <!--       <li><a class="dropdown-item" href="{{ route('stock_market_news_today') }}">Hot Stocks</a></li>-->
                                 <!-- Dropdown Megasubmenu -->
                           <!--      <li  class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> Price Analysis</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--              <li><a class="dropdown-item" href="{{ route('top_gainers_and_losers') }}" class="active">Gainers &amp; Losers</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('outperformers_and_underperformers') }}" >Out &amp; Under Performers</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('nse_bse_buyers_and_sellers') }}">Only Buyers &amp; Sellers</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('highest_lowest_stock_price') }}">Highs &amp; Lows</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('advances_and_declines') }}">Advances &amp; Declines</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('five_days_up_and_down') }}">5 Days Up/Down</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('historical_returns_stock_price') }}">Historical Returns</a></li>-->
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> Volume Analysis</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--              <li><a class="dropdown-item" href="{{ route('nse_bse_active_volume_analysis') }}">Most Active</a></li>-->
                           <!--             <li><a class="dropdown-item" href="{{ route('nse_bse_block_deals') }}">Block Deals</a></li>-->
                           <!--             <li><a class="dropdown-item" href="{{ route('nse_bse_bulk_deals') }}">Bulk Deals</a></li>-->
                           <!--              <li><a class="dropdown-item" href="{{ route('highest_lowest_delivery') }}">Highest/Lowest Delivery</a></li>-->
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> Index Analysis</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--              <li><a class="dropdown-item" href="{{ route('nse_bse_live_indices') }}">Live Indices</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('rising_vdp') }}">Rising VDP</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('rise_volume_delivery_and_fall_in_price') }}">Rising VD Price in Price</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('price_shockers_nse_bse') }}">Price Shockers</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('volume_shockers_nse_bse') }}">Volume Shockers</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('delivery_shockers') }}">Delivery Shockers</a></li>-->
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="#"> Other Markets</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('fii_investments_trading_activity') }}">FII Investments</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('dii_investments_trading_activity') }}">DII Investments</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('live_world_indices') }}">World Indices</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('adr_prices_stock_market') }}">ADR Prices</a></li>-->
                           <!--                                         <li><a class="dropdown-item" href="{{ route('nse_bse_stock_market_india') }}">NSE BSE</a></li>-->
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li><a class="dropdown-item" href="{{ route('fundamental_analysis') }}">Fundamental Analysis</a></li>-->
                           <!--      <li><a class="dropdown-item" href="{{ route('sector_performance') }}">Sector Performance</a></li>-->
                           <!--      <li><a class="dropdown-item" href="{{ route('stock_market_closing_bell') }}">News Analysis</a></li>-->
                           <!--      <li><a class="dropdown-item" href="{{ route('fundamental_analysis') }}">Corporate Action</a></li>-->
                           <!--      <li><a class="dropdown-item" href="https://aumsecurities.in/current-affairs-and-political-news">Current Affairs and Political News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/other-stock-market-news">Other Stock Market News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/split-of-face-value">Split of Face Value</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/bse-nse-delisted-companies">BSE/NSE Delisted Companies</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/fii-data-trading-nse-bse">FII Data Trading NSE/BSE</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/global-stock-market-news">Global Stock Market News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/news/forthcoming-bonus-issues">Forthcoming Bonus Issues</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/news/forthcoming-board-meetings">Forthcoming Board Meetings</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/dividend-details">Dividend Details</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/company-name-change-list">Company Name Change List</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/news/stock-market-corporate-news">Stock Market Corporate News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-closing-bell">Stock Market Closing Bell</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-pulse-news">Stock Market Pulse News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/company-quarterly-results">Company Quarterly Results</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-opening-bell">Stock Market Opening Bell</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/news/bse-corporate-announcements">BSE Corporate Announcements</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-midday-review">Stock Market Midday Review</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/stock-market-economy-news">Stock Market Economy News</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/book-closures">Book Closures</a></li>-->
                           <!--     <li><a class="dropdown-item" href="https://aumsecurities.in/equity/rights-issues">Rights Issues</a></li>-->
                            
                           <!--   </ul>-->
                           <!--</li>-->
                           
                           <!--Disable on 30-04-206-->
                           <!-- Mega Menu -->
                           <!--<li class="nav-item dropdown ktm-mega-menu">-->
                           <!--   <a class="nav-link dropdown-toggle" href="{{ route('derivatives') }}"> F&O  </a>-->
                           <!--   <ul class="dropdown-menu">-->
                           <!--         <li><a class="dropdown-item" href="{{ route('most_active_contracts_bse_nse') }}">Most Active Contracts</a></li>-->
                                    <!--<li><a href="http://aumsecurities.in/derivative/all-index-futures-price">All Index Futures</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('nse_bse_top_gainers') }}">Top Gainers</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('top_losers') }}">Top Losers</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('top_value') }}">Top Value</a></li>-->
                           <!--         <li class="dropdown1">-->
                           <!--             <a class="dropdown-item" href="javascript:void(0);">Top Volume </a>-->
                                        <!-- Drop Down -->
                           <!--             <ul class="submenu dropdown-menu">-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('all_index_futures_price') }}">All Index Futures</a></li>-->
                                           
                           <!--             </ul>-->
                           <!--         </li>-->
                                    
                                    
                           <!--         <li class="dropdown1">-->
                           <!--             <a class="dropdown-item" href="javascript:void(0);"> Most Active Calls </a>-->
                                        <!-- Drop Down -->
                           <!--             <ul class="submenu dropdown-menu">-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('derivative_summary_bse_nse') }}">F&O Summary</a></li>-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('nse_nifty_futures_india') }}">NSE Nifty</a></li>-->
                           <!--                 <li><a class="dropdown-item" href="{{ route('get_quotes') }}">Get Quotes</a></li>-->
                           <!--             </ul>-->
                           <!--         </li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('most_active_puts_bse_nse') }}">Most Active Puts</a></li>-->
                           <!--         <li class="dropdown1">-->
                           <!--             <a class="dropdown-item" href="javascript:void(0);"> Open Interest </a>-->
                                        <!-- Drop Down -->
                           <!--             <ul class="submenu dropdown-menu">-->
                           <!--                 <li><a class="dropdown-item" href="https://aumsecurities.in/derivative/contracts-available-nse-bse">Contract Available</a></li>-->
                           <!--             </ul>-->
                           <!--         </li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('basis_in_futures_nse_bse') }}">Basis In Future</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('fii_statistics_bse_nse') }}">FII Data</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('derivative_market_news') }}">F&amp;O News</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('put_call_ratio_bse_nse') }}">Put Call Ratio</a></li>-->
                           <!--         <li><a class="dropdown-item" href="{{ route('comming_soon') }}">MTF</a></li>-->
                           <!--   </ul>-->
                           <!--</li>-->
                           
                           <!--Disable on 30-04-206-->
                           <!-- Tree Menu -->
                           <!--<li class="nav-item dropdown ktm-mega-menu">-->
                           <!--   <a class="nav-link dropdown-toggle" href="{{ route('ipo') }}">  IPO  </a>-->
                           <!--   <ul class="dropdown-menu">-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> IPO Issues</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--             <li><a class="dropdown-item" href="{{ route('current_issues_ipo_bse_nse') }}">Current Issues</a></li>-->
                           <!--             <li><a class="dropdown-item" href="{{ route('forthcoming_ipo_issues') }}">Forthcoming Issues</a></li>-->
                           <!--             <li><a class="dropdown-item" href="{{ route('closed_ipo_issues') }}">Closed Issues</a></li>-->
                           <!--             <li><a class="dropdown-item" href="{{ route('new_listings_ipo_nse_bse') }}">New Listings</a></li>-->
                                       
            
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> Performance</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--            <li><a class="dropdown-item" href="{{ route('best_performers_ipo_nse_bse') }}">Best Performance</a></li>-->
                           <!--            <li><a class="dropdown-item" href="{{ route('ipo_performance_nse_bse') }}">IPO Performance</a></li>-->
            
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--      <li class="dropdown1">-->
                           <!--         <a class="dropdown-item" href="javascript:void(0);"> News & Analysis</a>-->
                                    <!-- Drop Down -->
                           <!--         <ul class="submenu dropdown-menu">-->
                           <!--                            <li><a class="dropdown-item" href="{{ route('nse_bse_ipo_news') }}">IPO News</a></li>-->
                           <!--                            <li><a class="dropdown-item" href="{{ route('ipo_performance_research') }}">IPO Analysis</a></li>-->
                           <!--                            <li><a class="dropdown-item" href="{{ route('ipo_draft_prospectus') }}">Draft Prospectus</a></li>-->
                           <!--                            <li><a class="dropdown-item" href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>-->
            
                           <!--         </ul>-->
                           <!--      </li>-->
                           <!--   </ul>-->
                           <!--</li>-->
                            
                            <!--Disable on 30-04-206-->
<!--                            <li class="nav-item dropdown">-->
<!--  <a class="nav-link dropdown-toggle" href="{{ route('mutual_funds') }}" id="mutualFundsDropdown" role="button" aria-expanded="false">-->
<!--    Mutual Funds-->
<!--  </a>-->
<!--  <ul class="dropdown-menu mutual-funds-drop-menu" aria-labelledby="mutualFundsDropdown">-->

    <!-- Value Funds -->
<!--    <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/value-funds">Value Funds</a></li>-->
    

    
    <!-- Wealth Builder Fund -->
<!--    <li class="dropdown1">-->
<!--      <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/wealth-builder-fund">Wealth Builder Fund</a>-->
<!--      <ul class="submenu dropdown-menu">-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/flexi-cap-funds">Flexi Cap Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/multi-cap-funds">Multi Cap Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/new-mutual-fund-offer">New Mutual Fund Offer</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/mid-cap-funds">Mid Cap Funds</a></li>-->

        <!-- Hybrid Fund -->
<!--        <li class="dropdown1">-->
<!--          <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/hybrid-fund">Hybrid Fund</a>-->
<!--          <ul class="submenu dropdown-menu hybird-fund-drop-menu">-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/conservative-hybrid-funds">Conservative Hybrid Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/arbitrage-funds">Arbitrage Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/balanced-hybrid-funds">Balanced Hybrid Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/equity-savings-funds">Equity Savings Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/multi-asset-allocation-funds">Multi Asset Allocation Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/dynamic-asset-allocation-funds">Dynamic Asset Allocation Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/balanced-advantage-funds">Balanced Advantage Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/aggressive-hybrid-funds">Aggressive Hybrid Funds</a></li>-->
<!--          </ul>-->
<!--        </li>-->
<!--      </ul>-->
<!--    </li>-->


<!-- Newly added items -->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/new-mutual-fund-offer">New Mutual Fund Offer</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/small-cap-funds">Small Cap Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/large-cap-funds">Large Cap Funds</a></li>-->

        <!-- Index Fund Submenu -->
<!--        <li class="dropdown1">-->
<!--          <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/index-funds">Index Funds</a>-->
<!--          <ul class="submenu dropdown-menu">-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/nifty-funds">Nifty Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/other-index-funds">Other Index Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/nifty-next-fifty-funds">Nifty Next Fifty Funds</a></li>-->
<!--            <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/sensex-funds">Sensex Funds</a></li>-->
<!--          </ul>-->
<!--        </li>-->


    <!-- Sub Bond Fund -->
<!--    <li class="dropdown1">-->
<!--      <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/sub-bond-fund">Sub Bond Fund</a>-->
<!--      <ul class="submenu dropdown-menu">-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/dynamic-bond-funds">Dynamic Bond Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/corporate-bond-funds">Corporate Bond Funds</a></li>-->
<!--      </ul>-->
<!--    </li>-->

    <!-- Tax Saving Funds -->
<!--    <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/tax-saving-funds">Tax Saving Funds</a></li>-->

    <!-- Sectoral Funds -->
<!--    <li class="dropdown1">-->
<!--      <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/sectoral-funds">Sectoral Funds</a>-->
<!--      <ul class="submenu dropdown-menu sectoral-funds-drop-menu">-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/energy-and-power-funds">Energy and Power Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/auto-sectoral-funds">Auto Sectoral Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/consumption-funds">Consumption Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/infrastructure-funds">Infrastructure Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/technology-funds">Technology Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/pharma-and-health-care-funds">Pharma and Health Care Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/bank-and-financial-services-funds">Bank and Financial Services Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/service-industry-funds">Service Industry Funds</a></li>-->
<!--      </ul>-->
<!--    </li>-->

    <!-- Mutual Fund News -->
<!--    <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/mutual-fund-news">Mutual Fund News</a></li>-->

    <!-- Thematic Funds -->
<!--    <li class="dropdown1">-->
<!--      <a class="dropdown-item has-dropdown" href="https://aumsecurities.in/mutual-funds/thematic-funds">Thematic Funds</a>-->
<!--      <ul class="submenu dropdown-menu">-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/mnc-funds">MNC Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/other-thematic-funds">Other Thematic Funds</a></li>-->
<!--        <li><a class="dropdown-item" href="https://aumsecurities.in/mutual-funds/global-funds">Global Funds</a></li>-->
<!--      </ul>-->
<!--    </li>-->

<!--  </ul>-->
<!--</li>-->

                           
                           
                           <!--<li class="nav-item "> <a class="nav-link" href="{{ route('mutual_funds') }}">Mutual Funds</a> </li>-->
                           
                           
                           <!--Disable on 30-04-2026-->
                        <!--<li class="nav-item dropdown">-->
                        <!--      <a class="nav-link dropdown-toggle" href="{{ route('investguru') }}" id="investguruDropdown" role="button" aria-expanded="false">-->
                        <!--        InvestGuru-->
                        <!--      </a>-->
                        <!--      <ul class="dropdown-menu investguru-drop-menu" aria-labelledby="investguruDropdown">-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="{{ route('why_should_purchase_insurance') }}">Why Should I Purchase Insurance</a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="{{ route('why_should_purchase_insurance') }}">Why Should You Invest</a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="{{ route('insurance') }}">Insurance</a>-->
                        <!--        </li>-->
                               
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="https://aumsecurities.in/gold">Gold</a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="https://aumsecurities.in/stocks">Stocks</a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="https://aumsecurities.in/bonds">Bonds</a>-->
                        <!--        </li>-->
                        <!--        <li>-->
                        <!--          <a class="dropdown-item" href="https://aumsecurities.in/real-estate">Real Estate</a>-->
                        <!--        </li>-->
                        <!--      </ul>-->
                        <!--    </li>-->


                           
                            <li class="nav-item"> <a class="nav-link" href="#">InvestGuru</a> </li>
                            
                            <!--Disable on 30-04-2026-->
                           <li class="nav-item"> <a class="nav-link" href="#">Research</a> </li>
                           <li class="nav-item"> <a class="nav-link" href="{{ route('support.center') }}">Support Centre</a> </li>
                           
                              
                            <!--<li class="nav-item dropdown">-->
                            <!--  <a class="nav-link dropdown-toggle" href="{{ route('pricing') }}" id="investguruDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">-->
                            <!--    Pricing-->
                            <!--  </a>-->
                            <!--  <ul class="dropdown-menu" aria-labelledby="investguruDropdown">-->
                                
                            <!--    <li>-->
                            <!--      <a class="dropdown-item" href="https://aumsecurities.in/other-charges">Other Charges</a>-->
                            <!--    </li>-->
                            <!--  </ul>-->
                            <!--</li>-->
                           
                           <!--<li class="nav-item"> <a class="nav-link" href="{{ route('pricing') }}">Pricing</a> </li>-->
                           <!--<li class="nav-item"><a class="nav-link" href="{{ route('refer_a_friend') }}">Refer & Earn </a></li>-->
                                                      <!--<li class="nav-item"><a class="nav-link" href="https://refer.aumsecurities.in/">Refer & Earn </a></li>-->

                            <li class="nav-item"><a class="nav-link" href="{{ route('forms_formats') }}">Forms & Formats</a></li>

                           <!--<li class="nav-item"> <a class="nav-link" href="{{ route('associate') }}">Become an Associate</a> </li>-->
            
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
									<a href="{{ route('/') }}"><img src="{{asset('public/frontend/images/logo.png')}}" alt="AUM Securities Logo"></a>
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
							<!--<div class="btn-box"><a href="{{ route('open_account') }}" class="theme-btn btn-one"><span>Open Account </span></a></div>-->
							<div class="btn-box"><a href="https://spike.aumsecurities.in/" target="_blank" class="theme-btn btn-one"><span>Login / Sign in </span></a></div>
							<div id="google_translate_element1"></div>
							<!--<div class="clients-box">
								{{-- <div class="icon-box"><img src="{{asset('public/frontend/images/icons/key.png')}}" alt="Awesome Image"></div> --}}
								<a href="https://jan.coderdemo.com/newwp/bullion/contact/">Login</a>
							</div>-->
							
						</div>
					</div>
				</div>
			</div>
			<script type="text/javascript">
    function googleTranslateElementInit() {
    // First translation widget
    new google.translate.TranslateElement({
        pageLanguage: 'en',
        includedLanguages: 'mr,en,hi,gu,bn,pa,ta,te,tt,kn,ml'
    }, 'google_translate_element'); // First container

    // Listen for scroll event to trigger initialization of the second widget
    window.addEventListener('scroll', function() {
        var stickyHeader = document.getElementById('google_translate_element1');
        
        // Debugging to ensure scroll position and element visibility
        console.log('Scroll Position: ' + window.scrollY);
        console.log('Sticky Header: ', stickyHeader);

        if (stickyHeader && window.scrollY > 100) {  // Adjust the scroll position as needed
            // If the element is visible and scroll position is correct, initialize second widget
            if (!stickyHeader.classList.contains('initialized')) {
                new google.translate.TranslateElement({
                    pageLanguage: 'en',
                    includedLanguages: 'mr,en,hi,gu,bn,pa,ta,te,tt,kn,ml'
                }, 'google_translate_element1'); // Second container

                // Mark the element as initialized to avoid reinitialization
                stickyHeader.classList.add('initialized');
            }
        }
    });
}


</script>

<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>
		</header>
		<!--<div class="mobile-menu">-->
		<!--	<div class="menu-backdrop"></div>-->
		<!--	<div class="close-btn"><i class="fas fa-times"></i></div>-->
		<!--	<nav class="menu-box">-->
		<!--		<div class="nav-logo"></div>-->
		<!--		<div class="menu-outer">-->
					<!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
		<!--		</div>-->
		<!--		<div class="contact-info">-->
		<!--			<h4>Contact Info</h4>-->
		<!--			<ul>-->
		<!--				<li>806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097.</li>-->
		<!--				<li><a href="tel:8355843430">+91 8355843430</a></li>-->
		<!--				<li><a href="mailto:info@aumsecurities.in">info@aumsecurities.in</a></li>-->
		<!--			</ul>-->
		<!--		</div>-->
		<!--		<div class="social-links">-->
		<!--			<ul class="clearfix">-->
		<!--				<li><a href="https://x.com/?lang=en" target="_blank"><span class="fab fa-twitter"></span></a></li>-->
		<!--				<li><a href="https://www.facebook.com" target="_blank"><span class="fab fa-facebook-square"></span></a></li>-->
		<!--				<li><a href="https://in.pinterest.com/" target="_blank"><span class="fab fa-pinterest-p"></span></a></li>-->
		<!--				<li><a href="https://www.instagram.com/" target="_blank"><span class="fab fa-instagram"></span></a></li>-->
		<!--				<li><a href="https://www.youtube.com/" target="_blank"><span class="fab fa-youtube"></span></a></li>-->
		<!--			</ul>-->
		<!--		</div>-->
		<!--	</nav>-->
		<!--</div>-->
		
	    	<div class="mobile-menu">
			<div class="menu-backdrop"></div>
			<div class="close-btn"><i class="fas fa-times"></i></div>
			<div class="menu-box">
            <nav class='animated bounceInDown'>
	            <ul>
		        <!-- Equity -->
        <li class="sub-menu">
          <a href="{{ route('equity') }}">Equity 
          <!--<div class="fa fa-caret-down right"></div>-->
          </a>
          <!--<ul>-->
          <!--  <li><a href="{{ route('stock_market_news_today') }}">Hot Stocks</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="javascript:void(0);">Price Analysis <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('top_gainers_and_losers') }}">Gainers &amp; Losers</a></li>-->
          <!--      <li><a href="{{ route('outperformers_and_underperformers') }}">Out &amp; Under Performers</a></li>-->
          <!--      <li><a href="{{ route('nse_bse_buyers_and_sellers') }}">Only Buyers &amp; Sellers</a></li>-->
          <!--      <li><a href="{{ route('highest_lowest_stock_price') }}">Highs &amp; Lows</a></li>-->
          <!--      <li><a href="{{ route('advances_and_declines') }}">Advances &amp; Declines</a></li>-->
          <!--      <li><a href="{{ route('five_days_up_and_down') }}">5 Days Up/Down</a></li>-->
          <!--      <li><a href="{{ route('historical_returns_stock_price') }}">Historical Returns</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">Volume Analysis <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('nse_bse_active_volume_analysis') }}">Most Active</a></li>-->
          <!--      <li><a href="{{ route('nse_bse_block_deals') }}">Block Deals</a></li>-->
          <!--      <li><a href="{{ route('nse_bse_bulk_deals') }}">Bulk Deals</a></li>-->
          <!--      <li><a href="{{ route('highest_lowest_delivery') }}">Highest/Lowest Delivery</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">Index Analysis <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('nse_bse_live_indices') }}">Live Indices</a></li>-->
          <!--      <li><a href="{{ route('rising_vdp') }}">Rising VDP</a></li>-->
          <!--      <li><a href="{{ route('rise_volume_delivery_and_fall_in_price') }}">Rising VD Price in Price</a></li>-->
          <!--      <li><a href="{{ route('price_shockers_nse_bse') }}">Price Shockers</a></li>-->
          <!--      <li><a href="{{ route('volume_shockers_nse_bse') }}">Volume Shockers</a></li>-->
          <!--      <li><a href="{{ route('delivery_shockers') }}">Delivery Shockers</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">Other Markets <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('fii_investments_trading_activity') }}">FII Investments</a></li>-->
          <!--      <li><a href="{{ route('dii_investments_trading_activity') }}">DII Investments</a></li>-->
          <!--      <li><a href="{{ route('live_world_indices') }}">World Indices</a></li>-->
          <!--      <li><a href="{{ route('adr_prices_stock_market') }}">ADR Prices</a></li>-->
          <!--      <li><a href="{{ route('nse_bse_stock_market_india') }}">NSE BSE</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="{{ route('fundamental_analysis') }}">Fundamental Analysis</a></li>-->
          <!--  <li><a href="{{ route('sector_performance') }}">Sector Performance</a></li>-->
          <!--  <li><a href="{{ route('stock_market_closing_bell') }}">News Analysis</a></li>-->
          <!--  <li><a href="{{ route('fundamental_analysis') }}">Corporate Action</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/current-affairs-and-political-news">Current Affairs and Political News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/other-stock-market-news">Other Stock Market News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/split-of-face-value">Split of Face Value</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/bse-nse-delisted-companies">BSE/NSE Delisted Companies</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/fii-data-trading-nse-bse">FII Data Trading NSE/BSE</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/global-stock-market-news">Global Stock Market News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/news/forthcoming-bonus-issues">Forthcoming Bonus Issues</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/news/forthcoming-board-meetings">Forthcoming Board Meetings</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/dividend-details">Dividend Details</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/company-name-change-list">Company Name Change List</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/news/stock-market-corporate-news">Stock Market Corporate News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/stock-market-closing-bell">Stock Market Closing Bell</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/stock-market-pulse-news">Stock Market Pulse News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/company-quarterly-results">Company Quarterly Results</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/stock-market-opening-bell">Stock Market Opening Bell</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/news/bse-corporate-announcements">BSE Corporate Announcements</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/stock-market-midday-review">Stock Market Midday Review</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/stock-market-economy-news">Stock Market Economy News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/book-closures">Book Closures</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/equity/rights-issues">Rights Issues</a></li>-->
          <!--</ul>-->
        </li>

        <!-- F&O -->
        <li class="sub-menu">
          <a href="{{ route('derivatives') }}">F&O 
          <!--<div class="fa fa-caret-down right"></div>-->
          </a>
          <!--<ul>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/most-active-contracts-bse-nse">Most Active Contracts</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/nse-bse-top-gainers">Top Gainers</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/top-losers">Top Losers</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/top-value">Top Value</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/derivative/top-volume">Top Volume <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('all_index_futures_price') }}">All Index Futures</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/derivative/most-active-calls-nse-bse">Most Active Calls <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>-->
          <!--      <li><a href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>-->
          <!--      <li><a href="{{ route('derivative_summary_bse_nse') }}">F&O Summary</a></li>-->
          <!--      <li><a href="{{ route('nse_nifty_futures_india') }}">NSE Nifty</a></li>-->
          <!--      <li><a href="{{ route('get_quotes') }}">Get Quotes</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="https://aumsecurities.in/derivative/most-active-puts-bse-nse">Most Active Puts</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">Open Interest <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/derivative/contracts-available-nse-bse">Contract Available</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="https://aumsecurities.in/derivative/basis-in-futures-nse-bse">Basis In Future</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/fii-statistics-bse-nse">FII Data</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/f-and-o-news">F&amp;O News</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/derivative/put-call-ratio-bse-nse">Put Call Ratio</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/comming-soon">MTF</a></li>-->
          <!--</ul>-->
        </li>

        <!-- IPO -->
        <li class="sub-menu">
          <a href="{{ route('ipo') }}">IPO 
          <!--<div class="fa fa-caret-down right"></div>-->
          </a>
          <!--<ul>-->
          <!--  <li class="sub-menu">-->
          <!--    <a href="#">IPO Issues <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="{{ route('current_issues_ipo_bse_nse') }}">Current Issues</a></li>-->
          <!--      <li><a href="{{ route('forthcoming_ipo_issues') }}">Forthcoming Issues</a></li>-->
          <!--      <li><a href="{{ route('closed_ipo_issues') }}">Closed Issues</a></li>-->
          <!--      <li><a href="{{ route('new_listings_ipo_nse_bse') }}">New Listings</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">Performance <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/ipo/best-performers-ipo-nse-bse">Best Performance</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/ipo/ipo-performance-nse-bse">IPO Performance</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="#">News & Analysis <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/ipo/nse-bse-ipo-news">IPO News</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/ipo/ipo-performance-research">IPO Analysis</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/ipo/ipo-draft-prospectus">Draft Prospectus</a></li>-->
          <!--      <li><a href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->
          <!--</ul>-->
        </li>

        <!-- Mutual Funds -->
        <li class="sub-menu">
          <a href="{{ route('mutual_funds') }}">Mutual Funds 
          <!--<div class="fa fa-caret-down right"></div>-->
          </a>
          <!--<ul>-->
          <!--  <li><a href="https://aumsecurities.in/mutual-funds/value-funds">Value Funds</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/mutual-funds/wealth-builder-fund">Wealth Builder Fund <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/flexi-cap-funds">Flexi Cap Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/multi-cap-funds">Multi Cap Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/new-mutual-fund-offer">New Mutual Fund Offer</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/mid-cap-funds">Mid Cap Funds</a></li>-->

          <!--      <li class="sub-menu">-->
          <!--        <a href="https://aumsecurities.in/mutual-funds/hybrid-fund">Hybrid Fund <div class="fa fa-caret-down right"></div></a>-->
          <!--        <ul>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/conservative-hybrid-funds">Conservative Hybrid Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/arbitrage-funds">Arbitrage Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/balanced-hybrid-funds">Balanced Hybrid Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/equity-savings-funds">Equity Savings Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/multi-asset-allocation-funds">Multi Asset Allocation Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/dynamic-asset-allocation-funds">Dynamic Asset Allocation Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/balanced-advantage-funds">Balanced Advantage Funds</a></li>-->
          <!--          <li><a href="https://aumsecurities.in/mutual-funds/aggressive-hybrid-funds">Aggressive Hybrid Funds</a></li>-->
          <!--        </ul>-->
          <!--      </li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="https://aumsecurities.in/mutual-funds/small-cap-funds">Small Cap Funds</a></li>-->
          <!--  <li><a href="https://aumsecurities.in/mutual-funds/large-cap-funds">Large Cap Funds</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/mutual-funds/index-funds">Index Funds <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/nifty-funds">Nifty Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/other-index-funds">Other Index Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/nifty-next-fifty-funds">Nifty Next Fifty Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/sensex-funds">Sensex Funds</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/mutual-funds/sub-bond-fund">Sub Bond Fund <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/dynamic-bond-funds">Dynamic Bond Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/corporate-bond-funds">Corporate Bond Funds</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="https://aumsecurities.in/mutual-funds/tax-saving-funds">Tax Saving Funds</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/mutual-funds/sectoral-funds">Sectoral Funds <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/energy-and-power-funds">Energy and Power Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/auto-sectoral-funds">Auto Sectoral Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/consumption-funds">Consumption Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/infrastructure-funds">Infrastructure Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/technology-funds">Technology Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/pharma-and-health-care-funds">Pharma and Health Care Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/bank-and-financial-services-funds">Bank and Financial Services Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/service-industry-funds">Service Industry Funds</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->

          <!--  <li><a href="https://aumsecurities.in/mutual-funds/mutual-fund-news">Mutual Fund News</a></li>-->

          <!--  <li class="sub-menu">-->
          <!--    <a href="https://aumsecurities.in/mutual-funds/thematic-funds">Thematic Funds <div class="fa fa-caret-down right"></div></a>-->
          <!--    <ul>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/mnc-funds">MNC Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/other-thematic-funds">Other Thematic Funds</a></li>-->
          <!--      <li><a href="https://aumsecurities.in/mutual-funds/global-funds">Global Funds</a></li>-->
          <!--    </ul>-->
          <!--  </li>-->
          <!--</ul>-->
        </li>

        <!-- Other Menu Items -->
<!--        <li class="sub-menu">-->
<!--  <a href="https://aumsecurities.in/investguru">-->
<!--    InvestGuru <div class="fa fa-caret-down right"></div>-->
<!--  </a>-->
<!--  <ul>-->
     
<!--    <li>-->
<!--      <a href="{{ route('why_should_purchase_insurance') }}">-->
<!--        Why Should I Purchase Insurance-->
<!--      </a>-->
<!--    </li>-->
<!--    <li>-->
<!--      <a href="{{ route('why_should_purchase_insurance') }}">Why Should You Invest</a>-->
     
<!--    </li>-->
<!--    <li>-->
<!--      <a class="dropdown-item" href="{{ route('insurance') }}">Insurance</a>-->
    
<!--    </li>-->
<!--    <li>-->
<!--      <a class="dropdown-item" href="https://aumsecurities.in/gold">Gold</a>-->
      
<!--    </li>-->
<!--    <li>-->
<!--      <a class="dropdown-item" href="https://aumsecurities.in/stocks">Stocks</a>-->
      
<!--    </li>-->
<!--    <li>-->
<!--      <a class="dropdown-item" href="https://aumsecurities.in/bonds">Bonds</a>-->
      
<!--    </li>-->
<!--     <li>-->
<!--      <a class="dropdown-item" href="https://aumsecurities.in/real-estate">Real Estate</a>-->
      
<!--    </li>-->
<!--  </ul>-->
<!--</li>-->

        <!--<li><a href="https://aumsecurities.in/comming-soon">Research</a></li>-->
        <li><a href="https://aumsecurities.in/support-center">Support Centre</a></li>
<li class="sub-menu">
  <a href="https://aumsecurities.in/pricing">
    Pricing <div class="fa fa-caret-down right"></div>
  </a>
  <ul>
    <li><a href="https://aumsecurities.in/other-charges">Other Charges</a>
   </li>
  </ul>
</li>
        <li><a href="https://aumsecurities.in/refer-a-friend">Refer &amp; Friend</a></li>
        <li><a href="{{ route('forms_formats') }}">Forms & Formats</a></li>

            	</ul>
            </nav>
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
						<li><a href="https://www.facebook.com/share/173n8vgzGo/?mibextid=wwXIfr" target="_blank"><span class="fab fa-facebook-square"></span></a></li>
						<li><a href="https://in.pinterest.com/" target="_blank"><span class="fab fa-pinterest-p"></span></a></li>
						<li><a href="https://www.instagram.com/aumsecurities_official?igsh=NTNlajQ5dXpmZHVu" target="_blank"><span class="fab fa-instagram"></span></a></li>
						<li><a href="https://www.youtube.com/" target="_blank"><span class="fab fa-youtube"></span></a></li>
					</ul>
				</div>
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
                                        <div class="col-lg-7 col-md-6 col-sm-12 links-column">
                                            <ul class="links-list clearfix">
                                                <ul class="links-list clearfix">
   

<li>
    <a href="{{ route('about_us') }}">About Us</a>
</li>
                                                <li><a href="{{ route('our_founders_show') }}">Our Founders</a></li>
                                                <li><a href="{{ route('contact_us') }}">Contact Us</a></li>
                                                <li><a href="{{ route('escalation_matrix') }}">Escalation Matrix</a></li>
                                                 <!--<li><a href="{{ route('refer_a_friend') }}">Refer & Earn</a></li>-->
                                                <!--<li><a href="https://refer.aumsecurities.in/">Refer & Earn</a></li>-->
                                                <li><a href="{{ route('support.center') }}">Support</a></li>
                                                
                                                <li><a href="{{ route('pricing') }}">Pricing</a></li>
                                                <li><a href="https://aumsecurities.in/other-charges">Other Charges</a></li>
                                                
                                                <li><a href="https://client.aumsecurities.in:4431/Login.aspx?ReturnUrl=%2f" target="_blank">Backoffice Login</a></li>
                                                <li><a href="{{ route('nse-calendar') }}">NSE Holiday Calendar</a></li>
                                                <li><a href="{{ route('bse-calendar') }}">BSE Holiday Calendar</a></li>
                                                <li><a href="{{ route('client.bank.account') }}">Bank Account (clients)</a></li>
                                                <li>
    <a href="javascript:void(0);" 
       data-bs-toggle="modal" 
       data-bs-target="#exampleModal2"
       onclick="openFromFooter = true;">
       Advisory for investors
    </a>
</li>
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
                                                <li><a href="{{ route('investor.charter') }}">Investor Charter</a></li>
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
                                                <li><a href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                                                <li><a href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                                                <li><a href="{{ route('client_acceptance_policy') }}">Client Acceptance Policy</a></li>
                                                <li><a href="{{ route('inactive_trading_account_policy') }}">Inactive Trading Account Policy</a></li>
                                                <li><a href="{{ route('client_code_modification_policy') }}">Client Acceptance Policy (Onboarding Policy)</a></li>
                                                <li><a href="{{ route('sorm_policy') }}">SORM Policy</a></li>
                                                <li><a href="{{ route('pre_funded_policy') }}">Pre Funded Policy</a></li>
                                                <li><a href="{{ route('risk_management_policy') }}">RMS / Internal Control Policy</a></li>
                                                <li><a href="{{ route('voluntary_freeze_policy') }}">Voluntary Freeze Policy</a></li>
                                                <li><a href="{{ route('kyc_aml_policy') }}">KYC - AML Policy / External Policy</a></li>
                                                <li><a href="{{ route('refund_policy') }}">Refund Policy</a></li>
                                                <li><a href="{{ route('aml.cmf') }}">AML & CFT Policy</a></li>
                                                <li><a href="{{ route('surveillance.policy') }}">Surveillance Policy</a></li>
                                                <li><a href="{{ route('good.till.cancelled') }}">Good till Cancelled Policy</a></li>
                                                <li><a href="{{ route('pmla.policy') }}">PMLA Policy</a></li>
                                               <li><a href="{{ route('SOP_surveillance.policy') }}">SOP Surveillance Policy</a></li>
                                                <li><a href="{{ route('rights_and_obligations_owner') }}">Rights & Obligations (CDSL)</a></li>
                                                <li><a href="https://aumsecurities.in/public/assets/documents/Incapacitated%20Investor.pdf">Common SOP for incapacitated investor</a></li>
                                                <li><a href="{{ route('unauthentic_new_circulation') }}">Un-Authentic News Circulation</a></li>
                                                <li><a href="{{ route('facsimile_scanned_signature') }}">Facsimile / Scanned Signature </a></li>
                                                <li><a href="{{ route('outsourcing_of_any_function') }}">Outsourcing of any Function </a></li>
                                                <li><a href="{{ route('management_of_conflict_of_interests') }}">Management of Conflict of Interests</a></li>
                                                <li><a href="{{ route('internal_storage_policy') }}">Internal Shortage Policy</a></li>
                                                <li><a href="{{ route('referral_policy') }}">Referral Policy</a></li>
                                                <li><a href="{{ route('client_unpaid_securities') }}">Policy of Client Unpaid Securities Pledge Account (CUSPA)</a></li>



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
        <li>
          <a href="https://www.facebook.com/share/173n8vgzGo/?mibextid=wwXIfr" target="_blank">
            <i class="fa-brands fa-facebook"></i>
          </a>
        </li>
        <li>
          <a href="https://x.com/?lang=en" target="_blank">
            <i class="fa-brands fa-square-twitter"></i>
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/aumsecurities_official?igsh=NTNlajQ5dXpmZHVu" target="_blank">
            <i class="fa-brands fa-instagram"></i>
          </a>
        </li>
      </ul>
<br><br>
      <!-- App Download Section -->
      <div class="app-download">
        <h3 class="app-title">Invest smarter, trade safer.<br>Download the app.</h3>
        <div class="download-buttons" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
  <a href="https://play.google.com/store/apps/details?id=com.rs.spike" target="_blank">
    <img src="https://upload.wikimedia.org/wikipedia/commons/7/78/Google_Play_Store_badge_EN.svg" alt="Google Play">
  </a>
  <a href="https://apps.apple.com/in/app/spike-stocks-f-o-sip-ipo/id6746782641" target="_blank">
    <img src="https://developer.apple.com/assets/elements/badges/download-on-the-app-store.svg" alt="App Store">
  </a>
</div>
<style>
.download-buttons {
  display: flex;
  justify-content: center; /* center the row */
  gap: 15px;              /* space between buttons */
  margin-top: 20px;
}

.download-buttons img {
  height: 50px; /* adjust size as needed */
}
</style> <style>
   
 
    .download-section {
      text-align: center;
      padding: 40px 20px;
      border-radius: 12px;
    }
 
    .download-section h1 {
      color: #6a4bcf; /* purple text */
    font-size: 19px;
    margin-bottom: 30px;
    }
 
    .download-buttons {
      display: flex;
      justify-content: center;
      gap: 20px;
      flex-wrap: wrap;
    }
 
    .download-buttons a {
      /* display: inline-flex; */
      /* align-items: center; */
      /* text-decoration: none; */
      color: #ffffff;
      /* background-color: #000000; */
      padding: 0px 2px;
      border-radius: 8px;
      /* font-size: 0.9rem; */
      font-weight: 500;
      transition: transform 0.2s;
    }
 
    .download-buttons a img {
height: 32px;
margin-right: 0px;
}


.owl-carousel .owl-item img
Specificity: (0,2,1)
 {
    display: block;
    /* width: 100%; */
}
 
    .download-buttons a:hover {
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
 
  </style>
      </div>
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
								<p> > KYC is one time exercise while dealing in securities markets - once KYC is done through a SEBI registered intermediary (broker, DP, Mutual Fund etc.), you need not undergo the same process again when you approach another intermediary.</p>
								<p> > No need to issue cheques by investors while subscribing to IPO. Just write the bank account number and sign in the application form to authorise your bank to make payment in case of allotment. No worries for refund as the money remains in investor's account.</p>

								<p>> Check your Securities /MF/ Bonds in the consolidated account statement issued by NSDL/CDSL every month.</p>
								<p> > For voluntary freezing / blocking & closing of trading account please send mail to <a href="mailto:support@aumsecurities.in">support@aumsecurities.in</a> from your registered email address.</p>
															
							</div>
						</div>&nbsp
						
							<div class="col-lg-12 col-md-12 col-sm-12 footer-column investor-footer-col">
							<div class="footer-widget contact-widget investor-footer-area">
								<h3>Download Client Registration Documents in Vernacular Language :</h3>
								<div class="widget-content">
								<ul class="main-footer-ul mt-0">
                                    <li>
                                        <a href="https://www.nseindia.com/static/trade/members-client-registration-documents" target="_blank">
                                            https://www.nseindia.com/static/trade/members-client-registration-documents
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/public/assets/documents/Risk disclosure with respect to trading.pdf" target="_blank">
                                            Risk disclosure with respect to trading
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/public/assets/documents/Risk disclosure with respect to trading by individual traders in Equity.pdf" target="_blank">
                                            Risk disclosure with respect to trading by individual traders in Equity
                                        </a>
                                    </li>
                                </ul>
								</div>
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
										<!--<li>AUM Securities Pvt. Ltd. , Registered Office: 806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097. Tel: 9892108287 CIN: U99999MH1993PTCI37979, SEBI Regn. No: INZ000173337; BSE Member ID:3300, NSE Member ID: 08066, DP Regn No: IN-DP-782-2024, DP ID: 12100200,  Mutual Fund ARN: 295791, Compliance officer: Ms Renuka Kale, Mobile No.: 8879670929	. Email: renuka@aumsecurities.in.</li>-->
										<li>AUM Securities Pvt. Ltd. , Registered Office: 806/807, KOSHA KOMMERCIAL KOMPLEX, 8TH FLR., PODDAR ROAD, NR. RAM LEELA MAIDAN, MALAD (E), Mumbai 400097. Tel: 9892108287 CIN: U99999MH1993PTCI37979, SEBI Regn. No: INZ000173337; BSE Member ID:3300, NSE Member ID: 08066, DP Regn No: IN-DP-782-2024, DP ID: 12100200,  Mutual Fund ARN: 295791, Compliance officer: Suba Vijila Nadar, Mobile No.: 7039377315. Email: suba@aumsecurities.in.</li>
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
                                <li><a href="{{ route('rights_and_obligations') }}">Rights & Obligations (Brokers)</a></li>

							<li><a href="{{ route('risk_management_policy') }}">RMS / Internal Control Policy</a></li>
						</ul>
					</div>
				</div>
			</div>
			<div class="footer-bottom">
				<div class="container">
					<div class="bottom-inner">
        				<div class="copyright text-center">
                            <p>&copy; Copyright {{ date('Y') }} <span>AUM Securities</span> All Rights Reserved |  
                                Developed by <a href="https://www.matrixbricks.com/in/" target="_blank">Matrix Bricks</a>| Charts are powered by<a href="https://www.tradingview.com/" target="_blank"> TradingView</a>.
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
	<div class="modal fade" id="exampleModal2" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Header -->
            <div class="modal-header bg-dark text-white">
<h5 class="modal-title d-flex align-items-center" style="color:white;">
    <img src="https://aumsecurities.in/public/frontend/images/Icon (1).png" 
         alt="icon" 
         style="width: 50px;height: 50px;margin-right:10px;">
   ATTENTION INVESTORS!
</h5>                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body" style="font-size:14px; line-height:1.6;">

                <ul class="ps-3">
                    
                    <li class="mb-3">
                        <strong>Beware of guaranteed returns:</strong><br>
Beware of fixed/guaranteed/regular returns/ capital protection schemes. Brokers or their authorized persons or any of their associates are not authorized to offer fixed/guaranteed/regular returns/ capital protection on your investment or authorized to enter into any loan agreement with you to pay interest on the funds offered by you. Please note that in case of default of a member claim for funds or securities given to the broker under any arrangement/ agreement of indicative return will not be accepted by the relevant Committee of the Exchange as per the approved norms.                     </li>

                    <li class="mb-3">
                        <strong>Do not keep funds idle:</strong><br>
Do not keep funds idle with the Stock Broker. Please note that your stock broker has to return the credit balance lying with them, within three working days in case you have not done any transaction within last 30 calendar days. Please note that in case of default of a Member, claim for funds and securities, without any transaction on the exchange will not be accepted by the relevant Committee of the Exchange as per the approved norms.                     </li>

                    <li class="mb-3">
                        <strong>Check account settlements:</strong><br>
                        Check the frequency of accounts settlement opted for. If you have opted for running account, please ensure that your broker settles your account and, in any case, not later than once in 90 days (or 30 days if you have opted for 30 days settlement). In case of declaration of trading member as defaulter, the claims of clients against such defaulter member would be subject to norms for eligibility of claims for compensation from IPF to the clients of the defaulter member. These norms are available on Exchange website at following link: https://www.nseindia.com/invest/about-defaulter-section. 
                    </li>

                    <li class="mb-3">
                        <strong>No direct security transfers:</strong><br>
Brokers are not permitted to accept transfer of securities as margin. Securities offered as margin/ collateral MUST remain in the account of the client and can be pledged to the broker only by way of ‘margin pledge’, created in the Depository system. Clients are not permitted to place any securities with the broker or associate of the broker or authorized person of the broker for any reason. Broker can take securities belonging to clients only for settlement of securities sold by the client.                    </li>

                    <li class="mb-3">
                        <strong>Keep contact details updated:</strong><br>
Always keep your contact details viz. Mobile number/Email ID updated with the stock broker. Email and mobile number is mandatory and you must provide the same to your broker for updation in Exchange records. You must immediately take up the matter with Stock Broker/Exchange if you are not receiving the messages from Exchange/Depositories regularly.                     </li>

                    <li class="mb-3">
                        <strong>Verify trades regularly:</strong><br>
Don't ignore any emails/SMSs received from the Exchange for trades done by you. Verify the same with the Contract notes/Statement of accounts received from your broker and report discrepancy, if any, to your broker in writing immediately and if the Stock Broker does not respond, please take this up with the Exchange/Depositories forthwith.                     </li>

                    <li class="mb-3">
                        <strong>Review weekly statements:</strong><br>
Check messages sent by Exchanges on a weekly basis regarding funds and securities balances reported by the trading member, compare it with the weekly statement of account sent by broker and immediately raise a concern to the exchange if you notice a discrepancy.                     </li>

                    <li class="mb-3">
                        <strong>Avoid unauthorized transfers:</strong><br>
Please do not transfer funds, for the purposes of trading to anyone, including an authorized person or an associate of the broker, other than a SEBI registered Stock broker.”                     </li>

                </ul>

                <div class="alert alert-warning mt-3">
                    Members are advised to take note of the above and comply.
                </div>

                <!--<div class="text-end mt-3">-->
                <!--    <a href="https://www.nseindia.com/invest/about-defaulter-section" target="_blank" class="btn btn-outline-primary btn-sm">-->
                <!--        View Exchange Guidelines-->
                <!--    </a>-->
                <!--</div>-->

            </div>

        </div>
    </div>
</div>
		<!--<div class="modal fade apply-now-home" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">-->
  <!--      	<div class="modal-dialog modal-lg">-->
  <!--      		<div class="modal-content">-->
  <!--      			<div class="modal-header">-->
  <!--      			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
  <!--      			</div>-->
        			
  <!--      			<h2 class="text-center text-white">Zero Charges on All Trades*</h2>-->
  <!--      			<h4 class="text-center text-white">Open Your Account Today</h4>-->
        			
  <!--      			<div class="modal-body">-->
  <!--      				<div class="row align-items-center">-->
  <!--      					<div class="col-4">-->
  <!--      						<div class="popup-img">-->
  <!--      							<img class="text-center" src="{{asset('public/frontend/images/zero.png')}}"/>-->
  <!--      						</div>-->
  <!--      					</div>-->
  <!--      					<div class="col-8">-->
  <!--      						<ul class="list-sec-popup">-->
  <!--      							<li>Account Opening</li>-->
  <!--      							<li>Equity Delivery</li>-->
  <!--      							<li>Mutual Funds</li>-->
  <!--      							<li>F & O</li>-->
  <!--      							<li>Intraday</li>-->
  <!--      						</ul>-->
  <!--      						<form action="{{ route('send_account_enquiry') }}" method="post" class="form-inline">-->
  <!--      					        @csrf-->
  <!--      						    <div class="row clearfix">-->
  <!--      								<div class="col-lg-12 col-md-12 col-sm-12 left-column">-->
  <!--      									<div class="left-content">-->
  <!--      										<div class="form-group">-->
  <!--      											<input type="text" placeholder="Mobile No" name="mobile_no" oninput="validate_mobile_number(this);" required>-->
  <!--      										</div>-->
  <!--      									</div>-->
  <!--      									<div class="message-btn">-->
  <!--      										<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Submit</span></button>-->
  <!--      									</div>-->
  <!--      								</div>-->
  <!--      								<div class="col-lg-3 col-md-5 col-sm-5 left-column"></div>-->
  <!--      							</div>-->
  <!--      							 <div class="check-box">-->
  <!--      								<input class="check" type="checkbox" id="checkbox1">-->
  <!--      								<label for="checkbox1">By proceeding, you agree&nbsp;to&nbsp;all&nbsp;T&amp;C*</label>-->
  <!--      							</div> -->
  <!--      						</form>-->
  <!--      						<a href="{{ route('pricing') }}" target="_blank">*T&C Applied</a>-->
  <!--      					</div>-->
  <!--      				</div>-->
  <!--      			</div>-->
  <!--      			 <div class="modal-footer">-->
  <!--      				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>-->
  <!--      				<button type="button" class="btn btn-primary">Save changes</button>-->
  <!--      			</div> -->
  <!--      		</div>-->
  <!--      	</div>-->
  <!--      </div>-->

    <!--Disable on 04-06-2026-->
        <!--<div class="modal fade apply-now-home" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">-->
        <!--	<div class="modal-dialog modal-lg">-->
        <!--		<div class="modal-content">-->
        <!--			<div class="modal-header">-->
        <!--			    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>-->
        <!--			</div>-->
        			
        		
        			
        <!--			<div class="modal-body">-->

        					
        <!--				<div class="row align-items-center">-->
        <!--				    <div class="col-md-6 popup-sec-top">-->
        <!--				        	<h2 class="text-white">Zero Brokerage</br> on All Trades</h2>-->
        <!--                			<p class="six-month">*for first 3 months</p>-->
        <!--                			<p class="signup-text">Sign up now and claim this </br>limited-time exclusive deal</p>-->

        <!--					</div>-->
        <!--					<div class="col-md-6">-->
        <!--						<div class="popup-img">-->
        <!--						   	<img class="rupees" src="{{asset('public/frontend/images/rupees.png')}}"/>-->
        <!--							<img class="text-center" src="{{asset('public/frontend/images/zero.png')}}"/>-->
        <!--						</div>-->
        <!--					</div>-->
        <!--				</div>-->
        <!--				<div class="row">-->
        <!--				    <div class="col-md-12 form-popup">-->
        <!--				            <form action="{{ route('send_account_enquiry') }}" method="post" class="form-inline">-->
        <!--					        @csrf-->
        <!--						    <div class="row clearfix">-->
        <!--								<div class="col-lg-12 col-md-12 col-sm-12 left-column">-->
        <!--									<div class="left-content">-->
        <!--										<div class="form-group">-->
        <!--											<input type="text" placeholder="Type Phone Number Here" name="mobile_no" oninput="validate_mobile_number(this);" required>-->
        <!--										</div>-->
        <!--									</div>-->
        <!--									<div class="message-btn">-->
        <!--										<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Sign Up</span></button>-->
        <!--									</div>-->
        <!--								</div>-->
        <!--								<div class="col-lg-3 col-md-5 col-sm-5 left-column"></div>-->
        <!--							</div>-->
        <!--						</form>-->
       	<!--			    </div>-->
        <!--				</div>-->
        <!--			</div>-->
        <!--		</div>-->
        <!--	</div>-->
        <!--</div>-->



		<button class="scroll-top scroll-to-target aum-back-to-top-btn" data-target="html">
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
let openFromFooter = false;

window.onload = () => {
    if (!sessionStorage.getItem('modalShown')) {

        // Auto open Modal 2 (first time visit)
        $('#exampleModal2').modal('show');

        sessionStorage.setItem('modalShown', 'true'); 
    }
};

// 👉 Only open Modal 1 if NOT from footer
$('#exampleModal2').on('hidden.bs.modal', function () {
    if (!openFromFooter) {
        $('#exampleModal1').modal('show');
    }
    openFromFooter = false; // reset
});

window.addEventListener('beforeunload', () => {
    sessionStorage.removeItem('modalShown');
});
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
    		<script>
document.querySelectorAll('.dropdown-submenu').forEach(function (submenu) {
    submenu.addEventListener('mouseenter', function () {
        const dropdown = bootstrap.Dropdown.getOrCreateInstance(this.querySelector('.dropdown-toggle'));
        dropdown.show();
    });
    submenu.addEventListener('mouseleave', function () {
        const dropdown = bootstrap.Dropdown.getOrCreateInstance(this.querySelector('.dropdown-toggle'));
        dropdown.hide();
    });
});
</script>

    	@endif
	</body>
</html>