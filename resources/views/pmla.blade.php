@extends('layouts.app')
@section('title', 'PMLA Policy – Anti-Money Laundering Compliance | AUM Securities')

@section('meta_description', 'Read AUM Securities’ PMLA (Prevention of Money Laundering Act) policy outlining regulatory measures, reporting standards, and client verification procedures.')

@section('meta')
    <meta name="description" content="Read AUM Securities’ PMLA (Prevention of Money Laundering Act) policy outlining regulatory measures, reporting standards, and client verification procedures.">
@endsection
@section('content')
<style>.custom-bullet {
    position: relative;
    padding-left: 68px;
    margin-bottom: 10px;
    margin-left: 30px;
}</style>
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        PMLA Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>PMLA Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">PMLA Policy – Anti-Money Laundering Guidelines & Compliance</h1>
    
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
            </ul>
        </div>
    </section>
    
    
    <section class="knowledge-list-wrap">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="open-account-info">
                    <h3><strong>POLICY ON PREVENTION OF MONEY LAUNDERING FOR STOCK BROKING AND DP OPERATIONS</strong></h3><br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>1. Background:</strong></h5><br><br>
                    <p>
                        Pursuant to the recommendation made by the Financial Action Task Force Money on Anti Money Laundering standards, SEBI had issue the guidelines on Anti Money Laundering standards vide their notification no. ISD/CIR/RR/AML/1/6 dated 18th January 2006 and vide letter no. ISD/CIR/RR/AML/2/6 dated 20th March 2006 and SEBI/HO/MIRSD/MIRSDSECFATF/P/CIR/2024/78 dated June 06, 2024  had issue the obligation of Intermediaries registered under section 12 of the Securities and Exchange Board of India Act, 1992. As per the SEBI guidelines, all Intermediaries have been advice to ensure that proper policy frameworks are put in place as per the guidelines on Anti Money Laundering standards notify by SEBI.
                    </p><br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>2. What is Anti Money Laundering?</strong></h5><br><br>
                    <p>Money Laundering can be defined as engaging in financial transactions that involve income derived from criminal activities, transaction designated to conceal the true origin of criminally derived proceeds and appears to have been received through legitimate sources/ funds.</p><br>
                    <p>This is done in below mentioned three phases:</p>
                    <p class="custom-bullet">Placement Phase</p>
                    <p class="custom-bullet">Layering Phase</p>
                    <p class="custom-bullet">Integration Phase</p>
                    <br>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>3. The Prevention of Money Laundering Act, 2002 (PMLA)</strong></h5><br><br>
                    <p>The Prevention of Money Laundering Act, 2002 (PMLA) has been brought into force with effect from 1st July, 2005. Necessary Notifications / Rules under the said Act have been published in the Gazette of India on 1st July 2005 by the Department of Revenue, Ministry of Finance, and Government of India.</p>
                        
                    <br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>4. Financial Intelligent Unit (FIU)</strong></h5><br><br>
   
                    <p>The government of India set up Financial Intelligent Unit -India (FIU) on 18th November 2004 as an independent body to report directly to the Economic Intelligence council (EIC) headed by the Finance Minister.
                        FIU-IND has been established as the central national agency responsible for receiving, processing, analyzing and disseminating information relating to suspect financial transaction. FIU-IND is also responsible for coordinating and stretching efforts of national and international intelligence and enforcement agencies in pursuing the global efforts against Money laundering and related Crimes.</p>
                    <br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>5. Terrorist Financing</strong></h5><br><br>
                    <p>In order to combat drug trafficking, terrorism and other organized and serious crimes have all emphasized the  need for financial institutions,   including
                        securities market intermediaries, we have establish internal procedures that effectively serve to prevent and impede money laundering and terrorist financing.
                        To be in compliance with these obligations, the senior management shall be fully committed to establishing appropriate policies and procedures for the prevention of money laundering and terrorist financing and ensuring their effectiveness and compliance with all relevant legal and regulatory requirements.</p><br>

                        <p class="custom-ul1">a) We review the content of these Directives and ensure that understood by all staff members;</p>
                        <p class="custom-ul1">b) Regularly review the policies and procedures on the prevention of money laundering and terrorist financing to ensure their effectiveness. Further, in order to ensure the effectiveness of policies and procedures, the person doing such a review shall be different from the one who has framed such policies and procedures;</p>
                        <p class="custom-ul1">(c) Adopt client acceptance policies and procedures which are sensitive to the risk of money laundering and terrorist financing;</p>
                        <p class="custom-ul1">(d) Undertake client due diligence (“CDD”) measures to an extent that is sensitive to the risk of money laundering and terrorist financing depending on the type of client, business relationship or transaction;</p>
                        <p class="custom-ul1">(e) Have a system in place for identifying, monitoring and reporting suspected money laundering and terrorist financing transactions to the law enforcement authorities; and</p>
                        <p class="custom-ul1">(f) Develop staff members’ awareness and vigilance to guard against money laundering and terrorist financing Policies and procedures to combat ML cover:</p>

                        <p class="custom-ul1" style="padding-left: 80px !important;">a. Communication of group policies relating to prevention of money laundering and terrorist financing to all management and relevant staff that handle account information, securities transactions, money and client records etc. whether in branches, departments or subsidiaries;</p>
                        <p class="custom-ul1" style="padding-left: 80px !important;">b. Client acceptance policy and client due diligence measures, including requirements for proper identification;</p>
                        <p class="custom-ul1" style="padding-left: 80px !important;">c. Maintenance of records;</p>
                        <p class="custom-ul1t" style="padding-left: 80px !important;">d. Compliance with relevant statutory and regulatory requirements;</p>
                        <p class="custom-ul1" style="padding-left: 80px !important;">e. Co-operation with the relevant law enforcement authorities, including the timely disclosure of information; and</p>
                        <p class="custom-ul1" style="padding-left: 80px !important;">f. Internal audit or compliance function to ensure compliance with the policies, procedures, and controls relating to the prevention of ML and TF, including the testing of the system for detecting suspected money laundering transactions, evaluating and checking the adequacy of exception reports generated on large and/or irregular transactions, the quality of reporting of suspicious.</p>
                    <br>
                    
                     <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>6. Suspicious Transactions</strong></h5><br><br>
                     
                     <p>Suspicions Transactions” means a transaction whether or not made in cash which to a person acting in good faith –</p>
                     <p class="custom-ul1" style="padding-left: 80px !important;">(a) Gives rise to a reasonable ground of suspicion that it may involve the proceeds of crime; or</p>
                     <p class="custom-ul1" style="padding-left: 80px !important;">(b) Appears to be	made in	circumstances	of	unusual	or	unjustified complexity; or</p>
                     <p class="custom-ul1" style="padding-left: 80px !important;">(c) Appears to have no economic rationale or bonafide purpose.</p><br>
                     
                     <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Reasons for suspicious:</strong></p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Identity of Client</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">False identification documents</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Identification	documents which could not be verified within reasonable time</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Non face to face client</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Client in high risk jurisdiction</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Doubt over the real beneficiary of the account</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Account opened with named very close to other established business entities</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Receipt back of welcome kit undelivered at the address given by the client</p><br>
                   
                    <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Suspicious Background</strong></p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Suspicious background or links with known criminals</p><br>
                        
                    <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Multiple Accounts</strong></p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Large number of accounts having a common account holder, introducer or authorized signatory with no rationale</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Unexplained transfers between multiple accounts with no rationale</p>
                        <br>
                        
                    <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Activity in Accounts</strong></p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Unusual activity compared to past transactions</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Use of different accounts by client alternatively</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Sudden activity in dormant accounts</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Activity inconsistent with what would be expected from declared business</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Account used for circular trading</p>
                        <br>
                        
                    <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Nature of Transactions</strong></p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Unusual or unjustified complexity</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">No economic rationale or bonafide purpose</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Source of funds are doubtful</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Appears to be case of insider trading</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Investment proceeds transferred to a third party</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Transactions reflect likely market manipulations</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Suspicious off market transactions</p><br>
                        
                    <p class="custom-ul1" style="padding-left: 80px !important;"><strong>&#10148;  Value of Transactions</strong></p>
                        <p style="padding-left: 80px !important;">Value just under the reporting threshold amount in an apparent attempt to avoid reporting</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Large sums being transferred from overseas for making payments</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Inconsistent with the clients apparent financial standing</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Inconsistency in the payment pattern by client</p>
                        <p class="custom-bullet" style="padding-left: 80px !important;">Block deal which is not at market price or prices appear to be artificially inflated/deflated</p>
                        <br>
                        
                        
                        
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>7. Client / Customer Due Diligence (CDD):</strong></h5><br><br>
                     
                    <p>The main aspect of this policy is the Customer Due Diligence Process which means:</p>
                    
                    <p class="custom-bullet">Obtaining sufficient information about to the client in order to identify who is the actual beneficial owner of the securities or on whose behalf transaction is conducted.</p>
                    <p class="custom-bullet">Verify the customer’s identity using reliable, independent source document, data or information</p>
                    <p class="custom-bullet">Conduct ongoing due diligence and scrutiny of the account /client to ensure that  the  transaction  conducted  are  consistent  with  the client’s background/financial status, its activities and risk profile.</p><br>
                    
                    <p>The Customer Due Diligence process includes three specific parameters:</p>
                    
                    <p>&#10148;  Policy for Acceptance of Clients</p>
                    <p>&#10148;  Client Identification Procedure</p>
                    <p>&#10148;  Suspicious Transaction identification and reporting</p><br>
                    
                    <p><strong>Client Acceptance Policy</strong></p>
                    
                     <p>a) The client account should not be opened in a fictitious / benami name or on an anonymous basis.</p>
                     
                     <p>b) Risk perception of the client need to defined having regarded to:<br>
                            <p style="padding-left: 40px !important;">1.Client's location (registered office address, correspondence addresses and other Addresses if applicable). </p>
                            <p style="padding-left: 40px !important;">2.Nature of business activity, tracing turnover etc. and </p>
                            <p style="padding-left: 40px !important;">3.Manner of making payment for transactions undertaken. </p>
                            <p style="padding-left: 40px !important;">4 The parameters of clients into Clients of special category (as given below) may be classified as higher risk and higher degree of due diligence and regular update of KYC profile should be performed.</p>
                    
                     <p>c) Documentation like KYC and Risk Disclosure Document and other information from different category of client prescribed by SEBI and any other regulatory authority to be collected depending on perceived risk and having regard to the requirement to the Prevention of Money Laundering Act, 2002, guidelines issued by RBI and SEBI from time to time.</p>
                     
                     <p>(d) Ensure that a client account is not opened where the organization is unable to apply appropriate client's due diligence measures / KYC policies. This may be applicable in cases where it is not possible to ascertain the identity of the client, information provided to the organization is suspected to be non- genuine, perceived non-co-operation of the client in providing full and complete information. Discontinue to do business with such a person and file
                                a suspicious activity report. We can also evaluate whether there is suspicious trading in determining whether to freeze or close the account. Should be cautious to ensure that it does not return securities or money that may be from suspicious trades. However, we can consult the relevant authorities in determining what action should be taken when it suspects suspicious trading.</p>
                        
                    <p>(e) We need to comply with adequate formalities when client is permitted to act on behalf of another person / entity. It should be clearly specified the manner in which the account should be operated, transaction limits for the operation, additional authority required for transactions exceeding a specified quantity / value and other appropriate details. The rights and responsibilities of both the persons (i.e. the agent-client registered with Broker, as well as the person on whose behalf the agent is acting) should be clearly laid down. Adequate verification of a person's authority to act on behalf the customer should be carried out.</p>
                    <p>(f) Necessary checks and balance to be put in place before opening an account so as to ensure that the identity of the client does not match with any person having known criminal background or is not banned in any other manner, whether in terms of criminal or civil proceedings by any enforcement agency worldwide.</p>
                    <br><br>
                    
                     <p style="border-bottom: 2px solid #000; display: inline-block;"><strong>For new clients:</strong></p>
                     
                     <p>&#10148;  Each client should be met in person, before accepting the KYC. The client should be met at the Registered Office or any of the branch offices as per mutual convenience of the client and ourselves.</p>
                     <p>&#10148;  Verify the PAN details on the Income Tax website.</p>
                     <p>&#10148;  All documentary proofs given by the client should be verified with original.</p>
                     <p>&#10148;  Documents like latest Income Tax returns, annual accounts, etc. should be obtained for ascertaining the financial status. If required, obtain additional information/document from the client to ascertain his background and financial status</p>
                     <p>&#10148;  Obtain complete information about the client and ensure that the KYC documents are properly filled up, signed and dated. Scrutinize the forms received at branch office thoroughly before forwarding it to RO for account opening.</p>
                     <p>&#10148;  Ensure that the details mentioned in the KYC matches with the documentary proofs provided and with the general verification done by us.</p>
                     <p>&#10148;  If the client does not provide the required information, then we should not open the account of such clients.</p>
                     <p>&#10148;  As far as possible, a prospective client can be accepted only if introduced by AAL‟s existing client or associates or known entity. However, in case of walk-
                                    in clients, extra steps should be taken to ascertain the financial and general background of the client</p>
                     <p>&#10148;  if the account is opened by a PoA/Mandate Holder, then we need to clearly ascertain
                                    the relationship of the PoA/Mandate Holder with the client. Apply the KYC procedures to the PoA/Mandate Holder also.</p>
                                    
                    <p>&#10148;  We should not open any accounts in fictitious / benami / anonymous basis.</p>
                    <p>&#10148;  We should not open accounts where we are unable to apply appropriate KYC procedures.</p><br>
                    
                    <p><strong>Reliance on third party for carrying out Client Due Diligence (CDD)</strong></p>
                    
                    <p>&#10148;   i. We rely on a third party, subject to the conditions that are specified in Rule 9 (2), of the PML Rules for the purpose of</p>
                    <p>a) Identification and verification of the identity of a client and</p>
                    <p>(b) Determination of whether the client is acting on behalf of a beneficial owner, identification of the beneficial owner and verification of the identity of the beneficial owner.</p>
                    
                    <p>Such third party shall be regulated, supervised or monitored for, and have measures in place for compliance with CDD and record-keeping requirements in line with the obligations under the PML Act.</p>
                    <br> 
                     
                    <p style="border-bottom: 2px solid #000; display: inline-block;"><strong>For existing clients :</strong></p>
                    <p>&#10148;  Keep updating the financial status of the client by obtaining the latest Income Tax Return, Networth Certificate, Annual Accounts etc.</p>
                    <p>&#10148;  Update the details of the client like address, contact number, demat details, bank details etc. In case, at any point of time, we are not able to contact the client either at the address or on the phone number, contact the introducer and try to find out alternative contact details..</p>
                    <p>&#10148;  Check whether the client◻s identity matches with any person having known criminal background or is not banned in any other manner, whether in terms of criminal or civil proceedings by any local enforcement / regulatory agency.</p><br>
                    
                    <p style="border-bottom: 2px solid #000; display: inline-block;"><strong>Role of Relationship Manager/Dealer/Corporate Settlement/Accounts Department</strong></p>
                    
                    <p>&#10148;  Ensure that there is no currency receipts/payment to the client.</p>
                    <p>&#10148;  Ensure that there are no third party receipts into / payment from the clients account</p>
                    <p>&#10148;  Ensure that any information gathered during formal or informal conversation with clients relating to Money Laundering is passed on to the Principal Officer through the Branch/Department Head</p>
                    <br>
                    
                    <p><strong>Client Information & Identity:</strong></p>
                    <p><strong>1. Policy for acceptance of clients:</strong></p>
                    
                    <p>&#10148;  We should accept the client base on the risk they are likely to pose. The aim is to identify clients who are likely to pose a higher than average risk of money laundering or terrorist financing. For this purpose we need to classify the clients as low risk, medium risk and high risk clients. By classifying the clients, we will be in a better position to apply higher appropriate customer due diligence process. That is, for high risk client we have to apply higher degree of due diligence. The Factors of risk perception depend on client◻s location, nature of business activity, turnover, nature of transaction, manner of payment etc.</p>
                    <p>In order to achieve to achieve this objective, all clients of branch should be classified in the following category:</p>
                    
                    <p>&#10148;  Category A-	Low Risk</p>
                    <p>&#10148;  Category B-	Medium Risk</p>
                    <p>&#10148;  Category C-	High Risk</p><br>
                    
                    <p><strong>Category A </strong> &nbsp Clients are those pose low or nil risk. They are good corporate/HINs have a respectable social and financial standing. These are the clients who make payment on thime and take delivery of shares.</p>
                    <p><strong>Category B </strong> &nbsp Clients are those who are intra-day clients or speculative clients. These are the clients who maintain running account with AUM  Securities Pvt. Ltd .</p>
                    <p><strong>Category C </strong> &nbsp Clients are those who have defaulted in the past, have suspicious background, do not have any financial status etc.</p>
                    <br>
                    
                    <p style="border-bottom: 2px solid #000; display: inline-block; padding-left: 30px !important;"><strong>Risk Assessment:</strong></p>
                    <p class="custom-bullet" style="padding-left: 30px !important;">We shall carry out risk assessment to identify, assess and take effective measures to mitigate its money laundering and terrorist financing risk with respect to its clients, countries or geographical areas, nature and volume of transactions, payment methods used by clients, etc. The risk assessment shall also take into account any country specific information that is circulated by the Government of India and SEBI from time to time, as well as, the updated list of individuals and entities who are subjected to sanction measures as required under the various United Nations' Security Council Resolutions (these can be accessed at <br>
                        http://www.un.org/sc/committees/1267/aq_sanctions_list.shtml
                        and <br> http://www.un.org/sc/committees/1988/list.shtml).</p>
                        
                    <p class="custom-bullet" style="padding-left: 30px !important;">The risk assessment carried out shall consider all the relevant risk factors before determining the level of overall risk and the appropriate level and type of mitigation to be applied. The assessment shall be documented,
                        updated regularly and made available to competent authorities and self regulating bodies, as and when required.</p>
                    <br><br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>8. Client / Customer Due Diligence (CDD):</strong></h5><br><br>
                    <p>CSC clients include the following:</p>
                    
                    <p>(i). Non-resident clients (NRI);</p>
                    <p>(ii). High Net worth clients</p>
                    <p>(iii). Trust, Charities, NGOs and organizations receiving donations</p>
                    <p>(iv). Politically exposed persons (PEP) of foreign origin:</p>
                    <p>(v). Current /Former Head of State, Current or Former Senior High profile politicians and connected persons;</p>
                    <p>(vi). Companies having closed shareholding/ownership/ dealing in foreign currency/shell companies/overseas entities/client in high risk countries (like Libya, Pakistan, Afganistan etc)</p>
                    <p>(vii). Clients belonging to the countries where corruption/fraud level is high (like Nigeria, Burma etc)</p>
                    <p>(viii). Non-face to face clients;</p>
                    <p>(ix). Clients with dubious reputation as per public information available etc.</p><br>
                    <p>The above mentioned list is only illustrative and we should exercise independent judgment to ascertain whether new clients should be classified as CSC or not.</p>
                    <br>
                    
                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>9. Monitoring of transactions</strong></h5><br><br>
                    <p>Regular monitoring of transactions is vital for ensuring effectiveness of the AML procedures. This is possible only if the intermediary has an understanding of the normal activity of the client so that it can identify deviations in transactions /activities.<br><br>
                        AUM Securities Private Limited shall pay special attention to all complex, unusually large transactions / patterns which appear to have no economic purpose. The intermediary may specify internal threshold limits for each class of client accounts and pay special attention to transactions which exceeds these limits. The background including all documents/office records memorandums/clarifications sought pertaining to such transactions and purpose thereof shall also be examined carefully and findings shall be recorded in writing. Further such findings, records and related documents shall be made available to auditors and also to SEBI/stock exchanges/FIUIND/ other relevant Authorities, during audit, inspection or as and when required. These records are required to be preserved for ten years as is required under the PMLA.<br><br>
                        Further, the Compliance Department of the AUM  Securities Pvt. Ltd  shall randomly examine a selection of transactions undertaken by clients to comment on their nature i.e. whether they are in the nature of suspicious transactions or not.</p>
                    
                    <br>
                    <p><strong>Suspicious Transaction Monitoring/ Reporting:</strong></p>
                    <p>AUM Securities Private Limited shall ensure that appropriate steps are taken to enable suspicious transactions to be recognized and have appropriate procedures for reporting suspicious transactions.
                        While determining suspicious transactions, intermediaries shall be guided by the definition of a suspicious transaction contained in PML Rules as amended from time to time.</p>
                    
                    <p style="padding-left: 30px !important;">&#10148;  A list of circumstances which may be in the nature of suspicious transactions is given below. This list is only illustrative and whether a particular transaction is suspicious or not will depend upon the background, details of the transactions and other facts and circumstances:</p>
                    <p>a)Clients whose identity verification seems difficult or clients that appear not to cooperate<br>
                        b)Asset management services for clients where the source of the funds is not clear or not in keeping with clients apparent standing /business activity;<br>
                        c)Clients based in high risk jurisdictions;<br>
                        d)Substantial increases in business without apparent cause;<br>
                        e)Clients transferring large sums of money to or from overseas locations with instructions for payment in cash;<br>
                        f)Attempted transfer of investment proceeds to apparently unrelated third parties;<br>
                        g)Unusual transactions by CSCs and businesses undertaken by offshore banks/financial services, businesses reported to be in the nature of export- import of small items.</p><br>
                    
                    
                    <p style="padding-left: 30px !important;">&#10148;  Any suspicious transaction shall be immediately notified to the Principal Officer. However, it shall be ensured that there is continuity in dealing with the client as normal until told otherwise and the client shall not be told of the report/suspicion. In exceptional circumstances, consent may not be given to continue to operate the account, and transactions may be suspended, in one or more jurisdictions concerned in the transaction, or other action taken. The Principal Officer and other appropriate compliance, risk management and related staff members shall have timely access to client identification data and CDD information, transaction records and other relevant information.</p>
                    <p style="padding-left: 30px !important;">&#10148;  It is likely that in some cases transactions are abandoned or aborted by clients on being asked to give some details or to provide documents. It is clarified that intermediaries shall report all such attempted transactions in STRs, even if not completed by clients, irrespective of the amount of the transaction. This Policy categorizes clients of high risk countries, including countries where existence and effectiveness of money laundering controls is suspect or which do not or insufficiently apply FATF standards, as „CSC◻. Intermediaries are directed that such clients shall also be subject to appropriate counter measures. These
                                measures may include a further enhanced scrutiny of transactions, enhanced relevant reporting mechanisms or systematic reporting of financial transactions, and applying enhanced due diligence while expanding business relationships with the identified country or persons in that country etc.</p>
                    <br>
                    
                    
                    
                   <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>10. Record Keeping:</strong></h5><br><br>
