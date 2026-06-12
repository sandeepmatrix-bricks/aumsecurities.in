@extends('layouts.app')

@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Daily Nav Of Mutual Funds
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="#">Volume Analysis</a></li>
                            <li><a href="#">Daily Nav Of Mutual Funds</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a href="{{ route('fund_industry_profile') }}">Fund Profile</a></li>
                <li><a href="{{ route('scheme_profile') }}">Scheme Profile</a></li>
                <li><a href="{{ route('daily_nav') }}">Daily NAV</a></li>
                <li><a href="{{ route('historical_nav_funds') }}">Historical NAV</a></li>
                <li><a href="{{ route('category_returns') }}">Category Returns</a></li>
                <li><a href="{{ route('dividend_details') }}">Dividend Details</a></li>
                <li><a class="active" href="{{ route('mutual_fund_ranking') }}">Fund Ranking</a></li>
                <li><a href="{{ route('mutual_fund_activity') }}">MF Activities</a></li>
                <li><a href="{{ route('mutual_fund_holdings') }}">All Holdings</a></li>
                <li><a href="{{ route('whats_in_and_whats_out') }}">What's In/What's Out</a></li>
                <li><a href="#">Annual Return</a></li>
            </ul>
        </div>
    </section>

    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form id="autoSubmitForm" action="{{ route('category_data') }}" method="post" onsubmit="submitSchemeForm(event)">
                    @csrf
                    <div class="row d-flex align-items-center">
                        <div class="col-md-3">
                            <label for="category">Category</label>
                            <div class="form-group">
                                <select class="form-control" id="category" name="category">
                                    <option value="" selected>All</option>
                                    @foreach($catval as $val)
                                        <option value="{{ $val['classcode'] }}" {{ ($category == $val['classcode']) ? 'selected' : '' }}>
                                            {{ $val['className'] }}
                                        </option>
                                    @endforeach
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
                            <th>NAV(<i class="fa-solid fa-indian-rupee-sign"></i>) As On</th>
                            <th>Inception Date</th>
                            <th>1 Year(%)</th>
                            <th>3 Year(%)</th>
                            <th>5 Year(%)</th>
                            <th>Since Inception(%)</th>
                        </tr>
                    </thead>
                    <tbody id="schemeData">
                        @if(!empty($data))
                        @foreach($data as $val)
                            <tr>
                            <td>
                    <a href="#" onclick="submitSchemeForm1({{ $val['SCHEMECODE'] }})">{{ $val['S_NAME'] }}</a>
                </td>
                <td>{{ !empty($val['NAVRS']) ? number_format($val['NAVRS'], 2) : '' }}</td>
                                <td>{{ date('d-M-y', strtotime($val['INCDate'])) }}</td>
                                <td>{{ !empty($val['1YEARRET']) ? number_format($val['1YEARRET'], 2) : '' }}</td>
                                <td>{{ !empty($val['3YEARRET']) ? number_format($val['3YEARRET'], 2) : '' }}</td>
                                <td>{{ !empty($val['5YEARRET']) ? number_format($val['5YEARRET'], 2) : '' }}</td>
                                <td>{{ !empty($val['INCRET']) ? number_format($val['INCRET'], 2) : '' }}</td>
                            </tr>
                        @endforeach
                        @else
                            <tr>
                                <td colspan="7">No data available</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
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
                                <img src="{{ asset('public/frontend/images/icons/money.png') }}" alt="">
                                <h4>DOWNLOAD MF FORMS</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{ asset('public/frontend/images/icons/mutual-fund.png') }}" alt="">
                                <h4>MF KRA FORM Individual</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{ asset('public/frontend/images/icons/funds.png') }}" alt="">
                                <h4>MF KRA FORM Non Individuals</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 single-column">
                        <div class="single-item">
                            <div class="static-content">
                                <img src="{{ asset('public/frontend/images/icons/donation.png') }}" alt="">
                                <h4>MF Tax Reckoner 2019-2020</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        function submitSchemeForm(event) {
            event.preventDefault(); // Prevent default form submission

            var category = document.getElementById('category').value;
            
            $.ajax({
                type: 'POST',
                url: '{{ route('category_data') }}',
                data: {
                    _token: '{{ csrf_token() }}',
                    category: category
                },
                dataType: 'json',
                success: function(response) {
                    var schemeData = $('#schemeData');
                    schemeData.empty(); // Clear previous data

                    if (response.data.length > 0) {
                        $.each(response.data, function(index, scheme) {
                        schemeData.append('<tr>\
                        <td><a href="#" onclick="submitSchemeForm1(\'' + scheme.SCHEMECODE + '\')">' + scheme.S_NAME + '</a></td>\
                        <td>' + scheme.NAVRS + '</td>\
                        <td>' + new Date(scheme.INCDate).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: '2-digit' }) + '</td>\
                        <td>' + scheme['1YEARRET'] + '</td>\
                        <td>' + scheme['3YEARRET'] + '</td>\
                        <td>' + scheme['5YEARRET'] + '</td>\
                        <td>' + scheme.INCRET + '</td>\
                        </tr>');
                        });
                    } else {
                        schemeData.append('<tr><td colspan="7">No data available</td></tr>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching data:', error);
                    $('#schemeData').html('<tr><td colspan="7">Failed to fetch data. Please try again later.</td></tr>');
                }
            });
        }


        $('#fund').on('change', function() {
            var idState = this.value;

            $("#category").html(''); // Clear previous options
            $.ajax({
                type: "GET",
                url: "{{ route('daily_nav_categoryList') }}", // Use Laravel named route
                data: { "fund": idState },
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
                    if (res.schemes) {
                        $('#schemeData').html(''); // Clear previous rows
                        $.each(res.schemes, function(key, value) {
                            $('#schemeData').append('<tr><td>' + value.schemeName + '</td></tr>');
                        });
                    } else if (res.error) {
                        alert(res.error); // Show error message from server
                    }
                },
                error: function(err) {
                    console.error('Error fetching data:', err);
                }
            });
        });
    </script>
    <script>
    function submitSchemeForm1(schemeCode) {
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
