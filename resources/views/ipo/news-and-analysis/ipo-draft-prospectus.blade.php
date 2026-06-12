@extends('layouts.app')
@section('title', 'IPO Draft Prospectus (DRHP) 2025 – NSE & BSE Issue Insights | AUM Securities')

@section('meta_description', 'Access the latest IPO draft prospectus (DRHP) with detailed company analysis, financials, and risk factors. Get pre-listing insights for smarter IPO investment decisions at AUM Securities.')

@section('meta')
    <meta name="description" content="Access the latest IPO draft prospectus (DRHP) with detailed company analysis, financials, and risk factors. Get pre-listing insights for smarter IPO investment decisions at AUM Securities.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Draft Prospectus
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>IPO</a></li>
                            <li><a>News & Analysis</a></li>
                            <li><a>Draft Prospectus</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">IPO Draft Prospectus (DRHP) – Company Filings & Key Details</h1>
    <section class="discription">
        <div class="container">
            <p>Access draft prospectuses of upcoming IPOs to get detailed information about the companies planning to go public. This section provides essential details on business models, financials, and risks, allowing you to evaluate potential investments thoroughly.</p>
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
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="2">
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
		    //  Fetch News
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
					
					api_url = `https://ipo.accordwebservices.com/IPO/GetDraftProspectus?PageNo=${page}&PageSize=${items_per_page}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                
							    //  Date
							    const open_date_string = stock.closedate;
                                const open_date = new Date(open_date_string);
                                
                                const open_date_day = open_date.getDate();
                                const open_date_month_index = open_date.getMonth();
                                const open_date_year = open_date.getFullYear();
                                const formatted_date = `${open_date_day}-${month_names[open_date_month_index]}-${open_date_year}`;
                                
                                return `
    								<tr>
                                        <td><a href="${stock.DraftLink}" target="_blank">${stock.scrip_name}</a></td>
                                        <td>${formatted_date}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="2" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="2" style="color: red; text-align:center;">Error fetching data</td></tr>';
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