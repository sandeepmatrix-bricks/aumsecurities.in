@extends('layouts.app')

@section('content')
    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
              AUM Associate
            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="#">home</a></li>
                <li><a>Company</a></li>
                <li><a>AUM Associate</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>



    <section class="list-stock-info-wrap account-details-content">
      <div class="container">
        <div class="row content-three">
          <div class="col-md-7 col-sm-12 col-xs-12">
            <div class="open-account-info ">
              <h2 class="wow fadeInUp animated">Why Become a Nirmal Bang Associate
              </h2>
              <p>Nirmal Bang offers proactive support - today and tomorrow - coupled with innovative ideas that will enable you to perform your core tasks easily. We will help you set-up, scale-up and take on the challenges.
              </p>
              <p>We empower upcoming and established financial advisors to effectively leverage customer relationships for Mutual Benefits.
              </p>
              <p>High-quality performance requires precision with alignment. And our superlative service based on our extensive experience is in perfect synchrony with your needs.
              </p>
              </div>
              <div class="row clearfix ">
                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                    <div class="single-item">
                        <div class="icon-box">
                            <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png') }});"></div>
                            <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-64.png')}}" alt=""></div>
                        </div>
                        <div class="title-text"><h3>Unbiased Research And Intelligent Product Solutions</h3></div>
                        <p>Nirmal Bang Niveshalaya Pvt Ltd follows a unique top in class fund selection process with an objective to deliver category-beating performance. We have also built intelligent product solutions for specific client needs like regular income, asset allocation, and dynamic products to name some.

                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                    <div class="single-item">
                        <div class="icon-box">
                            <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png')}});"></div>
                            <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-65.png')}}" alt=""></div>
                        </div>
                        <div class="title-text"><h3>An Integrated Technology Platform</h3></div>
                        <p>Nirmal Bang Niveshalaya Pvt Ltd seamlessly integrates transactions engine with back office software, portfolio and performance reporting family account and all fund houses on a single platform. Web and mobile app is available for you and your client for anytime, anywhere account management.

                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                    <div class="single-item">
                        <div class="icon-box">
                            <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png')}});"></div>
                            <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-66.png')}}" alt=""></div>
                        </div>
                        <div class="title-text"><h3>Robust Sales And Marketing Support
                        </h3></div>
                        <p>Nirmal Bang Niveshalaya Pvt Ltd provides value-added marketing material like innovative calculations, presentations and flyers, among others to effectively service clients’ requirements. Regular trainings are provided to intermediaries from time to time to enable them to take their businesses forward, as and when the need arises.

                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                    <div class="single-item">
                        <div class="icon-box">
                            <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png')}});"></div>
                            <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-67.png')}}" alt=""></div>
                        </div>
                        <div class="title-text"><h3>Compliance Ready
                        </h3></div>
                        <p>Nirmal Bang Niveshalaya Pvt Ltd is fully compliant with the current regulatory requirement and has the ability to adapt to the changing environment.

                        </p>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                  <div class="single-item">
                      <div class="icon-box">
                          <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png')}});"></div>
                          <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-67.png')}}" alt=""></div>
                      </div>
                      <div class="title-text"><h3>Client Advantage

                      </h3></div>
                      <p>We provide complete financial planning solutions to our clients. It is professionally-managed, convenient, flexible, liquid, transparent and tightly regulated, with an outstanding track record in India.

                      </p>
                  </div>
              </div>
              <div class="col-lg-6 col-md-6 col-sm-12 single-column">
                <div class="single-item">
                    <div class="icon-box">
                        <div class="shape" style="background-image: url({{ asset('public/assets/images/shape/shape-44.png')}});"></div>
                        <div class="icon"><img src="{{ asset('public/assets/images/icons/icon-67.png')}}" alt=""></div>
                    </div>
                    <div class="title-text"><h3>Pan-India Presence

                    </h3></div>
                    <p>Nirmal Bang Niveshalaya Pvt Ltd is present across the country, thus enabling it to cater to the ever-growing needs of its business associates and intermediaries.

                    </p>
                </div>
            </div>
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