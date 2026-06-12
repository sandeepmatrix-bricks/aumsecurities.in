@extends('layouts.app')
@section('title', 'Latest IPO News 2025 – NSE & BSE Updates, GMP & Listing Insights | AUM Securities')

@section('meta_description', 'Stay updated with the latest NSE and BSE IPO news, grey market premiums, listing day performance, and expert analysis. Get real-time IPO updates and market insights at AUM Securities.')

@section('meta')
    <meta name="description" content="Stay updated with the latest NSE and BSE IPO news, grey market premiums, listing day performance, and expert analysis. Get real-time IPO updates and market insights at AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        NSE BSE IPO News
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>IPO</a></li>
                            <li><a>News & Analysis</a></li>
                            <li><a>IPO News</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">IPO News Today – Latest Updates from NSE & BSE</h1>
    <section class="discription">
        <div class="container">
            <p>Stay updated with the latest news on upcoming and recent IPOs. This section provides breaking news, updates, and key developments related to IPOs, keeping you informed about market trends and opportunities.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_ipo_news' ? 'active' : '' }}" href="{{ route('nse_bse_ipo_news') }}">IPO News</a></li>
                <li><a class="{{ Route::currentRouteName() == 'ipo_performance_research' ? 'active' : '' }}" href="{{ route('ipo_performance_research') }}">IPO Analysis</a></li>
                <li><a class="{{ Route::currentRouteName() == 'ipo_draft_prospectus' ? 'active' : '' }}" href="{{ route('ipo_draft_prospectus') }}">Draft Prospectus</a></li>
                <li><a href="https://ibbs.bseindia.com" target="_blank">IPO Bidding</a></li>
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
					
					api_url = `https://news.accordwebservices.com/News/GetNewsSection?Top=&PageNo=${page}&PageSize=${items_per_page}&SecId=1&SubSecId=2&NewsID=&FromDate=&ToDate=&Fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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