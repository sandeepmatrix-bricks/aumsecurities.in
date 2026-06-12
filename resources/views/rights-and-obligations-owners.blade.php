@extends('layouts.app')
@section('title', 'Rights and Obligations of CDSL Beneficial Owners | AUM Securities')

@section('meta_description', 'Know your rights and obligations as a CDSL demat account holder. Understand investor protections, responsibilities, and compliance requirements.')

@section('meta')
    <meta name="description" content="Know your rights and obligations as a CDSL demat account holder. Understand investor protections, responsibilities, and compliance requirements.">
@endsection
@section('content')

    <!-- Breadcrumb Section -->
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">Rights & Obligations CDSL</h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Rights & Obligations CDSL</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Rights & Obligations (CDSL) – Guidelines for Clients & Depository Participants</h1>
    
        <section class="intervalmenus">
        <div class="container">
            <ul>
                
                <li><a class="{{ Route::currentRouteName() == 'policies_and_procedures' ? 'active' : '' }}" href="{{ route('policies_and_procedures') }}">Policy & Procedures</a></li>
                <li><a class="{{ Route::currentRouteName() == 'privacy_policy' ? 'active' : '' }}" href="{{ route('privacy_policy') }}">Privacy Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_acceptance_policy' ? 'active' : '' }}" href="{{ route('client_acceptance_policy') }}">Client Acceptance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'client_code_modification_policy' ? 'active' : '' }}" href="{{ route('client_code_modification_policy') }}">Client Code Modification Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'inactive_trading_account_policy' ? 'active' : '' }}" href="{{ route('inactive_trading_account_policy') }}">Inactive Trading Account Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'sorm_policy' ? 'active' : '' }}" href="{{ route('sorm_policy') }}">SORM Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'pre_funded_policy' ? 'active' : '' }}" href="{{ route('pre_funded_policy') }}">Pre Funded Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'risk_management_policy' ? 'active' : '' }}" href="{{ route('risk_management_policy') }}">Risk Management Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'voluntary_freeze_policy' ? 'active' : '' }}" href="{{ route('voluntary_freeze_policy') }}">Voluntary Freeze Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'kyc_aml_policy' ? 'active' : '' }}" href="{{ route('kyc_aml_policy') }}">KYC AML Policy</a></li>
                
                <li><a class="{{ Route::currentRouteName() == 'refund_policy' ? 'active' : '' }}" href="{{ route('refund_policy') }}">Refund Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'aml.cmf' ? 'active' : '' }}" href="{{ route('aml.cmf') }}">AML & CFT Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'surveillance.policy' ? 'active' : '' }}" href="{{ route('surveillance.policy') }}">Surveillance Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'good.till.cancelled' ? 'active' : '' }}" href="{{ route('good.till.cancelled') }}">Good till Cancelled Policy</a></li>
                <li><a class="{{ Route::currentRouteName() == 'pmla.policy' ? 'active' : '' }}" href="{{ route('pmla.policy') }}">PMLA Policy</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'SOP_surveillance.policy' ? 'active' : '' }}" href="{{ route('SOP_surveillance.policy') }}">SOP Surveillance Policy</a></li>
                            <li><a class="{{ Route::currentRouteName() == 'rights_and_obligations_owner' ? 'active' : '' }}" href="{{ route('rights_and_obligations_owner') }}">Rights & Obligations (CDSL)</a></li>

            </ul>
        </div>
    </section>

    
    <!-- Knowledge Section -->
<style>
    .open-account-info h4 {
        margin-top: 25px; /* spacing before each heading */
        margin-bottom: 10px;
        font-weight: bold;
    }
    .open-account-info p {
        text-align: justify;
        margin-bottom: 10px;
    }
    .open-account-info ol {
        padding-left: 18px; /* indentation for numbering */
    }
</style>

