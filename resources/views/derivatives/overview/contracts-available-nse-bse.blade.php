@extends('layouts.app')
@section('title', 'Derivative Contracts Available on NSE & BSE | AUM Securities')

@section('meta_description', 'View the complete list of derivative contracts traded on NSE and BSE. Access futures and options data across major indices, sectors, and stocks for smarter trading insights.')

@section('meta')
    <meta name="description" content="View the complete list of derivative contracts traded on NSE and BSE. Access futures and options data across major indices, sectors, and stocks for smarter trading insights.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Contracts Available
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Contracts Available</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Contracts Available for Trading – NSE & BSE Derivatives</h1>
    
    <section class="discription">
        <div class="container">
            <p>Explore the variety of derivative contracts available for trading. This section lists all types of contracts, including futures and options, across various underlying assets, enabling you to find the instruments that best suit your trading needs.</p>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'open_interest_live_nse_bse' ? 'active' : '' }}" href="{{ route('open_interest_live_nse_bse') }}">Open Interest</a></li>
                <li><a class="{{ Route::currentRouteName() == 'contracts_available_nse_bse' ? 'active' : '' }}" href="{{ route('contracts_available_nse_bse') }}">Contracts Available</a></li>
                <li><a class="{{ Route::currentRouteName() == 'basis_in_futures_nse_bse' ? 'active' : '' }}" href="{{ route('basis_in_futures_nse_bse') }}">Basis In Futures</a></li>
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
                                        <th>Series Type</th>
                                        <th>Expiration Date</th>
                                        <th>Days To Expire</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="3">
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
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetAvailableContracts?token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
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
						    
						    const reporting_date_string = stock.expdate;
                            const reporting_date = new Date(reporting_date_string);
                            const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                              "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            const day = reporting_date.getDate();
                            const month_index = reporting_date.getMonth();
                            const year = reporting_date.getFullYear();
                            const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                            
						    /*var todays_change = parseFloat(stock.FaOchg).toFixed(2);*/
						    
						    return `
								<tr>
                                    <td>${stock.Series}</td>
                                    <td>${formatted_expiry_date}</td>
                                    <td>${stock.DayOfExp}</td>
                                </tr>
                            `;
						    
                        }).join('');
		
						stock_data_container.innerHTML = stocksHTML;
						/*current_page_element.textContent = page;*/
	                }
	                else
	                {
	                    stock_data_container.innerHTML = '<tr><td colspan="3" style="color: red; text-align:center;">No Data Found</td></tr>';
	                }
	                
	                loader_row.style.display = 'none';
				})
				.catch(error => {
					console.error('Error fetching data:', error);
					
					loader_row.style.display = 'none';
                    stock_data_container.innerHTML = '<tr><td colspan="3" style="color: red; text-align:center;">Error fetching data</td></tr>';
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