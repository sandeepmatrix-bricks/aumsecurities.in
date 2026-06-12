@extends('layouts.app')
@section('title', 'FII Statistics – NSE & BSE Derivatives Data | AUM Securities')

@section('meta_description', 'Access Foreign Institutional Investor (FII) statistics for NSE and BSE derivatives. Track futures, options, and index activity to make informed trading decisions.')

@section('meta')
    <meta name="description" content="Access Foreign Institutional Investor (FII) statistics for NSE and BSE derivatives. Track futures, options, and index activity to make informed trading decisions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        FII Statistics
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>F&O</a></li>
                            <li><a>FII Statistics</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">FII Statistics – NSE & BSE Markets</h1>
    
    <section class="discription">
        <div class="container">
            <p>Track Foreign Institutional Investors (FII) activity in the derivatives market. This section highlights FII positions in index and stock futures and options, offering insights into their market strategies and impact.</p>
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
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tab-btn-box">
                    <div class="search-inner">
                    	<form class="row align-items-center">
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="sebi" value="SEBI" checked>
                    				<label class="form-check-label" for="sebi">SEBI</label>
                    			</div>
                    		</div>
                    		<div class="col">
                    			<div class="form-check">
                    				<input class="form-check-input" type="radio" name="flexRadioDefault" id="nse" value="NSE">
                    				<label class="form-check-label" for="nse">NSE</label>
                    			</div>
                    		</div>
                    	</form>
                    </div>
                </div>
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Details</th>
                                        <th>Buy No. Of Contracts</th>
                                        <th>Buy Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>
                                        <th>Sell No. Of Contracts</th>
                                        <th>Sell Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>
                                        <!--<th>Net Buy/Sell Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>-->
                                        <th>Open Interest at the EOD(No. of Contracts)</th>
                                        <th>Open Interest at the EOD Value(<i class="fa-solid fa-indian-rupee-sign"></i>in Cr)</th>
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
				
				const stock_data_container = document.getElementById('stock_data_container');
				const loader_row = document.getElementById('loader_row');
			
				function fetch_data() 
				{
				    const sebi_nse = sebi_selection.checked ? sebi_selection.value : nse_selection.value;
				    
					let api_url;
					
					if(sebi_nse === "SEBI")
					{
					    api_url = `https://derivatives.accordwebservices.com/Derivative/GetDerStatisticsSebiNse?ExpDate=&FType=SEBI&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					else if(sebi_nse === "NSE")
					{
					    api_url = `https://derivatives.accordwebservices.com/Derivative/GetDerStatisticsSebiNse?ExpDate=&FType=NSE&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					}
					
					loader_row.style.display = 'table-row';
                    stock_data_container.innerHTML = '';
                    stock_data_container.appendChild(loader_row);
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const stocks = data.Table[0];
						
						if(sebi_nse === "SEBI")
						{
    						var stocksHTML =  `
                    								<tr>
                                                        <td>Index Futures</td>
                                                        <td>${stocks.Ifbuycon}</td>
                                                        <td>${stocks.ifbuyval}</td>
                                                        <td>${stocks.ifsellcon}</td>
                                                        <td>${stocks.ifsellval}</td>
                                                        <td>${stocks.ifbuyoicon}</td>
                                                        <td>${stocks.ifbuyoival}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Index Options</td>
                                                        <td>${stocks.Iobuycon}</td>
                                                        <td>${stocks.iobuyval}</td>
                                                        <td>${stocks.iosellcon}</td>
                                                        <td>${stocks.iosellval}</td>
                                                        <td>${stocks.iobuyoicon}</td>
                                                        <td>${stocks.iobuyoival}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Stock Futures</td>
                                                        <td>${stocks.sfbuycon}</td>
                                                        <td>${stocks.sfbuyval}</td>
                                                        <td>${stocks.sfsellcon}</td>
                                                        <td>${stocks.sfsellval}</td>
                                                        <td>${stocks.sfbuyoicon}</td>
                                                        <td>${stocks.sfbuyoival}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Stock Options</td>
                                                        <td>${stocks.sobuycon}</td>
                                                        <td>${stocks.sobuyval}</td>
                                                        <td>${stocks.sosellcon}</td>
                                                        <td>${stocks.sosellval}</td>
                                                        <td>${stocks.sobuyoicon}</td>
                                                        <td>${stocks.sobuyoival}</td>
                                                    </tr>
                                                `;
						}
						else if(sebi_nse === "NSE")
						{
						    var stocksHTML =  `
                    								<tr>
                                                        <td>Index Futures</td>
                                                        <td>${stocks.IF_BUY_CON}</td>
                                                        <td>${stocks.IF_BUY_VAL}</td>
                                                        <td>${stocks.IF_SELL_CON}</td>
                                                        <td>${stocks.IF_SELL_VAL}</td>
                                                        <td>${stocks.IF_OI_CON}</td>
                                                        <td>${stocks.IF_OI_VAL}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Index Options</td>
                                                        <td>${stocks.IO_BUY_CON}</td>
                                                        <td>${stocks.IO_BUY_VAL}</td>
                                                        <td>${stocks.IO_SELL_CON}</td>
                                                        <td>${stocks.IO_SELL_VAL}</td>
                                                        <td>${stocks.IO_OI_CON}</td>
                                                        <td>${stocks.IO_OI_VAL}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Index Options</td>
                                                        <td>${stocks.SF_BUY_CON}</td>
                                                        <td>${stocks.SF_BUY_VAL}</td>
                                                        <td>${stocks.SF_SELL_CON}</td>
                                                        <td>${stocks.SF_SELL_VAL}</td>
                                                        <td>${stocks.SF_OI_CON}</td>
                                                        <td>${stocks.SF_OI_VAL}</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Index Options</td>
                                                        <td>${stocks.SO_BUY_CON}</td>
                                                        <td>${stocks.SO_BUY_VAL}</td>
                                                        <td>${stocks.SO_SELL_CON}</td>
                                                        <td>${stocks.SO_SELL_VAL}</td>
                                                        <td>${stocks.SO_OI_CON}</td>
                                                        <td>${stocks.SO_OI_VAL}</td>
                                                    </tr>
                                                `;
						}
			
						stock_data_container.innerHTML = stocksHTML;
						
						loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="7" style="color: red; text-align:center;">Error fetching data</td></tr>';
					});
				}
				
				fetch_data();
				
				sebi_selection.addEventListener('change', function() {
    				fetch_data();
    			});
    			
				nse_selection.addEventListener('change', function() {
    				fetch_data();
    			});
		});
	</script>
@endsection