<section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
        
            <!-- Main Content -->
            <div class="col-md-8">
                <div class="open-account-info">
                
                    <h2 class="wow fadeInUp animated" style="text-align: justify;">
                        Rights and Obligations of Beneficial Owner and Depository Participant as prescribed by SEBI and Depositories
                    </h2>

                    <!-- Numbered Clauses -->
                    <ol type="1">
                        <li>
                            <h4 class="wow fadeInUp animated">General Clause</h4>
                            <p>
                                1. The Beneficial Owner and the Depository participant (DP) shall be bound by the provisions of the Depositories Act, 1996, 
                                SEBI (Depositories and Participants) Regulations, 2018, Rules and Regulations of Securities and Exchange Board of India (SEBI), 
                                Circulars / Notifications / Guidelines issued there under, Bye Laws and Business Rules/Operating Instructions issued by the Depositories 
                                and relevant notifications of Government Authorities as may be in force from time to time.
                            </p>
                            <p>
                               2. The DP shall open/activate demat account of a beneficial owner in the depository system only after receipt of complete Account opening form, 
                                KYC and supporting documents as specified by SEBI from time to time.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Beneficial Owner information</h4>
                            <p>
                                3. The DP shall maintain all the details of the beneficial owner(s) as mentioned in the account opening form, supporting documents submitted by them 
                                and/or any other information pertaining to the beneficial owner confidentially and shall not disclose the same to any person except as required by 
                                any statutory, legal or regulatory authority in this regard.
                            </p>
                            <p>
                                4. The Beneficial Owner shall immediately notify the DP in writing, if there is any change in details provided in the account opening form as submitted 
                                to the DP at the time of opening the demat account or furnished to the DP from time to time.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Fees / Charges / Tariff</h4>
                            <p>
                                5. The Beneficial Owner shall pay such charges to the DP for the purpose of holding and transfer of securities in dematerialized form and for availing 
                                depository services as may be agreed to from time to time between the DP and the Beneficial Owner as set out in the Tariff Sheet provided by the DP. 
                                It may be informed to the Beneficial Owner that "no charges are payable for opening of demat accounts”.
                            </p>
                            <p>
                                6. In case of Basic Services Demat Accounts, the DP shall adhere to the charge structure as laid down under the relevant SEBI and/or Depository 
                                circulars/directions/notifications issued from time to time.
                            </p>
                            <p>
                                7. The DP shall not increase any charges/tariff agreed upon unless it has given a notice in writing of not less than thirty days to the Beneficial Owner regarding the same.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Dematerialization</h4>
                            <p>
                                8. The Beneficial Owner shall have the right to get the securities, which have been admitted on the Depositories, dematerialized in the form and manner laid down 
                                under the Bye Laws, Business Rules and Operating Instructions of the depositories.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Separate Accounts</h4>
                            <p>
                                9. The DP shall open separate accounts in the name of each of the beneficial owners and securities of each beneficial owner shall be segregated and shall not be 
                                mixed up with the securities of other beneficial owners and/or DP’s own securities held in dematerialized form.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Pledge / Hypothecation of Securities</h4>
                            <p>
                                10. The DP shall not facilitate the Beneficial Owner to create or permit any pledge and /or hypothecation or any other interest or encumbrance 
                                over all or any of such securities submitted for dematerialization and/or held in demat account except in the form and manner prescribed in the Depositories Act, 1996, 
                                SEBI (Depositories and Participants) Regulations, 2018 and Bye-Laws/Operating Instructions/Business Rules of the Depositories.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Transfer of Securities</h4>
                            <p>
                                11. The DP shall effect transfer to and from the demat accounts of the Beneficial Owner only on the basis of an order, instruction, direction or mandate 
                                duly authorized by the Beneficial Owner and the DP shall maintain the original documents and the audit trail of such authorizations.
                            </p>
                            <p>
                                12. The Beneficial Owner reserves the right to give standing instructions with regard to the crediting of securities in his demat account and the DP shall act according to such instructions.
                            </p>
                            <p>
                               13. The stock broker / stock broker and depository participant shall not directly / indirectly compel the clients to execute Power of Attorney (PoA) 
                                or Demat Debit and Pledge Instruction (DDPI) or deny services to the client if the client refuses to execute PoA or DDPI.
                            </p>
                        </li>

                        <li>
                            <h4 class="wow fadeInUp animated">Statement of Account</h4>
                            <p>
                                14. The DP shall provide statements of accounts to the beneficial owner in such form and manner and at such time as agreed with the Beneficial Owner and as specified by SEBI/depository in this regard.
                            </p>
                            <p>
                                15. However, if there is no transaction in the demat account, or if the balance has become Nil during the year, the DP shall send one physical statement of holding annually to such BOs and shall resume sending the transaction statement as and when there is a transaction in the account.
                            </p>
                            <p>
                                16. The DP may provide the services of issuing the statement of demat accounts in an electronic mode if the Beneficial Owner so desires. The DP will furnish to the Beneficial Owner the statement of demat accounts under its digital signature, as governed under the Information Technology Act, 2000. However if the DP does not have the facility of providing the statement of demat account in the electronic mode, then the Participant shall be obliged to forward the statement of demat accounts in physical form.
                            </p>
                            <p>
                                17. In case of Basic Services Demat Accounts, the DP shall send the transaction statements as mandated by SEBI and/or Depository from time to time.
                            </p>
                        </li>

                       <li>
    <h4 class="wow fadeInUp animated">Manner of Closure of Demat Account</h4>
    <p>
        18. The DP shall have the right to close the demat account of the Beneficial Owner, for any reasons whatsoever, provided the DP has given a notice in writing of not less than thirty days to the Beneficial Owner as well as to the Depository. Similarly, the Beneficial Owner shall have the right to close his/her demat account held with the DP provided no charges are payable by him/her to the DP. 
    </p>
    <p>
        In such an event, the Beneficial Owner shall specify whether the balances in their demat account should be transferred to another demat account of the Beneficial Owner held with another DP or to rematerialize the security balances held.
    </p>
    <!--<p>-->
    <!--    19. Based on the instructions of the Beneficial Owner, the DP shall initiate the procedure for transferring such security balances or rematerialize such security balances within a period of thirty days as per procedure specified from time to time by the depository. Provided further, closure of demat account shall not affect the rights, liabilities and obligations of either the Beneficial Owner or the DP and shall continue to bind the parties to their satisfactory completion.-->
    <!--</p>-->
    <p>19. Based on the instructions of the (BO), the DP shall initiate the procedure for transferring such security balances or rematerialize such security balances within a period of 2 working days as per procedure specified from time to time by the depository. incase of no outstanding dues and in case of outstanding dues, shall provide 30 days notice. In case of non-payment of dues, DP shall reject the account closure request and in case the dues are cleared by BO, respective account shall be closed by DP within 2 working days of clearing the dues. Provided further, closure of demat account shall not affect the rights, liabilities and obligations of either the (BO) or the DP and shall continue to bind the parties to their satisfactory completion.</p>