<p>The beneficial owner of the account;<br>
    The volume of the funds flowing through the account; and For selected transactions.<br>
    The origin of the funds;<br>
    The form in which the funds were offered or withdrawn, e.g. cash, cheques, etc The identity of the person undertaking the transaction;<br>
    The destination of the funds;<br>
    The form of instruction and authority.<br><br>
    Organization should ensure that all client and transaction records and information are made available on a timely basis to the competent investigating authorities.</p>
<br>

<h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>10.1  Retention of Records:</strong></h5><br><br>
<p>The following document retention terms should be observed:</p>
<p>(i).  All necessary records on transactions, both domestic and international, should be maintained at least for the minimum period of eight years (8) from the date of cessation of the transaction.<br>
        (ii). Records on customer identification (e.g. copies or records of official identification documents like passports, identity cards, driving licenses or similar documents), account files and business correspondence should also be kept for the ten years from the date of cessation of the transaction.<br>
        (iii). Records shall be maintained in hard and soft copies.</p>
        
<p>The following document retention terms should be observed:</p>

<p>(i) All necessary records on transactions, both domestic and international, should be maintained at least for the minimum period of ten years (10) from the date of cessation of the transaction.
    However, it should be ensured that there is continuity in dealing with the client as normal until told other wise and the client should not be told of the report /suspicion. In exceptional circumstances, consent may not be given to continue to operate the account, and transactions. <br>
    (ii) Records on customer identification (e.g. copies or records of official identification  documents like passports, identity cards, driving licenses or
    similar documents), account files and business correspondence should also be kept for the ten years from the date of cessation of the transaction.<br>
    (iii) Records shall be maintained in hard and soft copies.
    </p>
