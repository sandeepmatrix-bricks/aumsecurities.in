@extends('layouts.app')
@section('title', 'Book Closures & Record Dates – Corporate Action Tracker | AUM Securities')

@section('meta_description', 'Check book closure and record dates for listed companies on NSE and BSE. Stay informed on dividends, bonus issues, and other corporate actions.')

@section('meta')
    <meta name="description" content="Check book closure and record dates for listed companies on NSE and BSE. Stay informed on dividends, bonus issues, and other corporate actions.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Book Closure
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Corporate Action</a></li>
                            <li><a>Book Closure</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Book Closures – Corporate Action Dates & Shareholder Records</h1>
    
    <section class="discription">
        <div class="container">
            <p>Get details on upcoming book closure dates, critical for determining shareholder eligibility for dividends, bonuses, or other corporate actions. This section helps you stay updated on important dates affecting your stock holdings and entitlements.</p>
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
    
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th style="width:20%;">Company Name</th>
                                        <th style="width:20%;">From Date</th>
                                        <th style="width:20%;">To Date</th>
                                        <th style="width:40%;">Purpose</th>
                                    </tr>
                                </thead>
                                <tbody id="stock_data_container">
                                    <tr id="loader_row" style="display:none;">
                                        <td colspan="4">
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
					
					api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBookClosure?fincode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    //  From Date
							    let formatted_from_date = "";
							    
							    const record_date_string = stock.EF_FROMDATE;
        						
        						if(!record_date_string || record_date_string.trim() === "") 
                                {
                                    formatted_from_date = "NA";
                                }
                                else
                                {
                                    const record_date = new Date(record_date_string);
                                
                                    const record_day = record_date.getDate();
                                    const record_month_index = record_date.getMonth();
                                    const record_year = record_date.getFullYear();
                                    formatted_from_date = `${record_day}-${month_names[record_month_index]}-${record_year}`;
                                }
                                
                                
                                //  To Date
                                let formatted_to_date = "";
                                
                                const ex_bonus_date_string = stock.EF_TODATE;
                                
                                if(!ex_bonus_date_string || ex_bonus_date_string.trim() === "") 
                                {
                                    formatted_to_date = "NA";
                                }
                                else
                                {
                                    const ex_bonus_date = new Date(ex_bonus_date_string);
                                
                                    const ex_bonus_day = ex_bonus_date.getDate();
                                    const ex_bonus_month_index = ex_bonus_date.getMonth();
                                    const ex_bonus_year = ex_bonus_date.getFullYear();
                                    formatted_to_date = `${ex_bonus_day}-${month_names[ex_bonus_month_index]}-${ex_bonus_year}`;
                                }
                                
                                const generate_slug = (text) => {
                                    return text.toString().toLowerCase()
                                        .replace(/\s+/g, '-')           
                                        .replace(/[^\w\-]+/g, '')       
                                        .replace(/\-\-+/g, '-')         
                                        .replace(/^-+/, '')             
                                        .replace(/-+$/, '');            
                                };
                
                                const base_url = "{{ url('/') }}";
                                const slug = generate_slug(stock.S_Name);
                                const fin_code = stock.fincode;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                
							    
							    return `
    								<tr>
                                        <td><a href="${company_details_url}">${stock.S_Name}</a></td>
                                        <td>${formatted_from_date}</td>
                                        <td>${formatted_to_date}</td>
                                        <td>${stock.Details}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							/*current_page_element.textContent = page;*/
		                }
		                else
		                {
		                    stock_data_container.innerHTML = '<tr><td colspan="4" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
		                
		                loader_row.style.display = 'none';
					})
					.catch(error => {
						console.error('Error fetching data:', error);
						
						loader_row.style.display = 'none';
                        stock_data_container.innerHTML = '<tr><td colspan="4" style="color: red; text-align:center;">Error fetching data</td></tr>';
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