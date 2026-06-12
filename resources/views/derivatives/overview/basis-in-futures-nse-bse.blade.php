@extends('layouts.app')
@section('title', 'Basis in Futures – NSE & BSE Derivative Market Analysis | AUM Securities')

@section('meta_description', 'Futures market basis data tracking premium and discount trends on NSE and BSE. Analytical insights supporting hedging, arbitrage, and futures trading strategies.')

@section('meta')
    <meta name="description" content="Futures market basis data tracking premium and discount trends on NSE and BSE. Analytical insights supporting hedging, arbitrage, and futures trading strategies.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Basis In Futures
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Basis In Futures</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Basis in Futures Trading – NSE & BSE Guide</h1>
    
    <section class="discription">
        <div class="container">
            <p>Understand the basis in futures markets, which is the difference between the spot price and the futures price of an asset. This section provides insights into price discrepancies, helping you make informed decisions on arbitrage opportunities and market trends.</p>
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
                                        <th>Symbol</th>
                                        <th>Future Price (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Spot Price (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Basis (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Basis (%)</th>
                                        <th>Previous Basis (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change (%)</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="7">
                                            <div id="loader" class="loader"></div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="javascript:void(0);" id="prev"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="javascript:void(0);" class="current" id="current_page">1</a></li>
                    <li><a href="javascript:void(0);" id="next"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>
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
		        
			const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;
            
		    function fetch_data(page) 
			{
			    let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetBasisInFutures?Top=&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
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
						    
						    const reporting_date_string = stock.ExpDate;
                            const reporting_date = new Date(reporting_date_string);
                            const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                              "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            const day = reporting_date.getDate();
                            const month_index = reporting_date.getMonth();
                            const year = reporting_date.getFullYear();
                            const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                            
						    var basis = parseFloat(stock.Basis).toFixed(2);
						    var basis_percent = parseFloat(stock.BasisPerchg).toFixed(2);
						    var previous_basis = parseFloat(stock.Prevchg).toFixed(2);
						    var change = parseFloat(stock.change).toFixed(2);
						    
						    return `
								<tr>
                                    <td>${stock.Symbol}</td>
                                    <td>${stock.ltp}</td>
                                    <td>${stock.Spot}</td>
                                    <td>${basis}</td>
                                    <td>${basis_percent}</td>
                                    <td>${previous_basis}</td>
                                    <td>${change}</td>
                                </tr>
                            `;
						    
                        }).join('');
		
						stock_data_container.innerHTML = stocksHTML;
						current_page_element.textContent = page;
	                }
	                else
	                {
	                    stock_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">No Data Found</td></tr>';
	                }
	                
	                loader_row.style.display = 'none';
				})
				.catch(error => {
					console.error('Error fetching data:', error);
					
					loader_row.style.display = 'none';
                    stock_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
			
			fetch_data(1);
		});
	</script>
@endsection