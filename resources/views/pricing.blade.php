@extends('layouts.app')
@section('title', 'Brokerage & Pricing Plans – Transparent Charges | AUM Securities')

@section('meta_description', 'Check AUM Securities’ pricing plans and brokerage charges for equity, derivatives, and mutual fund investments. Enjoy transparent, competitive fee structures.')

@section('meta')
    <meta name="description" content="Check AUM Securities’ pricing plans and brokerage charges for equity, derivatives, and mutual fund investments. Enjoy transparent, competitive fee structures.">
@endsection

<style>

    .equity-heading {
            position: relative;
            display: block;
            line-height: 1;
            font-weight: 700;
            margin: 4px 0px;
            color: #116a9a;
        }
        .equity-text {
            margin-bottom: 10px;
        }
        
        
        .equity-section {
          background-color: #f9f9f9;
          color: #333;
          font-size: 16px;
          line-height: 1.7;
        }
        
        .equity-title {
          font-size: 26px;
          font-weight: 700;
          background: linear-gradient(90deg, #1C6A9D 0%, #7A356B 98%);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
        }
        
        .equity-subtitle {
          font-size: 20px;
          font-weight: 600;
          color: #1C6A9D;
          margin-top: 20px;
        }
        
        .equity-text {
          margin-bottom: 15px;
        }
        
        .equity-list {
          margin-left: 20px;
          padding-left: 10px;
        }
        
        .equity-list li {
          margin-bottom: 8px;
        }
        
        .text-gradient {
          background: linear-gradient(90deg, #1C6A9D 0%, #7A356B 98%);
          -webkit-background-clip: text;
          -webkit-text-fill-color: transparent;
        }

        .custom-bullet {
            position: relative;
            padding-left: 25px;
            margin-bottom: 10px;
            margin-left: 30px;
        }
    
        .custom-bullet::before {
            content: "•"; /* you can change to "✔" or any symbol */
            position: absolute;
            left: 0;
            color: #1C6A9D; /* same gradient tone as your AUM Securities theme */
            font-weight: bold;
            font-size: 18px;
            top: 0;
        }

</style>
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Pricing
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Pricing</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'pricing' ? 'active' : '' }}" href="{{ route('pricing') }}">Pricing</a></li>
                <li><a class="{{ Route::currentRouteName() == 'other_charges' ? 'active' : '' }}" href="{{ route('other_charges') }}">Other Charges</a></li>
            </ul>
        </div>
    </section>
    
    <!--<section class="pricing-section sec-pad">-->
    <!--    <div class="container">-->
    <!--        <div class="tabs-box stock-volume-analysis">-->
    <!--            <div class="tabs-content">-->
    <!--                <div class="tab active-tab" id="tab-1">-->
    <!--                    <div class="table-outer">-->
    <!--                        <table class="pricing-table datatable">-->
    <!--                            <thead class="table-header">-->
    <!--                                <tr>-->
    <!--                                    <th style="width:25%;">Plan Name</th>-->
    <!--                                    <th style="width:25%; text-align:center;">Silver</th>-->
    <!--                                    <th style="width:25%; text-align:center;">Gold</th>-->
    <!--                                    <th style="width:25%; text-align:center;">Platinum</th>-->
    <!--                                </tr>-->
    <!--                            </thead>-->
    <!--                            <tbody>-->
    <!--                                <tr>-->
    <!--                                    <td style="width:25%;">Account Opening Charge</td>-->
    <!--                                    <td style="width:25%; text-align:center;">Free</td>-->
    <!--                                    <td style="width:25%; text-align:center;">Free</td>-->
    <!--                                    <td style="width:25%; text-align:center;">Free</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td style="width:25%;">Annual Maintenance Charges</td>-->
    <!--                                    <td style="width:25%; text-align:center;">Free</td>-->
    <!--                                    <td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>1200*</td>-->
    <!--                                    <td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>2400*</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td style="width:25%;"></td>-->
    <!--                                    <td style="width:25%; text-align:center;"></td>-->
    <!--                                    <td style="width:25%; text-align:center;">*Free For First Year</td>-->
    <!--                                    <td style="width:25%; text-align:center;">*Free For First Year</td>-->
    <!--                                </tr>-->
    <!--                            </tbody>-->
    <!--                        </table>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    
    
    <section class="discription">
        <div class="container">
            
            <h1>
                  Pricing
            </h1><br>
                    
            <p>AUM Securities is a trusted <b>discount broker</b> that offers competitive brokerage plans with no hidden charges. From a beginner to a seasoned trader, we ensure <b>zero brokerage trading </b>for your first 3 months, followed by some of the lowest trading fees in the industry.</p>
        </div>
    </section>
    
    <section class="pricing-section mt-5">
        <div class="container">
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th>Products</th>
                                        <th>Charges Per Executed Order</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td style="width:25%;">Equity Delivery</td>
                                        <td style="width:25%; text-align:left;">Free*</td>
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Equity Intraday</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Future</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>9*</td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Options</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-indian-rupee-sign"></i>5*</td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>5*</td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>5*</td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Mutual Fund</td>
                                        <td style="width:25%; text-align:left;">Free</td>
                                        <!--<td style="width:25%; text-align:center;">Free</td>-->
                                        <!--<td style="width:25%; text-align:center;">Free</td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Call & Trade</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-indian-rupee-sign"></i>15*</td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-indian-rupee-sign"></i>15*</td>-->
                                        <!--<td style="width:25%; text-align:center;">Free</td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%; text-align:left;">All above segments are Free* for first 3 months.</td>
                                                                                <td style="width:25%;"></td>

                                        <!--<td style="width:25%; text-align:center;">*Free For Six Months</td>-->
                                        <!--<td style="width:25%; text-align:center;">*Free For Six Months</td>-->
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
            <div class="tabs-box stock-volume-analysis">
                <div class="tabs-content">
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table datatable">
                                <thead class="table-header">
                                    <tr>
                                        <th colspan="4" class="text-left">Features</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <!--<td style="width:25%;">Web, Desktop & Mobile Trading App (Spike)</td>-->
                                        <td style="width:25%;">Web, EXE & Trading App</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Fundamental Research Tools</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Market Outlook</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Historical Charting</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Technical Analytics & Indicators</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">News</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <tr>
                                        <td style="width:25%;">Research Advisory</td>
                                        <td style="width:25%; text-align:left;"><i class="fa-solid fa-check text-success"></td>
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                        <!--<td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    </tr>
                                    <!--<tr>-->
                                    <!--    <td style="width:25%;">Online Fund Transfer Via UPI</td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--</tr>-->
                                    <!--<tr>-->
                                    <!--    <td style="width:25%;">Whats App Chatbot For Reports</td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--</tr>-->
                                    <!--<tr>-->
                                    <!--    <td style="width:25%;">Technical & Derivatives Trading Calls</td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-times text-danger"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--</tr>-->
                                    <!--<tr>-->
                                    <!--    <td style="width:25%;">Dedicated Relationship Manager</td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-times text-danger"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-times text-danger"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--</tr>-->
                                    <!--<tr>-->
                                    <!--    <td style="width:25%;">Dedicated Dealer/Trader</td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-times text-danger"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-times text-danger"></td>-->
                                    <!--    <td style="width:25%; text-align:center;"><i class="fa-solid fa-check text-success"></td>-->
                                    <!--</tr>-->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <section class="fo-section py-4" style="background-color: #f8faff;">
      <div class="container">
    
        <h2 class="equity-title text-center mb-4">Why Choose <span class="text-gradient">AUM Securities</span> for Your Account?</h2>
    
        <p class="equity-text">
          At <b>AUM Securities</b>, we focus on <b>maximising your profit</b> while <b>minimising your cost</b> with simple, transparent, and value-driven trading solutions.
        </p>
    
        <h3 class="equity-subtitle mt-4">Transparent Brokerage Charges</h3>
        <p class="custom-bullet">
          Forget the hassle of complex pricing structures of <b>brokerage plans</b>. With AUM you pay a flat fee per order, no matter the size of your trade.
        </p>
    
        <h3 class="equity-subtitle mt-4">Zero Brokerage Offer</h3>
        <p class="custom-bullet">
          Open an account and enjoy <b>zero brokerage trading</b> on all the segments for the first three months.
        </p>
    
        <h3 class="equity-subtitle mt-4">Cheapest Trading Account</h3>
        <p class="custom-bullet">
          Our no-frills, high-performance platform is designed to offer the <b>best brokerage</b> rates with all the essential tools built in.
        </p>
    
        <br><br>
        <h2 class="equity-title text-center mb-4">Know Your Cost Before You Trade</h2>
    
        <p class="equity-text">
          Eliminate the guesswork of trading with our range of calculators designed for you:
        </p>
    
        <h3 class="equity-subtitle mt-4">Brokerage Calculator</h3>
        <p class="custom-bullet">
          Estimate what you will exactly pay on trades, including charges, GST on brokerage and trading fees.
        </p>
    
        <h3 class="equity-subtitle mt-4">F&O Margin Calculator</h3>
        <p class="custom-bullet">
          Look at the margin required for your futures and options trades in real time.
        </p>
    
        <h3 class="equity-subtitle mt-4">Profit & Loss Calculator</h3>
        <p class="custom-bullet">
          Quickly control your expected gains or losses on any trade.
        </p>
    
        <h3 class="equity-subtitle mt-4">Option Profit Calculator</h3>
        <p class="custom-bullet">
          Visualise outcomes for multiple option strategies before executing trades.
        </p>
    
        <h3 class="equity-subtitle mt-4">Margin Calculator</h3>
        <p class="custom-bullet">
          Know how much leverage you can access across segments — from equity to commodities.
        </p>
    
        <br>
        <p class="equity-text">
          These tools help you plan better, avoid surprises, and make smarter trading decisions.
        </p>
    
        <div>
          <p>Open your account now and unlock the benefits of modern and tech-driven <b>discount broker in India. </b></p>
        </div>
      </div>
    </section>



    <!--<section class="pricing-section">-->
    <!--    <div class="container">-->
    <!--        <div class="sec-title light mb-3">-->
    <!--			<h4><span>Demat & Other Charges</span></h4>-->
    <!--		</div>-->
    <!--        <div class="tabs-box stock-volume-analysis">-->
    <!--            <div class="tabs-content">-->
    <!--                <div class="tab active-tab" id="tab-1">-->
    <!--                    <div class="table-outer">-->
    <!--                        <table class="pricing-table datatable">-->
    <!--                            <thead class="table-header">-->
    <!--                                <tr>-->
    <!--                                    <th style="width:40%;">Nature Of Charges</th>-->
    <!--                                    <th style="width:60%;">Rate</th>-->
    <!--                                </tr>-->
    <!--                            </thead>-->
    <!--                            <tbody>-->
    <!--                                <tr>-->
    <!--                                    <td>Pledge / Unpledge</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Pledge Invocation</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Delayed Payment Charges</td>-->
    <!--                                    <td>0.05% / Day</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>DP AMC Charge</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>99 / Month</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Debit Transaction Charges</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>20</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Auction (If Unable To Deliver A Stock Not In Demat)</td>-->
    <!--                                    <td>As Per Actual Penalty By Exchange Auto Square Off Charges For Open Intraday Position By System: <i class="fa-solid fa-indian-rupee-sign"></i>50 / Position</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Physical Delivery Of Derivatives</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>30 / Executed Transaction</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Debit Transaction Charges (Off Market Trades)</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>20 / Instruction</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Demat Per Certificate</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>150</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
                                        <!--<td>Certificate, Courier Charges For Any Periodic / ADHOC Statement</td>-->
    <!--                                    <td>Courier Charges For Any Periodic / ADHOC Statement</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50 plus courier</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
                                        <!--<td>Plus Courier Charges At Actual Periodic / ADHOC Statement</td>-->
    <!--                                    <td>Periodic / ADHOC Statement</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>DIS Booklet Charges</td>-->
    <!--                                    <td>First Dis Free (Additional <i class="fa-solid fa-indian-rupee-sign"></i>100)</td>-->
    <!--                                </tr>-->
                                    <!--<tr>-->
                                    <!--    <td>Net Banking Charges</td>-->
                                    <!--    <td><i class="fa-solid fa-indian-rupee-sign"></i>10 - <i class="fa-solid fa-indian-rupee-sign"></i>15 Or As Per Applicable</td>-->
                                    <!--</tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Cheque Bounce Charges</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>350</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Failed Transaction</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Modification In CML</td>-->
                                        <!--<td><i class="fa-solid fa-indian-rupee-sign"></i>25</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
                                        <!--<td>Request, KRA Upload & Download</td>-->
    <!--                                    <td>KRA Upload & Download</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>50</td>-->
    <!--                                </tr>-->
    <!--                                <tr>-->
    <!--                                    <td>Account Closing Charges</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>100</td>-->
    <!--                                </tr>-->
                                    <!--<tr>-->
                                    <!--    <td>Whatsapp Reports</td>-->
                                    <!--    <td><i class="fa-solid fa-indian-rupee-sign"></i>100 / QTR</td>-->
                                    <!--</tr>-->
    <!--                                 <tr>-->
    <!--                                    <td>Erroneous transfer reverse</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>100 / transaction</td>-->
    <!--                                </tr>-->
    <!--                                 <tr>-->
    <!--                                    <td>Fund Transfer Charges</td>-->
    <!--                                    <td><i class="fa-solid fa-indian-rupee-sign"></i>5 - <i class="fa-solid fa-indian-rupee-sign"></i> 15 or as per applicable</td>-->
    <!--                                </tr>-->
    <!--                            </tbody>-->
    <!--                        </table>-->
    <!--                    </div>-->
    <!--                </div>-->
    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</section>-->
    <section>
        <div class="card mt-5" style="max-width: 1125px; margin: 0 auto; border: 1px solid #ccc; border-radius: 8px; padding: 16px; background-color: #f9f9f9; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
            <div class="charges-section">
                <p style="margin: 0; font-size: 16px; line-height: 1.5; color: #333; text-align: justify;">
                    <b style="font-size: 16px; display: block; margin-bottom: 8px;">DP AND OTHER CHARGES:</b>
                    Pledge / unpledge: Rs. 50, pledge invocation: Rs. 50, delayed payment charges: 0.05% per day, DP AMC charges Rs.99 per month for Individual, DP AMC charges for Non Individual Rs.1500 yearly,, debit transaction charges: Rs. 20, Auction (if unable to deliver a stock not in demat): as per actual penalty by exchange, Auto Square off charges for open intraday position by system: Rs. 50 per position, Physical delivery of derivatives: Rs. 30 per executed transaction, Debit transaction charges (off market trades): Rs. 20 per instruction, Demat per certificate: Rs. 150, Courier charges for any periodic / ADHOC statement: Rs. 50 plus courier, Periodic / ADHOC statement: Rs. 50, DIS booklet charges: first DIS free (additional Rs. 100), Cheque Bounce Charges: Rs. 500, Failed transaction: Rs. 50, Modification in CML request: Rs. 50, KRA upload and download: Rs. 50, Account closing charges: Rs. 500, Erroneous transfer reverse: Rs. 100 per transaction, Fund transfer charges: Rs. 5 - Rs. 15 or as per applicable.
                </p>
            </div>
        </div>
    </section><br>

    
    <!--<section class="pricing-section">-->
    <!--    <div class="container">-->
    <!--        <div class="sec-title light mb-2">-->
    <!--			<h4><span>NOTE:</span></h4>-->
    <!--		</div>-->
    <!--        <p class="custom-bullet">-->
    <!--    	    Interest at 18% P.A will be charged on the outstanding bill amount if not paid within the due date.-->
    <!--    	</p>-->
    <!--    	<p class="custom-bullet">-->
    <!--    	    The about tariff is subject to change.-->
    <!--    	</p>-->
    <!--    	<p class="custom-bullet">-->
    <!--    	    GST is applicable on all above charges except stamp charges.-->
    <!--    	</p>-->
    <!--    </div>-->
    <!--</section>-->
    
    <section class="pricing-section">
    <div class="container">
        <div>
            <strong style="font-size: 16px;">NOTE:</strong>
        </div>
        <p>