</li>
<li>
    <h4 class="wow fadeInUp animated">Default in Payment of Charges</h4>
    <p>
        20. In event of Beneficial Owner committing a default in the payment of any amount provided in Clause 5 & 6 within a period of thirty days from the date of demand, without prejudice to the right of the DP to close the demat account of the Beneficial Owner, the DP may charge interest at a rate as specified by the Depository from time to time for the period of such default.
    </p>
    <p>
        21. In case the Beneficial Owner has failed to make the payment of any of the amounts as provided in Clause 5 & 6 specified above, the DP after giving two days notice to the Beneficial Owner shall have the right to stop processing of instructions of the Beneficial Owner till such time he makes the payment along with interest, if any.
    </p>
</li>
<li>
    <h4 class="wow fadeInUp animated">Liability of the Depository</h4>
    <p>
        22. As per Section 16 of Depositories Act, 1996,
    </p>
    <p>
        1. Without prejudice to the provisions of any other law for the time being in force, any loss caused to the beneficial owner due to the negligence of the depository or the participant, the depository shall indemnify such beneficial owner.
    </p>
    <p>
        2. Where the loss due to the negligence of the participant under Clause (1) above, is indemnified by the depository, the depository shall have the right to recover the same from such participant.
    </p>
</li>

<li>
    <h4 class="wow fadeInUp animated">Freezing/Defreezing of Accounts</h4>
    <p>
        23. The Beneficial Owner may exercise the right to freeze/defreeze his/her demat account maintained with the DP in accordance with the procedure and subject to the restrictions laid down under the Bye Laws and Business Rules/Operating Instructions.
    </p>
    <p>
        24. The DP or the Depository shall have the right to freeze/defreeze the accounts of the Beneficial Owners on receipt of instructions received from any regulator or court or any statutory authority.
    </p>
    <p>
        25. The Joint holders are aware that in case of any Statutory Order for freezing any one joint holder, the demat account will be frozen and the other joint holders will have to obtain a specific Order for unfreezing their percentage of joint ownership by submitting the relevant documentary proof to the Order issuing authority.
    </p>
</li>

