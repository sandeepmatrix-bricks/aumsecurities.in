@extends('layouts.app')
@section('title', 'Mutual Funds SIP Calculator | Estimate Returns on SIP Investments – AUM Securities')

@section('meta_description', 'Calculate how your systematic investment plan (SIP) in mutual funds can grow over time — enter your SIP amount, tenure and expected returns with AUM Securities’ tool.')

@section('meta')
    <meta name="description" content="Calculate how your systematic investment plan (SIP) in mutual funds can grow over time — enter your SIP amount, tenure and expected returns with AUM Securities’ tool.">
@endsection
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">

    <section class="breadcrumb-wrap">
  <div class="container">
    <div class="row">
      <div class="col-sm-6">
        <h2 class="breadcrumb-text">
          SIP Calculator
        </h2>
      </div>
        <div class="col-sm-6">
        <div class="breadcrumb-list">
        <ul>
        <li><a href="{{ route('/') }}">Home</a></li>
        <li><a href="{{ route('mutual_funds') }}">Mutual Funds</a></li>
        <li><a>SIP Calculator
        </a></li>
        </ul>
        </div>
        </div>
    </div>
  </div>
</section>

    <section class="discription">
        <div class="container">
            
            <h1>
                SIP Calculator – Calculate Returns & Build Investment Plans
            </h1><br>
                    
            <p>Planning your future funds and investments becomes easier when you have the right tool to calculate your returns. At AUM Securities, our <b>SIP Calculator</b> is crafted to help you estimate the potential returns from your systematic investments. Use this tool to revive growth, assess your portfolio, and make smarter decisions. Think of it as your <b>investment growth calculator, portfolio return calculator,</b> and overall <b>financial calculator</b> all in one. </p>
        </div>
    </section>
    
    <section class="SIP-sec">
      <div class="container">
        <div class="row">
          <div class="col-md-7 col-sm-12">
            <div class="sipcalculator_list sipinputpanel">
              <div class="sipamount_list">
                <div class="row no-gutter">
                  <div class="col-md-1 col-sm-1 col-xs-2">
                    <em><span class="fa fa-inr"></span></em>
                  </div>
                  <div class="col-md-9 col-sm-9 col-xs-7">
                    <div class="range_input">
                      <label class="mid">
                        SIP Amount
                      </label>
                      <input type="range" min="100" max="10000" value="5000" class="slider" id="sipAmountRange" oninput="updateSIPAmount()">
                    </div>
                    <div class="sipfrequency_list">
                      <div class="calctabcnt_list sipfrequency_listinner sipfrequency">
                        <ul>
                          <li class="active">
                            <label>
                              <input type="radio" id="monthly" name="sip_frequency" checked="checked" value="2" class="calculatorinputradio" />
                              <span>Monthly</span>
                            </label>
                          </li>
                          <li>
                            <label>
                              <input type="radio" id="quarterly" name="sip_frequency" value="3" class="calculatorinputradio" />
                              <span>Quarterly</span>
                            </label>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-2 col-sm-2 col-xs-3">
                    <input type="number" id="sipAmount" value="5000" class="form-control sipcalculatorinput" oninput="updateSIPRange()"/>
                  </div>
                </div>
              </div>
              <div class="sipamount_list">
                <div class="row no-gutter">
                  <div class="col-md-1 col-sm-1 col-xs-2">
                    <em><span>%</span></em>
                  </div>
                  <div class="col-md-9 col-sm-9 col-xs-7">
                    <div class="range_input">
                      <label class="mid">
                        Expected Rate of Return
                      </label>
                      <input type="range" min="1" max="100" value="15" class="slider" id="rateOfReturnRange" oninput="updateRateOfReturn()">
                    </div>
                  </div>
                  <div class="col-md-2 col-sm-2 col-xs-3">
                    <input type="number" id="rateOfReturn" value="15" class="form-control sipcalculatorinput" oninput="updateReturnRange()"/>
                  </div>
                </div>
              </div>
              <div class="sipamount_list">
                <div class="row no-gutter">
                  <div class="col-md-1 col-sm-1 col-xs-2">
                    <em><span>Yrs</span></em>
                  </div>
                  <div class="col-md-9 col-sm-9 col-xs-7">
                    <div class="range_input">
                      <label class="mid">
                        Investment Duration
                      </label>
                      <input type="range" min="1" max="40" value="20" class="slider" id="investmentDurationRange" oninput="updateInvestmentDuration()">
                    </div>
                  </div>
                  <div class="col-md-2 col-sm-2 col-xs-3">
                    <input type="number" id="investmentDuration" value="20" class="form-control sipcalculatorinput" oninput="updateDurationRange()"/>
                  </div>
                </div>
              </div>
              <!--<div class="calculate_btn">-->
              <!--  <button type="button" id="sipCalculator" onclick="calculateSip()">-->
              <!--    Calculate-->
              <!--  </button>-->
              <!--</div>-->
            </div>
          </div>
          <div class="col-md-5">
           <div class="chartsipcalculator">
        <canvas id="chartCanvas" width="456" height="290"></canvas>
    </div>
          </div>
        </div>
        <div class="row text-center result-co">
            
          <div class="col-lg-6">
            <div class="investment-info">
              <p>Your Total Investments</p>
              <h3 id="totalInvestment"></h3>
            </div>
          </div>
          
          <div class="col-lg-6">
            <div class="investment-info">
              <p>The future value of your SIP investment is</p>
              <h3 id="futureValue"></h3>
            </div>
          </div>
          
        </div>
      </div>
    </section>
    
    <section class="equity-section py-4">
        <div class="container">
            <h2 class="equity-title text-center mb-4">What is an SIP calculator?</h2>
        
            <p class="equity-text">
                A <b>systematic investment planning calculator</b> is a digital tool that helps you to calculate the amount of return you may receive after a periodic investment. By including your monthly investment amount, expected annual rate of return, and investment tenure, a SIP calculator projects what your investment may grow to over time, considering <b>compound interest. </b>
                <br><br>
                In short, an SIP calculator helps you visualise how investing adds up, making it an essential <b>return</b> or <b>investment calculator</b> for investors in India and beyond. 
            </p>
        
            
            <h2 class="equity-title text-center mt-5">How SIP calculator helps you?</h2><br>

            <h3 class="equity-subtitle mt-4">1. Goal Planning and Clarity:</h3>
            <p>
              It's effectively a <b>goal planning calculator</b> that helps you determine how much you need to invest monthly to reach your goal amount.
            </p>
            
            <h3 class="equity-subtitle mt-4">2. Comparing Scenarios:</h3>
            <p>
              You can create multiple scenarios using different rates of return, tenures, or inflation assumptions and compare the outcomes. 
              This helps you choose the approach that best su5ts your risk profile.
            </p>
            
            <h3 class="equity-subtitle mt-4">3. Understanding the Impact of Time and Returns:</h3>
            <p>
              With the help of a <b>SIP calculator</b>, you can easily visualise your future returns and see how even a small increase can significantly boost your overall wealth.
            </p>
            
            <h3 class="equity-subtitle mt-4">4. Portfolio Review & Rebalancing:</h3>
            <p>
              By comparing projected returns across different funds or asset classes, the tool acts as a <b>portfolio return calculator</b> or <b>investment growth calculator</b> 
              to help you allocate smarter.
            </p>
            
            <h3 class="equity-subtitle mt-4">5. Better Decision-Making:</h3>
            <p>
             Rather than guesswork, you get the data-based insights on the investments. From hitting the target to achieving the decided goal, the <b>SIP calculator</b> helps you to take a smarter decision.  
            </p>


            <p class="equity-text mt-5">
              Take control of your financial journey; use our <b>SIP Calculator</b> to make informed, goal-driven investment decisions with clarity and confidence. 
            </p>
        

            
          </div>
    </section>
    
    
    <section class="faq-section">
	    <div class="container">
	        <h3 class="fw-semibold mb-4 text-center">FAQs</h3>
            <div class="accordion" id="riskFaqs">

                <!-- Q1 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                            What is a SIP calculator, and how does it help with financial planning? 
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                                A <b>SIP calculator</b> helps you picture the future value of your mutual fund investments made through a Systematic Investment Plan (SIP), making it easier to plan and track your financial goals. 
                            </p> 
                                <p class="custom-bullet">You enter the monthly investment amount, expected return rate, and investment duration </p>
                                <p class="custom-bullet">The calculator shows how your money grows over time with compounding </p>
                                <p class="custom-bullet">It breaks down total invested vs. returns earned for better clarity.</p>
                                <p class="custom-bullet">Helps in aligning your investments with your long-term goals.</p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>, our <b>SIP calculator India</b> is a smart way to take control of your financial planning journey. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q2 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsetwo" aria-expanded="false" aria-controls="collapseOne">
                           Can I use a SIP calculator to plan for long-term goals like buying a house or funding education?
                        </button>
                    </h2>
                    <div id="collapsetwo" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Absolutely! A SIP calculator is ideal for goal-based investing and works well for big milestones like a home purchase, children’s education, or even early retirement.
                            </p> 
                                <p class="custom-bullet">You can estimate how much to invest monthly to reach your target amount.</p>
                                <p class="custom-bullet">Adjust the goal timeline and expected returns to fit your plan .</p>
                                <p class="custom-bullet">See how inflation might affect your goals and savings requirements. </p>
                                <p class="custom-bullet">Stay disciplined with consistent investments toward a clear financial objective. </p>
                        
                            <p class="equity-text">
                                At <b>AUM Securities</b>, our SIP and <b>goal planning calculators</b> are designed to help you turn your dreams into financial targets. 
                            </p>
                            
                        </div>
                    </div>
                </div>
    
                <!-- Q3 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsethree" aria-expanded="false" aria-controls="collapseOne">
                            How do I know what return I'm getting from my mutual fund portfolio?  
                        </button>
                    </h2>
                    <div id="collapsethree" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                             You can use a <b>portfolio return calculator</b> to find out how much your investments have earned over a specific period. 
                            </p> 
                                <p class="custom-bullet">Just enter your investment amounts, dates, and current portfolio value </p>
                                <p class="custom-bullet">The calculator figures out your annualized and overall returns. </p>
                                <p class="custom-bullet">Helps you compare actual vs. expected returns. </p>
                                <p class="custom-bullet">Supports smarter portfolio reviews and rebalancing decisions. </p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>offers a reliable <b>return calculator</b> to help you track your mutual fund performance with confidence.  
                            </p>
                            
                        </div>
                    </div>
                </div>
            
                <!-- Q4 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefour" aria-expanded="false" aria-controls="collapseOne">
                            What is the difference between a return calculator and a return on investment (ROI) calculator? 
                        </button>
                    </h2>
                    <div id="collapsefour" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              While both tools measure investment performance, they focus on slightly different aspects of return. 
                            </p> 
                                <p class="custom-bullet">A <b>return calculator</b> often shows total or annualized returns over time.</p>
                                <p class="custom-bullet">An <b>ROI calculator</b> focuses on the percentage gain/loss relative to the original investment . </p>
                                <p class="custom-bullet">ROI is more snapshot-based, while return calculators consider growth over a period. </p>
                                <p class="custom-bullet">Both are essential for evaluating financial success. </p>
                        
                            <p class="equity-text">
                              At <b>AUM Securities</b>you can access both types of financial calculators to get a full picture of your investment results. 
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q5 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsefive" aria-expanded="false" aria-controls="collapseOne">
                           Is there a tool to compare different investment options? 
                        </button>
                    </h2>
                    <div id="collapsefive" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, using an <b>investment calculator</b> or comparison tools helps you see how different investment choices stack up over time. 
                            </p> 
                                <p class="custom-bullet">Enter different amounts, durations, and expected return rates for each option. </p>
                                <p class="custom-bullet">The tool shows side-by-side growth projections.</p>
                                <p class="custom-bullet">Helps you visualize risk vs. reward in various scenarios.</p>
                                <p class="custom-bullet">Supports better-informed, goal-aligned investment decisions. <p>
                        
                            <p class="equity-text">
                              <b>AUM Securities</b>offers calculators and guidance to help you choose the right investments for your unique goals.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
                <!-- Q6 -->
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapsesix" aria-expanded="false" aria-controls="collapseOne">
                            Can I calculate compound interest on my investments using your platform?
                        </button>
                    </h2>
                    <div id="collapsesix" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#riskFaqs">
                        <div class="accordion-body">
                            <p class="equity-text">
                              Yes, you can use our <b>compound interest calculator</b> to estimate how your money will grow over time with reinvested returns. 
                            </p> 
                                <p class="custom-bullet">Enter your principal, investment period, and expected return rate.</p>
                                <p class="custom-bullet">See how interest gets compounded annually or monthly.  </p>
                                <p class="custom-bullet">Understand the power of long-term investing. </p>
                                <p class="custom-bullet">Perfect for planning SIPs, fixed deposits, or lump-sum mutual fund investments. </p>
                          
                            <p class="equity-text">
                              <b>AUM Securities</b> provides a user-friendly compound interest calculator to make your financial planning simple and effective.
                            </p>
                            
                        </div>
                    </div>
                </div>
                
            </div>
	    </div>
    </section>
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
      function updateSIPAmount() {
        document.getElementById('sipAmount').value = document.getElementById('sipAmountRange').value;
      }
    
      function updateSIPRange() {
        document.getElementById('sipAmountRange').value = document.getElementById('sipAmount').value;
      }
    
      function updateRateOfReturn() {
        document.getElementById('rateOfReturn').value = document.getElementById('rateOfReturnRange').value;
      }
    
      function updateReturnRange() {
        document.getElementById('rateOfReturnRange').value = document.getElementById('rateOfReturn').value;
      }
    
      function updateInvestmentDuration() {
        document.getElementById('investmentDuration').value = document.getElementById('investmentDurationRange').value;
      }
    
      function updateDurationRange() {
        document.getElementById('investmentDurationRange').value = document.getElementById('investmentDuration').value;
      }
    
    function calculateSip() {
        var sipAmount = $('#sipAmount').val();
        var expectedReturn = $('#rateOfReturn').val();
        var investmentDuration = $('#investmentDuration').val();
    
        $.ajax({
            url: 'https://aumsecurities.in/mutual-funds/calculate-sip',
            method: 'POST',
            data: {
                sip_amount: sipAmount,
                expected_return: expectedReturn,
                investment_duration: investmentDuration,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                console.log('Full response:', response); // Debugging: Check the response structure
    
                if (response && response.Table1 && response.Table1.length > 0) {
                    var totalInvestment = parseFloat(response.Table1[0].Investment_Amount) / 100000; // Convert to lacs
                    var futureValue = parseFloat(response.Table1[0].Expected_Amount) / 100000; // Convert to lacs
    
                    $('#totalInvestment').text('₹' + totalInvestment.toFixed(2) + ' Lac');
                    $('#futureValue').text('₹' + futureValue.toFixed(2) + ' Lac');
    
                    updateChart(totalInvestment, futureValue);
                } else {
                    console.error('Invalid response format or no data in Table1');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error: ' + error);
            }
        });
    }
    
    function updateChart(totalInvestment, futureValue) {
        var ctx = document.getElementById('chartCanvas').getContext('2d');
        
        if (window.myChart) {
            window.myChart.destroy();
        }
    
        window.myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Investment', 'Value of Investment'],
                datasets: [{
                    label: 'Amount in Lac',
                    data: [totalInvestment, futureValue],
                    backgroundColor: ['#0e1a4a', '#b1cf3d'],
                    borderColor: ['#0e1a4a', '#b1cf3d'],
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
    
    $(document).ready(function() {
        $('#sipAmount, #rateOfReturn, #investmentDuration').on('input', calculateSip);
        $('input[type=range]').on('input', function() {
            var id = $(this).attr('id');
            $('#' + id.replace('Range', '')).val($(this).val());
            calculateSip();
        });
    
        calculateSip(); // Initial calculation
    });
    
    </script>
@endsection
