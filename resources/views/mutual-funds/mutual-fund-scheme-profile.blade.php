@extends('layouts.app')
@section('content')
     
<section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
              Mutual Fund Scheme Details

            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{ route('/') }}">Home</a></li>
                <li><a>Mutual Funds </a></li>
                <li><a>MF Updates </a></li>
                <li><a>Mutual Fund Scheme Details</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    
        <section class="discription">
        <div class="container">
            <p>Explore comprehensive profiles of different mutual fund schemes. This section offers details on scheme objectives, strategies, risk factors, and historical performance, enabling you to choose the right scheme for your investment goals. </p>
        </div>
    </section>

    <section class="intervalmenus">
      <div class="container">
        <ul>
          <li><a  href="{{route('fund_industry_profile')}}">Fund Profile</a></li>
          <li><a class="active" href="{{route('scheme_profile')}}">Scheme Profile</a></li>
          <li><a href="{{route('daily_nav')}}">Daily NAV</a></li>
          <li><a href="{{route('historical_nav_funds')}}">Historical NAV</a></li>
          <li><a href="{{route('category_returns')}}">Category Returns</a></li>
          <li><a href="{{route('dividend_details')}}">Dividend Details</a></li>
          <li><a href="{{route('mutual_fund_ranking')}}">Fund Ranking</a></li>
          <li><a href="{{route('mutual_fund_activity')}}">MF Activities</a></li>
          <li><a href="{{route('mutual_fund_holdings')}}">All Holdings</a></li>
          <li><a href="{{route('whats_in_and_whats_out')}}">What's In/What's Out</a></li>
          <li><a href="#">Annual Return</a></li>

        </ul>
      </div>
    </section>
    <section class="pricing-section sec-pad mutual-fund-scheme1">
      <!-- <div class="pattern-layer" style="background-image: url(assets/images/shape/shape-3.png);"></div> -->
      <div class="container">
        <div class="tabs-box stock-volume-analysis">
          <div class="tab-btn-box">
          
            <div class="search-inner">
            <form class="row align-items-center" action="{{ route('scheme_profile_data') }}" method="post">
    @csrf
    <div class="col">
        <label for="autoSizingInput" class="visually-hidden">AMC</label>
        <select class="form-control" id="fund" name="fund">
            <option value="">Select AMC</option>
            @foreach($funds as $fund)
                <option value="{{ $fund['AMC_CODE'] }}" {{ (old('fund', $selectedFund ?? '') == $fund['AMC_CODE']) ? 'selected' : '' }}>
                    {{ $fund['FUND'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col">
        <label for="autoSizingInput" class="visually-hidden">Category</label>
        <select class="form-control" id="category" name="category">
            <option value="">Select Category</option>
        </select>
    </div>

    <div class="col">
        <label for="autoSizingInput" class="visually-hidden">Scheme</label>
        <select class="form-control" id="scheme" name="scheme">
            <option value="">Select Scheme</option>
        </select>
    </div>

    <div class="col">
        <select class="form-control" id="per_plane" name="per_plane">
            <option value="1" {{ (old('per_plane', $per_plane ?? '') == 1) ? 'selected' : '' }}>SnapShot</option>
            <option value="2" {{ (old('per_plane', $per_plane ?? '') == 2) ? 'selected' : '' }}>Performance</option>
            <option value="3" {{ (old('per_plane', $per_plane ?? '') == 3) ? 'selected' : '' }}>Portfolio</option>
            <option value="4" {{ (old('per_plane', $per_plane ?? '') == 4) ? 'selected' : '' }}>Fund Details</option>
        </select>
    </div>

    <div class="col">
        <button type="submit" class="theme-btn btn-three submit-btn">Submit</button>
    </div>
</form>

            </div>
          </div>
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

    
  </div>





















  <script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>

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


@endsection