<br>

<h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>11. Employees’ Hiring/Employee’s Training/ Investor Education:</strong></h5><br><br>
<p><strong>(i) Hiring of Employees:</strong><br> We will subject employee accounts to the same AML procedures as customer accounts, under the supervision of the Principal Officer. We will also review the AML performance of supervisors,<br><br>
            We shall have adequate screening procedures in place to ensure high standards when hiring employees, having regard to the risk of money laundering and terrorist financing and the size of the business, we ensure that all the employees taking up such key positions are suitable and competent to perform their duties.</p>
<br> 

<p><strong>(ii) Employees’ Training:</strong><br> We have an ongoing employee training program conducted by our Principal Officer and Senior Management, Participation of all the Key Employees in the Seminars conducted by various Regulatory bodies from time to time, so that the members of the staff are adequately trained in AML and CFT procedures. <br><br>
            All the Circulars issued by various Regulatory bodies including that of PMLA, are circulated to all the staff Members and the same are also being discussed in length, in the Training Program‟. Training program shall have special emphasis on frontline staff, back office staff, compliance staff, risk management staff and staff dealing with new clients. It is crucial that all those concerned fully understand the rationale behind these directives, obligations and requirements, implement them consistently and are sensitive to the risks of their systems being misused by unscrupulous elements.<br><br>
            Our training will include, at a minimum: how to identify red flags and signs of money laundering that arise during the course of the employees‟ duties; what to do once the risk is identified; what employees' roles are in the firm's compliance efforts and how to perform them; the firm's record retention policy; and the disciplinary consequences (including civil and criminal penalties) for non- compliance with the PMLA Act.</p>
