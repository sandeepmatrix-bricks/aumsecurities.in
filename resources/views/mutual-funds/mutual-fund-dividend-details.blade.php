@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                    Dividend Details
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Mutual Funds </a></li>
                            <li><a>MF Updates </a></li>
                            <li><a>Dividend Details</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
  <section class="discription">
        <div class="container">
            <p>Get information on mutual fund dividends in this section. It provides details on dividend declarations, payment dates, and amounts, ensuring you stay informed about income opportunities from your investments. </p>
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
          <li><a class="active"  href="{{route('dividend_details')}}"> Dividend Details</a></li>
          <li><a href="{{route('mutual_fund_ranking')}}">  Fund Ranking</a></li>
          <li><a href="{{route('mutual_fund_activity')}}">  MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">  All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">   What's In/What's Out</a></li>
          <li><a href="#">   Annual Return</a></li>

        </ul>
      </div>
    </section>

    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form id="autoSubmitForm"  action="{{route('dividend_details_data')}}" method="post">
                    @csrf
                    <div class="row d-flex align-items-center">
                        
                        <div class="col-md-3">
                            <label>AMC</label>
                            <div class="form-group">
                                <select class="form-control" id="fund" name="fund">
                                    <option value="">Select AMC</option>
                                    @if(!empty($funds))
                                    @foreach($funds as $fund)
                                    <option value="{{ $fund['AMC_CODE'] }}">{{ $fund['FUND'] }}</option>
                                    @endforeach        
                                    @endif                            
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Category</label>
                            <div class="form-group">
                                <select class="form-control" id="category" name="category">
                                    <option value="">Select Category</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Scheme</label>
                            <div class="form-group">
                                <select class="form-control" id="scheme" name="scheme">
                                    <option value="">Select Scheme</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Period From</label>
                            <div class="form-group">
                                <input type="date" class="form-control" id="start_date" name="start_date">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label>Period To </label>
                            <div class="form-group">
                            <input type="date" class="form-control" id="end_date" name="end_date">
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
                            <th>
                                Scheme Name
                            </th>
                            <th>
                            1 Mth (%)
                            </th>
                            <th>
                            3 Mth (%)
                            </th>
                            <th>
                            6 Mth (%)
                            </th>
                            <th>
                            1 Yr (%)
                            </th>
                            <th>
                            3 Yr (%)
                            </th>
                            <th>
                            NAV  (<i class="fa-solid fa-indian-rupee-sign"></i>)
                            </th>
                            <th>
                            Record Date
                            </th>
                            <th>
                            Dividend (%)
                            </th>
                        </tr>
                    </thead>
                    <tbody id="schemeData">
            <tr>
                <td colspan="3">No data available</td>
            </tr>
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
$(document).ready(function() {
    var $form = $('#autoSubmitForm');

    // Check if the form fields are empty on page load
    var fund = $form.find('#fund').val();
    var category = $form.find('#category').val();
    var scheme = $form.find('#scheme').val().trim();

    console.log('Fund:', fund);
    console.log('Category:', category);
    console.log('Scheme:', scheme);

    var isFormEmpty = fund.length === 0 && category.length === 0 && scheme.length === 0;

    if (isFormEmpty) {
        // If the form fields are empty, automatically submit the form
        fetchData($form.serialize());
    } else {
        // If the form fields are not empty, attach the submit event handler
        $form.submit(function(event) {
            event.preventDefault(); // Prevent the default form submission
            fetchData($(this).serialize());
        });
    }
});


$(document).ready(function () {
    var currentPage = 1; // Variable to keep track of the current page

    // Function to handle form submission
    $('form').on('submit', function (e) {
        e.preventDefault();
        submitForm(1); // Submit form and load page 1 data
    });

    function submitForm(page) {
        $.ajax({
            url: $('#autoSubmitForm').attr('action'),
            type: 'POST',
            data: $('#autoSubmitForm').serialize() + '&PageNo=' + page,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                if (response && response.scheme && response.scheme.length > 0) {
                    displayData(response.scheme, page);
                } else {
                    displayNoData();
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Request Failed:', error);
            }
        });
    }

    function formatDate(dateString) {
        const date = new Date(dateString);
        const options = { day: '2-digit', month: 'long', year: 'numeric' };
        return date.toLocaleDateString('en-GB', options).replace(' ', '-');
    }

    // Function to display data
    function displayData(schemeData, page) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        let rowCount = 0; // Initialize row count

        schemeData.forEach(function (val) {
            const formattedDate = val.RECORDDATE ? formatDate(val.RECORDDATE) : 'N/A';
            const threeYearRet = val['3YEARRET'] ? parseFloat(val['3YEARRET']).toFixed(2) : 'N/A';
            const oneYearRet = val['1YEARRET'] ? parseFloat(val['1YEARRET']).toFixed(2) : 'N/A';
            const sixmonthRet = val['6MONTHRET'] ? parseFloat(val['6MONTHRET']).toFixed(2) : 'N/A';
            const threemonthRet = val['3MONTHRET'] ? parseFloat(val['3MONTHRET']).toFixed(2) : 'N/A';
            const onemonthRet = val['1MONTHRET'] ? parseFloat(val['1MONTHRET']).toFixed(2) : 'N/A';

            const row = `<tr>
                <td>
                    <a href="#" onclick="submitSchemeForm('${val.SCHEMECODE}')">
                        ${val.S_NAME || 'N/A'}
                    </a>
                </td>
                <td>${onemonthRet}</td>
                <td>${threemonthRet}</td>
                <td>${sixmonthRet}</td>
                <td>${oneYearRet}</td>
                <td>${threeYearRet}</td>
                <td>${val.NAVRS || 'N/A'}</td>
                <td>${formattedDate}</td>
                <td>${val.dividentRs || 'N/A'}</td>
            </tr>`;
            tbody.append(row);
            rowCount++; // Increment row count
        });

        $('#btn_next').prop('disabled', false);
        $('#page').text(page); // Update page number without total page count
    }

    function displayNoData() {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        tbody.append('<tr><td colspan="3">No data available</td></tr>');
        $('#btn_next').prop('disabled', true);
    }

    function displayError(errorMessage) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        tbody.append(`<tr><td colspan="3">${errorMessage}</td></tr>`);
        $('#btn_next').prop('disabled', true);
    }

    // Event handlers for pagination
    $('#btn_prev').on('click', function () {
        var currentPage = parseInt($('#page').text());
        if (currentPage > 1) {
            submitForm(currentPage - 1);
        }
    });

    $('#btn_next').on('click', function () {
        var currentPage = parseInt($('#page').text());
        submitForm(currentPage + 1);
    });

    // Initially submit the form to load data for the first page
    submitForm(1);
});






    </script>
    <script>


document.addEventListener("DOMContentLoaded", function() {  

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