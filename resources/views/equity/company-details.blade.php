@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-6">
    				<h2 class="breadcrumb-text">
    					Stock Price Quote
    				</h2>
    			</div>
    			<div class="col-sm-6">
    				<div class="breadcrumb-list">
    					<ul>
    						<li><a href="{{ route('/') }}">Home</a></li>
    						<li><a>Company</a></li>
        						<li><a>Stock Price Quote</a></li>
    					</ul>
    				</div>
    			</div>
    		</div>
    	</div>
    </section>
    <section class="strock-info-wrap">
    	<div class="container">
    		<div class="row">
    			<div class="col-sm-12">
    				<div class="strock-info-text">
    					<h1>{{ strtoupper($bse_data['Table'][0]['COMPNAME']) }}</h1>
    					<ul class="strock-info-list">
    						<li>
    						    @if($nse_data['Table'])
    						        <b>NSE :</b> {{ $nse_data['Table'][0]['SYMBOL'] }}
    						    @else
    						        <b>NSE :</b> NA
    						    @endif
    						</li>
    						<li><b>BSE :</b> {{ $bse_data['Table'][0]['SCRIPCODE'] }}</li>
    						<li><b>ISIN CODE : </b> {{ $bse_data['Table'][0]['ISIN'] }}</li>
    						<li><b>Industry : </b> {{ $bse_data['Table'][0]['INDUSTRY'] }}</li>
    						<li><b>House : </b> {{ $bse_data['Table'][0]['HOUSE'] }}</li>
    					</ul>
    				</div>
    			</div>
    		</div>
    		<div class="row mT50">
    			<div class="col-md-6">
    				<div class="bse-wrap">
    					<div class="bse-first">
    						<p>BSE</p>
    						<b>{{ $bse_data['Table'][0]['CLOSE'] }}</b>
    						<i class="compup ">{{ $bse_data['Table'][0]['CHANGE'] }} ({{ $bse_data['Table'][0]['PER_CHANGE'] }} %) </i>
    					</div>
    					<div class="bse-two">
    						<div class="row">
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>Prev Close</span> (<em class="fa fa-inr"></em> ) <b>{{ $bse_data['Table'][0]['PREV_CLOSE'] }}</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>Open Price</span> (<em class="fa fa-inr"></em> ) <b>{{ $bse_data['Table'][0]['OPEN'] }}</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6">
    								<p><span>BID Price (QTY)</span> <b>{{ $bse_data['Table'][0]['BUYPRICE'] }} ({{ round($bse_data['Table'][0]['BUYQTY']) }})</b></p>
    							</div>
    							<div class="col-md-3 col-sm-6 col-xs-6 nobdrright">
    								<p><span>Offer Price (QTY)</span> <b>{{ $bse_data['Table'][0]['SELLPRICE'] }} ({{ round($bse_data['Table'][0]['SELLQTY']) }})</b></p>
    							</div>
    						</div>
    					</div>
    					<div class="bse-three">
    						<div class="row">
    							<div class="col-sm-6 col-md-2">
    								<p><span>Volume</span> <b>{{ $bse_data['Table'][0]['VOLUME'] }}</b></p>
    							</div>
    							<div class="col-md-5 col-sm-6 col-xs-6">
    								<p><span>Today's Low / High (<em class="fa fa-inr"></em> )</span></p>
    								<span class="bse-two-bottom-text">
    									{{ $bse_data['Table'][0]['OPEN'] }}
    									<b>
    										<div class="process-line"><span style="width: 80%;"></span></div>
    									</b>
    									{{ $bse_data['Table'][0]['HIGH'] }}
    								</span>
    							</div>
    							<div class="col-md-5 col-sm-12 col-xs-6 nobdrright">
    								<p><span>52 WK Low / High (<em class="fa fa-inr"></em> )</span></p>
    								<span class="bse-two-bottom-text">
    									{{ $bse_data['Table'][0]['52WEEKLOW'] }}
    									<b>
    										<div class="process-line"><span style="width: 65%;"></span></div>
    									</b>
    									{{ $bse_data['Table'][0]['52WEEKHIGH'] }}
    								</span>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			
    			@if($nse_data['Table'])
        			<div class="col-md-6">
        				<div class="bse-wrap">
        					<div class="bse-first">
        						<p>NSE</p>
        						<b>{{ $nse_data['Table'][0]['CLOSE'] }}</b>
        						<i class="compup ">{{ $nse_data['Table'][0]['CHANGE'] }} ({{ $nse_data['Table'][0]['PER_CHANGE'] }} %) </i>
        					</div>
        					<div class="bse-two">
        						<div class="row">
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>Prev Close</span> (<em class="fa fa-inr"></em> ) <b>{{ $nse_data['Table'][0]['PREV_CLOSE'] }}</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>Open Price</span> (<em class="fa fa-inr"></em> ) <b>{{ $nse_data['Table'][0]['OPEN'] }}</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6">
        								<p><span>BID Price (QTY)</span> <b>{{ $nse_data['Table'][0]['BUYPRICE'] }} ({{ round($nse_data['Table'][0]['BUYQTY']) }})</b></p>
        							</div>
        							<div class="col-md-3 col-sm-6 col-xs-6 nobdrright">
        								<p><span>Offer Price (QTY)</span> <b>{{ $nse_data['Table'][0]['SELLPRICE'] }} ({{ round($nse_data['Table'][0]['SELLQTY']) }})</b></p>
        							</div>
        						</div>
        					</div>
        					<div class="bse-three">
        						<div class="row">
        							<div class="col-sm-6 col-md-2">
        								<p><span>Volume</span> <b>{{ $nse_data['Table'][0]['VOLUME'] }}</b></p>
        							</div>
        							<div class="col-md-5 col-sm-6 col-xs-6">
        								<p><span>Today's Low / High (<em class="fa fa-inr"></em> )</span></p>
        								<span class="bse-two-bottom-text">
        									{{ $nse_data['Table'][0]['OPEN'] }}
        									<b>
        										<div class="process-line"><span style="width: 80%;"></span></div>
        									</b>
        									{{ $nse_data['Table'][0]['HIGH'] }}
        								</span>
        							</div>
        							<div class="col-md-5 col-sm-12 col-xs-6 nobdrright">
        								<p><span>52 WK Low / High (<em class="fa fa-inr"></em> )</span></p>
        								<span class="bse-two-bottom-text">
        									{{ $nse_data['Table'][0]['52WEEKLOW'] }}
        									<b>
        										<div class="process-line"><span style="width: 65%;"></span></div>
        									</b>
        									{{ $nse_data['Table'][0]['52WEEKHIGH'] }}
        								</span>
        							</div>
        						</div>
        					</div>
        				</div>
        			</div>
        		@else
        			<div class="col-md-6">
        				<div class="nse-wrap">
        					<div class="nse-first">
        						<p>NSE</p>
        					</div>
        					<div class="nse-second">
        						<p>This Company is not listed in NSE</p>
        					</div>
        				</div>
        			</div>
        		@endif
    		</div>
    		<div class="row mT50">
    			<!-- <div class="col-md-2">
    				<ul class="side-list">
    				  <li><a href="#">Stock Price Quote</a></li>
    				  <li><a href="#">Company Information</a></li>
    				  <li><a href="#">News</a></li>
    				  <li><a href="#">Balance Sheet</a></li>
    				  <li><a href="#">Profit & Loss</a></li>
    				  <li><a href="#">Quarterly Results</a></li>
    				  <li><a href="#">Financial Ratios</a></li>
    				  <li><a href="#">Price Charts</a></li>
    				  <li><a href="#">Cash Flow</a></li>
    				  <li><a href="#">Share Holdings</a></li>
    				  <li><a href="#">FII Holdings</a></li>
    				  <li><a href="#">Board Meeting</a></li>
    				  <li><a href="#">Digital Reports</a></li>
    				  <li><a href="#">Book Closure</a></li>
    				  <li><a href="#">Bonus Issues</a></li>
    				  <li><a href="#">Dividend Details</a></li>
    				  <li><a href="#">Share Price</a></li>
    				  <li><a href="#">Historical Volume</a></li>
    				  <li><a href="#">Deliverable Volume</a></li>
    				  <li><a href="#">Bulk Deals</a></li>
    				  <li><a href="#">Block Deals</a></li>
    				  <li><a href="#">Comparison</a></li>
    				</ul>
    				</div> -->
    			<div class="col-md-8">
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
    				<div class="comp-stock-sum mT50">
    					<div class="row">
    						<div class="col-md-12">
    							<h3>Stock Summary</h3>
    						</div>
    					</div>
    					<div class="row">
    						<div class="col-sm-6">
    							<table class="table company-table">
    								<tbody>
    									<tr>
    										<td>
    											Trade Value (<i class="fa-solid fa-indian-rupee-sign"></i> in Lacs)
    										</td>
    										<td class="text-right">
    										    @if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['VALUE']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Dividend Yield(%)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['YIELD']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											TTM EPS (<i class="fa-solid fa-indian-rupee-sign"></i>)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['EPSc']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											P/E Ratio
    										</td>
    										<td class="text-right">
    										    @if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['PE']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Book Value (<i class="fa-solid fa-indian-rupee-sign"></i>)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['BOOKNAVPERSHARE']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Face Value (<i class="fa-solid fa-indian-rupee-sign"></i>)
    										</td>
    										<td class="text-right">
    											{{ $bse_data['Table'][0]['FV'] }}
    										</td>
    									</tr>
    								</tbody>
    							</table>
    						</div>
    						<div class="col-sm-6">
    							<table class="table company-table mktdatawhitebox">
    								<tbody>
    									<tr>
    										<td>
    											MCap (<i class="fa-solid fa-indian-rupee-sign"></i> in Mn)
    										</td>
    										<td class="text-right">
    										    @if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['MCAP']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Price/Earning (TTM)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['PEPS']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Price/Sales (TTM)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['MCAP_SALES']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											Price/Book (MRQ)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['PRICE_BV']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											PAT Margin (%)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['PAT_Margin']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    									<tr>
    										<td>
    											ROCE (%)
    										</td>
    										<td class="text-right">
    											@if($stock_summary_data['Table'])
    											    {{ sprintf("%.2f", $stock_summary_data['Table'][0]['roce']) }}
    											@else
    											    0.00
    											@endif
    										</td>
    									</tr>
    								</tbody>
    							</table>
    						</div>
    					</div>
    				</div>
    				<div class="row mT50">
    					<div class="col-md-6">
    						<div class="news-wrap" id="news_data_container">
    							
    							
    							
    						</div>
    						<div class="compsharehold mT50">
    							<div class="row">
    								<div class="col-lg-12">
    									<h3 class="title-box">Peer Group</h3>
    								</div>
    							</div>
    							<div class="row">
    								<div class="col-lg-12">
    									<div class="peergroup">
    										<div id="peergp" class="cleatfix">
    											<table class="table land-table">
    												<tbody id="peer_group_data_container">
    													
    													
    												</tbody>
    											</table>
    										</div>
    										<div class="text-right">
    											<a href="{{ route('comparison', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a>
    										</div>
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    					<div class="col-md-6">
    						<div class="finace-wrap">
    							<h3 class="title-box">Financials</h3>
    							
    							<canvas id="financial_chart" width="400" height="200"></canvas>
    							<div id="financial_chart_loader" class="loader"></div>
    							
    							<div class="text-right rsmillion">
    								<i class="fa-solid fa-indian-rupee-sign"></i>in Millions
    							</div>
    							<table class="table comfin-table table-striped table-hover">
    								<tbody>
    									<tr>
    										<th></th>
    										<th class="text-right">QTR Mar 24</th>
    										<th class="text-right">ANNUAL 24</th>
    									</tr>
    									
    									@if($quater_financial_data && $annual_financial_data)
    									    @php
                                                $quater_financial = collect($quater_financial_data['Table1']);
                                                $annual_financial = collect($annual_financial_data['Table1']);
                                                
                                                //  Net Profit
                                                $quater_net_profit_data = $quater_financial->firstWhere('Particulars', 'Net Profit');
                                                $annual_net_profit_data = $annual_financial->firstWhere('Particulars', 'Net Profit');
                                                
                                                //  Gross Profit
                                                $quater_gross_profit_data = $quater_financial->firstWhere('Particulars', 'Profit Before Tax');
                                                $annual_gross_profit_data = $annual_financial->firstWhere('Particulars', 'Profit Before Tax');
                                                
                                                //  Operating Profit
                                                $quater_operating_profit_data = $quater_financial->filter(function ($item) {
                                                    return $item['Particulars'] == 'Operating Profit' || $item['Particulars'] == 'Operating Profit Before Provisions and Contingencies';
                                                })->first();
                                                
                                                $annual_operating_profit_data = $annual_financial->filter(function ($item) {
                                                    return $item['Particulars'] == 'Operating Profit' || $item['Particulars'] == 'Operating Profit Before Provisions and Contingencies';
                                                })->first();
                                                
                                                //  Net Sales
                                                $quater_net_sales_data = $quater_financial->filter(function ($item) {
                                                    return $item['Particulars'] == 'Net Sales' || $item['Particulars'] == 'Interest Earned';
                                                })->first();
                                                
                                                $annual_net_sales_data = $annual_financial->filter(function ($item) {
                                                    return $item['Particulars'] == 'Net Sales' || $item['Particulars'] == 'Interest Earned';
                                                })->first();
                                            @endphp
        									
        									<tr>
        										<td>Net Profit</td>
        										<td class="text-right">{{ $quater_net_profit_data['Mar2024'] ?? '0.00' }}</td>
        										<td class="text-right">{{ $annual_net_profit_data['Mar2024'] ?? '0.00' }}</td>
        									</tr>
        									<tr>
        										<td>Gross Profit</td>
        										<td class="text-right">{{ $quater_gross_profit_data['Mar2024'] ?? '0.00' }}</td>
        										<td class="text-right">{{ $annual_gross_profit_data['Mar2024'] ?? '0.00' }}</td>
        									</tr>
        									<tr>
        										<td>Operating Profit</td>
        										<td class="text-right">{{ $quater_operating_profit_data['Mar2024'] ?? '0.00' }}</td>
        										<td class="text-right">{{ $annual_operating_profit_data['Mar2024'] ?? '0.00' }}</td>
        									</tr>
        									<tr>
        										<td>Net Sales</td>
        										<td class="text-right">{{ $quater_net_sales_data['Mar2024'] ?? '0.00' }}</td>
        										<td class="text-right">{{ $annual_net_sales_data['Mar2024'] ?? '0.00' }}</td>
        									</tr>
        								@else
        								    <tr>
        										<td colspan="3" class="text-center text-danger">No Data Found</td>
        									</tr>
        								@endif
    								</tbody>
    							</table>
    							@if($quater_financial_data)
    							    <div class="text-right"><a href="{{ route('financial_ratios', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a></div>
    							@endif
    						</div>
    						<div class="compsharehold mT50">
    							<div class="row">
    								<div class="col-md-12">
    									<h3 class="title-box">
    										Shareholding Pattern
    									</h3>
    								</div>
    							</div>
    							<div class="shrhld">
    								<div class="row">
    									<div class="col-xs-12">
    										<div id="ContentPlaceHolder1_Shareholdingctrl1_graph" class="shgraph clearfix">
    											<div style="background-color:#1c6a9d; height: 25px; width:73.05%;float: left;"></div>
    											<div style="background-color:#7a356b; height: 25px; width:26.94%;float: left;"></div>
    											<div style="background-color:#fcd402; height: 25px; width:0.01%;float:left;"></div>
    											<div style="background-color:#f8fd01; height: 25px; width:0%;float: left;"></div>
    											<div style="background-color:#a1d229; height: 25px; width:0%;float: left;"></div>
    											<div style="background-color:#5fd028; height: 25px; width:0%;float:left;"></div>
    										</div>
    									</div>
    									<div class="col-xs-12">
    										<div id="ContentPlaceHolder1_Shareholdingctrl1_tabledata">
    											<table class="table sharehld-table">
    												<tbody>
    												    @if($share_holding_data)
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #1c6a9d;"></div>
        														</td>
        														<td class="text-left">
        															Promoters
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][2]['Mar2024']))
        															    {{ $share_holding_data['Table1'][2]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #7a356b;">
        															</div>
        														</td>
        														<td class="text-left">
        															Non-Institution
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][39]['Mar2024']))
        															    {{ $share_holding_data['Table1'][39]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #fcd402;">
        															</div>
        														</td>
        														<td class="text-left">
        															Fi / Banks / Insurance
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][23]['Mar2024']))
        															    {{ $share_holding_data['Table1'][23]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #f8fd01;">
        															</div>
        														</td>
        														<td class="text-left">
        															Mutual Funds / UTI
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][21]['Mar2024']))
        															    {{ $share_holding_data['Table1'][21]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #a1d229;">
        															</div>
        														</td>
        														<td class="text-left">
        															Government
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][4]['Mar2024']))
        															    {{ $share_holding_data['Table1'][4]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        													<tr style="width: 100%; padding: 0px;">
        														<td style="vertical-align: middle;">
        															<div class="sqr" style="background-color: #5fd028;">
        															</div>
        														</td>
        														<td class="text-left">
        															FII
        														</td>
        														<td class="text-right">
        														    @if(!empty($share_holding_data['Table1'][24]['Mar2024']))
        															    {{ $share_holding_data['Table1'][24]['Mar2024'] }}%
        															@else
        															    {{ '0%' }}
        															@endif
        														</td>
        													</tr>
        												@else
        												    <tr style="width: 100%; padding: 0px;">
        														<td class="text-center text-danger">
        															No Data Found
        														</td>
        													</tr>
        												@endif
    												</tbody>
    											</table>
    										</div>
    										@if($share_holding_data)
    										    <div class="text-right"><a href="{{ route('share_holding', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a></div>
    										@endif
    									</div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
    			</div>
    			<div class="col-md-4">
    				<div class="compin-form-wrap">
    					<div class="compincorp">
    						<span>Incorporation Year : <b>{{ $company_background_data['Table'][0]['INC_DATE'] }}</b></span>
    						<div class="companyhead">
    							Management Info
    						</div>
    						
    						@if(!empty($company_background_data['Table'][0]['Chairman']))
    						    <span>{{ $company_background_data['Table'][0]['Chairman'] }} - Chairman</span>
    						@endif
    						
    						@if(!empty($company_background_data['Table'][0]['MDirector']))
    						    <span>{{ $company_background_data['Table'][0]['MDirector'] }} - Managing Director</span>
    						@endif
    					</div>
    					<div class="compincorp">
    						<div class="companyhead">
    						    @if($company_background_data['Table1'])
    							    {{ $company_background_data['Table1'][0]['ADDRESS_TYPE'] }}
    							@endif
    						</div>
    						<div class="compincorp-address">
    							<div class="single-compincorp-address">
    								<b>Address</b>
    								@if($company_background_data['Table1'])
    								    <p>{{ $company_background_data['Table1'][0]['Address'] }},<br>{{ $company_background_data['Table1'][0]['CITY_NAME'] }},<br>{{ $company_background_data['Table1'][0]['STATE_NAME'] }}-{{ $company_background_data['Table1'][0]['PINCODE'] }}</p>
    							    @else
    							        <p>Not Available</p>
    							    @endif
    							</div>
    							<div class="single-compincorp-address">
    								<b>Phone </b>
    								@if($company_background_data['Table1'])
    								    <p>{{ $company_background_data['Table1'][0]['PHONE'] }}</p>
    								@else
    								    <p>Not Available</p>
    								@endif
    							</div>
    							<div class="single-compincorp-address">
    								<b>Email</b>
    								@if($company_background_data['Table1'])
    								    <p><a href="mailto:{{ $company_background_data['Table1'][0]['E_MAIL'] }}">{{ $company_background_data['Table1'][0]['E_MAIL'] }}</a></p>
    								@else
    								    <p>Not Available</p>
    								@endif
    							</div>
    							<div class="single-compincorp-address">
    								<b>Website</b>
    								@if($company_background_data['Table1'])
    								    <p><a href="https://{{ $company_background_data['Table1'][0]['WEBSITE'] }}" target="_blank">{{ $company_background_data['Table1'][0]['WEBSITE'] }}</a></p>
    								@else
    								    <p>Not Available</p>
    								@endif
    							</div>
    						</div>
    						<div class="compincorp comp-last">
    							<div class="companyhead">
    								Registrars Details
    							</div>
    							
    							@if($company_background_data['Table2'])
        							<span>
        								<b>{{ $company_background_data['Table2'][0]['RegistrarName'] }}</b>
        								<p>{{ $company_background_data['Table2'][0]['ADDRESS'] }}</p>
        							</span>
        						@else
        						    <span>
        								<p>Not Available</p>
        							</span>
        						@endif
        						
        						@if($company_background_data['Table3'])
    							    <span>Listing : 
    							        @if($company_background_data['Table3'][0]['Exchanges'])
    							            <b>{{ $company_background_data['Table3'][0]['Exchanges'] }},</b>
    							        @endif
    							        
    							        @if(!empty($company_background_data['Table3'][1]['Exchanges']))
    							            <b>{{ $company_background_data['Table3'][1]['Exchanges'] }}</b>
    							        @endif
    							    </span>
    							@else
    							    <span>Listing : <b>Not Available</span>
    							@endif
    						</div>
    					</div>
    					<div class="compevtcal">
    						<div class="row">
    							<div class="col-md-12">
    								<h3 class="title-box">
    									Event Calendar
    									<select name="event_calender" id="event_calender" class="eventselect">
    										<option value="Bonus Issues" selected="selected">Bonus Issues</option>
    										<option value="Book Closure">Book Closure</option>
    										<option value="Board Meeting">Board Meeting</option>
    									</select>
    								</h3>
    							</div>
    						</div>
    						<div class="row">
    							<div class="col-xs-12">
    								<div id="compevtcalendararea" class="comevntcalcnt">
    									<table class="table comevent-table">
    										<tbody id="bonus_issues_data_container">
    											
    											
    										</tbody>
    										
    										<tbody id="book_closure_data_container" style="display:none;">
    											
    											
    										</tbody>
    										
    										<tbody id="board_meeting_data_container" style="display:none;">
    											
    											
    										</tbody>
    									</table>
    									<div class="text-right" id="bonus_issues_more"><a href="{{ route('bonus_issues', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a></div>
    									<div class="text-right" id="book_closure_more" style="display:none;"><a href="{{ route('book_closure', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a></div>
    									<div class="text-right" id="board_meeting_more" style="display:none;"><a href="{{ route('board_meeting', ['slug' => $slug, 'fin_code' => $fin_code]) }}" class="more-btn">MORE</a></div>
    								</div>
    							</div>
    						</div>
    					</div>
    				</div>
    				<div class="finace-wrap mT50">
						<h3 class="title-box">Rolling Forward P/E (EOD)</h3>
						
						<canvas id="pe_chart" width="400" height="200"></canvas>
						<div id="pe_chart_loader" class="loader"></div>
					</div>
    			</div>
    		</div>
    		<div class="row mT50">
    			<div class="col-md-12">
    				<div class="company-info-wrap">
    					<h3 class="title-box">About {{ $bse_data['Table'][0]['COMPNAME'] }}</h3>
    					<div class="about-company">
    					    @if($about_company_data['Table'])
    						    {{ $about_company_data['Table'][0]['COMPANY_BRIEF'] }}
    						@else
    						    <p>No Data Found</p>
    						@endif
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
		    //  Fetch Peer Group
		        const peer_group_data_container = document.getElementById('peer_group_data_container');
		        
				function fetch_peer_group(fin_code) 
				{
					let api_url;
			
					api_url = `https://company.accordwebservices.com/Company/ShowPeerCompDataTop?FinCode=${fin_code}&PageNo=1&PageSize=5&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const peer_group = data.Table;
						
						if(peer_group.length > 0)
		                {
							const peer_group_html = peer_group.map(peer_group_ind => {
							    
							    var m_cap = (peer_group_ind.MCAP / 10000000).toFixed(2);
							    
							    const generate_slug = (text) => {
                                    return text.toString().toLowerCase()
                                        .replace(/\s+/g, '-')           
                                        .replace(/[^\w\-]+/g, '')       
                                        .replace(/\-\-+/g, '-')         
                                        .replace(/^-+/, '')             
                                        .replace(/-+$/, '');            
                                };
							    
							    const base_url = "{{ url('/') }}";
                                const slug = generate_slug(peer_group_ind.SNAME);
                                const fin_code = peer_group_ind.FINCODE;
                                
                                const company_details_url = `${base_url}/company/${slug}/${fin_code}`;
							    
							    return `
    								<tr>
										<td>
											<a href="${company_details_url}" title="${peer_group_ind.SNAME}">${peer_group_ind.SNAME}</a>
											<div><img alt="peergroup" src="https://www.nirmalbang.com/app_themes/images/comproup.png">  ${peer_group_ind.CLOSE1}<span style="color: #1caf09; font-size: 13px;font-weight: 800;" class="regular"> (${peer_group_ind.PER_CHANGE}%)</span></div>
										</td>
										<td><span style="display: block; font-size: 13px;    line-height: 22px;">M.Cap (<span class="fa fa-inr"></span> in Cr)</span><span style="font-size:13px;display: block;color: #20679a; font-weight: 700;">${m_cap}</span></td>
									</tr>
                                `;
                            }).join('');
			
							peer_group_data_container.innerHTML = peer_group_html;
		                }
		                else
		                {
		                    peer_group_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
					})
					.catch(error => {
						console.error('Error fetching data:', error);
					});
				}
				
			
				fetch_peer_group('{{ $fin_code }}');
				
				
			//  Event Calendar
    			const event_calender_selection = document.getElementById('event_calender');
    			
    			const bonus_issues_data_container = document.getElementById('bonus_issues_data_container');
    			const book_closure_data_container = document.getElementById('book_closure_data_container');
    			const board_meeting_data_container = document.getElementById('board_meeting_data_container');
    			
    			const bonus_issues_more = document.getElementById('bonus_issues_more');
    			const book_closure_more = document.getElementById('book_closure_more');
    			const board_meeting_more = document.getElementById('board_meeting_more');
    			
    			function fetch_data(fin_code) 
    			{
    			    const event_calender_value = event_calender_selection.value;
    			    
    				let api_url;
    				
    				if(event_calender_value == "Bonus Issues")
    		        {
    		            api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBonusRightIssues?RType=B&FINCODE=${fin_code}&Top=&PageNo=1&Pagesize=2&SortExpression=&SortDirection=&Period=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
        				
        				fetch(api_url)
        				.then(response => response.json())
        				.then(data => {
        					const bonus_issues = data.Table;
        					
        					let row_html = '';
        					
        					row_html += `<tr>
    										<th class="text-center">Record Date</th>
    										<th class="text-right">Bonus Ratio</th>
    									</tr>`;
        					
        					if(bonus_issues.length > 0)
        	                {
        						var bonus_issues_html = bonus_issues.map(bonus_issues_ind => {
        						    
        						    const reporting_date_string = bonus_issues_ind.ex_date;
                                    const reporting_date = new Date(reporting_date_string);
                                    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                    ];
                                    const day = reporting_date.getDate();
                                    const month_index = reporting_date.getMonth();
                                    const year = reporting_date.getFullYear();
                                    const formatted_expiry_date = `${day}-${month_names[month_index]}-${year}`;
                                    
        						    row_html += `
        								<tr>
    										<td class="text-center">${formatted_expiry_date}</td>
    										<td class="text-right">${bonus_issues_ind.ratio1} : ${bonus_issues_ind.ratio2}</td>
    									</tr>
                                    `;
                                }).join('');
                                
                                bonus_issues_html += row_html;
        		
        						bonus_issues_data_container.innerHTML = bonus_issues_html;
        	                }
        	                else
        	                {
        	                    bonus_issues_data_container.innerHTML = '<tr><td colspan="2" style="color: red; text-align:center;">No Data Found</td></tr>';
        	                }
        				})
        				.catch(error => {
        					console.error('Error fetching data:', error);
        				});
    		        }
    		        else if(event_calender_value == "Book Closure")
    		        {
    		            api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBookClosure?fincode=${fin_code}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
        				
        				fetch(api_url)
        				.then(response => response.json())
        				.then(data => {
        					const book_closure = data.Table;
        					
        					let row_html = '';
        					
        					row_html += `<tr>
    										<th class="text-center">From Date</th>
    										<th class="text-right">To Date</th>
    									</tr>`;
        					
        					if(book_closure.length > 0)
        	                {
        						var book_closure_html = book_closure.slice(0, 2).map(book_closure_ind => {
                                    
                                    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                    ];
                                    
                                    //  From Date
                                    const from_date_string = book_closure_ind.EF_FROMDATE;
                                    const from_date = new Date(from_date_string);
                                    
                                    const from_day = from_date.getDate();
                                    const from_month_index = from_date.getMonth();
                                    const from_year = from_date.getFullYear();
                                    const formatted_from_date = `${from_day}-${month_names[from_month_index]}-${from_year}`;
                                    
                                    
                                    //  To Date
                                    const to_date_string = book_closure_ind.EF_TODATE;
                                    const to_date = new Date(to_date_string);
                                    
                                    const to_day = to_date.getDate();
                                    const to_month_index = to_date.getMonth();
                                    const to_year = to_date.getFullYear();
                                    const formatted_to_date = `${to_day}-${month_names[to_month_index]}-${to_year}`;
                                    
        						    row_html += `
        								<tr>
    										<td class="text-center">${formatted_from_date}</td>
    										<td class="text-right">${formatted_to_date}</td>
    									</tr>
                                    `;
                                }).join('');
                                
                                book_closure_html += row_html;
        		
        						book_closure_data_container.innerHTML = book_closure_html;
        	                }
        	                else
        	                {
        	                    book_closure_data_container.innerHTML = '<tr><td colspan="2" style="color: red; text-align:center;">No Data Found</td></tr>';
        	                }
        				})
        				.catch(error => {
        					console.error('Error fetching data:', error);
        				});
    		        }
    		        else if(event_calender_value == "Board Meeting")
    		        {
    		            api_url = `https://corpaction.accordwebservices.com/Bulletin/GetBoardMeetingNew?FINCODE=${fin_code}&Top=&MType=&PageNo=1&Pagesize=2&SortExpression=&SortDirection=Desc&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
        				
        				fetch(api_url)
        				.then(response => response.json())
        				.then(data => {
        					const board_meetings = data.Table;
        					
        					let row_html = '';
        					
        					row_html += `<tr>
    										<th class="text-center">Meeting Date</th>
    										<th class="text-right">Details</th>
    									</tr>`;
        					
        					if(board_meetings.length > 0)
        	                {
        						var board_meetings_html = board_meetings.map(board_meetings_ind => {
                                    
                                    const reporting_date_string = board_meetings_ind.EF_FROMDATE;
                                    const reporting_date = new Date(reporting_date_string);
                                    const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                    ];
                                    const day = reporting_date.getDate();
                                    const month_index = reporting_date.getMonth();
                                    const year = reporting_date.getFullYear();
                                    const formatted_meeting_date = `${day}-${month_names[month_index]}-${year}`;
                                    
        						    row_html += `
        								<tr>
    										<td class="text-center">${formatted_meeting_date}</td>
    										<td class="text-right">${board_meetings_ind.DETAILS}</td>
    									</tr>
                                    `;
                                }).join('');
                                
                                board_meetings_html += row_html;
        		
        						board_meeting_data_container.innerHTML = board_meetings_html;
        	                }
        	                else
        	                {
        	                    board_meeting_data_container.innerHTML = '<tr><td colspan="2" style="color: red; text-align:center;">No Data Found</td></tr>';
        	                }
        				})
        				.catch(error => {
        					console.error('Error fetching data:', error);
        				});
    		        }
    			}
    			
    			fetch_data('{{ $fin_code }}');
    			
    			event_calender_selection.addEventListener('change', function() {
    			    
    			    if(event_calender_selection.value == "Bonus Issues")
    			    {
    			        board_meeting_data_container.style.display = "none";
    			        book_closure_data_container.style.display = "none";
    		            bonus_issues_data_container.style.display = "contents";
    		            
    		            board_meeting_more.style.display = "none";
    		            book_closure_more.style.display = "none";
    		            bonus_issues_more.style.display = "contents";
    			    }
    			    else if(event_calender_selection.value == "Board Meeting")
    			    {
    			        bonus_issues_data_container.style.display = "none";
    			        book_closure_data_container.style.display = "none";
    		            board_meeting_data_container.style.display = "contents";
    		            
    		            bonus_issues_more.style.display = "none";
    		            book_closure_more.style.display = "none";
    		            board_meeting_more.style.display = "contents";
    			    }
    			    else if(event_calender_selection.value == "Book Closure")
    			    {
    			        bonus_issues_data_container.style.display = "none";
    		            board_meeting_data_container.style.display = "none";
    		            book_closure_data_container.style.display = "contents";
    		            
    		            bonus_issues_more.style.display = "none";
    		            board_meeting_more.style.display = "none";
    		            book_closure_more.style.display = "contents";
    			    }
    			    
    				fetch_data('{{ $fin_code }}');
    			});
    			
    			
    		//  Fetch News
		        const news_data_container = document.getElementById('news_data_container');
		        
				function fetch_news(fin_code) 
				{
					let api_url;
			
					api_url = `https://news.accordwebservices.com/News/GetNewCompanyNews?FINCODE=${fin_code}&PageNo=1&Pagesize=5&Period=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX`;
					
					fetch(api_url)
					.then(response => response.json())
					.then(data => {
						const news = data.Table;
						
						if(news.length > 0) 
						{
                            let news_html = '<h3 class="title-box">News</h3>';
                            
                            news_html += news.map((news_ind, index) => {
                                
                                const reporting_date_string = news_ind.News_date;
                                const reporting_date = new Date(reporting_date_string);
                                const month_names = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                                    "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
                                ];
                                const day = reporting_date.getDate();
                                const month_index = reporting_date.getMonth();
                                const year = reporting_date.getFullYear();
                                const formatted_news_date = day +' '+month_names[month_index];
            
                                const description = news_ind.News_Body.replace(/<[^>]*>/g, '');
            
                                const limited_headline = news_ind.News_Head.length > 50 ? news_ind.News_Head.substring(0, 50) + '...' : news_ind.News_Head;
                                const limited_description = description.length > 100 ? description.substring(0, 100) + '...' : description;
                                
                                const modal_id = `myModal${index + 1}`;
            
                                return `
                                    <div class="single-new">
                                        <div class="news-text">
                                            <span>${formatted_news_date}</span> 
                                            <p data-bs-toggle="modal" data-bs-target="#${modal_id}"><b class="bold">${limited_headline} <br></b>${limited_description}</p>
                                        </div>
                                    </div>
                                    <div class="modal new-popup" id="${modal_id}">
                                    	<div class="modal-dialog modal-lg">
                                    		<div class="modal-content">
                                    			<div class="modal-header">
                                    				<h4 class="modal-title">${news_ind.News_Head}</h4>
                                    				<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    			</div>
                                    			<div class="modal-body">
                                    				<p class="date-sec"><b>${formatted_news_date}</b></p>
                                    				${news_ind.News_Body}
                                    			</div>
                                    		</div>
                                    	</div>
                                    </div>
                                `;
                            }).join('');
                            
                            const base_url = "{{ url('/') }}";
                            const slug = "{{ $slug }}";
                            const fin_code = "{{ $fin_code }}";
                            
                            const company_news_url = `${base_url}/company-news/${slug}/${fin_code}`;
                            
                            news_html += `<div class="text-right"><a href="${company_news_url}" class="more-btn">MORE</a></div>`;
            
                            news_data_container.innerHTML = news_html;
                        }
		                else
		                {
		                    news_data_container.innerHTML = '<tr><td colspan="6" style="color: red; text-align:center;">No Data Found</td></tr>';
		                }
					})
					.catch(error => {
						console.error('Error fetching data:', error);
					});
				}
				
			
				fetch_news('{{ $fin_code }}');
		});
	</script>
	
	<!--Fetch Price Chart-->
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
    
    
    <!--Fetch Financials Chart-->
    <script>
        var financial_chart_loader = document.getElementById('financial_chart_loader');
        financial_chart_loader.style.display = 'block';
            
        fetch('https://company.accordwebservices.com/company/GetFinancialChart?fincode={{ $fin_code }}&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX')
        .then(response => response.json())
        .then(data => {
            
            const sorted_data = data.Table1.sort((a, b) => b.Year.localeCompare(a.Year));
            
            const ctx = document.getElementById('financial_chart').getContext('2d');
            
            const chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: sorted_data.map(item => item.Year),
                    datasets: [{
                        label: 'Income',
                        data: sorted_data.map(item => item.Income),
                        backgroundColor: 'rgba(171, 199, 62, 0.4)',
                        borderColor: 'rgba(171, 199, 62, 1)',
                        yAxisID: 'y-axis-income'
                    }, {
                        label: 'Growth (RHS %)',
                        data: sorted_data.map(item => item.Growth),
                        type: 'line',
                        fill: false,
                        borderColor: 'rgba(67, 80, 176, 1.000)',
                        yAxisID: 'y-axis-growth'
                    }]
                },
                options: {
                    scales: {
                        yAxes: [{
                            id: 'y-axis-income',
                            type: 'linear',
                            position: 'left'
                        }, {
                            id: 'y-axis-growth',
                            type: 'linear',
                            position: 'right',
                            gridLines: {
                                drawOnChartArea: false
                            }
                        }]
                    }
                }
            });
            
            financial_chart_loader.style.display = 'none';
        })
        .catch(error => {
            console.error('Error fetching data: ', error);
            
            financial_chart_loader.style.display = 'none';
        });
    </script>
    
    
    <!--Fetch Rolling Forward P/E Chart-->
    <!--<script>
        fetch('https://company.accordwebservices.com/Company/GetPEChart?Exch=BSE&Top=60&FinCode={{ $fin_code }}&param1=&param2=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX')
        .then(response => response.json())
        .then(data => {
            const peData = data.Table.map(item => ({
                x: new Date(item.DATE),
                y: parseFloat(item.PE)
            }));

            const ctx = document.getElementById('pe_chart').getContext('2d');
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    datasets: [{
                        label: '12 Months Rolling Forward P/E (X)',
                        data: peData,
                        borderColor: 'blue',
                        fill: false,
                    }]
                },
                options: {
                    scales: {
                        x: {
                            type: 'time',
                            time: {
                                unit: 'day'
                            },
                            title: {
                                display: true,
                                text: 'Date'
                            }
                        },
                        y: {
                            title: {
                                display: true,
                                text: 'P/E Ratio'
                            },
                            beginAtZero: false
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Error fetching data:', error));
    </script>-->
    
    <script>
        const pe_api_url = "https://company.accordwebservices.com/Company/GetPEChart?Exch=BSE&Top=60&FinCode={{ $fin_code }}&param1=&param2=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX";
        
        async function fetch_pe_chart_data() 
        {
            try 
            {
                const response = await fetch(pe_api_url);
                
                if(!response.ok) 
                {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                return response.json();
            } 
            catch (error) 
            {
                console.error('Error fetching data: ', error);
            }
        }
        
        async function create_pe_chart() 
        {
            var pe_chart_loader = document.getElementById('pe_chart_loader');
            pe_chart_loader.style.display = 'block';
            
            const fetchedData = await fetch_pe_chart_data();
            const data = fetchedData.Table || [];
            const sortedData = data.sort((a, b) => new Date(b.DATE) - new Date(a.DATE));
        
            const chartLabels = sortedData.map(item => new Date(item.DATE).toLocaleDateString('en-US'));
            const chartData = sortedData.map(item => item.PE);
        
            const ctx = document.getElementById('pe_chart').getContext('2d');
            
            const peChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [{
                        label: '12 Months Rolling Forward P/E (X)',
                        borderColor: 'rgba(177, 207, 61, 1.000)',
                        data: chartData,
                        fill: false,
                        lineTension: 0,
            				pointRadius: 0,
            				borderWidth: 2
                    }]
                },
                options: {
                    title: {
                        display: true,
                        text: 'ROLLING FORWARD P/E (EOD)',
                        fontSize: 20,
                    },
                    scales: {
                        xAxes: [{
                            type: 'time',
                            time: {
                                unit: 'month'
                            },
                            scaleLabel: {
                                display: true,
                                labelString: 'Date'
                            }
                        }],
                        yAxes: [{
                            scaleLabel: {
                                display: true,
                                labelString: 'P/E Ratio'
                            }
                        }]
                    }
                }
            });
            
            pe_chart_loader.style.display = 'none';
        }
        
        create_pe_chart();
    </script>
</body>
@endsection