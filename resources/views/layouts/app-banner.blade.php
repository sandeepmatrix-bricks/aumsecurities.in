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

.news-ticker-h li a {
  color: #fff !important;
  font-weight: bold;
  font-size: 15px;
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
		
		<header class="main-header">
			<div class="header-lower">
				<div class="container">
					<div class="outer-box">
						<div class="menu-area">
							<div class="logo-box">
								<figure class="logo" style="margin-left:-48% !important; max-width:70% !important;">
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
							<div class="btn-box"><a href="{{ route('open_account') }}" class="theme-btn btn-one"><span>Open Account</span></a></div>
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
		<div class="ticker-wrapper-h ticker-container" style="background-color:#252726 !important;">
  <div class="heading">Updates</div>
    <ul class="news-ticker-h" id="value_data_container">
        <!-- Dynamic data will be inserted here -->
    </ul>
    
  
</div>
<div class="ticker-wrapper-h ticker-container" style="background-color:#252726 !important;">
  <div class="heading">Updates</div>
    <ul class="news-ticker-h" id="value_data_container1">
        <!-- Dynamic data will be inserted here -->
    </ul>
    
  
</div>


		
		@yield('content')
		
		


		
		

	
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

function fetch_value_volume_data1() {
    const value_api_url = `https://stock.accordwebservices.com/NSEStock/GetValueToppers?ExCode=NE83D51S&Group=&IndexCode=&Top=&Option=&PageNo=1&Pagesize=10&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;

    fetch(value_api_url)
        .then(response => response.json())
        .then(data => {
            console.log(data); // Log the response to check the structure

            const value_stocks = data.Table;
            const tickerContainer = document.getElementById('value_data_container1');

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
window.addEventListener('load', () => {
    fetch_value_volume_data1();
});
</script>
		
        
	</body>
</html>