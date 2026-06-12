@extends('layouts.app')
@section('title', 'ELSS Funds: Tax-Saving Mutual Funds for Higher Returns – AUM Securities')

@section('meta_description', 'Save taxes and build long-term capital with ELSS mutual funds. AUM Securities offers tax-efficient equity investing under Section 80C with expert research.')

@section('meta')
    <meta name="description" content="Save taxes and build long-term capital with ELSS mutual funds. AUM Securities offers tax-efficient equity investing under Section 80C with expert research.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Tax Saving Funds
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
                            <li><a>Tax Saving Funds</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--<section class="discription">
        <div class="container">
            <p>Discover the top-ranked mutual funds based on performance metrics. This section highlights the best-performing funds, providing a quick reference to help you identify potential investment opportunities. </p>
        </div>
    </section>-->
    <!--<section class="intervalmenus">-->
    <!--  <div class="container">-->
        <!--<ul>-->
        <!--  <li><a href="{{route('fund_industry_profile')}}">Fund Profile</a></li>-->
        <!--  <li><a href="{{route('scheme_profile')}}">Scheme Profile</a></li>-->
        <!--  <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>-->
        <!--  <li><a href="{{route('historical_nav_funds')}}">Historical NAV</a></li>-->
        <!--  <li><a href="{{route('category_returns')}}">Category Returns</a></li>-->
        <!--  <li><a href="{{route('dividend_details')}}">Dividend Details</a></li>-->
        <!--  <li><a class="active" href="{{route('mutual_fund_ranking')}}">Fund Ranking</a></li>-->
        <!--  <li><a href="{{route('mutual_fund_activity')}}">MF Activities</a></li>-->
        <!--  <li><a href="{{route('mutual_fund_holdings')}}">All Holdings</a></li>-->
        <!--  <li><a href="{{route('whats_in_and_whats_out')}}">What's In/What's Out</a></li>-->
        <!--  <li><a href="#">Annual Return</a></li>-->

        <!--</ul>-->
    <!--  </div>-->
    <!--</section>-->
    
    <section class="discription">
        <div class="container">
            
            <h1>
                Tax Saving Mutual Funds – ELSS Returns & Tax Benefits
            </h1><br>
                    
            <p>Looking for a smarter way to save on taxes and grow your money? <b>ELSS funds</b> (Equity Linked Savings Schemes) are a popular choice for those seeking a reliable <b>tax-saving</b> investment. These funds let you invest in equity markets while offering tax benefits. It’s a simple and effective way to build wealth over time while reducing your tax outgo. Have a look at the <b>tax-saving funds</b> below and see how they can fit your investment plans.</p>
        </div>
    </section>
    
    
    <section>
        <div class="container mt-5">
            <div class="filter-bg-sec">
            <form id="autoSubmitForm" action="{{ route('tax_saving_selection_data') }}" method="post">
        @csrf
        <div class="row d-flex align-items-center">
            <div class="col-md-3">
                <label>Scheme Option</label>
                <div class="form-group">
                    <select class="form-control" id="scheme_option" name="scheme_option">
                        <option value="" >Select Scheme Option</option>
                        <option value="Growth" {{ session('scheme_option') == 'Growth' ? 'selected' : '' }}>Growth</option>
                        <option value="IDCW" {{ session('scheme_option') == 'IDCW' ? 'selected' : '' }}>IDCW</option>
                    </select>
                </div>
            </div>
        

            <div class="col-md-3">
                <label>Plan Type</label>
                <div class="form-group">
                    <select class="form-control" id="plan_type" name="plan_type">
                        <option value="">Select Plan Type</option>
                        <option value="Regular">Regular</option>
                        <option value="Direct">Direct</option>
                    </select>
                </div>
            </div>

            <div class="col-md-3">
                <div class="message-btn">
                    <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                </div>
            </div>
        </div>
    </form>

            </div>
        </div>
    </section>

    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
                        <tr>
                            <th>Scheme Name</th>
                            <th>AMC Name</th>
                            <th>Category Name</th>
                            <th>NAV</th>
                            <th>1 Month Return %</th>
                            <th>3 Month Return %</th>
                            <th>6 Month Return %</th>
                            <th>1 Year Return %</th>
                            <th>3 Year Return %</th>
                            <th>5 Year Return %</th>
                        </tr>
                    </thead>
                    <tbody id="schemeData">
                        <tr id="loadingRow" style="display: none;">
                            <td colspan="10">
                                <div id="loader" class="loader"></div>
                            </td>
                        </tr>
                        <!--<tr>
                            <td colspan="10" class="text-center text-danger">No Data Available</td>
                        </tr>-->
                    </tbody>
                </table>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><button id="btn_prev"><i class="flaticon-left-arrow"></i></button></li>
                    <li><span id="page"><b>1</b></span></li>
                    <li><button id="btn_next"><i class="flaticon-right-arrow"></i></button></li>
                </ul>
            </div>
        </div>
    </section>


    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">What is tax-saving funds?</h2>
        
            <p class="equity-text">
                <b>Tax-saving funds</b>, also known as <b>ELSS (Equity Linked Saving Schemes)</b>, are a type of mutual fund that allows you to save tax under Section 80C of the Income Tax Act. These funds primarily invest in shares of companies, offering the potential for your money to grow over time. By investing in ELSS, you can claim a tax deduction of up to ₹1.5 lakh in a financial year. One key feature of ELSS is its 3-year lock-in period, during which you cannot withdraw your investment. Overall, ELSS funds are a smart choice for those seeking a <b>tax-saving investment</b> with the added benefit of long-term wealth creation. 
            </p>
        
            
            <h2 class="equity-title text-center mt-4">Advantages of tax-saving funds</h2><br>
            
            <p class="equity-text">
              Here are some simple benefits of investing in ELSS funds:
            </p>
            
            
            <p class="custom-bullet"><b>Tax Savings:</b> You can save up to ₹46,800 in taxes every year (depending on your tax slab). </p>
            <p class="custom-bullet"><b>Short Lock-in Period:</b> The 3-year lock-in is the shortest among all 80C options like PPF, NSC, or FD. </p>
            <p class="custom-bullet"><b>Good Return Potential:</b>Since the money is invested in shares, the returns can be better than fixed deposits or other traditional options. </p>
            <p class="custom-bullet"><b>Start Small:</b> You can begin with as little as ₹500 per month through SIP (Systematic Investment Plan). </p>
            <p class="custom-bullet"><b>Wealth Creation:</b> Over the long term, ELSS can help grow your money while saving taxes at the same time. </p><br>



            <h2 class="equity-title text-center mt-4">Risks to Keep in Mind</h2><br>
            
            <p class="equity-text">
              Like all investments, ELSS funds come with some risks too. It’s important to know these before you invest:
            </p>
        
            <p class="custom-bullet"><b>Market Ups and Downs:</b> Since these funds invest in shares, their value can go up or down depending on the stock market. </p>
            <p class="custom-bullet"><b>No Early Withdrawal:</b> You can’t take the money out before 3 years, even if you need it urgently. </p>
            <p class="custom-bullet"><b>Returns Not Guaranteed:</b>Unlike fixed deposits, the returns can vary and are not fixed. </p>
            <p class="custom-bullet"><b>May Lose Money:</b> There’s a chance that the fund may not perform well and you could lose some of your investment. </p><br>
       
   
            <p class="equity-text">
              So, while ELSS can be a great <b>tax-saving investment</b>, you should invest only if you’re okay with some amount of risk. 
            </p>
        
   
   
   
            <h2 class="equity-title text-center mt-4">How to choose right tax-saving fund</h2><br>
            
            <p class="equity-text">
              Picking the right ELSS fund is important. Here are a few tips to help you make a better choice:
            </p>
        
            <p class="custom-bullet"><b>Check Past Performance:</b> Look at how the fund has done in the last 5 to 7 years.  </p>
            <p class="custom-bullet"><b>Know the Fund Manager:</b> A good fund manager makes smart decisions that can improve your returns.  </p>
            <p class="custom-bullet"><b>Low Charges:</b> Pick funds with lower expense ratios so more of your money is invested. </p>
            <p class="custom-bullet"><b>Diversification:</b> Choose a fund that invests in different sectors and types of companies.  </p>
            <p class="custom-bullet"><b>Your Risk Level:</b> Go for a fund that suits your comfort with market ups and downs. </p>
            <p class="custom-bullet"><b>Reputation:</b> Stick to funds from well-known and trusted mutual fund companies.  </p><br>
       
   
            <p class="equity-text">
                Doing a bit of research can go a long way in finding a fund that fits your needs. 
                <br><br>
                If you’re looking for a way to save on taxes and build wealth, <b>ELSS funds</b> are worth considering. They offer tax benefits, the chance to earn better returns and don’t require a huge investment to get started. Like all investments, there are risks, but if you stay invested for the long term, <b>tax-saving funds</b> can help you meet your financial goals while lowering your tax bill. 
            </p>
        
            
          </div>
    </section>


    <section class="platform-style-two four-boxes">
        <div class="container">
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/money.png')}}" alt="Money and Finance Icon">
                                <h4>DOWNLOAD MF FORMS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/mutual-fund.png')}}" alt="Mutual Fund Investment Icon">
                                <h4>MF KRA FORM Individual </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/funds.png')}}" alt="Mutual Funds Icon">
                                <h4>MF KRA FORM Non Individuals</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/donation.png')}}" alt="Donation and Charity Icon">
                                <h4>MF Tax Reckoner 2019-2020</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

               <div class="accordion" id="riskFaqs">

   
    <!-- Q2 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                What is tax-saving mutual funds?
            </button>
        </h2>
        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>
                    Tax-saving mutual funds are a smart investment option that not only help grow your money but also reduce your tax liability under Section 80C of the Income Tax Act. 
                </p>
