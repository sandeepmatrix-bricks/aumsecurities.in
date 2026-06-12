@extends('layouts.app')
@section('title', 'ADR Prices – Live US-Listed Indian Stocks Data | AUM Securities')

@section('meta_description', 'Get live ADR (American Depository Receipt) prices for Indian companies listed in the US market. Monitor real-time stock movements and global valuation trends.')

@section('meta')
    <meta name="description" content="Get live ADR (American Depository Receipt) prices for Indian companies listed in the US market. Monitor real-time stock movements and global valuation trends.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        ADR Stock List
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Other Market</a></li>
                            <li><a>ADR Prices</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">ADR Prices – Live American Depository Receipt Market Updates</h1>
    
    <section class="discription">
        <div class="container">
            <p>Access the latest prices of American Depositary Receipts (ADRs) for Indian companies. This section offers insights into how Indian companies are performing in international markets, providing a broader perspective on their valuation.</p>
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
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Symbol</th>
                                        <th>Company Name</th>
                                        <th>Date</th>
                                        <th>LTP($)</th>
                                        <th>Volume(000's)</th>
                                        <th>Change(%)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="6">
                                            <div id="loader" class="loader"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>-->
        </div>
    </section>
    
    <style>
        .loader 
        {
            border: 16px solid #f3f3f3; /* Light grey */
            border-top: 16px solid #3498db; /* Blue */
            border-radius: 50%;
            width: 120px;
            height: 120px;
            animation: spin 2s linear infinite;
            margin: 20px auto; /* Center the loader */
        }
    
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    
    <script>
		document.addEventListener("DOMContentLoaded", function() {
		    //  Fetch News
		        const stock_data_container = document.getElementById('stock_data_container');
		        const loader_row = document.getElementById('loader_row');
		        
				/*const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;*/
			
				function fetch_data() 
				{
				    let api_url;
					
					api_url = `https://stock.accordwebservices.com/OtherMarket/GetAdrPriceLatest?SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					loader_row.style.display = 'table-row';
                    stock_data_container.innerHTML = '';
                    stock_data_container.appendChild(loader_row);
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const stocks = data.Table;
						
						if(stocks.length > 0) 
		                {
							const stocksHTML = stocks.map(stock => {
							    
							    const reporting_date_string = stock.DATE;
                                const reporting_date = new Date(reporting_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = reporting_date.getDate();
                                const month_index = reporting_date.getMonth();
                                const year = reporting_date.getFullYear();
                                const formatted_date = `${day}-${month_names[month_index]}-${year}`;
                                
							    var ltp = parseFloat(stock.PRICE).toFixed(2);
							    var volume = parseFloat(stock.VOLUME).toFixed(2);
							    var change_percent = parseFloat(stock.CHANGE).toFixed(2);
							    
							    return `
    								<tr>
                                        <td>${stock.ADRSYMBOL}</td>
                                        <td>${stock.COMPANY}</td>
                                        <td>${formatted_date}</td>
                                        <td>${ltp}</td>
                                        <td>${volume}</td>
                                        <td>${change_percent}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							/*current_page_element.textContent = page;*/
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
				
				/*prev_button.addEventListener('click', function (event) {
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
                });*/
				
				fetch_data();
		});
	</script>
@endsection