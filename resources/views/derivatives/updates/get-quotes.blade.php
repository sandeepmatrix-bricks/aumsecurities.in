@extends('layouts.app')
@section('title', 'Get Derivative Quotes – Live Futures & Options Prices | AUM Securities')

@section('meta_description', 'Access real-time derivative quotes for NSE and BSE, including futures and options prices. Stay updated with live market data for better trading decisions.')

@section('meta')
    <meta name="description" content="Access real-time derivative quotes for NSE and BSE, including futures and options prices. Stay updated with live market data for better trading decisions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Get Quotes
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>Get Quotes</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Derivative Quotes – Live Futures & Options Price Data</h1>
    
    <section class="discription">
        <div class="container">
            <p>Access real-time quotes for various derivative instruments. This section provides current prices, bid-ask spreads, and other essential data to help you make informed trading decisions in the derivatives market.</p>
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
    
    <section class="pricing-section sec-pad mutual-fund-scheme1">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<label for="autoSizingInput" class="visually-hidden">Instrument</label>
                    			<select class="form-control" name="instrument_selection" id="instrument_selection">
                    				<option value="" selected="selected">Select Instrument</option>
                    			</select>
                    		</div>
                    		<div class="col" id="symbol_section" style="display:none;">
                    			<label for="autoSizingInput" class="visually-hidden">Symbol</label>
                    			<select class="form-control" name="symbol_selection" id="symbol_selection">
                    				<option value="" selected="selected">Select Symbol</option>
                    			</select>
                    		</div>
                    		<div class="col" id="expiry_date_section" style="display:none;">
                    			<label for="autoSizingInput" class="visually-hidden">Expiry Date</label>
                    			<select class="form-control" name="expiry_date_selection" id="expiry_date_selection">
                    				<option value="" selected="selected">Select Expiry Date</option>
                    			</select>
                    		</div>
                    		<div class="col" id="option_type_section" style="display:none;">
                    			<label for="autoSizingInput" class="visually-hidden">Option Type</label>
                    			<select class="form-control" name="option_type_selection" id="option_type_selection">
                    				<option value="" selected="selected">Select Option Type</option>
                    				<option value="PE">PE</option>
                    				<option value="CE">CE</option>
                    			</select>
                    		</div>
                    		<div class="col" id="strike_price_section" style="display:none;">
                    			<label for="autoSizingInput" class="visually-hidden">Strike Price</label>
                    			<select class="form-control" name="strike_price_selection" id="strike_price_selection">
                    				<option value="" selected="selected">Select Strike Price</option>
                    			</select>
                    		</div>
                    		<div class="col">
                    			<button type="button" id="go_button" class="theme-btn btn-three submit-btn">GO</button>
                    		</div>
                    	</form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="strock-info-wrap mutual-fund-scheme get-quotes" id="data_container" style="display:none;">
    	
    	
    	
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
	        const symbol_section = document.getElementById('symbol_section');
			const expiry_date_section = document.getElementById('expiry_date_section');
			const option_type_section = document.getElementById('option_type_section');
			const strike_price_section = document.getElementById('strike_price_section');
			
			const instrument_selection = document.getElementById('instrument_selection');
			const symbol_selection = document.getElementById('symbol_selection');
			const expiry_date_selection = document.getElementById('expiry_date_selection');
			const option_type_selection = document.getElementById('option_type_selection');
			const strike_price_selection = document.getElementById('strike_price_selection');
			
			const data_container = document.getElementById('data_container');
		
		    //  Instrument List
			function fetch_instrument_list() 
			{
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetInstName?token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const list_instruments = data.Table;
	
	                if(list_instruments.length > 0) 
	                {
                        list_instruments.forEach(list_instruments_ind => {
                            var option = document.createElement('option');
                            
                            option.value = list_instruments_ind.instname;
                            
                            option.textContent = list_instruments_ind.InstDesc;
                            
                            instrument_selection.appendChild(option);
                        });
                    }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			//  Symbol List
			function fetch_symbol_list() 
			{
				var instrument = instrument_selection.value;
				
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetSymbol?InstName=${instrument}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const list_symbols = data.Table;
					
					symbol_selection.innerHTML = '<option value="">Select Symbol</option>';
	
	                if(list_symbols.length > 0) 
	                {
                        list_symbols.forEach(list_symbols_ind => {
                            var option = document.createElement('option');
                            
                            option.value = list_symbols_ind.symbol;
                            
                            option.textContent = list_symbols_ind.symbol;
                            
                            symbol_selection.appendChild(option);
                        });
                    }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			//  Expiry Date List
			function fetch_expiry_date_list() 
			{
				var instrument = instrument_selection.value;
				var symbol = symbol_selection.value;
				
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetExpiryDate?InstName=${instrument}&Symbol=${symbol}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const list_expiry_date = data.Table;
					
					expiry_date_selection.innerHTML = '<option value="">Select Expiry Date</option>';
	
	                if(list_expiry_date.length > 0) 
	                {
                        list_expiry_date.forEach(list_expiry_date_ind => {
                            var option = document.createElement('option');
                            
                            var date_parts = list_expiry_date_ind.expdate1.split('.');
                            var formatted_date = new Date(`${date_parts[0]}-${date_parts[1]}-${date_parts[2]}`);
        
                            var day = ('0' + (formatted_date.getDate())).slice(-2);
                            var month = ('0' + (formatted_date.getMonth() + 1)).slice(-2);
                            var year = formatted_date.getFullYear();
                            var formatted_date_string = `${month}/${day}/${year}`;
                            
                            option.value = formatted_date_string;
                            
                            option.textContent = list_expiry_date_ind.expdate;
                            
                            expiry_date_selection.appendChild(option);
                        });
                    }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			//  Strike Price List
			function fetch_strike_price_list() 
			{
				var instrument = instrument_selection.value;
				var symbol = symbol_selection.value;
				var expiry_date = expiry_date_selection.value;
				var option_type = option_type_selection.value;
				
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetSrikePrice?InstName=${instrument}&Symbol=${symbol}&ExpDate=${expiry_date}&OptType=${option_type}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const list_strike_price = data.Table;
					
					strike_price_selection.innerHTML = '<option value="">Select Strike Price</option>';
	
	                if(list_strike_price.length > 0) 
	                {
                        list_strike_price.forEach(list_strike_price_ind => {
                            var option = document.createElement('option');
                            
                            option.value = list_strike_price_ind.StrikePrice;
                            
                            option.textContent = list_strike_price_ind.StrikePrice;
                            
                            strike_price_selection.appendChild(option);
                        });
                    }
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			//  Fetch Data
			function fetch_data() 
			{
				var instrument = instrument_selection.value;
				var symbol = symbol_selection.value;
				var expiry_date = expiry_date_selection.value;
				var option_type = option_type_selection.value;
				var strike_price = strike_price_selection.value;
				
				var date_parts = expiry_date.split('/');
                var formatted_date = new Date(`${date_parts[0]}-${date_parts[1]}-${date_parts[2]}`);

                var day = ('0' + (formatted_date.getDate())).slice(-2);
                var month = ('0' + (formatted_date.getMonth() + 1)).slice(-2);
                var year = formatted_date.getFullYear();
                var formatted_date_string = `${year}.${day}.${month}`;
				
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetQuotes?InstName=${instrument}&Symbol=${symbol}&ExpDate=${formatted_date_string}&OptType=${option_type}&StkPrice=${strike_price}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const quotes = data.Table[0];
					
					//  Expiry Date
					const reporting_date_string = quotes.EXPDATE;
                    const reporting_date = new Date(reporting_date_string);
                    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                      "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                    ];
                    const day = reporting_date.getDate();
                    const month_index = reporting_date.getMonth();
                    const year = reporting_date.getFullYear();
                    const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                    
                    var underlying_value = parseFloat(quotes.Nseltp).toFixed(2);
                    var change_in_open_interest = parseFloat(quotes.chgOpenInt).toFixed(2);
                    var todays_change = parseFloat(quotes.FaOdiff).toFixed(2);
                    var todays_change_difference = parseFloat(quotes.FaOchange).toFixed(2);
					
					const dataHTML = `
						<div class="container">
                    		<table class="table comfin-table table-striped table-hover">
                    			<tbody>
                    				<h5>Contract Specifications</h5>
                    				<tr>
                    					<th>Instrument Type</th>
                    					<th>Underlying</th>
                    					<th>Expiry Date</th>
                    					<th>Option Type</th>
                    					<th>Strike Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                    					<th>Market Lot</th>
                    				</tr>
                    				<tr>
                    					<td>${quotes.INSTNAME}</td>
                    					<td>${quotes.SYMBOL}</td>
                    					<td>${formatted_expiry_date}</td>
                    					<td>${quotes.OPTTYPE === "XX" ? "NA" : quotes.OPTTYPE}</td>
                    					<td>${quotes.STRIKEPRICE == "0" ? "NA" : quotes.STRIKEPRICE}</td>
                    					<td>${quotes.MktLot}</td>
                    				</tr>
                    			</tbody>
                    		</table>
                    		<table class="table comfin-table table-striped table-hover">
                    			<tbody>
                    				<h5>Price Information
                    				</h5>
                    				<tr>
                    					<th>Last Price (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                    					<th>Today's Change (<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                    					<th>Underlying Value</th>
                    				</tr>
                    				<tr>
                    					<td>${quotes.LTP}</td>
                    					<td>${todays_change} (${todays_change_difference}%)</td>
                    					<td>${underlying_value}</td>
                    				</tr>
                    			</tbody>
                    		</table>
                    		<div class="row get-qote-info-table">
                    			<div class="col-sm-6">
                    				<table class="table company-table">
                    					<tbody>
                    						<tr>
                    							<td>
                    								Open Price (<i class="fa-solid fa-indian-rupee-sign"></i>)
                    							</td>
                    							<td class="text-right">
                    								${quotes.OPENPRICE}
                    							</td>
                    						</tr>
                    						<tr>
                    							<td>
                    								Previous Close Price (<i class="fa-solid fa-indian-rupee-sign"></i>)
                    							</td>
                    							<td class="text-right">
                    								${quotes.CLOSEPRICE} 
                    							</td>
                    						</tr>
                    						<tr>
                    							<td>
                    								Today's Range (<i class="fa-solid fa-indian-rupee-sign"></i>)
                    							</td>
                    							<td class="text-right">
                    								${quotes.HIGHPRICE} - ${quotes.LOWPRICE} 
                    							</td>
                    						</tr>
                    						<tr>
                    							<td>
                    								Average Price
                    							</td>
                    							<td class="text-right">
                    								${quotes.AVGTP}
                    							</td>
                    						</tr>
                    						<tr>
                    							<td>
                    								Buy (Size)
                    							</td>
                    							<td class="text-right">
                    								${quotes.BBUYPRICE}(×${quotes.BBUYQTY})
                    							</td>
                    						</tr>
                    						<tr>
                    							<td>
                    								Sell (Size)
                    							</td>
                    							<td class="text-right">
                    								${quotes.BSELLPRICE}(×${quotes.BSELLQTY}) 
                    							</td>
                    						</tr>
                    					</tbody>
                    				</table>
                    			</div>
                    			<div class="col-sm-6">
                    				<div class="chart-wrap">
                    				    <canvas id="myChart" width="400" height="200"></canvas>
                    				    <div id="loader" class="loader"></div>
                    				</div>
                    			</div>
                    		</div>
                    		<table class="table comfin-table table-striped table-hover ">
                    			<tbody>
                    				<h5>Turnover & Open Interest Information
                    				</h5>
                    				<tr>
                    					<th>Volume</th>
                    					<th>Turnover (in <i class="fa-solid fa-indian-rupee-sign"></i> Lakhs )</th>
                    					<th>Open Interest</th>
                    					<th>Change in OI</th>
                    					<th>% Change in OI</th>
                    				</tr>
                    				<tr>
                    					<td>${quotes.TTRDQTY}</td>
                    					<td>${quotes.Turnover}</td>
                    					<td>${quotes.OPENINTEREST}</td>
                    					<td>${quotes.DiffOpenInt}</td>
                    					<td>${change_in_open_interest}</td>
                    				</tr>
                    			</tbody>
                    		</table>
                    	</div>
                    `;
                    
                    data_container.innerHTML = dataHTML;
                    
                    fetch_chart();
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
			}
			
			
			//  Fetch Chart
			function fetch_chart() 
			{
				var instrument = instrument_selection.value;
				var symbol = symbol_selection.value;
				var expiry_date = expiry_date_selection.value;
				var strike_price = strike_price_selection.value;
				
				var loader = document.getElementById('loader');
                loader.style.display = 'block';
				
				var date_parts = expiry_date.split('/');
                var formatted_date = new Date(`${date_parts[0]}-${date_parts[1]}-${date_parts[2]}`);

                var day = ('0' + (formatted_date.getDate())).slice(-2);
                var month = ('0' + (formatted_date.getMonth() + 1)).slice(-2);
                var year = formatted_date.getFullYear();
                var formatted_date_string = `${year}.${month}.${day}`;
                
                let option_type = option_type_selection.value;
                
                if(option_type == "")
                {
                    option_type = "XX";
                }
				
				let api_url;
				
				api_url = `https://derivatives.accordwebservices.com/Derivative/GetChart?InstName=${instrument}&Symbol=${symbol}&ExpDate=${formatted_date_string}&StkPrice=${strike_price}&OptType=${option_type}&ChartType=I&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
				
				const ctx = document.getElementById('myChart').getContext('2d');
				
				ctx.clearRect(0, 0, ctx.canvas.width, ctx.canvas.height);
				
				// Fetch data from API
                fetch(api_url)
                .then(response => response.json())
                .then(data => {
                    // Extract the data from the API response
                    const table = data.Table;
                    const labels = table.map(item => new Date(item.UpdTime));
                    const values = table.map(item => parseFloat(item.LTP));
    
                    // Create the chart
                    const myChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'LTP',
                                data: values,
                                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                                borderColor: 'rgba(75, 192, 192, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                x: {
                                    type: 'time',
                                    time: {
                                        unit: 'minute',
                                        tooltipFormat: 'll HH:mm',
                                    },
                                    title: {
                                        display: true,
                                        text: 'Time'
                                    }
                                },
                                y: {
                                    beginAtZero: false,
                                    title: {
                                        display: true,
                                        text: 'LTP'
                                    }
                                }
                            }
                        }
                    });
                    
                    loader.style.display = 'none';
                })
                .catch(error => {
					console.error('Error fetching data:', error);
					
					loader.style.display = 'none';
				});
			}
			
			
			fetch_instrument_list();
		
		    //  On Change Instrument
			instrument_selection.addEventListener('change', function() {
			    
			    var instrument = instrument_selection.value;
			    
			    symbol_selection.value = "";
			    expiry_date_selection.value = "";
			    option_type_selection.value = "";
			    strike_price_selection.value = "";
			    
                if(instrument == "")
                {
                    symbol_section.style.display = "none";
                    expiry_date_section.style.display = "none";
                    option_type_section.style.display = "none";
                    strike_price_section.style.display = "none";
                }
                else if(instrument == "OPTIDX" || instrument == "OPTSTK")
                {
                    symbol_section.style.display = "block";
                    option_type_section.style.display = "block";
                    strike_price_section.style.display = "block";
                    
                    fetch_symbol_list();
                }
                else
                {
                    symbol_section.style.display = "block";
                    option_type_section.style.display = "none";
                    strike_price_section.style.display = "none";
                    
                    fetch_symbol_list();
                }
                
            });
            
            //  On Change Symbol
			symbol_selection.addEventListener('change', function() {
			    
			    var instrument = instrument_selection.value;
			    var symbol = symbol_selection.value;
			    
			    if(instrument == "OPTIDX" || instrument == "OPTSTK")
                {
                    option_type_section.style.display = "block";
                    strike_price_section.style.display = "block";
                }
                else
                {
                    option_type_section.style.display = "none";
                    strike_price_section.style.display = "none";
                }
			    
                if(symbol == "")
                {
                    expiry_date_section.style.display = "none";
                    option_type_section.style.display = "none";
                    strike_price_section.style.display = "none";
                }
                else
                {
                    expiry_date_section.style.display = "block";
                    
                    fetch_expiry_date_list();
                }
                
            });
            
            //  On Change Option Type
			option_type_selection.addEventListener('change', function() {
			    fetch_strike_price_list();
            });
            
			const go_button = document.getElementById('go_button');
            
            go_button.addEventListener('click', function(event) {
                event.preventDefault();
                
                var instrument = instrument_selection.value;
                var symbol = symbol_selection.value;
                var expiry_date = expiry_date_selection.value;
                var option_type = option_type_selection.value;
                var strike_price = strike_price_selection.value;
                
                if(instrument == "")
                {
                    alert('Please Select Instrument');
                }
                else if(symbol == "")
                {
                    alert('Please Select Symbol');
                }
                else if(expiry_date == "")
                {
                    alert('Please Select Expiry Date');
                }
                else if(instrument == "OPTIDX" && option_type == "" && strike_price == "")
                {
                    alert('Please Select Option Type');
                    alert('Please Select Strike Price');
                }
                else if(instrument == "OPTSTK" && option_type == "" && strike_price == "")
                {
                    alert('Please Select Option Type');
                    alert('Please Select Strike Price');
                }
                else
                {
                    data_container.style.display = "block";
                
                    fetch_data();
                }
            });
		});
	</script>
@endsection