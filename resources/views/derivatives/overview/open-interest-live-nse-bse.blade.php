@extends('layouts.app')
@section('title', 'Open Interest Live – NSE & BSE Futures & Options Data | AUM Securities')

@section('meta_description', 'Track live open interest data for NSE and BSE derivatives. Analyze futures and options positions, trading trends, and market sentiment in real time.')

@section('meta')
    <meta name="description" content="Track live open interest data for NSE and BSE derivatives. Analyze futures and options positions, trading trends, and market sentiment in real time.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Open Interest
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Open Interest</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Live Open Interest Data – F&O Market Trends on NSE/BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Monitor the total number of outstanding derivative contracts with our Open Interest section. This key metric helps you gauge market activity, liquidity, and investor sentiment, providing valuable insights for trading strategies.</p>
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
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="option_selection" id="option_selection">
                    				<option value="HOI">Highest in OI</option>
                    				<option value="LOI">Lowest in OI</option>
                    				<option value="IOIIPR">Increase in OI Increase in Price</option>
                    				<option value="IOIDPR">Increase in OI decrease in Price</option>
                    				<option value="DOIIPR" selected="selected">Decrease in OI Increase in Price</option>
                    				<option value="DOIDPR">Decrease in OI decrease in Price</option>
                    				<option value="IOIIPRIVOL">Increase in O I Increase in Price Increase in Volume</option>
                    				<option value="IOIDPRIVOL">Increase in O I Decrease in Price Increase in Volume</option>
                    				<option value="DOIIPRIVOL">Decrease in O I</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Instrument</label>
                    			<select class="form-control" name="instrument_selection" id="instrument_selection">
                    				<option value="" selected="selected">All Contracts</option>
                    				<option value="FUT">All Futures</option>
                    				<option value="OPT">All Options</option>
                    				<option value="FUTIDX">Index Futures</option>
                    				<option value="FUTSTK">Stock Futures</option>
                    				<option value="OPTIDX">Index Options</option>
                    				<option value="OPTSTK">Stock Options</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Expiry</label>
                    			<select class="form-control" name="expiry_date_selection" id="expiry_date_selection">
                    				<option value="" selected="selected">All Expiry</option>
                    				<option value="27 Jun 2024">27 Jun 2024</option>
                    				<option value="25 Jul 2024">25 Jul 2024</option>
                    				<option value="29 Aug 2024">29 Aug 2024</option>
                    			</select>
                    		</div>
                    	</form>
                    </div>
                </div>
                <div class="tabs-content" id="sebi_section">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Instrument Type</th>
                                        <th>Symbol</th>
                                        <th>Expiry</th>
                                        <th>Option Type</th>
                                        <th>Strike Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>LTP (Prev. Close) (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change In Price (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>(%) Change</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="8">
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
		    const option_selection = document.getElementById('option_selection');
			const instrument_selection = document.getElementById('instrument_selection');
			const expiry_date_selection = document.getElementById('expiry_date_selection');
			
			const stock_data_container = document.getElementById('stock_data_container');
			const loader_row = document.getElementById('loader_row');
	        
			const prev_button = document.getElementById('prev');
            const next_button = document.getElementById('next');
            const current_page_element = document.getElementById('current_page');
    
            let current_page = 1;
            const items_per_page = 10;
			
			function fetch_data(page) 
			{
			    const option = option_selection.value;
			    const symbol = instrument_selection.value;
			    const expiry_date = expiry_date_selection.value;
					
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetOIReports?PageName=OICNT&InstName=&Symbol=${symbol}&ExpDate=${expiry_date}&OptType=&Opt=${option}&Top=&PageNo=${page}&PageSize=${items_per_page}&SortExpression=&SortDirection=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				loader_row.style.display = 'table-row';
                stock_data_container.innerHTML = '';
                stock_data_container.appendChild(loader_row);
                
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const stocks = data.Table;
					
					if(stocks.length > 0) 
	                {
						const stocksHTML = stocks.map((stock, index) => {
						    
						    const reporting_date_string = stock.ExpDate;
                            const reporting_date = new Date(reporting_date_string);
                            const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                              "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                            ];
                            const day = reporting_date.getDate();
                            const month_index = reporting_date.getMonth();
                            const year = reporting_date.getFullYear();
                            const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                            
						    var change_difference = parseFloat(stock.Faodiff).toFixed(2);
						    var change = parseFloat(stock.FaOchg).toFixed(2);
						    var change_percent = parseFloat(stock.OIchg).toFixed(2);
						    var volume_change = parseFloat(stock.FaOQtyChg).toFixed(2);
						    
						    const row_id = index + 1;
                            const target_id = `row-${row_id}`;
						    
						    return `
								<tr data-bs-toggle="collapse" data-bs-target="#${target_id}">
                                    <td><i class="fa-solid fa-plus"></i> ${stock.InstName}</td>
                                    <td>${stock.Symbol}</td>
                                    <td>${formatted_expiry_date}</td>
                                    <td>${stock.OptType}</td>
                                    <td>${stock.Strikepice}</td>
                                    <td>${stock.Ltp}(${stock.PrevLtp})</td>
                                    <td>${change_difference}</td>
                                    <td>${change}</td>
                                </tr>
                                <tr class="collapse accordion-collapse" id="${target_id}" data-bs-parent=".table">
                                    <td> 
                                        <p>OI (Prev. OI): ${stock.OI}(${stock.PrevOI})</p>
                                        <p>Change.in OI: ${stock.OIdiff}</p>
                                        <p>[%]Change: ${change_percent}</p>
                                        <p>[%]Vol.Chg: ${volume_change}</p>
                                    </td>
                                </tr>
                            `;
						    
                        }).join('');
		
						stock_data_container.innerHTML = stocksHTML;
						current_page_element.textContent = page;
	                }
	                else
	                {
	                    stock_data_container.innerHTML = '<tr><td colspan="8" style="color: red; text-align:center;">No Data Found</td></tr>';
	                }
	                
	                loader_row.style.display = 'none';
				})
				.catch(error => {
					console.error('Error fetching data:', error);
					
					loader_row.style.display = 'none';
                    stock_data_container.innerHTML = '<tr><td colspan="8" style="color: red; text-align:center;">Error fetching data</td></tr>';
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
			
			option_selection.addEventListener('change', function() {
				fetch_data(1);
			});
			
			instrument_selection.addEventListener('change', function() {
				fetch_data(1);
			});
			
			expiry_date_selection.addEventListener('change', function() {
				fetch_data(1);
			});
		});
	</script>
@endsection