<br>

<p><strong>(iii) Investors Education:</strong><br> As the implementation of AML / CFT measures being sensitive subject and requires us to demand and collect certain information from investors which may be of personal in nature or has hitherto never been called for, which information include documents evidencing source of funds / income tax returns / bank records etc. and can sometimes lead to raising of questions by the client with regard to the motive and purpose of collecting such information. There is, therefore, a need for us to sensitize the clients about these requirements, as the ones emanating from AML and CFT framework. We shall circulate the PMLA Circulars and other specific literature/ pamphlets etc. so as to educate the client
        of the objectives of the AML/CFT program. The same shall also be emphasized on, in the Investor Awareness Programme conducted by us at frequent intervals of time. The importance of the same is also made known to them at the time of opening the Account.</p>
<br>

<p><strong>(iv) Monitoring Employee Conduct and Accounts:</strong><br> As part of their annual performance review, The Principal Officers accounts will be reviewed by the Board of Directors.</p>
<br> 

<!-- ✅ Added Section 12 Below Without Changing Existing Text -->

<h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>12. Procedure for implementation of Section 12A of the Weapons of Mass Destruction and their Delivery Systems (Prohibition of Unlawful Activities) Act, 2005 – Directions to stock exchanges and registered intermediaries</strong></h5><br><br>

