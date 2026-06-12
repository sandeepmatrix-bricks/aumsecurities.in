@extends('layouts.app')
@section('content')


    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
            General
            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{route('/')}}">Home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>FAQs</a></li>
                <li><a>General</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <section class="discription">
        <div class="container">
            <p>Access a wide range of general FAQs related to mutual funds. This section answers common queries on topics such as fund performance, risk factors, and redemption processes, providing you with a comprehensive understanding of mutual fund investing. </p>
        </div>
    </section>


    <section class="list-stock-info-wrap mutual-register faq-s">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="mutual-register-1">
                    <div class="knowledge-text">
                        <ul class="accordion-box">
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What are Mutual Funds?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Mutual Fund is an assurance that pools the reserves of a no. of investors who have common financial goal; reserves can be in the form of shares, securities, debt, money market equities or a mixture of these. The securities are competently managed on part of unit-holders, and every investor hold a pro-rata division of the total invested portfolio i.e. characterized to any profits while some of the securities are sold, although can also be subject to any loss in the value. The income acquired through these types of investments and the appreciation of funds is united by its unit owner in proportion to the number of units owned. Therefore, a Mutual Fund shall be the most convenient investment option for a common man as it gives a chance to invest in completely diversified, expert managed basket of securities at comparatively low cost.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Do I have to pay taxes on Mutual Fund withdrawals?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>For withdrawals within 1 year of investing, STCG tax is payable at 15%. For withdrawals after twelve months of investing, 10% LTCG tax is payable when the capital gain is more than Rs. 1 Lakh. (This will be different for Equity mutual funds and Debt
                                        Mutual Funds- for equity mutual funds the above statement is correct but for debt funds it will be different- For debt funds: For withdrawals within 3 years of investing,
                                        tax on profits will be as per applicable tax slab and post 3 years it will be 20% after indexation) No tax on dividend in the hands of investor.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Which all investors can invest their money in Mutual Funds?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Residents - Indian Companies, Charitable Institutions/ Indian Trusts, Banks, Non-Banking Finance Companies, Provident Funds, Banks, Individuals (HNIs/Retail Investors/Small Investors), Non-Residents, Non-resident Indians (NRIs), Other Corporate Bodies (OCBs), Foreign Entities, FIIs registered with SEBI</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What entities are involved in proper functioning of a Mutual Fund?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>For a Mutual Fund, it is necessary to be registered with the Securities and Exchange Board of India (SEBI). Following entities are involved in proper functioning of a Mutual Fund:Trust, Sponsor,Asset Management Company,Custodian,Registrar and Transfer
                                        Agent,Fund Manager,Distributor,Collecting Banker,Fund Accountant</p>
                                    </div>
                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Who is a Fund Manager?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>They calculate the NAV simply by collecting the information from the each scheme by going through their assets and liabilities. (not proper) (for e.g. What is a Fund Manager: A fund manager is responsible for implementing a fund's investing strategy and managing its portfolio trading activities. A fund can be managed by one person, by two people as co-managers, or by a team of three or more people. Fund managers are paid a fee for their work, which is a percentage of the fund's average assets under management (AUM).</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Is it safe to invest through Aum Securities?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Yes, it’s safe to invest through Aum Securities because we are in compliance with rules and regulations under the guidance of AMFI and mutual funds investments are in electronic form where your holdings are safe and secure.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Why do you need SMS permission?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>SMS access allows us to automatically track your expenses for you reading the transaction messages you receive from merchants and banks. We do not access your personal messages
                                        which is received from a 10 digit mobile number. Also, Aum Securities will never give out your data to any third parties.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Can Aum Securities access my email?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Not at all. Aum Securities does not have this level of access. There is no way we can view, edit or manage absolutely anything in your email.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Is my information secure?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Yes,Aum Securities has bank grade security integrated to always protect your information. We use advanced encryption techniques for your information and we take extra security measures to protect your information. Our internal systems are constantly audited and approved by independent auditors who work with the established and reputed banks and NBFCs.</p>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12">
                <div class="list-stock-form-wrap text-left">
                    <h2 class="text-left">Register As</h2>
                    <div class="tabs-box">
                        <div class="tab-btn-box">
                            <ul class="tab-btns tab-buttons clearfix">
                                <li class="tab-btn" data-tab="#tab-1">
                                    <h5>Investor</h5>
                                </li>
                                <li class="tab-btn active-btn" data-tab="#tab-2">
                                    <h5>Associate</h5>
                                </li>
                            </ul>
                        </div>
                        <div class="tabs-content">
                            <div class="tab" id="tab-1" style="display: none;">
                                <div class="form-wrap">
                                    <form>
                                        <div class="row clearfix">
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Name">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Mobile No">
                                            </div>
                                            <div class="form-group txtbox_onlineinvest col-md-12">
                                                <input type="text" class="form-control" placeholder="Enter OTP">
                                                <span>Get OTP</span>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Enter Email-Id">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <select class="form-control">
                                                    <option value="Select State">Select State</option>
                                                    <option value="Andaman _ Nicobar">Andaman &amp; Nicobar</option>
                                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                    <option value="Assam">Assam</option>
                                                    <option value="Bihar">Bihar</option>
                                                    <option value="Chandigarh">Chandigarh</option>
                                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                                    <option value="Dadra _ Nagar Haveli">Dadra &amp; Nagar Haveli</option>
                                                    <option value="Daman _ Diu">Daman &amp; Diu</option>
                                                    <option value="Delhi">Delhi</option>
                                                    <option value="Goa">Goa</option>
                                                    <option value="Gujarat">Gujarat</option>
                                                    <option value="Haryana">Haryana</option>
                                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                    <option value="Jammu _ Kashmir">Jammu &amp; Kashmir</option>
                                                    <option value="Jharkhand">Jharkhand</option>
                                                    <option value="Karnataka">Karnataka</option>
                                                    <option value="Kerala">Kerala</option>
                                                    <option value="Lakshadweep">Lakshadweep</option>
                                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                                    <option value="Maharashtra">Maharashtra</option>
                                                    <option value="Manipur">Manipur</option>
                                                    <option value="Meghalaya">Meghalaya</option>
                                                    <option value="Mizoram">Mizoram</option>
                                                    <option value="Nagaland">Nagaland</option>
                                                    <option value="Orissa">Orissa</option>
                                                    <option value="Pondicherry">Pondicherry</option>
                                                    <option value="Punjab">Punjab</option>
                                                    <option value="Rajasthan">Rajasthan</option>
                                                    <option value="Sikkim">Sikkim</option>
                                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                                    <option value="Tripura">Tripura</option>
                                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                    <option value="Uttarakhand">Uttarakhand</option>
                                                    <option value="West Bengal">West Bengal</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <select class="form-control">
                                                    <option value="Select City">Select City</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <select class="form-control">
                                                    <option value="">Select Product</option>
                                                    <option value="Mutual Funds">Mutual Funds</option>
                                                    <option value="Bonds/NCD">Bonds/NCD</option>
                                                    <option value="NPS">NPS</option>
                                                    <option value="Corporate FDs">Corporate FDs</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="message-btn">
                                            <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="tab active-tab" id="tab-2" style="display: block;">
                                <div class="form-wrap">
                                    <form>
                                        <div class="row clearfix">
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Name">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Mobile No">
                                            </div>
                                            <div class="form-group txtbox_onlineinvest col-md-12">
                                                <input type="text" class="form-control" placeholder="Enter OTP">
                                                <span>Get OTP</span>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <input type="text" class="form-control" placeholder="Enter Email-Id">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <select class="form-control">
                                                    <option value="Select State">Select State</option>
                                                    <option value="Andaman _ Nicobar">Andaman &amp; Nicobar</option>
                                                    <option value="Andhra Pradesh">Andhra Pradesh</option>
                                                    <option value="Arunachal Pradesh">Arunachal Pradesh</option>
                                                    <option value="Assam">Assam</option>
                                                    <option value="Bihar">Bihar</option>
                                                    <option value="Chandigarh">Chandigarh</option>
                                                    <option value="Chhattisgarh">Chhattisgarh</option>
                                                    <option value="Dadra _ Nagar Haveli">Dadra &amp; Nagar Haveli</option>
                                                    <option value="Daman _ Diu">Daman &amp; Diu</option>
                                                    <option value="Delhi">Delhi</option>
                                                    <option value="Goa">Goa</option>
                                                    <option value="Gujarat">Gujarat</option>
                                                    <option value="Haryana">Haryana</option>
                                                    <option value="Himachal Pradesh">Himachal Pradesh</option>
                                                    <option value="Jammu _ Kashmir">Jammu &amp; Kashmir</option>
                                                    <option value="Jharkhand">Jharkhand</option>
                                                    <option value="Karnataka">Karnataka</option>
                                                    <option value="Kerala">Kerala</option>
                                                    <option value="Lakshadweep">Lakshadweep</option>
                                                    <option value="Madhya Pradesh">Madhya Pradesh</option>
                                                    <option value="Maharashtra">Maharashtra</option>
                                                    <option value="Manipur">Manipur</option>
                                                    <option value="Meghalaya">Meghalaya</option>
                                                    <option value="Mizoram">Mizoram</option>
                                                    <option value="Nagaland">Nagaland</option>
                                                    <option value="Orissa">Orissa</option>
                                                    <option value="Pondicherry">Pondicherry</option>
                                                    <option value="Punjab">Punjab</option>
                                                    <option value="Rajasthan">Rajasthan</option>
                                                    <option value="Sikkim">Sikkim</option>
                                                    <option value="Tamil Nadu">Tamil Nadu</option>
                                                    <option value="Tripura">Tripura</option>
                                                    <option value="Uttar Pradesh">Uttar Pradesh</option>
                                                    <option value="Uttarakhand">Uttarakhand</option>
                                                    <option value="West Bengal">West Bengal</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <select class="form-control">
                                                    <option value="Select City">Select City</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <textarea class="form-control" placeholder="Comments"></textarea>
                                            </div>
                                        </div>
                                        <div class="message-btn">
                                            <button type="submit" class="theme-btn btn-three submit-btn" name="submit-form"><span>Submit</span></button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

@endsection