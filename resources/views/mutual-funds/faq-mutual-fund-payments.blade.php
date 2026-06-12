@extends('layouts.app')
@section('content')


    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
            Payments

            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{route('/')}}">Home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>FAQs</a></li>
                <li><a>Payments</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="discription">
        <div class="container">
            <p>Understand the various payment options available for mutual fund investments. This section covers different methods for making payments, including online transfers and cheque payments, ensuring you can fund your investments conveniently. </p>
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
                                    <h4>Do you charge for investing in Mutual Funds?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>KYC is an acronym for “Know Your Customer” No. We do not charge for investing in Mutual Funds</p>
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
                                    <h4>Why should you empanel with Aum Securities Niveshalaya</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>This question will be applicable to sub brokers/associates: And the answer can be same as why choose NB wealth solutions (on the website- we can mention the pointers only)</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What are the payment options in Aum Securities</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Is this for clients?? Like how they can pay for mutual funds that they want to buy?- Online and offline both options are available. Cheque/NEFT/RTGS/Net banking/NACH mandates</p>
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