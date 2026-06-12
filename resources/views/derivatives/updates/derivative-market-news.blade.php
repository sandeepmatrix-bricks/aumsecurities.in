@extends('layouts.app')
@section('title', 'F&O Market News – Latest Derivatives Updates & Analysis | AUM Securities')

@section('meta_description', 'Stay updated with the latest Futures and Options (F&O) market news, trading trends, and analysis. Track derivative market movements for informed investment decisions.')

@section('meta')
    <meta name="description" content="Stay updated with the latest Futures and Options (F&O) market news, trading trends, and analysis. Track derivative market movements for informed investment decisions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        F&O News
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>F&O News</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">F&O Market News – Latest Futures & Options Updates</h1>
    
    <section class="discription">
        <div class="container">
            <p>Stay informed with the latest news and updates in the derivatives market. This section covers significant events, regulatory changes, and market trends affecting derivative trading, keeping you well-informed and prepared.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'get_quotes' ? 'active' : '' }}" href="{{ route('get_quotes') }}">Get Quotes</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_nifty_futures_india' ? 'active' : '' }}" href="{{ route('nse_nifty_futures_india') }}">Nifty Futures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'derivative_summary_bse_nse' ? 'active' : '' }}" href="{{ route('derivative_summary_bse_nse') }}">F&O Summary</a></li>
                <li><a class="{{ Route::currentRouteName() == 'fii_statistics_bse_nse' ? 'active' : '' }}" href="{{ route('fii_statistics_bse_nse') }}">FII Statistics</a></li>
                <li><a class="{{ Route::currentRouteName() == 'daily_settlement_price_bse_nse' ? 'active' : '' }}" href="{{ route('daily_settlement_price_bse_nse') }}">Daily Settlement Price</a></li>
                <li><a class="{{ Route::currentRouteName() == 'list_of_underlying_bse_nse' ? 'active' : '' }}" href="{{ route('list_of_underlying_bse_nse') }}">List Of Underlying</a></li>
                <li><a class="{{ Route::currentRouteName() == 'put_call_ratio_bse_nse' ? 'active' : '' }}" href="{{ route('put_call_ratio_bse_nse') }}">Put Call Ratio</a></li>
                <li><a class="{{ Route::currentRouteName() == 'derivative_market_news' ? 'active' : '' }}" href="{{ route('derivative_market_news') }}">F&O News</a></li>
                <li><a class="{{ Route::currentRouteName() == 'most_active_calls_nse_bse' ? 'active' : '' }}" href="{{ route('most_active_calls_nse_bse') }}">Most Active Calls</a></li>
                <li><a class="{{ Route::currentRouteName() == 'most_active_puts_bse_nse' ? 'active' : '' }}" href="{{ route('most_active_puts_bse_nse') }}">Most Active Puts</a></li>
            </ul>
        </div>
    </section>
    
    <section class="knowledge-list-wrap stock-market-news">
    	<div class="container">
    		<div class="row">
    			<div class="knowledge-text">
    				<ul class="accordion-box" id="news_data_container">
    					
    					
    				</ul>
    			</div>
    			<div class="link-box centred mt-4">
    				<ul class="pagination clearfix">
    					<li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                        <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                        <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
    				</ul>
    			</div>
    		</div>
    	</div>
    </section>
    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch News
				const news_data_container = document.getElementById('news_data_container');
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
					let api_url;
					
					api_url = `https://news.accordwebservices.com/News/GetNewsSection?Top=&PageNo=${page}&PageSize=${items_per_page}&SecId=4&SubSecId=47&NewsID=&FromDate=&ToDate=&Fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const total_news = data.Table;
		
		                if(total_news.length > 0)
		                {
							const newsHTML = total_news.map(news => {
							    
							    const news_date_string = news.Newsdate;
                                const news_date = new Date(news_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = news_date.getDate();
                                const month_index = news_date.getMonth();
                                const year = news_date.getFullYear();
                                const formatted_date = `${month_names[month_index]}-${day}-${year}`;
                                
							    return `
    								<li class="accordion block">
                						<div class="acc-btn">
                							<div class="icon-box"><i class="flaticon-plus"></i></div>
                							<span>${formatted_date}</span>
                							<h4>${news.Heading}</h4>
                						</div>
                						<div class="acc-content">
                							<div class="text">
                								${news.Details}
                							</div>
                						</div>
                					</li>
                                `;
                            }).join('');
			
							news_data_container.innerHTML = newsHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    news_data_container.innerHTML = '<li class="accordion block"><div class="acc-btn"><h4 style="color: red; text-align:center;">No Data Found</h4></div></li>';
		                }
					})
					.catch(error => {
						console.error('Error fetching data:', error);
					});
				}
				
				prev_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    if(current_page > 1) 
                    {
                        current_page--;
                        fetch_data(current_page);
                    }
                });
        
                next_button.addEventListener('click', function (event) {
                    event.preventDefault();
                    current_page++;
                    fetch_data(current_page);
                });
				
				fetch_data(current_page);
		});
	</script>
@endsection