<li>
    <h4 class="wow fadeInUp animated">Redressal of Investor Grievance</h4>
    <p>
        26. The DP shall redress all grievances of the Beneficial Owner against the DP within a period of thirty days from the date of receipt of the complaint.
    </p>
</li>

<li>
    <h4 class="wow fadeInUp animated">Authorized Representative</h4>
    <p>
        27. If the Beneficial Owner is a body corporate or a legal entity, it shall, along with the account opening form, furnish to the DP, a list of officials authorized by it, who shall represent and interact on its behalf with the Participant. Any change in such list including additions, deletions or alterations thereto shall be forthwith communicated to the Participant.
    </p>
</li>

<p>CDSL - DP Operating Instructions - June 2025</p>
<li>
    <h4 class="wow fadeInUp animated">Law and Jurisdiction</h4>
    <p>
        28. In addition to the specific rights set out in this document, the DP and the Beneficial Owner shall be entitled to exercise any other rights which the DP or the Beneficial Owner may have under the Rules, Bye Laws and Regulations of the respective Depository in which the demat account is opened and circulars/notices issued thereunder or Rules and Regulations of SEBI.
    </p>
    <p>
        29. The provisions of this document shall always be subject to Government notification, any rules, regulations, guidelines and circulars/notices issued by SEBI and Rules, Regulations and Bye-laws of the relevant Depository, where the Beneficial Owner maintains his/her account, that may be in force from time to time.
    </p>
    <p>
        30. The Beneficial Owner and the DP shall abide by the arbitration and conciliation procedure prescribed under the Bye-laws of the depository and that such procedure shall be applicable to any disputes between the DP and the Beneficial Owner.
    </p>
    <p>
        31. Words and expressions which are used in this document but which are not defined herein shall, unless the context otherwise requires, have the same meanings as assigned thereto in the Rules, Bye-laws and Regulations and circulars/notices issued thereunder by the depository and/or SEBI.
    </p>
    <p>
        32. Any changes in the rights and obligations which are specified by SEBI/Depositories shall also be brought to the notice of the clients at once.
    </p>
    <p>
        33. If the rights and obligations of the parties hereto are altered by virtue of change in Rules and regulations of SEBI or Bye-laws, Rules and Regulations of the relevant Depository, where the Beneficial Owner maintains his/her account, such changes shall be deemed to have been incorporated herein in modification of the rights and obligations of the parties mentioned in this document.
    </p>
</li>

<!--<li>-->
<!--    <h4 class="wow fadeInUp animated">Additional Disclosures for Joint Demat Account Holders</h4>-->
<!--    <p>-->
<!--        33. The Joint holders are aware that in case of any Statutory Order for freezing any one joint holder, the demat account will be frozen and the other joint holders will have to obtain a specific Order for unfreezing their percentage of joint ownership by submitting the relevant documentary proof to the Order issuing authority.-->
<!--    </p>-->
<!--</li>-->

                    </ol>
                    
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-md-4">
                <div class="knowledge-sidebar">
                    <div class="adv-img">
                        <img src="{{ asset('public/frontend/images/adv.png') }}" class="img-fluid w-100">
                    </div>
                    <div class="sidebar-form-wrap">
                        <div class="banner-form">
                            <h3>Maximise Your Returns with <span>Zero Brokerage*</span></h3>
                            <h5>Get started</h5>
                            <form action="{{ route('send_account_enquiry') }}" method="post">
                                @csrf
                                <div class="row clearfix">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <input type="text" 
                                                   placeholder="Mobile Number*" 
                                                   name="mobile_no" 
                                                   oninput="validate_mobile_number(this);" 
                                                   required>
                                        </div>
                                    </div>
                                </div>
                                <div class="check-box">
                                    <input class="check" type="checkbox" id="checkbox1" checked>
                                    <label for="checkbox1">
                                        By proceeding, you agree to all 
                                        <a href="{{ route('pricing') }}" target="_blank">T&C*</a>
                                    </label>
                                </div>
                                <div class="message-btn">
                                    <button type="submit" class="theme-btn btn-three" name="submit-form">
                                        <span>Open An Account</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
    
    <style>
        .custom-bullet {
            list-style-type: none;
        }
        .custom-bullet::before {
            content: "•";
            color: #116A9A;
            margin-right: 5px;
        }
    </style>

@endsection
