@extends('layouts.app')
@section('title', 'FII Investments & Trading Activity – NSE & BSE Market Data | AUM Securities')

@section('meta_description', 'Track daily Foreign Institutional Investor (FII) activity, including buying and selling patterns in NSE and BSE equities. Get real-time insights to align your trading strategy.')

@section('meta')
    <meta name="description" content="Track daily Foreign Institutional Investor (FII) activity, including buying and selling patterns in NSE and BSE equities. Get real-time insights to align your trading strategy.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        FII Investments
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Other Market</a></li>
                            <li><a>FII Investments</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">FII Investments & Trading Activity – NSE & BSE</h1>
    
    <section class="discription">
        <div class="container">
            <p>Track the latest trends in Foreign Institutional Investor (FII) activity. This section provides insights into FII buying and selling patterns, helping you understand their impact on market liquidity and sentiment.</p>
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
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="sebi" value="SEBI_FII" checked>
                    				<label class="form-check-label" for="sebi">SEBI</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="nse" value="NSE_FII">
                    				<label class="form-check-label" for="nse">NSE</label>
                    			</div>
                    		</div>
                    		<div class="col" id="option_section">
                    			<label for="autoSizingInput" class="visually-hidden">Options</label>
                    			<select class="form-control" name="option_selection" id="option_selection">
                    				<option value="Equity" selected="selected">Equity</option>
                    				<option value="Debt">Debt</option>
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
                                        <th>Reporting Date</th>
                                        <th>Equity/Debt</th>
                                        <th>Gross Purchase (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                        <th>Gross Sale (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                        <th>Net Investments (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                        <th>Net Investments (US ($) million)</th>
                                    </tr>
                                </thead>
                                <tbody id="sebi_data_container">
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
                <div class="tabs-content" id="nse_section" style="display:none;">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Reporting Date</th>
                                        <th>Buy Value (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                        <th>Sale Value (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                        <th>Net Value (<i class="fa-solid fa-indian-rupee-sign"></i> in CR)</th>
                                    </tr>
                                </thead>
                                <tbody id="nse_data_container">
                                    <tr id="nse_loader_row" style="display:none;">
                                        <td colspan="4">
                                            <div id="nse_loader" class="loader"></div>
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
		        const sebi_selection = document.getElementById('sebi');
				const nse_selection = document.getElementById('nse');
				const option_selection = document.getElementById('option_selection');
				
				const option_section = document.getElementById('option_section');
				const sebi_section = document.getElementById('sebi_section');
				const nse_section = document.getElementById('nse_section');
				
		        const sebi_data_container = document.getElementById('sebi_data_container');
		        const nse_data_container = document.getElementById('nse_data_container');
		        const loader_row = document.getElementById('loader_row');
		        const nse_loader_row = document.getElementById('nse_loader_row');
		        
				/*const prev_button = document.getElementById('prev');
                const next_button = document.getElementById('next');
                const current_page_element = document.getElementById('current_page');
        
                let current_page = 1;
                const items_per_page = 10;*/
			
				function fetch_data() 
				{
				    const sebi_nse = sebi_selection.checked ? sebi_selection.value : nse_selection.value;
				    
				    if(sebi_nse === "SEBI_FII")
				    {
				        sebi_section.style.display = "block";
				        option_section.style.display = "block";
				        nse_section.style.display = "none";
				        
    					const option = option_selection.value;
    					
    					let api_url;
    					
    					api_url = `https://stock.accordwebservices.com/NSEStock/GetFIIData?Exchange=${sebi_nse}&Option=${option}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    					
    					loader_row.style.display = 'table-row';
                        sebi_data_container.innerHTML = '';
                        sebi_data_container.appendChild(loader_row);
    					
    					fetch(api_url)
    					.then(response => response.json())
    					.then(data => {
    						const stocks = data.Table;
    						
    						if(stocks.length > 0) 
    		                {
    							const stocksHTML = stocks.map(stock => {
    							    
    							    const reporting_date_string = stock.Date;
                                    const reporting_date = new Date(reporting_date_string);
                                    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                      "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                    ];
                                    const day = reporting_date.getDate();
                                    const month_index = reporting_date.getMonth();
                                    const year = reporting_date.getFullYear();
                                    const formatted_reporting_date = `${day}-${month_names[month_index]}-${year}`;
                                    
    							    var buy_value = parseFloat(stock.B_VALUE).toFixed(2);
    							    var sale_value = parseFloat(stock.S_VALUE).toFixed(2);
    							    var net_value = parseFloat(stock.NET_VALUE).toFixed(2);
    							    
    							    if(option === "Equity")
    							    {
    							        return `
            								<tr>
                                                <td>${formatted_reporting_date}</td>
                                                <td>Equity</td>
                                                <td>${stock.E_G_PURCH}</td>
                                                <td>${stock.E_G_SALES}</td>
                                                <td>${stock.E_N_INVES}</td>
                                                <td>${stock.E_CNIM_EX}</td>
                                            </tr>
                                        `;
    							    }
    							    else if(option === "Debt")
    							    {
    							        return `
            								<tr>
                                                <td>${formatted_reporting_date}</td>
                                                <td>Debt</td>
                                                <td>${stock.PURCH}</td>
                                                <td>${stock.SALES}</td>
                                                <td>${stock.INVES}</td>
                                                <td>${stock.CNIM_EX}</td>
                                            </tr>
                                        `;
    							    }
    							    
                                }).join('');
    			
    							sebi_data_container.innerHTML = stocksHTML;
    							/*current_page_element.textContent = page;*/
    		                }
    		                else
    		                {
    		                    sebi_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">No Data Found</td></tr>';
    		                }
    		                
    		                loader_row.style.display = 'none';
    					})
    					.catch(error => {
    						console.error('Error fetching data:', error);
    						
    						loader_row.style.display = 'none';
                            sebi_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">Error fetching data</td></tr>';
    					});
				    }
				    else if(sebi_nse === "NSE_FII")
				    {
				        option_section.style.display = "none";
				        sebi_section.style.display = "none";
				        nse_section.style.display = "block";
				        
				        let api_url;
    					
    					api_url = `https://stock.accordwebservices.com/NSEStock/GetFIIData?Exchange=NSE_FII&Option=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    					
    					nse_loader_row.style.display = 'table-row';
                        nse_data_container.innerHTML = '';
                        nse_data_container.appendChild(nse_loader_row);
    					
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
                                    const formatted_reporting_date = `${day}-${month_names[month_index]}-${year}`;
                                    
    							    var buy_value = parseFloat(stock.B_VALUE).toFixed(2);
    							    var sale_value = parseFloat(stock.S_VALUE).toFixed(2);
    							    var net_value = parseFloat(stock.NET_VALUE).toFixed(2);
    							    
    							    return `
        								<tr>
                                            <td>${formatted_reporting_date}</td>
                                            <td>${stock.B_VALUE}</td>
                                            <td>${stock.S_VALUE}</td>
                                            <td>${stock.NET_VALUE}</td>
                                        </tr>
                                    `;
    							    
                                }).join('');
    			
    							nse_data_container.innerHTML = stocksHTML;
    							/*current_page_element.textContent = page;*/
    		                }
    		                else
    		                {
    		                    nse_data_container.innerHTML = '<tr><td colspan="4" style="color: red; text-align:center;">No Data Found</td></tr>';
    		                }
    		                
    		                nse_loader_row.style.display = 'none';
    					})
    					.catch(error => {
    						console.error('Error fetching data:', error);
    						
    						nse_loader_row.style.display = 'none';
                            nse_data_container.innerHTML = '<tr><td colspan="4" style="color: red; text-align:center;">Error fetching data</td></tr>';
    					});
				    }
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
				
				sebi_selection.addEventListener('change', function() {
    				fetch_data();
    			});
    			
    			nse_selection.addEventListener('change', function() {
    				fetch_data();
    			});
				
				option_selection.addEventListener('change', function() {
    				fetch_data();
    			});
		});
	</script>
@endsection