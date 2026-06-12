@extends('layouts.app')
@section('content')
<style>
    .mutual-register-1 {
        color: black;
    }

    .mutual-register-1 ul {
        list-style-type: none; /* Remove default bullets */
        padding: 0;
    }

    .mutual-register-1 ul li {
        position: relative;
        padding-left: 20px; /* Space for the custom bullet */
        margin-bottom: 10px; /* Optional: add some space between items */
    }

    .mutual-register-1 ul li::before {
        content: "•"; /* Bullet point */
        color: green; /* Green color for the bullet */
        font-size: 20px; /* Adjust the size as needed */
        position: absolute;
        left: 0;
        top: 0;
    }
</style>

    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
              About AUM Securities
            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{route('/')}}">Home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>About Us</a></li>
                <li><a>About AUM Securities</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>



    <section class="list-stock-info-wrap mutual-register">
      <div class="container">
        <div class="row">
          <div class="col-md-7 col-sm-12 col-xs-12">
            <div class="mutual-register-1">
            <p style="color:black;">Aum-Securities, the distribution arm of the Aum-Securities Group, empowers the ever-evolving third-party products landscape by leveraging the parent company’s rich heritage. Aum-Securities offers comprehensive end-to-end solutions across diverse financial products.</p>
            <br>
            <p style="color:black;">Aum-Securities delivers a personalized and rewarding experience across third-party financial products such as Mutual Funds, Alternative Investment Funds (AIFs), Portfolio Management Services (PMS), Sovereign Gold Bonds (SGBs), Non-Convertible Debentures (NCDs), and Corporate Fixed Deposits (FDs).</p>
            <br>
            <p style="color:black;">Supported by a nationwide network of trusted partners, ASPL ensures seamless access to these solutions across India, empowering individuals and businesses alike to navigate the financial landscape with confidence. This dedication is reshaping the financial landscape, setting a new standard for excellence.</p>
            <br>
            <h3>DISCOVER LASTING VALUE</h3>
            <br><br>
            <ul>
            <li>Data-Driven Investment Strategies</li>
            <li>High-Performance Back-End Infrastructure</li>
            <li>Integrated Technology Platform</li>
            <li>Compliance-Focused Skill-Building Workshops For Business Associates</li>
            <li>Partner-Centric Sales & Marketing Support</li>
            <li>Innovative Investment Strategies</li>
            </ul>
            <p style="color:black;">Aum-Securities is empanelled with all the Asset Management Companies (AMCs) of India. Both its B2B and B2C clients have access to a curated selection of third-party financial products</p>
            </div>
          </div>
          <div class="col-md-5 col-sm-12 col-xs-12">
            <div class="list-stock-form-wrap text-left">
              <h2 class="text-left">Register As
              </h2>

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
                          <button type="submit" class="theme-btn btn-three submit-btn"
                            name="submit-form"><span>Submit</span></button>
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
                          <button type="submit" class="theme-btn btn-three submit-btn"
                            name="submit-form"><span>Submit</span></button>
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
@endsection