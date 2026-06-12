@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    What's In/ Out
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a>Mutual Funds </a></li>
                    <li><a>MF Updates </a></li>
                    <li><a>What's In/What's Out</a></li>
                    </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
         <section class="discription">
        <div class="container">
            <p>Stay updated on the latest changes in mutual fund portfolios. This section highlights new additions and removals from fund holdings, offering insights into fund managers' strategies and market outlook.</p>
        </div>
    </section>
    

    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a  href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}"> Historical NAV</a></li>
          <li><a  href="{{route('category_returns')}}"> Category Returns</a></li>
          <li><a   href="{{route('dividend_details')}}"> Dividend Details</a></li>
          <li><a  href="{{route('mutual_fund_ranking')}}">  Fund Ranking</a></li>
          <li><a  href="{{route('mutual_fund_activity')}}">  MF Activities</a></li>
          <li><a  href="{{route('mutual_fund_holdings')}}">  All Holdings</a></li>
          <li><a class="active" href="{{route('whats_in_and_whats_out')}}">   What's In/What's Out</a></li>
          <li><a href="#">   Annual Return</a></li>

        </ul>
      </div>
    </section>
    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form id="autoSubmitForm" class="row align-items-center" action="{{route('whats_in_and_whats_out_data')}}" method="post"> 
                    @csrf
                <div class="col">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="wise" id="fund_wise" value="fund_wise" checked>
                <label class="form-check-label" for="fund_wise">Fund Wise</label>
                </div>
                </div>

                <div class="col">
                <div class="form-check">
                <input class="form-check-input" type="radio" name="wise" id="scheme_wise" value="scheme_wise">
                <label class="form-check-label" for="scheme_wise">Scheme Wise</label>
                </div>
                </div>
                <div class="col" id="fund_w">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">AMC</label>
                <select class="form-control" id="f_wise_fund" name="f_wise_fund">
                        @foreach($funds as $fund)
                        <option value="{{ $fund['AMC_CODE'] }}" {{ $fund['AMC_CODE'] == old('fund') ? 'selected' : '' }}>{{ $fund['FUND'] }}</option>
                        @endforeach   
                    </select>
                </div>
                </div>

                <div class="col scheme_w">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">AMC</label>
                <select class="form-control" id="fund" name="fund">
                        @foreach($funds as $fund)
                        <option value="{{ $fund['AMC_CODE'] }}" {{ $fund['AMC_CODE'] == old('fund') ? 'selected' : '' }}>{{ $fund['FUND'] }}</option>
                        @endforeach   
                    </select>
                </div>
                </div>
                <div class="col scheme_w">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">Category</label>
                <select class="form-control" id="category" name="category">
                        <option value="" selected>All</option>
                    </select>
                </div>
                </div>
                <div class="col scheme_w">
                <div class="form-check">
                <label class="form-check-label" for="scheme_wise">Scheme</label>
                <select class="form-control" id="scheme" name="scheme">
                                    <option value="">Scheme</option>
                                </select>
                </div>
                </div>
                <div class="col">
                <button type="submit" class="theme-btn btn-three submit-btn">GO</button>
                </div>
                </form>


            </div>
        </div>
    </section>

    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="row">
                
                <div class="col-md-6">
                    <span>What's In</span>
                    <div class="table-outer">
                        <table class="pricing-table">
                            <thead class="table-header">
                                <tr>
                                    <th>
                                    Company Name
                                    </th>
                                    <th>
                                    Mkt Value (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr)
                                    </th>
                                    <th>
                                    Holdings %
                                    </th>

                                </tr>
                            </thead>
                            <tbody id="schemeData1">
                            <tr>
                            <td colspan="7">No data available</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                    </div>
                <div class="col-md-6">
                <span>WHAT'S OUT</span>
                    <div class="table-outer">
                        <table class="pricing-table">
                            <thead class="table-header">
                            <tr>
                            <th>
                            Company Name
                            </th>
                            <th>
                            Mkt Value (<i class="fa-solid fa-indian-rupee-sign"></i> in Cr)
                            </th>
                            <th>
                            Holdings %
                            </th>

                            </tr>
                            </thead>
                            <tbody id="schemeData2">
                            <tr>
                            <td colspan="7">No data available</td>
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
                
            <!-- <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><button id="btn_prev"><i class="flaticon-left-arrow"></i></button></li>
                    <li><span id="page"><b>1</b></span></li>
                    <li><button id="btn_next"><i class="flaticon-right-arrow"></i></button></li>
                </ul>
            </div> -->

        </div>
    </section>

    <section class="platform-style-two four-boxes">
        <div class="container">
            <div class="lower-box">
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/money.png')}}" alt="">
                                <h4>DOWNLOAD MF FORMS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/mutual-fund.png')}}" alt="">
                                <h4>MF KRA FORM Individual </h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/funds.png')}}" alt="">
                                <h4>MF KRA FORM Non Individuals</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{asset('public/frontend/images/icons/donation.png')}}" alt="">
                                <h4>MF Tax Reckoner 2019-2020</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $('#fund_w').show();
    $('.scheme_w').hide();

    $('input[type="radio"]').click(function(){

        var inputValue = $(this).attr("value");


        if(inputValue == "fund_wise")
        {
            $('#fund_w').show();
            $('.scheme_w').hide();
        }
        else
        {
            $('#fund_w').hide();
            $('.scheme_w').show();
        }
    
    });
});