Interest at for DP 13% P.A  & for Trading 18% P.A will be charged on the outstanding bill amount if not paid within the due date. The above tariff is subject to change. GST is applicable on all the above charges except stamp charges.
         </p>
    </div>
</section>

    
    <section class="disclaimer mb-3">
        <div class="container">
            <p>
                *Disclaimer: Following the expiration of the offer period, the standard brokerage fee shall apply. AUM Securities Private Limited reserves the right, in its sole and absolute discretion, to modify, amend, or terminate the offer, as well as any related terms and conditions, at any time. Such changes will be communicated to the client via email. Brokerage is applied per executed order across all segments. The order value for options is calculated as (strike + premium) x lot size. Brokerage is also applicable to expired, exercised, and assigned options contracts. Stamp duty, GST, education cess, and other statutory levies (if any) will be charged as applicable. The above tariff is subject to change, and any changes will be communicated 30 days in advance. AUM Securities Private Limited will levy brokerage for the client’s transactions according to the brokerage slabs, subject to the maximum rate prescribed by the stock exchanges/SEBI.
            </p>
        </div>
    </section>
    <section class="faq-section py-5" style="background: #f8f9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">

                <h3 class="fw-semibold mb-4 text-center">FAQs </h3>

                <div class="accordion" id="brokerageFaqs">

                    <!-- Accordion Item 1 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke1">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke1" aria-expanded="false" aria-controls="collapseBroke1">
                                What are the brokerage charges at AUM Securities?
                            </button>
                        </h2>
                        <div id="collapseBroke1" class="accordion-collapse collapse" aria-labelledby="headingBroke1" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                AUM Securities offer competitive brokerage plans, designed to suit different trading styles and patterns. Their charges are straightforward and easy to understand, helping traders focus on their investments without worrying about hidden fees.
                                <br><br>
                                • For equity delivery trades and mutual funds, brokerage is free for the first three months. <br>
                                • Intraday trading and futures attract a flat fee of ₹9 per executed order. <br>
                                • Options trading is charged at ₹5 per executed order. <br>
                                • They also provide a call and trade facility at ₹15 per order. <br>
                                • All charges include applicable GST on brokerage and other statutory fees. <br><br>
                                AUM Securities makes sure their brokerage charges are transparent and affordable, supporting traders with clear pricing you can rely on.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 2 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke2">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke2" aria-expanded="false" aria-controls="collapseBroke2">
                                Is GST applicable on brokerage charges?
                            </button>
                        </h2>
                        <div id="collapseBroke2" class="accordion-collapse collapse" aria-labelledby="headingBroke2" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                Yes, GST charges are applicable on brokerage. This tax is mandated by the government and included in all trading platforms.
                                <br><br>
                                • The rate of GST is generally 18% and applies to brokerage and transaction fees. <br>
                                • Other charges like stamp duty and Securities Transaction Tax (STT) are separate and applicable. <br>
                                • Brokers like AUM Securities clearly mention these taxes in their pricing so traders know what to expect. <br><br>
                                So, while you pay brokerage charges, keep in mind that GST on brokerage adds a bit more to the total cost, which AUM Securities includes in their transparent pricing and informs in advance.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 3 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke3">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke3" aria-expanded="false" aria-controls="collapseBroke3">
                                How can I calculate my brokerage charges before placing a trade?
                            </button>
                        </h2>
                        <div id="collapseBroke3" class="accordion-collapse collapse" aria-labelledby="headingBroke3" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                Before executing any trade, it is smart to calculate all the brokerage charges for better planning and returns. AUM Securities’ brokerage calculator has made this easy for you:
                                <br><br>
                                • You can input your trade details and get an instant estimate of brokerage and all related charges. <br>
                                • The calculator factors in GST on brokerage, transaction fees, and statutory charges. <br>
                                • This helps you plan trades without confusion and manage your trading budget in a better way. <br><br>
                                Using AUM Securities’ tools, you can confidently calculate the charges before placing any order.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 4 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke4">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke4" aria-expanded="false" aria-controls="collapseBroke4">
                                Do you offer an F&O margin calculator?
                            </button>
                        </h2>
                        <div id="collapseBroke4" class="accordion-collapse collapse" aria-labelledby="headingBroke4" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                AUM Securities does provide an F&O margin calculator which is very useful for derivatives traders.
                                <br><br>
                                • This tool estimates how much margin you need to hold positions in futures and options. <br>
                                • It helps traders manage funds efficiently by understanding required margins before trading. <br>
                                • The calculator considers different contract types and market rules to give accurate margin info. <br><br>
                                Having access to an F&O margin calculator from AUM Securities helps you trade smarter and manage your margin effectively.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 5 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke5">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke5" aria-expanded="false" aria-controls="collapseBroke5">
                                How do I know if I'm making a profit or loss after charges?
                            </button>
                        </h2>
                        <div id="collapseBroke5" class="accordion-collapse collapse" aria-labelledby="headingBroke5" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                Knowing your real profit or loss after including all charges is important for making smart decisions in your trade.
                                <br><br>
                                • AUM Securities offers a profit loss calculator that includes brokerage, GST on brokerage, transaction fees, and other costs. <br>
                                • This tool gives a clear picture of your net earnings or losses. <br>
                                • It helps avoid misjudging your trades by considering all expenses. <br><br>
                                By using AUM Securities’ calculators, you’ll always know your exact profit or loss after all charges.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 6 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke6">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke6" aria-expanded="false" aria-controls="collapseBroke6">
                                What is a brokerage calculator and how does it help?
                            </button>
                        </h2>
                        <div id="collapseBroke6" class="accordion-collapse collapse" aria-labelledby="headingBroke6" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                A brokerage calculator is a handy tool that shows you exactly how much you will pay as brokerage and other fees on any trade.
                                <br><br>
                                • It helps traders estimate costs before placing orders so they can plan accordingly. <br>
                                • The calculator includes GST on brokerage, transaction charges, and statutory fees for an accurate total. <br>
                                • It also lets you compare charges across different trading options and brokers. <br><br>
                                AUM Securities provides a user-friendly brokerage calculator to help you trade with full clarity on charges.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 7 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke7">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke7" aria-expanded="false" aria-controls="collapseBroke7">
                                What are the hidden charges in stock trading?
                            </button>
                        </h2>
                        <div id="collapseBroke7" class="accordion-collapse collapse" aria-labelledby="headingBroke7" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                In stock trading, besides brokerage, some charges are less obvious but add up over time.
                                <br><br>
                                • DP charges for dematerialisation and account maintenance. <br>
                                • Stamp duty on the buy side of equity trades. <br>
                                • Call and trade fees if you prefer placing orders by phone. <br>
                                • Failed transaction charges when trades don’t execute properly. <br><br>
                                AUM Securities focuses on clear pricing to minimise surprises and openly shares all these possible charges, so you know exactly what you’re paying.
                            </div>
                        </div>
                    </div>

                    <!-- Accordion Item 8 -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingBroke8">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBroke8" aria-expanded="false" aria-controls="collapseBroke8">
                                How can I compare brokerage across brokers in India?
                            </button>
                        </h2>
                        <div id="collapseBroke8" class="accordion-collapse collapse" aria-labelledby="headingBroke8" data-bs-parent="#brokerageFaqs">
                            <div class="accordion-body fw-semibold">
                                When looking for the best deal, it’s important to compare brokerage plans and charges across brokers.
                                <br><br>
                                • Use online tools and brokerage calculators to compare fees, including GST on brokerage and other costs. <br>
                                • Consider not just brokerage but also service quality and ease of trading. <br>
                                • Look for brokers like AUM Securities that provide transparent pricing and detailed charge breakdowns. <br><br>
                                Comparing brokers carefully will help you find the cheapest trading account in India that fits your trading style, and AUM Securities is a great option to consider.
                            </div>
                        </div>
                    </div>

                </div> <!-- End Accordion -->

            </div>
        </div>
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