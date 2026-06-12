@extends('layouts.app')
@section('title', 'Upcoming Board Meetings 2025 – NSE & BSE Corporate Calendar | AUM Securities')

@section('meta_description', 'List of forthcoming board meetings with company names, agendas, and schedule details. Reliable corporate event data for informed decision-making in Indian equities.')

@section('meta')
    <meta name="description" content="List of forthcoming board meetings with company names, agendas, and schedule details. Reliable corporate event data for informed decision-making in Indian equities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Forthcoming Corporate Board Meetings
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Corporate Action</a></li>
                            <li><a>Board Meetings</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Upcoming Board Meetings of Listed Companies</h1>
    
    <section class="discription">
        <div class="container">
            <p>Keep track of the scheduled board meetings of listed companies. This section provides information on meeting agendas, including discussions on financial results, strategic decisions, and other significant corporate matters that could impact stock performance.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'bse_corporate_announcements' ? 'active' : '' }}" href="{{ route('bse_corporate_announcements') }}">BSE Announcements</a></li>
                <li><a class="{{ Route::currentRouteName() == 'book_closures' ? 'active' : '' }}" href="{{ route('book_closures') }}">Book Closure</a></li>
                <li><a class="{{ Route::currentRouteName() == 'forthcoming_board_meetings' ? 'active' : '' }}" href="{{ route('forthcoming_board_meetings') }}">Board Meetings</a></li>
                <li><a class="{{ Route::currentRouteName() == 'forthcoming_bonus_issues' ? 'active' : '' }}" href="{{ route('forthcoming_bonus_issues') }}">Bonus Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'rights_issues' ? 'active' : '' }}" href="{{ route('rights_issues') }}">Right Issues</a></li>
                <li><a class="{{ Route::currentRouteName() == 'split_of_face_value' ? 'active' : '' }}" href="{{ route('split_of_face_value') }}">Split Of Face Value</a></li>
                <li><a class="{{ Route::currentRouteName() == 'dividends_details' ? 'active' : '' }}" href="{{ route('dividends_details') }}">Dividend Details</a></li>
                <li><a class="{{ Route::currentRouteName() == 'bse_nse_delisted_companies' ? 'active' : '' }}" href="{{ route('bse_nse_delisted_companies') }}">Delisted Companies</a></li>
                <li><a class="{{ Route::currentRouteName() == 'company_name_change_list' ? 'active' : '' }}" href="{{ route('company_name_change_list') }}">Change Of Names</a></li>
            </ul>
        </div>
    </section>
    
    <section class="knowledge-list-wrap stock-market-news">
    	<div class="container">
    	    <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="todays" value="T" checked>
                    				<label class="form-check-label" for="todays">Today's</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="forthcoming" value="F">
                    				<label class="form-check-label" for="forthcoming">Forthcoming</label>
                    			</div>
                    		</div>
                    	</form>
                    </div>
                </div>
            </div>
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
		    //  Fetch Top Gainer/Looser Stocks Based On Selection
				const todays_selection = document.getElementById('todays');
				const forthcoming_selection = document.getElementById('forthcoming');
		    
				const news_data_container = document.getElementById('news_data_container');
				const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;
			
				function fetch_data(page) 
				{
				    const todays_forthcoming = todays_selection.checked ? todays_selection.value : forthcoming_selection.value;
				    
					let api_url;
					
					if(todays_forthcoming === 'T') 
					{
					    api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBoardMeetingNew?Top=&FINCODE=&MType=T&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					else if(todays_forthcoming === 'F')
					{
					    api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBoardMeetingNew?Top=&FINCODE=&MType=F&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const total_news = data.Table;
		
		                if(total_news.length > 0)
		                {
							const newsHTML = total_news.map(news => {
							    
							    const news_date_string = news.EF_FROMDATE;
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
                							<h4>${news.S_Name}</h4>
                						</div>
                						<div class="acc-content">
                							<div class="text">
                								${news.DETAILS}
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
				
				todays_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
    			
				forthcoming_selection.addEventListener('change', function() {
    				fetch_data(1);
    			});
		});
	</script>
@endsection