<p>1. The Government of India, Ministry of Finance has issued an order dated January 30, 2023 vide F. No. P-12011/14/2022-ES Cell-DOR (“the Order”) detailing the procedure for implementation of Section 12A of the Weapons of Mass Destruction and their Delivery Systems (Prohibition of Unlawful Activities) Act, 2005 (“WMD Act”). The Order may be accessed by clicking on DoR_Section_12A_WMD.pdf.</p><br>

<p>2. In terms of Section 12A of the WMD Act, the Central Government is empowered as under:</p>

<p>“(2) For prevention of financing by any person of any activity which is prohibited under the WMD Act, or under the United Nations (Security Council) Act, 1947 or any other relevant Act for the time being in force, or by an order issued under any such Act, in relation to weapons of mass destruction and their delivery systems, the Central Government shall have power to—</p><br>

<p>(a) Freeze, seize or attach funds or other financial assets or economic resources—</p>
<p>(i) owned or controlled, wholly or jointly, directly or indirectly, by such person; or</p>
<p>(ii) held by or on behalf of, or at the direction of, such person; or</p>
<p>(iii) derived or generated from the funds or other assets owned or controlled, directly or indirectly, by such person;</p>
<br>
<p>(b) prohibit any person from making funds, financial assets or economic resources or related services available for the benefit of persons related to any activity which is prohibited under the WMD Act, or under the United Nations (Security Council) Act, 1947 or any other relevant Act for the time being in force, or by an order issued under any such Act, in relation to weapons of mass destruction and their delivery systems.</p><br>