<br>
                <p class="custom-bullet">
                    These funds invest primarily in equity and related instruments. 
                </p>

                <p class="custom-bullet">
                    The most popular tax-saving mutual fund is the ELSS (Equity Linked Savings Scheme). 
                </p>

                <p class="custom-bullet">
                    You can claim a tax deduction of up to ₹1.5 lakh in a financial year. 
                </p>

                <p class="custom-bullet">
                    They come with a lock-in period of 3 years, which is the shortest among all tax-saving options under 80C. 
                </p>

                <p>
                    At AUM Securities, we help investors choose the right tax-saving investment options through expert advice and easy access to top-performing ELSS funds. 
                </p>
            </div>
        </div>
    </div>

    <!-- Q3 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                What is an ELSS fund, and how does it work?
            </button>
        </h2>
        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>
                    An ELSS (Equity Linked Savings Scheme) is a type of mutual fund designed to help you save tax while investing in equity markets for long-term wealth creation. 
                </p>
<br>
                <p class="custom-bullet">
                    ELSS funds primarily invest in equity shares of listed companies. 
                </p>

                <p class="custom-bullet">
                    They qualify for tax deductions under Section 80C, up to ₹1.5 lakh annually. 
                </p>

                <p class="custom-bullet">
                    Returns from ELSS are market-linked and have the potential for higher growth. 
                </p>

                <p class="custom-bullet">
                    They have a mandatory lock-in period of 3 years from the date of investment. 
                </p>

                <p>
                    At AUM Securities, we simplify ELSS investing by guiding you through fund selection and online investment processes. 
                </p>
            </div>
        </div>
    </div>

    <!-- Q4 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                Is there a lock-in span for tax-saving mutual funds?
            </button>
        </h2>
        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>
                    Yes, tax-saving mutual funds like ELSS have a lock-in period, which means your investment cannot be redeemed for a fixed time. 
                </p>
