@extends('layouts.app')
@section('title', 'Brokerage & Other Trading Charges Explained – AUM Securities')

@section('meta_description', 'Understand detailed brokerage, transaction, and regulatory charges for trading and investing. AUM Securities ensures full transparency with a clear breakdown of all applicable fees.')

@section('meta')
    <meta name="description" content="Understand detailed brokerage, transaction, and regulatory charges for trading and investing. AUM Securities ensures full transparency with a clear breakdown of all applicable fees.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Other Charges
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Other Charges</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Brokerage & Other Charges – Complete Fee Structure</h1>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'pricing' ? 'active' : '' }}" href="{{ route('pricing') }}">Pricing</a></li>
                <li><a class="{{ Route::currentRouteName() == 'other_charges' ? 'active' : '' }}" href="{{ route('other_charges') }}">Other Charges</a></li>
            </ul>
        </div>
    </section>
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable other-charges-tb">
                                <thead class="table-header">
                                    <tr>
                                        <th></th>
                                        <th rowspan="2">Sr.No</th>
                                        <th colspan="4">Transaction Charges</th>
                                        <th colspan="4">SEBI Fees </th>
                                        <th colspan="4">Investor Protection Fund Trust charges</th>
                                        <th colspan="4">Stamp Duty</th>
                                        <th colspan="4">Securities Transaction Tax (STT)</th>
                                        <th>GST 18% (exchange + SEBI fee +  Brokerage)</th>
                                    </tr>
                                    <tr>
                                        <th></th>
                                        <th>BSE Cash</th>
                                        <th>NSE Cash</th>
                                        <th>BSE F&amp;O</th>
                                        <th>NSE F&amp;O</th>
                                        <th>BSE Cash</th>
                                        <th>NSE Cash</th>
                                        <th>BSE F&amp;O</th>
                                        <th>NSE F&amp;O</th>
                                        <th>BSE Cash</th>
                                        <th>NSE Cash</th>
                                        <th>BSE F&amp;O</th>
                                        <th>NSE F&amp;O</th>
                                        <th>BSE Cash</th>
                                        <th>NSE Cash</th>
                                        <th>BSE F&amp;O</th>
                                        <th>NSE F&amp;O</th>
                                        <th>BSE Cash</th>
                                        <th>NSE Cash</th>
                                        <th>BSE F&amp;O</th>
                                        <th>NSE F&amp;O</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Buy</td>
                                        <td>1</td>
                                        <td>0.00375%</td>
                                        <td>0.00325%</td>
                                        <td>0</td>
                                        <td>0.0019%</td>
                                        <td>0.0001% (Rs 10 per  crore)</td>
                                        <td>0.0001% (Rs 10 per  crore)</td>
                                        <td>0.0001% (Rs 10 per  crore)</td>
                                        <td>0.0001% (Rs 10 per  crore)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.003% (Rs  300 per Crore on buy side)</td>
                                        <td>0.003% (Rs 300 per Crore on buy side)</td>
                                        <td>0.002% (Rs 200 per crore on buy side)</td>
                                        <td>0.002% (Rs 200 per crore on buy side)</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>18% on (brokerage+SEBI charges+transaction charges)</td>
                                    </tr>
                                    <tr>
                                        <td>Sell</td>
                                        <td>2</td>
                                        <td>0.00375%</td>
                                        <td>0.00325%</td>
                                        <td>0</td>
                                        <td>0.0019%</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0.025%</td>
                                        <td>0.025%</td>
                                        <td>0.0125%</td>
                                        <td>0.0125%</td>
                                        <td>18% on (brokerage+SEBI charges+transaction charges)</td>
                                    </tr>
                                    <tr>
                                        <td>Buy</td>
                                        <td>3</td>
                                        <td>As per the stock group</td>
                                        <td>0.00325%</td>
                                        <td>0.005% (on premium)</td>
                                        <td>0.05% (on premium)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0005% of premium value for NSE Equity options+18% GST</td>
                                        <td>0.0005% of premium value for NSE Equity options+18% GST</td>
                                        <td>0.015% (Rs 1500 per Crore on buy side)</td>
                                        <td>0.015% (Rs 1500 per Crore on buy side)</td>
                                        <td>0.003% (Rs 300 per crore on buy side)</td>
                                        <td>0.003% (Rs 300 per crore on buy side)</td>
                                        <td>0.1%</td>
                                        <td>0.1%</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>18% on (brokerage+SEBI charges+transaction charges)</td>
                                    </tr>
                                    <tr>
                                        <td>Sell</td>
                                        <td>4</td>
                                        <td>As per the stock group</td>
                                        <td>0.00325%</td>
                                        <td>0.005% (on premium)</td>
                                        <td>0.05% (on premium)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% (Rs 10 per crore)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0001% +18% GST (Rs 10 per crore of traded value + 18% GST)</td>
                                        <td>0.0005% of premium value for NSE Equity options+18% GST</td>
                                        <td>0.0005% of premium value for NSE Equity options+18% GST</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0</td>
                                        <td>0.1%</td>
                                        <td>0.1%</td>
                                        <td>0.0625% or 0.125% per of the intrinsic value on options that are bought and exercised</td>
                                        <td>0.0625% sell side on premium</td>
                                        <td>18% on (brokerage+SEBI charges+transaction charges)</td>
                                    </tr>
                                    <tr>
                                        <td>Remark</td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>BSE Cash</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable text-center">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Group Name</th>
                                        <th colspan="2" class="text-center">Transaction charges per crore on gross turnover</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>A</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td>B</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375</td>
                                        <td>-</td>
                                    </tr>
                                    <tr>
                                        <td>E</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>F</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>FC</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>G</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275 / crs, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>GC</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>I</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                    <tr>
                                        <td>W</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>375, If the scrip is non-exclusive.</td>
                                        <td>Existing <i class="fa-solid fa-indian-rupee-sign"></i>275, If the scrip is exclusive.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <p>
        	    * Transaction charges will be charged on monthly turnover at the end of the month for group A, B and other non-exclusive scrips as per above table
        	</p>
        	<p>
        	    * Refer Exchange Circular Number 20180628-29 and 20221124-22 for Daily turnover file for securities on which transaction charges are applicable.
        	</p>
        	<p>
        	    * BSE Exclusive/Non – Exclusive Scrip Flag can be identified (BSE exclusive = Y ;non-exclusive = N) from Scrip Master File of Equity Segment (Column Number 12) provided on daily basis at Member Extranet and BseIndia webpage Member Help Section.
        	</p>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>Transaction Charges for the scrips traded in groups 'M','MT','TS' and 'MS'</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Order Type</th>
                                        <th class="text-center">Transaction Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>For Passive Orders, defined as the orders already existing in the order book at the time of matching (trade taking place).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>275 per Crore on Gross Turnover.</td>
                                    </tr>
                                    <tr>
                                        <td>Active Order (Incoming orders that are matched against the passive orders at the time of matching).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>275 per Crore on Gross Turnover.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>Transaction Charges for the scrips traded in groups 'IF' and 'IT' and 'R'</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Order Type</th>
                                        <th class="text-center">Transaction Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>For Passive Orders, defined as the orders already existing in the order book at the time of matching (trade taking place).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>275 per Crore on Gross Turnover.</td>
                                    </tr>
                                    <tr>
                                        <td>Active Order (Incoming orders that are matched against the passive orders at the time of matching).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>275 per Crore on Gross Turnover.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <p>
        	    Reference Notices no: 20170516-26 and 20200305-21
        	</p>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>Transaction Charges for the scrips traded in groups P, ZP and All Demat scrips which are traded through the 'Odd lot mechanism' excluding scrips belonging to 'M', 'MT', 'IF' and 'IT' groups.</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Order Type</th>
                                        <th class="text-center">Transaction Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>For Passive Orders, defined as the orders already existing in the order book at the time of matching (trade taking place).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>100000 per Crore on Gross Turnover.</td>
                                    </tr>
                                    <tr>
                                        <td>Active Order (Incoming orders that are matched against the passive orders at the time of matching).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>100000 per Crore on Gross Turnover.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <p>
        	    As mentioned above, the transaction charges on securities will be levied at the rate of Rs.1,00,000 per crore of Gross Turnover. This levy is applicable on T day and the same reflects in the transaction charges report made available to members at end-of-day. However the cases wherein the settlement pay-in has been made in demat mode on T+2 day in such securities, the Exchange will provide transaction charge offset at the time of processing of monthly transaction charge debits.
        	</p>
        	<p>
        	    Reference Notices no: 20150105-34, 20140827-29 and 20140818-12
        	</p>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>Transaction Charges for the scrips traded in the groups 'X', 'XT','Z', Transaction charges for the 'X’,'XT' and 'Z' groups is as follows:</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Order Type</th>
                                        <th class="text-center">Transaction Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>For Passive Orders, defined as the orders already existing in the order book at the time of matching (trade taking place).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>10000 per Crore on Gross Turnover.</td>
                                    </tr>
                                    <tr>
                                        <td>Active Order (Incoming orders that are matched against the passive orders at the time of matching).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>10000 per Crore on Gross Turnover.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <p>
        	    * Refer Exchange Circular Number 20171124-33 for Merger of 'XC' and 'XD' Groups to 'X' Group
        	</p>
        	<p>
        	    The transaction charges for scrips traded in groups mentioned above shall also be applicable to auction trades done in that scrip.
        	</p>
        	<p>
        	    All the aforementioned transaction charges will include current contributions of Rs. 1 on Rs. 1Cr of gross turnover to the Investor Protection Fund.
        	</p>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <div class="sec-title light mb-3">
    			<h4><span>Transaction Charges for Offer to Buy Segment (Acquisition Window) & Offer to Sale Segment (OFS)</span></h4>
    		</div>
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th class="text-center">Type Of Segment</th>
                                        <th class="text-center">Transaction Charges</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Transaction Charges for Offer to Buy Segment (Acquisition Window) & Offer to Sale Segment (OFS).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>300 per Crore on Gross Turnover.</td>
                                    </tr>
                                    <tr>
                                        <td>Offer to Sale Segment (OFS).</td>
                                        <td><i class="fa-solid fa-indian-rupee-sign"></i>300 per Crore on Gross Turnover.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="pricing-section">
        <div class="container">
            <p>
        	    Transaction charges for SME ITP is  <i class="fa-solid fa-indian-rupee-sign"></i>323 per crore of gross turnover.
        	</p>
        </div>
    </section>
    
    <style>
        .custom-bullet 
        {
            list-style-type: none;
        }
        
        .custom-bullet::before 
        {
            content: "•";
            color: #116A9A;
            margin-right: 5px;
        }
    </style>
@endsection