<p>(3) The Central Government may exercise its powers under this section through any authority who has been assigned the power under sub-section (1) of section 7.”</p>

<p>The stock exchanges and registered intermediaries are directed to comply with the procedure laid down in the said Order.</p><br>

<p>4. The stock exchanges and registered intermediaries shall:</p>


    <p>(i) Maintain the list of individuals/entities (“Designated List”) and update it, without delay, in terms of paragraph 2.1 of the Order;</p>

    <p>(ii) Verify if the particulars of the entities/individual, party to the financial transactions, match with the particulars of the Designated List and in case of match, stock exchanges and registered intermediaries shall not carry out such transaction and shall immediately inform the transaction details with full particulars of the funds, financial assets or economic resources involved to the Central Nodal Officer (“CNO”), without delay. The details of the CNO are as under:</p>

    <p style="text-align: center; line-height: 1.6; font-family: Arial, sans-serif;"><strong>
        The Director<br>
        FIU - INDIA<br>
        Tel.No - 011-23314458, 011-23314459 (FAX)<br>
        Email - <a href="mailto:dir@fiuindia.gov.in">dir@fiuindia.gov.in</a>
    </strong></p>

</div>

                    <h5 style="border-bottom: 2px solid #000; display: inline-block;"><strong>Others:</strong></h5><br><br>
                    <p>1.This policy is drafted by the Compliance Department of the AUM Securities Pvt. Ltd. and reviewed and adopted by the Board of Directors in its meeting held on 01/05/2024.<br>
                        2.The PMLA policy must be reviewed and contain appropriate changes on a periodic of one year from the date of adoption or whenever the Company thinks necessary to change within one year.
                    </p><br>
                    
                    
                    <p><strong>Mr. Hemal Arunbhai Mehta <br>
                    AUM Securities Pvt. Ltd. </strong></p>
                        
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
            padding-left: 30px;
        }
    
        .table th, .table td {
            vertical-align: middle;
        }
    
        .custom-ul {
            list-style-type: disc;
            padding-left: 20px;
            margin-bottom: 1rem;
        }
        
        .custom-ul1 {
            list-style-type: disc;
            padding-left: 40px;
            margin-bottom: 1rem;
        }
        
        .custom-ul2 {
            list-style-type: disc;
            padding-left: 60px;
            margin-bottom: 1rem;
        }
    
        .custom-ul li {
            margin-bottom: 5px;
        }
    </style>
@endsection