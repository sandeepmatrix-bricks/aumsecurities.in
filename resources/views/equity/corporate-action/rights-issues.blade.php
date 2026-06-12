@extends('layouts.app')
@section('title', 'Rights Issues – NSE & BSE Corporate Action Updates | AUM Securities')

@section('meta_description', 'Track the latest rights issue announcements from NSE and BSE-listed companies. Stay informed about shareholder entitlements and upcoming capital-raising events.')

@section('meta')
    <meta name="description" content="Track the latest rights issue announcements from NSE and BSE-listed companies. Stay informed about shareholder entitlements and upcoming capital-raising events.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Rights Issue
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Corporate Action</a></li>
                            <li><a>Rights Issue</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Rights Issues – Latest Corporate Announcements & Entitlements</h1>
    
    <section class="discription">
        <div class="container">
            <p>Stay updated on rights issues offering existing shareholders the opportunity to purchase additional shares at a discounted price. This section provides details on rights issue terms, subscription dates, and their potential impact on stock dilution and ownership.</p>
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
                                        <th>Company Name</th>
                                        <th>Proportion</th>
                                        <th>Record Date</th>
                                        <th>Ex-Right Date</th>
                                        <th>Premium(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Offer Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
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
					
					api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBonusRightIssues?RType=R&FINCODE=&Top=&PageNo=${page}&Pagesize=${items_per_page}&SortExpression=&SortDirection=&Period=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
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
							    
							    //  Record Date
							    let formatted_record_date = "";
							    
							    const record_date_string = stock.recrd_date;
        						
        						if(!record_date_string || record_date_string.trim() === "") 
                                {
                                    formatted_record_date = "NA";
                                }
                                else
                                {
                                    const record_date = new Date(record_date_string);
                                
                                    const record_day = record_date.getDate();
                                    const record_month_index = record_date.getMonth();
                                    const record_year = record_date.getFullYear();
                                    formatted_record_date = `${record_day}-${month_names[record_month_index]}-${record_year}`;
                                }
                                
                                //  Ex-Bonus Date
                                let formatted_ex_bonus_date = "";
                                
                                const ex_bonus_date_string = stock.ex_date;
                                
                                if(!ex_bonus_date_string || ex_bonus_date_string.trim() === "") 
                                {
                                    formatted_ex_bonus_date = "NA";
                                }
                                else
                                {
                                    const ex_bonus_date = new Date(ex_bonus_date_string);
                                
                                    const ex_bonus_day = ex_bonus_date.getDate();
                                    const ex_bonus_month_index = ex_bonus_date.getMonth();
                                    const ex_bonus_year = ex_bonus_date.getFullYear();
                                    formatted_ex_bonus_date = `${ex_bonus_day}-${month_names[ex_bonus_month_index]}-${ex_bonus_year}`;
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
                                const slug = generate_slug(stock.s_name);
                                const fin_code = stock.fincode;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
                                
							    
							    return `
    								<tr>
                                        <td><a href="${company_details_url}">${stock.s_name}</a></td>
                                        <td>${stock.ratio1}:${stock.ratio2}</td>
                                        <td>${formatted_record_date}</td>
                                        <td>${formatted_ex_bonus_date}</td>
                                        <td>${stock.premprice}</td>
                                        <td>${stock.OFFERPRICE}</td>
                                    </tr>
                                `;
                            }).join('');
			
							stock_data_container.innerHTML = stocksHTML;
							current_page_element.textContent = page;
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