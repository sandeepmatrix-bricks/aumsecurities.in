@extends('layouts.app')
@section('content')


    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
            Account Opening

            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{route('/')}}">Home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>FAQs</a></li>
                <li><a>Account Opening</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="discription">
        <div class="container">
            <p>Find out how to open a mutual fund account. This section provides information on the documents needed, the account opening process, and tips for a hassle-free experience, helping you get started with your investments quickly.</p>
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
                                    <h4>What documents are required for Account Opening?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>NBWS account opening process is simple, paperless and instant. You just need to keep below three documents handy:-</p><br>
                                        <ul>
                                            <li>Aadhaar Card</li>
                                            <li>PAN Card</li>
                                            <li>Cancelled Cheque</li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Is there a minimum balance required for account opening?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>No. No minimum balance required for account opening.</p>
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