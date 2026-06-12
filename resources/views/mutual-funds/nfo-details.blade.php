@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        New Fund Offer Updates
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                    <ul>
                    <li><a href="{{ route('/') }}">Home</a></li>
                    <li><a>Mutual Funds</a></li>
                    <li><a>MF Trends</a></li>
                    <li><a>NFO Updates</a></li>
                    </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    

    
    <section class="discription">
<div class="container">
<p>Get the latest information on New Fund Offers (NFOs). This section highlights upcoming and ongoing NFOs, detailing their objectives, investment strategies, and subscription periods, helping you explore new investment opportunities.</p>
</div>
</section>

    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a  href="{{route('scheme_profile')}}">Scheme Profile</a></li>

        </ul>
      </div>
    </section>

    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
         
        </thead>
        <tbody id="schemeData">
            <tr>
            <td>Company</td>
            <td>{{$data[0]['Company']}}</td>
        </tr>
            <tr>
            <td>Scheme Name</td>
            <td>{{$data[0]['SchemeName']}}</td>
            </tr>
            <tr>
            <td>Scheme Type</td>
            <td>{{$data[0]['SchemeType']}}</td>
            </tr>
            <tr>
            <td>Theme</td>
            <td>{{$data[0]['THEME']}}</td>
            </tr>
            <tr>
            <td>Benchmark Index</td>
            <td>{{$data[0]['BenchMark']}}</td>
            </tr>
            <tr>
            <td>Fund Manager</td>
            <td>{{$data[0]['FundManager']}}</td>

            </tr>
            <tr>
            <td>Category</td>
            <td>{{$data[0]['Category']}}</td>
            </tr>
            <tr>
            <td>Initial Offer Price ()</td>
            <td>{{$data[0]['Int_Off_Price']}}</td>
            </tr>
            <tr>
            <td>Minimum Investment ()</td>
            <td>{{$data[0]['MININVT']}}</td>
            </tr>
            <tr>
            <td>Additional Investment ()</td>
            <td>{{$data[0]['INC_INVEST']}}</td>
            </tr>
            <tr>
            <td>Objective</td>
            <td>{{$data[0]['OBJECTIVE']}}</td>
            </tr>
            <tr>
            <td>Max Entry Load%:</td>
            <td>{{$data[0]['MaxEntry']}}</td>
            </tr>
            <tr>
            <td>Max Exit Load%:</td>
            <td>{{$data[0]['MaxExit']}}</td>
            </tr>
            <tr>
            <td>Option Type</td>
            <td>{{$data[0]['OptionType']}}</td>
            </tr>
        </tbody>
    </table>
            </div>  
        </div>
    </section>
    <section class="pricing-section sec-pad">
        <div class="container">
            <div class="table-outer">
                <table class="pricing-table">
                    <thead class="table-header">
                        <th>Type</th>
                        <th>Min</th>
                        <th>Max</th>
        </thead>
        <tbody id="schemeData">
        @foreach($data1 as $vl)
            <tr>
            <td>{{$vl['INVESTMENT']}}</td>
            <td>{{$vl['MININV']}}</td>
            <td>{{$vl['MAXINV']}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>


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
    var fund_type = $form.find('#fund_type').val('Both');
    var fund = $form.find('#fund').val();
    var category = $form.find('#category').val();
    var WEEKRET = $form.find('#1WEEKRET').val();
    var isFormEmpty = startDate.length === 0 && endDate.length === 0;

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

    function displayData(schemeData, page) {
        const tbody = $('#schemeData');
        tbody.empty(); // Clear existing table data
        let rowCount = 0; // Initialize row count

        schemeData.forEach(function (val) {
            const row = `<tr>
           <td>${val.S_NAME || 'N/A'}</td>
            <td>${val.FundRank || 'N/A'}</td>
            <td>${val['1WEEKRET'] || 'N/A'}</td>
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



        
    </script>

@endsection