<br>
                <p class="custom-bullet">
                    ELSS funds come with a 3-year lock-in period, the shortest among tax-saving options. 
                </p>

                <p class="custom-bullet">
                    During this time, you cannot withdraw or switch your units. 
                </p>

                <p class="custom-bullet">
                    After 3 years, you are free to redeem your investment partially or fully. 
                </p>

                <p class="custom-bullet">
                    The lock-in encourages long-term investing and potentially higher returns. 
                </p>

                <p>
                    AUM Securities offers ELSS investment services with complete clarity on lock-in rules and redemption options. 
                </p>
            </div>
        </div>
    </div>

    <!-- Q5 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingFive">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                How to invest in ELSS funds online?
            </button>
        </h2>
        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p >
                    Investing in ELSS funds online is simple, secure, and convenient with AUM Securities. 
                </p>
<br>
                <p class="custom-bullet">
                    Start by completing your KYC (Know Your Customer) process, if not already done. 
                </p>

                <p class="custom-bullet">
                    Choose from a list of top-rated ELSS funds available on our platform. 
                </p>

                <p class="custom-bullet">
                    Decide whether to invest a lump sum or set up a SIP (Systematic Investment Plan). 
                </p>

                <p class="custom-bullet">
                    Track and manage your investments easily through our online dashboard. 
                </p>

                <p>
                    AUM Securities provides a seamless digital platform for ELSS investment, supported by expert assistance every step of the way. 
                </p>
            </div>
        </div>
    </div>

    <!-- Q6 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSix">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                Can I withdraw ELSS funds before 3 years?
            </button>
        </h2>
        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>
                    It is not possible to withdraw your ELSS investment before the lock-in period of 3 years. 
                </p>
<br>
                <p class="custom-bullet">
                    Each individual investment (or SIP instalment) is locked in for 3 years. 
                </p>

                <p class="custom-bullet">
                    Premature withdrawals are not allowed under any circumstances. 
                </p>

                <p class="custom-bullet">
                    After the lock-in, you can choose to stay invested or redeem your units. 
                </p>

                <p class="custom-bullet">
                    Planning ahead is essential due to the fixed lock-in period. 
                </p>

                <p>
                    At AUM Securities, we help you plan your tax-saving investments effectively so that you invest with confidence and clarity. 
                </p>
            </div>
        </div>
    </div>

    <!-- Q7 -->
    <div class="accordion-item">
        <h2 class="accordion-header" id="headingSeven">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                Can NRIs invest in ELSS funds in India?
            </button>
        </h2>
        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#riskFaqs">
            <div class="accordion-body">
                <p>
                    Yes, NRIs (Non-Resident Indians) are eligible to invest in ELSS mutual funds in India, subject to certain conditions. 
                </p>
