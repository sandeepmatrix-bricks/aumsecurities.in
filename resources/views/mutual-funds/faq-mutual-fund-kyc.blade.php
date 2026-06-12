@extends('layouts.app')
@section('content')


    <section class="breadcrumb-wrap">
      <div class="container">
        <div class="row">
          <div class="col-sm-6">
            <h2 class="breadcrumb-text">
            KYC & FATCA

            </h2>
          </div>
          <div class="col-sm-6">
            <div class="breadcrumb-list">
              <ul>
                <li><a href="{{route('/')}}">Home</a></li>
                <li><a>Mutual Funds</a></li>
                <li><a>FAQs</a></li>
                <li><a>KYC & FATCA</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>


    <section class="discription">
        <div class="container">
            <p>Learn about the Know Your Customer (KYC) and Foreign Account Tax Compliance Act (FATCA) requirements. This section covers the necessary documentation and procedures to comply with these regulations, ensuring a smooth investment experience.</p>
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
                                    <h4>What is KYC?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>KYC is an acronym for “Know Your Customer” and is a term used for Customer Identification Process as a part of Account Opening process with any financial entity. KYC establishes an investor’s identity & address through relevant supporting documents such as prescribed photo id (e.g., PAN card) and address proof and In-Person Verification (IPV). KYC compliance is mandatory under the Prevention of Money Laundering Act, 2002 and Rules framed there under, read with the SEBI Master Circular on Anti Money Laundering (AML) Standards/ Combating the Financing of Terrorism (CFT) /Obligations of Securities Market Intermediaries.A standard Account Opening form (AOF) is generally divided in 2 parts:Part I contains the basic and uniform KYC details of the investor as prescribed by the Central KYC registry (Uniform KYC) to be used by all registered financial intermediaries and Part II additional KYC information as may be sought separately by the financial intermediary such as a mutual fund, stock broker, depository participant opening the investor’s account (Additional KYC).</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What is Central KYC Registry?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Central KYC Registry (CKYCR) is a centralized repository of KYC records of customers in the financial sector through an entity substantially owned and controlled by Central Government to receive, store and safeguard the KYC records of a client in digital form. This is to implement uniform KYC norms and inter-usability of the KYC records across entities in the financial sector with an objective to reduce the burden of producing KYC documents and getting those verified every time when the customer creates a new relationship with a entity.Government of India has authorised the Central Registry of Securitisation Asset Reconstruction and Security Interest of India (CERSAI), to act as, and to perform the functions of the Central KYC Registry.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Why Uniform KYC and How Does it Benefit Investors?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Uniform KYC has been prescribed in order to bring uniformity in KYC process and eliminate the requirement for investors to undergo the KYC process multiple times when opening accounts with different financial intermediaries like mutual funds, stock brokers, depository participants etc. The CKYCR has prescribed uniform KYC guidelines and a standard KYC form and the supporting documents to be obtained by all registered financial intermediaries. Financial intermediaries shall use this standard KYC form as Part I of their Account Opening Form. The financial intermediary, as part of their account opening process, shall upload the KYC information contained in Part I and documents with CKYCR.Thus, an investor has to undergo a Uniform KYC process only once and the KYC details are shared by the CKYCR with other financial intermediaries with whom the investor may open accounts subsequently. However, any changes in the KYC information provided earlier need to be updated with any of the intermediaries with whom the investor is maintaining an account.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What is the process of KYC in case of Minor?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>In case of investments in respect of a minor, the Parent/Legal Guardian who opens the account on for the minor needs to complete the KYC process.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What should be done, when Minor becomes Major?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>When a minor becomes a major on attaining 18 years of age, she/he has to undergo and complete KYC process in his/her own capacity and notify each of the concerned Mutual Funds/Financial Intermediaries by filling up a prescribed ‘Minor Attaining
                                        Majority form’ in order to be able to transact further in his/her folios/accounts.</p>
                                    </div>
                                </div>
                            </li>

                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>What is FATCA?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>“FATCA” or Foreign Account Tax Compliance Act is a United States (US) law aimed at prevention of tax evasion by US citizens and residents (“US Persons”) through use of offshore accounts. FATCA obligates foreign financial institutions (FFIs), including Indian financial institutions to provide the US Internal Revenue Service (IRS) with information on the accounts of to report accounts held by specified US Persons. Since domestic laws of sovereign countries, including India, may not permit sharing of confidential client information by FFIs directly with US IRS, the U.S. has entered into Inter-Governmental Agreement (IGA) with various countries.The IGA between India and USA was signed on 9th July, 2015, which provides that the Indian FIs will provide the necessary information to Indian tax authorities, which will then be transmitted to USA automatically. The IGA between India and USA has become operational effective August 31, 2015.The impact of FATCA is relevant not only at the point of ‘on-boarding’ of investors, but also throughout the life cycle of the investor account or folio. Any event which impacts customer tax status or change of key information may trigger impact under FATCA. Further, FATCA due diligence is to be directed at each investor (including joint investor). Once a given investor is identified as a reportable person/ specified US person, all his folios will have to be reported – including those where he may be a joint holder. Notably, in case of folios with joint investors, the entire account value of the investment portfolio will be attributable under each such reportable person.</p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Why Am I Being Asked to Provide FATCA Declaration?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>FATCA obligates every Indian financial institutions/mutual funds to provide required tax related information to Indian Tax authorities of accounts held by specified US Persons. Therefore when you open a new account with mutual fund you need to provide 
                                            information regarding your tax status. In case you are not a tax resident of any other country outside India, you will have to submit a declaration confirming the same.
                                            </p>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-box"><i class="flaticon-plus"></i></div>
                                    <h4>Is Every Investor Required To Submit FATCA/CRS Declaration?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="text">
                                        <p>Yes, every customer who opens a new account with any mutual fund is required to give FATCA/CRS self-certification. For your convenience both these have been merged into one and you need to provide one set of information which will suffice for FATCA as well as CRS. If a self-certification is not provided by an account holder or the reasonableness of a self-certification cannot be confirmed, the account is treated as reportable to the Indian tax authorities, who in turn are obligated to pass on the information to the tax authorities in the respective US/G20/OECD countries.</p>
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