$('#fund').on('change', function() {
    var idState = this.value;

    $("#category").html(''); // Clear previous options
    $.ajax({
        type: "GET",
        url: "{{ route('daily_nav_categoryList') }}", // Use Laravel named route
        data: {
            "fund": idState
        },
        dataType: 'json',
        success: function(res) {
            console.log(res); // Debugging: Inspect the response
            
            if (res.funds) {
                $.each(res.funds, function(key, value) {
                    $("#category").append('<option value="' + value.classcode + '">' + value.className + '</option>');
                });
            } else if (res.error) {
                alert(res.error); // Show error message from server
            }
        },
        error: function(err) {
            console.error('Error fetching data:', err);
            alert('Failed to fetch category list. Please try again later.'); // Show generic error message
        }
    });
});

$('#category').on('change', function() {
    var idState1 = $('#fund').val(); // Get the value of the fund select element
    var idState2 = this.value;

    $.ajax({
        type: "GET",
        url: "{{ route('daily_nav_SchemeList') }}", // Use Laravel named route
        data: {
            "fund": idState1,
            "category": idState2
        },
        dataType: 'json',
        success: function(res) {
            console.log(res); // Debugging: Inspect the response
            
            if (res.scheme) {
                $("#scheme").html(''); // Clear previous options
                $.each(res.scheme, function(key, value) {
                    $("#scheme").append('<option value="' + value.SCHEMECODE + '">' + value.S_NAME + '</option>');
                });
            } else if (res.error) {
                alert(res.error); // Show error message from server
            }
        },
        error: function(err) {
            console.error('Error fetching data:', err);
            alert('Failed to fetch scheme list. Please try again later.'); // Show generic error message
        }
    });
});


$(document).ready(function () {
    var currentPage = 1; // Variable to keep track of the current page

    // Function to handle form submission
    $('form').on('submit', function (e) {
        e.preventDefault();
        submitForm(); // Submit form and load page 1 data
    });

    function submitForm() {
        $.ajax({
            url: $('#autoSubmitForm').attr('action'),
            type: 'POST',
            data: $('#autoSubmitForm').serialize(),
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response && response.data1 && response.data1.length > 0) {
                    displayData1(response.data1);
                } else {
                    displayNoData1();
                }
                if (response && response.data2 && response.data2.length > 0) {
                    displayData2(response.data2);
                } else {
                    displayNoData2();
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Request Failed:', error);
            }
        });
    }

    function displayData1(schemeData1) {
        const tbody = $('#schemeData1');
        tbody.empty(); // Clear existing table data
        let rowCount = 0; // Initialize row count

        schemeData1.forEach(function (val) {
            const row = `<tr>
                <td>${val.INOUT_Company || 'N/A'}</td>
                <td>${val.INOUT_Mktval || 'N/A'}</td>
                <td>${val.INOUT_Hold || 'N/A'}</td>
            </tr>`;
            tbody.append(row);
            rowCount++; // Increment row count
        });
    }

    function displayData2(schemeData2) {
        const tbody = $('#schemeData2');
        tbody.empty(); // Clear existing table data
        let rowCount = 0; // Initialize row count

        schemeData2.forEach(function (val) {
            const row = `<tr>
                <td>${val.INOUT_Company || 'N/A'}</td>
                <td>${val.INOUT_Mktval || 'N/A'}</td>
                <td>${val.INOUT_Hold || 'N/A'}</td>
            </tr>`;
            tbody.append(row);
            rowCount++; // Increment row count
        });
    }

    function displayNoData1() {
        const tbody = $('#schemeData1');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="3">No data available</td></tr>');
    }

    function displayNoData2() {
        const tbody = $('#schemeData2');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="3">No data available</td></tr>');
    }

    function displayError(errorMessage) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        tbody.append(`<tr><td colspan="3">${errorMessage}</td></tr>`);
        $('#btn_next').prop('disabled', true);
    }

    // Initially submit the form to load data for the first page
    submitForm();
});

    </script>


@endsection