<br>
                <p class="custom-bullet">
                    NRIs can claim the same tax benefits under Section 80C as resident Indians. 
                </p>

                <p class="custom-bullet">
                    Investments must be made in Indian Rupees from an NRE or NRO account. 
                </p>

                <p class="custom-bullet">
                    Some ELSS funds may have restrictions for US and Canadian NRIs, depending on fund house policy. 
                </p>

                <p class="custom-bullet">
                    All investments are subject to Indian tax laws, including capital gains tax. 
                </p>

                <p >
                    AUM Securities supports NRI investors in making compliant and profitable ELSS investments for tax saving and wealth creation in India. 
                </p>
            </div>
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

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    
    <script>
        $(document).ready(function () {
            var currentPage = 1;
        
            $('form').on('submit', function (e) {
                e.preventDefault();
                submitForm(1);
            });
        
            function submitForm(page) 
            {
                $('#loadingRow').show();
        
                $.ajax({
                    url: $('#autoSubmitForm').attr('action'),
                    type: 'POST',
                    data: $('#autoSubmitForm').serialize() + '&PageNo=' + page,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        $('#loadingRow').hide();
        
                        if(response && response.scheme && response.scheme.length > 0) 
                        {
                            displayData(response.scheme, page);
                        } 
                        else 
                        {
                            displayNoData();
                        }
                    },
                    error: function (xhr, status, error) {
                        // Hide the loader row in case of an error
                        $('#loadingRow').hide();
                        console.error('AJAX Request Failed:', error);
                    }
                });
            }
        
            function displayData(schemeData, page) 
            {
                const tbody = $('#schemeData');
                tbody.empty();
        
                schemeData.forEach(function (val) {
                    
                    const navValue = val.NAV ? parseFloat(val.NAV).toFixed(2) : 'N/A';
                    const oneMonthRet = val['1MONTHRET'] ? parseFloat(val['1MONTHRET']).toFixed(2) : 'N/A';
                    const threeMonthRet = val['3MONTHRET'] ? parseFloat(val['3MONTHRET']).toFixed(2) : 'N/A';
                    const sixMonthRet = val['6MONTHRET'] ? parseFloat(val['6MONTHRET']).toFixed(2) : 'N/A';
                    const oneYrRet = val['1YRRET'] ? parseFloat(val['1YRRET']).toFixed(2) : 'N/A';
                    const threeYearRet = val['3YEARRET'] ? parseFloat(val['3YEARRET']).toFixed(2) : 'N/A';
                    const fiveYearRet = val['5YEARRET'] ? parseFloat(val['5YEARRET']).toFixed(2) : 'N/A';
                    
                    const row = `<tr>
                        <td>
                            <a href="javascript:void(0);" onclick="submitSchemeForm('${val.SCHEMECODE}')">
                                ${val.SCHEME_NAME || 'N/A'}
                            </a>
                        </td>
                        <td>${val.AMC || 'N/A'}</td>
                        <td>${val.CATEGORY_NAME || 'N/A'}</td>
                        <td>${navValue}</td>
                        <td>${oneMonthRet}</td>
                        <td>${threeMonthRet}</td>
                        <td>${sixMonthRet}</td>
                        <td>${oneYrRet}</td>
                        <td>${threeYearRet}</td>
                        <td>${fiveYearRet}</td>
                    </tr>`;
                    tbody.append(row);
                });
        
                $('#btn_next').prop('disabled', false);
                $('#page').text(page);
            }
        
            function displayNoData() 
            {
                const tbody = $('#schemeData');
                tbody.empty();
                tbody.append('<tr><td colspan="10" class="text-center text-danger">No Data Available</td></tr>');
                $('#btn_next').prop('disabled', true);
            }
        
            $('#btn_prev').on('click', function () {
                if (currentPage > 1) {
                    currentPage--;
                    submitForm(currentPage);
                }
            });
        
            $('#btn_next').on('click', function () {
                currentPage++;
                submitForm(currentPage);
            });
        
            submitForm(1);
        });

    </script>
<script>
    function submitSchemeForm(schemeCode) {
        // Create a form element
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('scheme_profile_data') }}';

        // Add CSRF token input field
        var csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);

        // Add scheme code input field
        var schemeCodeInput = document.createElement('input');
        schemeCodeInput.type = 'hidden';
        schemeCodeInput.name = 'scheme';
        schemeCodeInput.value = schemeCode;
        form.appendChild(schemeCodeInput);

        // Append the form to the body and submit it
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endsection