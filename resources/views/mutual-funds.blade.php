@extends('layouts.app')
@section('title', 'Mutual Funds in India – SIP Investment & Equity Fund Options | AUM Securities')

@section('meta_description', 'Grow your wealth with mutual funds and SIP investments offered by AUM Securities. Choose from equity funds and personalized investment plans tailored to your goals.')

@section('meta')
    <meta name="description" content="Grow your wealth with mutual funds and SIP investments offered by AUM Securities. Choose from equity funds and personalized investment plans tailored to your goals.">
@endsection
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
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Volume Analysis </a></li>
                            <li><a>Daily Nav Of Mutual Funds</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <section class="filter-sec">
        <div class="container">
            <div class="filter-bg-sec">
                <form>
                    <div class="row d-flex align-items-center">
                        <div class="col-md-3">
                            <label>AMC</label>
                            <div class="form-group">
                                <select class="form-control">
                                    <option value="">Select AMC</option>
                                    <option value="400047">360 ONE Mutual Fund</option>
                                    <option value="400004">Aditya Birla Sun Life Mutual Fund</option>
                                    <option value="400040">Axis Mutual Fund</option>
                                    <option value="400060">Bajaj Finserv Mutual Fund</option>
                                    <option value="400028">Bandhan Mutual Fund</option>
                                    <option value="400034">Bank of India Mutual Fund</option>
                                    <option value="400001">Baroda BNP Paribas Mutual Fund</option>
                                    <option value="400006">Canara Robeco Mutual Fund</option>
                                    <option value="400009">DSP Mutual Fund</option>
                                    <option value="400035">Edelweiss Mutual Fund</option>
                                    <option value="400012">Franklin Templeton Mutual Fund</option>
                                    <option value="400048">Groww Mutual Fund</option>
                                    <option value="400013">HDFC Mutual Fund</option>
                                    <option value="400061">Helios Mutual Fund</option>
                                    <option value="400014">HSBC Mutual Fund</option>
                                    <option value="400015">ICICI Prudential Mutual Fund</option>
                                    <option value="400051">IL&amp;FS Mutual Fund (IDF)</option>
                                    <option value="400021">Invesco Mutual Fund</option>
                                    <option value="400056">ITI Mutual Fund</option>
                                    <option value="400017">JM Financial Mutual Fund</option>
                                    <option value="400019">Kotak Mahindra Mutual Fund</option>
                                    <option value="400020">LIC Mutual Fund</option>
                                    <option value="400054">Mahindra Manulife Mutual Fund</option>
                                    <option value="400033">Mirae Asset Mutual Fund</option>
                                    <option value="400042">Motilal Oswal Mutual Fund</option>
                                    <option value="400041">Navi Mutual Fund</option>
                                    <option value="400025">Nippon India Mutual Fund</option>
                                    <option value="400058">NJ Mutual Fund</option>
                                    <option value="400063">Old Bridge Mutual Fund</option>
                                    <option value="400044">PGIM India Mutual Fund</option>
                                    <option value="400049">PPFAS Mutual Fund</option>
                                    <option value="400010">Quant Mutual Fund</option>
                                    <option value="400024">Quantum Mutual Fund</option>
                                    <option value="400059">Samco Mutual Fund</option>
                                    <option value="400027">SBI Mutual Fund</option>
                                    <option value="400052">Shriram Mutual Fund</option>
                                    <option value="400029">Sundaram Mutual Fund</option>
                                    <option value="400030">Tata Mutual Fund</option>
                                    <option value="400031">Taurus Mutual Fund</option>
                                    <option value="400057">Trust Mutual Fund</option>
                                    <option value="400045">Union Mutual Fund</option>
                                    <option value="400032">UTI Mutual Fund</option>
                                    <option value="400055">WhiteOak Capital Mutual Fund</option>
                                    <option value="400062">Zerodha Mutual Fund</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Category</label>
                            <div class="form-group">
                                <select class="form-control">
                                    <option value="">Select Category</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <label>Scheme</label>
                            <div class="form-group">
                                <select class="form-control">
                                    <option value="">Select Scheme</option>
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
                            <th>
                                Scheme Name
                            </th>
                            <th>
                                NAV Date
                            </th>
                            <th>
                                Nav (<i class="fa-solid fa-indian-rupee-sign"></i>)
                            </th>
                            <th>
                                Repurchase (<i class="fa-solid fa-indian-rupee-sign"></i>)
                            </th>
                            <th>
                                Sale (<i class="fa-solid fa-indian-rupee-sign"></i>)
                            </th>
                            <th>
                                Performance(%) 3Months
                            </th>
                            <th>
                                Performance(%) 6Months
                            </th>
                            <th>
                                Performance(%) 1year
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <a href="https://www.nirmalbang.com/company/hindustan-aeron/219494">Hindustan Aeron</a>
                            </td>
                            <td>21-May-2024	</td>
                            <td>4531.70</td>
                            <td>4.38</td>
                            <td>1164.26</td>
                            <td>55069.69</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/bharat-electronics/100049">Bharat Electronics</a>
                            </td>
                            <td>21-May-2024	</td>
                            <td>248.20</td>
                            <td>4.96</td>
                            <td>15902.82</td>
                            <td>41426.84</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/indian-railway-finance/217280">Indian Railway
                                Finance</a>
                            </td>
                            <td>21-May-2024	</td>
                            <td>169.00</td>
                            <td>2.87</td>
                            <td>19232.21</td>
                            <td>33435.20</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/rail-vikas-nigam/209037">Rail Vikas Nigam</a></td>
                            <td>21-May-2024	</td>
                            <td>290.80</td>
                            <td>3.40</td>
                            <td>7113.30</td>
                            <td>21389.69</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/mazagon-dock-ship/219700">Mazagon Dock Ship</a></td>
                            <td>21-May-2024	</td>
                            <td>2756.65</td>
                            <td>4.33</td>
                            <td>742.40</td>
                            <td>21350.54</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/nhpc/216369">NHPC</a></td>
                            <td>21-May-2024	</td>
                            <td>99.25</td>
                            <td class="rightalgn hmredtxt footable-visible">-1.66</td>
                            <td>21651.04</td>
                            <td>21131.41</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/cochin-shipyard/219691">Cochin Shipyard</a></td>
                            <td>21-May-2024	</td>
                            <td>1414.85</td>
                            <td>5.00</td>
                            <td>1303.54</td>
                            <td>19364.72</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/vedanta/100295">Vedanta</a></td>
                            <td>21-May-2024	</td>
                            <td>442.65</td>
                            <td>3.63</td>
                            <td>4113.83</td>
                            <td>18870.15</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/moil/208690">MOIL</a></td>
                            <td>21-May-2024	</td>
                            <td>524.85</td>
                            <td>4.99</td>
                            <td>2589.99</td>
                            <td>14272.15</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                        <tr>
                            <td><a href="https://www.nirmalbang.com/company/sail/100113">SAIL</a></td>
                            <td>21-May-2024	</td>
                            <td>166.90</td>
                            <td>2.19</td>
                            <td>8050.86</td>
                            <td>13730.75</td>
                            <td>55069.69</td>
                            <td>NA</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="link-box centred">
                <ul class="pagination clearfix">
                    <li><a href=""><i class="flaticon-left-arrow"></i></a></li>
                    <li><a href="#" class="current"><span>1</span></a></li>
                    <li><a href="#"><span>2</span></a></li>
                    <li><a href="#"><span>3</span></a></li>
                    <li><a href="#"><i class="flaticon-right-arrow"></i></a></li>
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
    
    
    
@endsection