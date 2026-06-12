@extends('layouts.app')
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        5 Days Up And Down
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Equity</a></li>
                            <li><a>Price Analysis</a></li>
                            <li><a>5 Days Up & Down</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="intervalmenus">
        <div class="container">
            <ul>
                <li><a class="{{ Route::currentRouteName() == 'top_gainers_and_losers' ? 'active' : '' }}" href="{{ route('top_gainers_and_losers') }}">Gainers & Losers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'outperformers_and_underperformers' ? 'active' : '' }}" href="{{ route('outperformers_and_underperformers') }}">Out & Under Performers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'nse_bse_buyers_and_sellers' ? 'active' : '' }}" href="{{ route('nse_bse_buyers_and_sellers') }}">Only Buyers & Sellers</a></li>
                <li><a class="{{ Route::currentRouteName() == 'highest_lowest_stock_price' ? 'active' : '' }}" href="{{ route('highest_lowest_stock_price') }}">Highs & Lows</a></li>
                <li><a class="{{ Route::currentRouteName() == 'advances_and_declines' ? 'active' : '' }}" href="{{ route('advances_and_declines') }}">Advances & Declines</a></li>
                <li><a class="{{ Route::currentRouteName() == 'five_days_up_and_down' ? 'active' : '' }}" href="{{ route('five_days_up_and_down') }}">5 Days Up/Down</a></li>
                <li><a class="{{ Route::currentRouteName() == 'historical_returns_stock_price' ? 'active' : '' }}" href="{{ route('historical_returns_stock_price') }}">Historical Returns</a></li>
            </ul>
        </div>
    </section>
    <section class="pricing-section sec-pad">
        <!--<div class="pattern-layer" style="background-image: url({{asset('public/frontend/images/shape/shape-3.png')}});"></div>-->
        <div class="container">
            <div class="tabs-box">
                <div class="tab-btn-box">
                    <ul class="tab-btns tab-buttons clearfix">
                        <li class="tab-btn active-btn" data-tab="#tab-1"><h5>5 DAYS UP</h5></li>
                        <li class="tab-btn" data-tab="#tab-2"><h5>5 DAYS DOWN</h5></li>
                    </ul>
                    <div class="search-inner">
                        <form action="" method="post">
                            <div class="form-group">
                                <input type="search" name="search-field" placeholder="Search the Company Name..." required="">
                                <button type="submit"><i class="flaticon-loupe"></i></button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="tabs-content">
                    <div class="time-sec text-right">
                        <p>May 18, 2024 | 11:44 AM</p>
                    </div>
                    <div class="tab active-tab" id="tab-1">
                        <div class="table-outer">
                            <table class="pricing-table">
                                <thead class="table-header">
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Last Price(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Prev Close(<i class="fa-solid fa-indian-rupee-sign"></i>)</th>
                                        <th>Change(%)</th>
                                        <th>No.Of Shares(000's)</th>
                                        <th>Value(<i class="fa-solid fa-indian-rupee-sign"></i>In Lakh)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!--<tr>
                                        <td><a href="https://www.nirmalbang.com/company/hindustan-aeron/219494">Hindustan Aeron</a></td>
                                        <td>4730.00</td>
                                        <td>4531.70</td>
                                        <td>4.38</td>
                                        <td>1164.26</td>
                                        <td>55069.69</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/bharat-electronics/100049">Bharat Electronics</a></td>
                                        <td>260.50</td>
                                        <td>248.20</td>
                                        <td>4.96</td>
                                        <td>15902.82</td>
                                        <td>41426.84</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/indian-railway-finance/217280">Indian Railway Finance</a></td>
                                        <td>173.85</td>
                                        <td>169.00</td>
                                        <td>2.87</td>
                                        <td>19232.21</td>
                                        <td>33435.20</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/rail-vikas-nigam/209037">Rail Vikas Nigam</a></td>
                                        <td>300.70</td>
                                        <td>290.80</td>
                                        <td>3.40</td>
                                        <td>7113.30</td>
                                        <td>21389.69</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/mazagon-dock-ship/219700">Mazagon Dock Ship</a></td>
                                        <td>2875.90</td>
                                        <td>2756.65</td>
                                        <td>4.33</td>
                                        <td>742.40</td>
                                        <td>21350.54</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/nhpc/216369">NHPC</a></td>
                                        <td>97.60</td>
                                        <td>99.25</td>
                                        <td class="rightalgn hmredtxt footable-visible">-1.66</td>
                                        <td>21651.04</td>
                                        <td>21131.41</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/cochin-shipyard/219691">Cochin Shipyard</a></td>
                                        <td>1485.55</td>
                                        <td>1414.85</td>
                                        <td>5.00</td>
                                        <td>1303.54</td>
                                        <td>19364.72</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/vedanta/100295">Vedanta</a></td>
                                        <td>458.70</td>
                                        <td>442.65</td>
                                        <td>3.63</td>
                                        <td>4113.83</td>
                                        <td>18870.15</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/moil/208690">MOIL</a></td>
                                        <td>551.05</td>
                                        <td>524.85</td>
                                        <td>4.99</td>
                                        <td>2589.99</td>
                                        <td>14272.15</td>
                                    </tr>
                                    <tr>
                                        <td><a href="https://www.nirmalbang.com/company/sail/100113">SAIL</a></td>
                                        <td>170.55</td>
                                        <td>166.90</td>
                                        <td>2.19</td>
                                        <td>8050.86</td>
                                        <td>13730.75</td>
                                    </tr>-->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href="#"><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="#" class="current"><span>1</span></a></li>
                    <li><a href="#"><span>2</span></a></li>
                    <li><a href="#"><span>3</span></a></li>
                    <li><a href="#"><i class="flaticon-right-arrow"></i></a></li>
                </ul>
            </div>-->
        </div>
    </section>
@endsection