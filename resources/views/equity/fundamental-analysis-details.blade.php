@extends('layouts.app')

@section('title', $title)
@section('meta_description', $description)

@section('meta')

<meta name="description" content="{{ $description }}">
@endsection


@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Company Details
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a href="{{ route('fundamental_analysis') }}">Fundamental Analysis</a></li>
    						<li><a>Company Details</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="strock-info-wrap stock-analysis">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-12 col-md-12 col-sm-12">
					@if($quotes_details_data['Table1'])
						<div class="strock-info-text">
							<h1>{{ strtoupper($quotes_details_data['Table1'][0]['COMPNAME']) }}</h1>
							<ul class="strock-info-list">
								<li><b>BSE : </b> {{ $quotes_details_data['Table'][0]['SCRIPCODE'] }}</li>
								<li><b>NSE : </b> {{ $quotes_details_data['Table1'][0]['SYMBOL'] }}</li>
							</ul>
							<div class="clearfix"></div>
							<div class="row mt-3">
								<div class="col-sm-4">
									<table class="table company-table">
										<tbody>
											<tr>
												<td>
													Market Cap
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ sprintf("%.2f", $quotes_details_data['Table1'][0]['MCAP']) }} Cr.
												</td>
											</tr>
											<tr>
												<td>
													Stock P/E
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ sprintf("%.2f", $quotes_details_data['Table1'][0]['PE']) }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													ROCE
												</td>
												<td class="text-right">
													14.9 %
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
								<div class="col-sm-4">
									<table class="table company-table mktdatawhitebox">
										<tbody>
											<tr>
												<td>
													Current Price
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $quotes_details_data['Table1'][0]['CLOSE_PRICE'] }}
												</td>
											</tr>
											<tr>
												<td>
													Face Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $company_background_data['Table7'][0]['FV'] }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													Book Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 149
												</td>
											</tr>
											<tr>
												<td>
													ROE
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 13.6 %
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
								<div class="col-sm-4">
									<table class="table company-table mktdatawhitebox">
										<tbody>
											<tr>
												<td>
													High / Low
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $quotes_details_data['Table1'][0]['52WeekHigh'] }} / {{ $quotes_details_data['Table1'][0]['52WeekLow'] }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													Dividend Yield
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 0.17 %
												</td>
											</tr>
											<tr>
												<td>
													Face Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 10.0
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
							</div>
							{{-- <p><b>Add ratio to table</b>
							</p>
							<div class="row mt-2">
								<div class="col-md-6">
									<div class="search-inner">
										<form action="index.html" method="post">
											<div class="form-group">
												<input type="search" name="search-field" placeholder="eg. Promoter holding" required="">
												<button type="submit"><i class="flaticon-loupe"></i></button>
											</div>
										</form>
									</div>
								</div>
								<div class="col-md-6 text-right">
									<div class="smaller">
										<a href="">
										<i class="fa fa-pencil"></i>
										<span class="upper font-weight-500 letter-spacing">Edit ratios</span>
										</a>
									</div>
								</div>
							</div> --}}
						</div>
					@else
						<div class="strock-info-text">
							<h1>{{ strtoupper($quotes_details_data['Table'][0]['COMPNAME']) }}</h1>
							<ul class="strock-info-list">
								<li><b>BSE : </b> {{ $quotes_details_data['Table'][0]['SCRIPCODE'] }}</li>
								<li><b>NSE : </b> NA</li>
							</ul>
							<div class="clearfix"></div>
							<div class="row mt-3">
								<div class="col-sm-4">
									<table class="table company-table">
										<tbody>
											<tr>
												<td>
													Market Cap
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ sprintf("%.2f", $quotes_details_data['Table'][0]['MCAP']) }} Cr.
												</td>
											</tr>
											<tr>
												<td>
													Stock P/E
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ sprintf("%.2f", $quotes_details_data['Table'][0]['PE']) }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													ROCE
												</td>
												<td class="text-right">
													14.9 %
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
								<div class="col-sm-4">
									<table class="table company-table mktdatawhitebox">
										<tbody>
											<tr>
												<td>
													Current Price
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $quotes_details_data['Table'][0]['CLOSE_PRICE'] }}
												</td>
											</tr>
											<tr>
												<td>
													Face Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $company_background_data['Table7'][0]['FV'] }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													Book Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 149
												</td>
											</tr>
											<tr>
												<td>
													ROE
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 13.6 %
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
								<div class="col-sm-4">
									<table class="table company-table mktdatawhitebox">
										<tbody>
											<tr>
												<td>
													High / Low
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i>{{ $quotes_details_data['Table'][0]['52WeekHigh'] }} / {{ $quotes_details_data['Table'][0]['52WeekLow'] }}
												</td>
											</tr>
											{{-- <tr>
												<td>
													Dividend Yield
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 0.17 %
												</td>
											</tr>
											<tr>
												<td>
													Face Value
												</td>
												<td class="text-right">
													<i class="fa-solid fa-indian-rupee-sign"></i> 10.0
												</td>
											</tr> --}}
										</tbody>
									</table>
								</div>
							</div>
							{{-- <p><b>Add ratio to table</b>
							</p>
							<div class="row mt-2">
								<div class="col-md-6">
									<div class="search-inner">
										<form action="index.html" method="post">
											<div class="form-group">
												<input type="search" name="search-field" placeholder="eg. Promoter holding" required="">
												<button type="submit"><i class="flaticon-loupe"></i></button>
											</div>
										</form>
									</div>
								</div>
								<div class="col-md-6 text-right">
									<div class="smaller">
										<a href="">
										<i class="fa fa-pencil"></i>
										<span class="upper font-weight-500 letter-spacing">Edit ratios</span>
										</a>
									</div>
								</div>
							</div> --}}
						</div>
					@endif
    			</div>
    		</div>
    	</div>
    </section>
	<section class="stock-analysis mb-5">
    	<div class="container">
    		<div class="row">
				<div class="col-lg-12 col-md-12 col-sm-12 content-column">
					<div class="content-box">
						<div class="sec-title">
							<h3 class="wow fadeInUp animated">About</h3>
						</div>
						<div class="text-box">
							<p>{{ $company_about_data['Table'][0]['COMPANY_BRIEF'] }}</p>
						</div>
					</div>
				</div>
			</div>
    	</div>
    </section>
    <section class="chart mb-5">
    	<div class="container">
    		<div class="chart-wrap">
                <div id="filters">
                    <div class="filter-group">
                        <button id="btnBSE" onclick="fetch_price_chart('{{ $fin_code }}', 'BSE')" class="active-exchange">BSE</button>
            
                        @if($nse_data['Table'])
                            <button id="btnNSE" onclick="fetch_price_chart('{{ $fin_code }}', 'NSE')">NSE</button>
                        @endif
                    </div>
                    <div class="filter-group">
                        <button id="btn1D" onclick="change_date_range('1D')" class="active-date">1D</button>
                        <button id="btn1M" onclick="change_date_range('1M')">1M</button>
                        <button id="btn3M" onclick="change_date_range('3M')">3M</button>
                        <button id="btn1Y" onclick="change_date_range('1Y')">1Y</button>
                        <button id="btn3Y" onclick="change_date_range('3Y')">3Y</button>
                        <button id="btn5Y" onclick="change_date_range('5Y')">5Y</button>
                    </div>
                </div>
            
                <canvas id="price_chart"></canvas>
                <div id="price_chart_loader" class="loader"></div>
            </div>
    	</div>
    </section>
	<section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Peer Comparison</h2>
    		{{-- <p>Sector:Banks</p> --}}
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="peer_comparison">
    				<thead>
    					<th>Sr. No.</th>
						<th>Company Name</th>
						<th>Close Price (Rs.)</th>
						<th>P/E</th>
						<th>MCap</th>
						<th>Yield (%)</th>
						<th>Sales Turnover</th>
						<th>Return %</th>
						<th>BV</th>
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    	</div>
    </section>
    <section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Quarterly Results</h2>
    		<p>Consolidated Figures in Rs. Crores</p>
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="quaterly_result">
    				<thead>
    					
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    	</div>
    </section>
    <section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Profit & Loss</h2>
    		<p>Consolidated Figures in Rs. Crores</p>
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="profit_and_loss">
    				<thead>
    					
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    		{{-- <div class="row mt-3">
    			<div class="col-md-3">
    				<table class="table comfin-table table-striped table-hover ">
    					<tbody>
    						<tr>
    							<th>Instrument Type</th>
    							<th></th>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    					</tbody>
    				</table>
    			</div>
    			<div class="col-md-3">
    				<table class="table comfin-table table-striped table-hover ">
    					<tbody>
    						<tr>
    							<th>Instrument Type</th>
    							<th></th>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    					</tbody>
    				</table>
    			</div>
    			<div class="col-md-3">
    				<table class="table comfin-table table-striped table-hover ">
    					<tbody>
    						<tr>
    							<th>Instrument Type</th>
    							<th></th>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    					</tbody>
    				</table>
    			</div>
    			<div class="col-md-3">
    				<table class="table comfin-table table-striped table-hover ">
    					<tbody>
    						<tr>
    							<th>Instrument Type</th>
    							<th></th>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    						<tr>
    							<td>10 Years:</td>
    							<td>9%</td>
    						</tr>
    					</tbody>
    				</table>
    			</div>
    		</div> --}}
    	</div>
    </section>
	<section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Balance Sheet</h2>
    		<p>Consolidated Figures in Rs. Crores</p>
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="balance_sheet">
    				<thead>
    					
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    	</div>
    </section>
    <section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Ratios</h2>
    		<p>Consolidated Figures in Rs. Crores</p>
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="financial_ratios">
    				<thead>
    					
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    	</div>
    </section>
    <section class="pricing-section stock-analysis-details">
    	<div class="container">
    		<h2 class="wow fadeInUp animated">Shareholding Pattern</h2>
    		<p>Numbers in percentages</p>
    		<div class="table-responsive mt-3">
    			<table class="table accordion table-striped" id="shareholding_pattern">
    				<thead>
    					
    				</thead>
    				<tbody>
    					
    				</tbody>
    			</table>
    		</div>
    	</div>
    </section>

	{{-- Quaterly Results --}}
	<script>
        document.addEventListener('DOMContentLoaded', function() {
            const fin_code = '{{ $fin_code }}';
            const api_url = `https://company.accordwebservices.com/Company/GetResults_New?Mode=S&FinCode=${fin_code}&YearCount=12&RType=Q&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;

            fetch(api_url)
                .then(response => response.json())
                .then(data => {
                    populate_header(data.Table1);
                    populate_table(data.Table1);
                })
                .catch(error => console.error('Error fetching data:', error));
        });

        function populate_header(data) 
		{
            const table_head = document.querySelector('#quaterly_result thead');
            let header_row = document.createElement('tr');
            
            let empty_header = document.createElement('th');
            header_row.appendChild(empty_header);

            let quarters = new Set();

            data.forEach(item => {
                Object.keys(item).forEach(key => {
                    if(key !== 'Particulars') 
					{
                        quarters.add(key);
                    }
                });
            });

            let sorted_quarters = Array.from(quarters).sort();

            sorted_quarters.forEach(quarter => {
                let headerCell = document.createElement('th');
                headerCell.textContent = quarter;
                header_row.appendChild(headerCell);
            });

            table_head.appendChild(header_row);
        }

        function populate_table(data) 
		{
            const table_body = document.querySelector('#quaterly_result tbody');

            data.forEach(item => {
                let row = document.createElement('tr');
                let particulars_cell = document.createElement('td');
                particulars_cell.textContent = item.Particulars.trim();
                row.appendChild(particulars_cell);

                let quarters = Object.keys(item).filter(key => key !== 'Particulars').sort();

                quarters.forEach(quarter => {
                    let cell = document.createElement('td');
                    cell.textContent = item[quarter] || '-';
                    row.appendChild(cell);
                });

                table_body.appendChild(row);
            });
        }
    </script>

	{{-- Profit & Loss --}}
	<script>
        document.addEventListener('DOMContentLoaded', function() {
            const fin_code = '{{ $fin_code }}';
            const api_url = `https://company.accordwebservices.com/Company/GetProfitandLose_New?Mode=S&FinCode=${fin_code}&YearCount=5&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;

            fetch(api_url)
                .then(response => response.json())
                .then(data => {
                    pl_populate_header(data.Table1);
                    pl_populate_table(data.Table1);
                })
                .catch(error => console.error('Error fetching data:', error));
        });

        function pl_populate_header(data) 
		{
            const table_head = document.querySelector('#profit_and_loss thead');
            let header_row = document.createElement('tr');
            
            let empty_header = document.createElement('th');
            header_row.appendChild(empty_header);

            let quarters = new Set();

            data.forEach(item => {
                Object.keys(item).forEach(key => {
                    if(key !== 'Particulars') 
					{
                        quarters.add(key);
                    }
                });
            });

            let sorted_quarters = Array.from(quarters).sort();

            sorted_quarters.forEach(quarter => {
                let headerCell = document.createElement('th');
                headerCell.textContent = quarter;
                header_row.appendChild(headerCell);
            });

            table_head.appendChild(header_row);
        }

        function pl_populate_table(data) 
		{
			const table_body = document.querySelector('#profit_and_loss tbody');

			data.forEach(item => {
				let row = document.createElement('tr');
				let particulars_cell = document.createElement('td');
				// Replace &nbsp; with a space and trim any leading/trailing whitespace
				particulars_cell.textContent = item.Particulars.replace(/&nbsp;/g, ' ').trim();
				row.appendChild(particulars_cell);

				let quarters = Object.keys(item).filter(key => key !== 'Particulars').sort();

				quarters.forEach(quarter => {
					let cell = document.createElement('td');
					cell.textContent = item[quarter] || '-';
					row.appendChild(cell);
				});

				table_body.appendChild(row);
			});
		}
    </script>

	{{-- Balance Sheet --}}
	<script>
        document.addEventListener('DOMContentLoaded', function() {
            const fin_code = '{{ $fin_code }}';
            const api_url = `https://company.accordwebservices.com/Company/GetBalanceSheet_New?Mode=S&FinCode=${fin_code}&YearCount=5&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;

            fetch(api_url)
                .then(response => response.json())
                .then(data => {
                    bs_populate_header(data.Table1);
                    bs_populate_table(data.Table1);
                })
                .catch(error => console.error('Error fetching data:', error));
        });

        function bs_populate_header(data) 
		{
            const table_head = document.querySelector('#balance_sheet thead');
            let header_row = document.createElement('tr');
            
            let empty_header = document.createElement('th');
            header_row.appendChild(empty_header);

            let quarters = new Set();

            data.forEach(item => {
                Object.keys(item).forEach(key => {
                    if(key !== 'Particulars') 
					{
                        quarters.add(key);
                    }
                });
            });

            let sorted_quarters = Array.from(quarters).sort();

            sorted_quarters.forEach(quarter => {
                let headerCell = document.createElement('th');
                headerCell.textContent = quarter;
                header_row.appendChild(headerCell);
            });

            table_head.appendChild(header_row);
        }

        function bs_populate_table(data) 
		{
			const table_body = document.querySelector('#balance_sheet tbody');

			data.forEach(item => {
				let row = document.createElement('tr');
				let particulars_cell = document.createElement('td');
				// Replace &nbsp; with a space and trim any leading/trailing whitespace
				particulars_cell.textContent = item.Particulars.replace(/&nbsp;/g, ' ').trim();
				row.appendChild(particulars_cell);

				let quarters = Object.keys(item).filter(key => key !== 'Particulars').sort();

				quarters.forEach(quarter => {
					let cell = document.createElement('td');
					cell.textContent = item[quarter] || '-';
					row.appendChild(cell);
				});

				table_body.appendChild(row);
			});
		}
    </script>

	{{-- Financial Ratios --}}
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const fin_code = '{{ $fin_code }}';
			const api_url = `https://company.accordwebservices.com/Company/GetFinanceRatios_New?Mode=F&FinCode=${fin_code}&YearCount=5&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
	
			fetch(api_url)
				.then(response => response.json())
				.then(data => {
					const roe_data = data.Table1.filter(item => item.Particulars.trim() === '&nbsp;&nbsp;&nbsp;ROE(%)');
					fr_populate_header(roe_data);
					fr_populate_table(roe_data);
				})
				.catch(error => console.error('Error fetching data:', error));
		});
	
		function fr_populate_header(data) 
		{
			const table_head = document.querySelector('#financial_ratios thead');
			let header_row = document.createElement('tr');
			
			let empty_header = document.createElement('th');
			header_row.appendChild(empty_header);
	
			let quarters = new Set();
	
			data.forEach(item => {
				Object.keys(item).forEach(key => {
					if(key !== 'Particulars') {
						quarters.add(key);
					}
				});
			});
	
			let sorted_quarters = Array.from(quarters).sort();
	
			sorted_quarters.forEach(quarter => {
				let headerCell = document.createElement('th');
				headerCell.textContent = quarter;
				header_row.appendChild(headerCell);
			});
	
			table_head.appendChild(header_row);
		}
	
		function fr_populate_table(data) 
		{
			const table_body = document.querySelector('#financial_ratios tbody');
	
			data.forEach(item => {
				let row = document.createElement('tr');
				let particulars_cell = document.createElement('td');
				
				particulars_cell.textContent = item.Particulars.replace(/&nbsp;/g, ' ').trim();
				row.appendChild(particulars_cell);
	
				let quarters = Object.keys(item).filter(key => key !== 'Particulars').sort();
	
				quarters.forEach(quarter => {
					let cell = document.createElement('td');
					cell.textContent = item[quarter] ? item[quarter] + '%' : '-';
					row.appendChild(cell);
				});
	
				table_body.appendChild(row);
			});
		}
	</script>

	{{-- Shareholding Pattern --}}
	<script>
		document.addEventListener('DOMContentLoaded', function() {
			const fin_code = '{{ $fin_code }}';
			const api_url = `https://company.accordwebservices.com/company/Getshareholding_New?mode=&fincode=${fin_code}&YearCount=12&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
	
			fetch(api_url)
				.then(response => response.json())
				.then(data => {
                    sp_populate_header(data.Table1);
                    sp_populate_table(data.Table1);
                })
				.catch(error => console.error('Error fetching data:', error));
		});
	
		function sp_populate_header(data) 
		{
			const table_head = document.querySelector('#shareholding_pattern thead');
			let header_row = document.createElement('tr');
			
			let empty_header = document.createElement('th');
			header_row.appendChild(empty_header);
	
			let quarters = new Set();
	
			data.forEach(item => {
				Object.keys(item).forEach(key => {
					if(key !== 'Particulars') {
						quarters.add(key);
					}
				});
			});
	
			let sorted_quarters = Array.from(quarters).sort();
	
			sorted_quarters.forEach(quarter => {
				let headerCell = document.createElement('th');
				headerCell.textContent = quarter;
				header_row.appendChild(headerCell);
			});
	
			table_head.appendChild(header_row);
		}
	
		function sp_populate_table(data) 
		{
			const table_body = document.querySelector('#shareholding_pattern tbody');
	
			data.forEach(item => {
				let row = document.createElement('tr');
				let particulars_cell = document.createElement('td');
				
				particulars_cell.textContent = item.Particulars.replace(/&nbsp;/g, ' ').trim();
				row.appendChild(particulars_cell);
	
				let quarters = Object.keys(item).filter(key => key !== 'Particulars').sort();
	
				quarters.forEach(quarter => {
					let cell = document.createElement('td');
					cell.textContent = item[quarter] ? item[quarter] : '-';
					row.appendChild(cell);
				});
	
				table_body.appendChild(row);
			});
		}
	</script>

	<script>
		document.addEventListener('DOMContentLoaded', () => {
			const fin_code = '{{ $fin_code }}';
			const apiUrl = `https://company.accordwebservices.com/Company/ShowPeerCompDataTop?FinCode=${fin_code}&PageNo=1&PageSize=5&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
			const tableBody = document.querySelector('#peer_comparison tbody');
	
			fetch(apiUrl)
				.then(response => response.json())
				.then(data => {
					const rows = data.Table.map(item => {
						return `<tr>
							<td>${item.srno}</td>
							<td>${item.SNAME}</td>
							<td>${item.CLOSE1}</td>
							<td>${item.PE}</td>
							<td>${parseFloat(item.MCAP).toFixed(2)}</td>
							<td>${item.YIELD}</td>
							<td>${parseFloat(item.SALES_TURNOVER).toFixed(2)}</td>
							<td>${item.PerReturn}</td>
							<td>${parseFloat(item.BV).toFixed(2)}</td>
						</tr>`;
					}).join('');
		
					tableBody.innerHTML = rows;
				})
				.catch(error => {
					console.error('Error fetching data:', error);
				});
		});
	</script>

	<!-- Fetch Price Chart -->
	<!--<script>
	    let fin_code = '{{ $fin_code }}';
        let api_url = "https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=${fin_code}&DateOption=M&DateCount=1&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
        let date_option = 'M';
        let date_count = 1;
        let current_exchange = 'BSE';
        let chart;

        function fetch_price_chart(fincode, exchange = 'BSE') 
        {
            current_exchange = exchange;
            
            if(exchange === 'NSE') 
            {
                api_url = `https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=H&FINCODE=${fincode}&DateOption=${date_option}&DateCount=${date_count}&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
            } 
            else 
            {
                api_url = `https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=H&FINCODE=${fincode}&DateOption=${date_option}&DateCount=${date_count}&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
            }
            
            fetch(api_url)
            .then(response => response.json())
            .then(data => update_chart(data.Table));

            update_active_exchange_button(exchange);
        }

        function change_date_range(range) 
        {
            if(['1Y', '3Y', '5Y'].includes(range)) 
            {
                date_option = 'Y';
                date_count = parseInt(range);
            } 
            else 
            {
                date_option = 'M';
                date_count = parseInt(range);
            }
            
            fetch_price_chart('{{ $fin_code }}', current_exchange);
            
            update_active_date_button(range);
        }

        function update_active_exchange_button(exchange) 
        {
            document.querySelectorAll('.filter-group button').forEach(button => {
                button.classList.remove('active-exchange');
            });
            
            document.getElementById(`btn${exchange}`).classList.add('active-exchange');
        }

        function update_active_date_button(range) 
        {
            document.querySelectorAll('.filter-group button').forEach(button => {
                button.classList.remove('active-date');
            });
            
            document.getElementById(`btn${range}`).classList.add('active-date');
        }

        function update_chart(data) 
        {
            const labels = data.map(item => new Date(item.Date).toLocaleDateString());
            const prices = data.map(item => parseFloat(item.price));
            
            var price_chart_loader = document.getElementById('price_chart_loader');
            price_chart_loader.style.display = 'block';

            if(chart) 
            {
                chart.destroy();
            }

            const ctx = document.getElementById('price_chart').getContext('2d');
            
            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Stock Price',
                        data: prices,
                        fill: true,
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
                                unit: 'day'
                            }
                        },
                        y: {
                            beginAtZero: false
                        }
                    }
                }
            });
            
            price_chart_loader.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', () => {
            update_active_exchange_button('BSE');
            update_active_date_button('1M');
            
            fetch_price_chart('{{ $fin_code }}', 'BSE');
        });
    </script>-->
    
    <script>
    	let fin_code = '{{ $fin_code }}';
    	let type = 'I';
    	let date_option = '';
    	let date_count = '';
    	let current_exchange = 'BSE';
    	let chart;
    
    	function fetch_price_chart(fincode, exchange = 'BSE') 
    	{
    		current_exchange = exchange;
    		
    		let api_url = '';
    		if(exchange === 'NSE') 
    		{
    			api_url = `https://stock.accordwebservices.com/NSEStock/GetChartData?ExCode=NE83D51S&Type=${type}&FINCODE=${fincode}&DateOption=${date_option}&DateCount=${date_count}&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    		} 
    		else 
    		{
    			api_url = `https://stock.accordwebservices.com/BSEStockXV/GetChartData?ExCode=BE49H6S&Type=${type}&FINCODE=${fincode}&DateOption=${date_option}&DateCount=${date_count}&StartDate=&EndDate=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
    		}
    		
    		fetch(api_url)
    		.then(response => response.json())
    		.then(data => update_chart(data.Table));
    
    		update_active_exchange_button(exchange);
    	}
    
    	function change_date_range(range) 
    	{
    		if(['1D'].includes(range))
    		{
    			type = 'I';
    			date_option = '';
    			date_count = '';
    		}
    		else if(['1Y', '3Y', '5Y'].includes(range)) 
    		{
    			type = 'H';
    			date_option = 'Y';
    			date_count = parseInt(range);
    		} 
    		else if(['1M', '3M'].includes(range)) 
    		{
    			type = 'H';
    			date_option = 'M';
    			date_count = parseInt(range);
    		}
    		else
    		{
    			type = 'I';
    			date_option = '';
    			date_count = '';
    		}
    		
    		fetch_price_chart('{{ $fin_code }}', current_exchange);
    		
    		update_active_date_button(range);
    	}
    
    	function update_active_exchange_button(exchange) 
    	{
    		document.querySelectorAll('.filter-group button').forEach(button => {
    			button.classList.remove('active-exchange');
    		});
    		
    		document.getElementById(`btn${exchange}`).classList.add('active-exchange');
    	}
    
    	function update_active_date_button(range) 
    	{
    		document.querySelectorAll('.filter-group button').forEach(button => {
    			button.classList.remove('active-date');
    		});
    		
    		document.getElementById(`btn${range}`).classList.add('active-date');
    	}
    
    	function update_chart(data) 
    	{
    		const labels = data.map(item => new Date(item.Date));
    		const prices = data.map(item => parseFloat(item.price).toFixed(2));
    		
    		var price_chart_loader = document.getElementById('price_chart_loader');
    		price_chart_loader.style.display = 'block';
    
    		if(chart) 
    		{
    			chart.destroy();
    		}
    		
    		const ctx = document.getElementById('price_chart').getContext('2d');
    		
    		chart = new Chart(ctx, {
    			type: 'line',
    			data: {
    				labels: labels,
        			datasets: [{
        				label: 'Price',
        				data: prices,
        				borderColor: 'rgba(171,199,62,1.000)',
        				backgroundColor: 'rgba(171,199,62,1.000)',
        				fill: false,
        				lineTension: 0,
        				pointRadius: 0,
        				borderWidth: 2
        			}]
    			},
    			options: {
    				responsive: true,
    				maintainAspectRatio: true,
    				plugins: {
    					legend: {
    						display: false
    					},
    					tooltip: {
    						enabled: true,
    						mode: 'index',
    						intersect: false,
    						callbacks: {
    							label: function (context) {
    								return ` ${context.raw} at ${context.label}`;
    							},
    							title: function (context) {
    								return ``;
    							}
    						},
    						backgroundColor: 'rgba(0, 0, 0, 0.7)',
    						titleFont: {
    							size: 0
    						},
    						bodyFont: {
    							size: 12
    						},
    						displayColors: false
    					}
    				},
    				scales: {
    					x: {
    						type: 'time',
    						time: {
    							unit: getTimeUnit(),
    							tooltipFormat: getTooltipFormat(),
    							displayFormats: {
    								hour: 'HH:mm',
    								day: 'DD-MMM-YY',
    							}
    						},
    						ticks: {
    							maxTicksLimit: 11,
    							autoSkip: true,
    							maxRotation: 0,
    							minRotation: 0,
    							font: {
    								size: 10
    							}
    						},
    						grid: {
    							display: false
    						}
    					},
    					y: {
    						ticks: {
    							maxTicksLimit: 6,
    							font: {
    								size: 10
    							},
    							callback: function (value) {
    								return value.toFixed(2);
    							}
    						},
    						grid: {
    							color: 'rgba(200, 200, 200, 0.2)'
    						}
    					}
    				}
    			}
    		});
    		
    		price_chart_loader.style.display = 'none';
    	}
    
    	function getTimeUnit() 
    	{
    		switch (date_option) {
    			case 'Y':
    				return 'year';
    			case 'M':
    				return 'month';
    			default:
    				return 'hour';
    		}
    	}
    
    	function getTooltipFormat() 
    	{
    		if(date_option === 'Y' || date_option === 'M') 
    		{
    			return 'DD-MMM-YY';
    		}
    		
    		return 'HH:mm';
    	}
    
    	document.addEventListener('DOMContentLoaded', () => {
    		update_active_exchange_button('BSE');
    		update_active_date_button('1D');
    		
    		fetch_price_chart('{{ $fin_code }}', 'BSE');
    	});
    </script>
@endsection