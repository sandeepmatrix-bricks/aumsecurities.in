@extends('layouts.app')

@section('title', 'Current Affairs & Political News 2025 – Economic Impact Reports | AUM Securities')

@section('meta_description', 'Daily current affairs and political updates with economic implications. Analytical coverage linking government policy shifts to market and investor sentiment changes.')

@section('meta')
    <meta name="description" content="Daily current affairs and political updates with economic implications. Analytical coverage linking government policy shifts to market and investor sentiment changes.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Current Affairs And Politics News
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>News Analysis</a></li>
                            <li><a>Current Affairs & Politics</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Current Affairs & Political News Impacting Markets</h1>
    
    <section class="discription">
        <div class="container">
            <p>Stay informed about political and current affairs impacting financial markets with our Current Affairs & Politics section. We analyse legislative changes, government policies, geopolitical tensions, and their implications on market sentiment and investment strategies.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_news_today' ? 'active' : '' }}" href="{{ route('stock_market_news_today') }}">Hot Stocks</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_opening_bell' ? 'active' : '' }}" href="{{ route('stock_market_opening_bell') }}">Opening Bell</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_midday_review' ? 'active' : '' }}" href="{{ route('stock_market_midday_review') }}">Midday Review</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_closing_bell' ? 'active' : '' }}" href="{{ route('stock_market_closing_bell') }}">Closing Bell</a></li>
                <li><a class="{{ Route::currentRouteName() == 'other_stock_market_news' ? 'active' : '' }}" href="{{ route('other_stock_market_news') }}">Other Market</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_corporate_news' ? 'active' : '' }}" href="{{ route('stock_market_corporate_news') }}">Corporate News</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_pulse_news' ? 'active' : '' }}" href="{{ route('stock_market_pulse_news') }}">Market Pulse</a></li>
                <li><a class="{{ Route::currentRouteName() == 'stock_market_economy_news' ? 'active' : '' }}" href="{{ route('stock_market_economy_news') }}">Economy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'company_quarterly_results' ? 'active' : '' }}" href="{{ route('company_quarterly_results') }}">Company Result</a></li>
                <li><a class="{{ Route::currentRouteName() == 'fii_data_trading_nse_bse' ? 'active' : '' }}" href="{{ route('fii_data_trading_nse_bse') }}">FII Position</a></li>
                <li><a class="{{ Route::currentRouteName() == 'global_stock_market_news' ? 'active' : '' }}" href="{{ route('global_stock_market_news') }}">Global Markets</a></li>
                <li><a class="{{ Route::currentRouteName() == 'current_affairs_and_political_news' ? 'active' : '' }}" href="{{ route('current_affairs_and_political_news') }}">Current Affairs & Politics</a></li>
            </ul>
        </div>
    </section>
    
    <section class="knowledge-list-wrap stock-market-news">
    	<div class="container">
    		<div class="row">
    			<div class="btn-box text-right mb-5"><a href="javascript:void(0);" class="theme-btn btn-one"><span>Rss Feed</span></a>
    			</div>
    			<div class="knowledge-text">
    				<ul class="accordion-box" id="news_data_container">
    					
    					
    				</ul>
    			</div>
    			<div class="link-box centred mt-4">
    				<ul class="pagination clearfix" id="pagination">
    					<li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                        <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                        <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
    				</ul>
    			</div>
    		</div>
    	</div>
    </section>
    
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const news_data_container = document.getElementById('news_data_container');
            const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;
    
            function fetch_data(page) 
            {
                let api_url = `https://news.accordwebservices.com/News/GetNewsSection?Top=&PageNo=${page}&PageSize=${items_per_page}&SecId=5&SubSecId=11&NewsID=&FromDate=&ToDate=&Fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    
                fetch(api_url)
                    .then(response => response.json())
                    .then(data => {
                        const total_news = data.Table;
    
                        if(total_news.length > 0) 
                        {
                            const newsHTML = total_news.map(news => {
                                const news_date_string = news.Newsdate;
                                const news_date = new Date(news_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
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