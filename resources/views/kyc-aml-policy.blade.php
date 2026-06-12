@extends('layouts.app')
@section('title', 'KYC - AML Policy / External Policy – Investor Verification Guidelines | AUM Securities')

@section('meta_description', 'Understand AUM Securities’ KYC and AML Policy for client verification and anti-money laundering compliance. Ensuring transparent, secure, and lawful financial operations.')

@section('meta')
    <meta name="description" content="Understand AUM Securities’ KYC and AML Policy for client verification and anti-money laundering compliance. Ensuring transparent, secure, and lawful financial operations.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        KYC - AML Policy / External Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>KYC - AML Policy / External Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    
    <h1 style="margin-top:30px; margin-left:80px;">KYC - AML Policy / External Policy</h1>
    
    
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
            </ul>
        </div>
    </section>
    <section class="knowledge-list-wrap">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="open-account-info">
                    	<p>
                    	    @php
                                $full_url = url('/');
                                
                                $parsed_url = parse_url($full_url);
                                
                                $domain_and_path = $parsed_url['host'] . (isset($parsed_url['path']) ? $parsed_url['path'] : '');
                            @endphp
                            <strong>Know Your Customer’ Norms & Anti - Money Laundering Measures</strong><br>
                            <strong>Introduction</strong><br>
                            The Policy on Know Your Customer (“KYC”) Norms and Anti-Money Laundering Measures (“Policy”) is approved by the Board of Directors of AUM Securities Private Limited (ASPL) in compliance with the Master Directions issued by the Reserve Bank of India (RBI) on KYC dated February 25, 2016 (as amended from time to time) (“Master Directions”).
<br>The Company shall adopt all best practices prescribed by the RBI from time to time and make necessary modifications to this policy to align with the prescribed standards. This Policy applies across all branches, business segments, and financial subsidiaries of the Company and is to be read alongside related operational guidelines issued periodically. The Policy shall automatically incorporate any changes or modifications advised by the RBI from time to time.
<br>ASPL is committed to establishing a robust framework for KYC and Anti-Money Laundering measures to ensure transparency and fairness in dealing with stakeholders and to comply with applicable laws and regulations. The Company ensures that:
<br>
a. Information collected from customers is kept confidential and is not used for cross-selling or other purposes without the customer's consent.
<br>b. Information sought from customers is relevant to the risk profile, non-intrusive, and aligned with RBI guidelines.
<br>c. Additional information from customers is obtained separately, only with their consent, and after providing effective services.
<br>The Company will communicate its KYC norms to its customers and ensure that the responsibility of implementing KYC norms lies with the entire organization.
<br>The Board of Directors and management are tasked with ensuring the effective implementation of KYC norms and aligning the Company’s operations with initiatives to prevent money laundering activities.
<br>
<strong>2. KEY DEFINITIONS</strong><br>
a. Customer<br>
For the purpose of this Policy, a “Customer” means any individual or entity engaged in a financial transaction or activity with the Company, including any person on whose behalf such transaction or activity is being conducted.
<br>b. Beneficial Owner (“BO”)
<br>A “Beneficial Owner” in relation to a customer is defined as the individual or entity considered to be the ultimate beneficiary of a financial transaction conducted with the Company. The following categories outline who qualifies as a Beneficial Owner:
<br><strong>KEY DEFINITIONS</strong><br>
<strong>a. Type of Customer and Beneficial Owners (BOs)</strong>
<br>The identification of Beneficial Owners (BOs) depends on the type of customer as follows:
<br>
Type of Customer : Public/Private Limited Companies<br>	
Criteria for Beneficial Owners (BOs) : The BO is the natural person(s) who:<br>

Acting alone or together, or through one or more juridical persons, has/have:
<br>1.Controlling Ownership Interest: Ownership of/entitlement to more than 25% of shares, capital, or profits.
<br>2.Control: The right to appoint the majority of directors or influence policy decisions via shareholding, management rights, agreements, or voting rights. 
<br>Partnership Firms | BO is the natural person(s) with ownership of/entitlement to more than 15% of the capital or profits. 
<br>Unincorporated Associations/Bodies | BO is the natural person(s) with ownership of/entitlement to more than 15% of the property, capital, or profits.
<br>If no such natural person is identifiable, the BO is the relevant senior managing official. 
<br>Trust/Foundation | BO includes:
<br>a) The author of the trust.
<br>b) The trustees.
<br>c) Beneficiaries with 15% or more interest.
<br>d) Natural persons exercising ultimate control through a chain of ownership or control.
<br>For listed companies or their subsidiaries, identifying individual BOs is not required. 
<br>
<strong>b. Officially Valid Documents (OVDs)</strong><br>
“Officially Valid Documents” include:
<br>1.Passport
<br>2.Driving License
<br>3.Voter’s Identity Card (Election Commission of India)
<br>4.NREGA Job Card
<br>5.Aadhaar Card (or E-Aadhaar)
<br>6.Any other document specified by the Government/Regulator
<br>A document remains valid even if a name change occurs post-issuance, provided it is supported by a marriage certificate or gazette notification.
<br>
<strong>c. Customer Due Diligence (CDD)</strong><br>
CDD refers to the process of identifying and verifying the customer and BO using OVDs as proof of identity and address in alignment with RBI’s KYC and AML guidelines.

<strong>d. Central KYC Records Registry (CKYCR)</strong><br>
CKYCR is the digital repository responsible for storing, safeguarding, and retrieving the KYC records of a customer.

<strong>e. Suspicious Transactions</strong><br>
A “Suspicious Transaction” refers to any transaction or attempted transaction that:
<br>* Suggests proceeds from an offense specified in the Act’s Schedule, regardless of the value involved.
<br>* Appears complex, unjustified, or lacks economic rationale or a bona fide purpose.
<br>* Indicates potential financing of terrorism-related activities.
<br>
<strong>3. OBJECTIVE</strong><br>
The objective of this Policy is to ensure that AUM Securities Private Limited (ASPL) is not misused for money laundering or terrorism financing activities. By implementing robust KYC procedures, the Company aims to:
<br>* Understand its customers better.
<br>* Mitigate financial and reputational risks.
<br>* Comply with regulatory requirements.
<br>The Policy focuses on four core elements:
<br>1.Customer Identification Procedures.
<br>2.Customer Acceptance Policy.
<br>3.Risk Management.
<br>4.Monitoring of Transactions.
<br>
<strong>CUSTOMER IDENTIFICATION PROCEDURE (CIP)</strong><br>
<br>Definition and Process:
<br>Customer identification involves verifying a customer’s identity using reliable, independent source documents, data, or information. The Company must gather adequate information to:
* Confirm the identity of each new customer, whether regular or occasional.
* Establish the purpose and nature of the business relationship.
<br>For Natural Persons:
<br>* Obtain sufficient identification data to verify identity, address, and recent photographs when necessary.
<br>For Legal Persons or Entities:
<br>1.Verify the legal status of the entity using relevant documents.
<br>2.Verify the authority and identity of individuals acting on behalf of the entity.
<br>3.Understand the ownership structure to identify natural persons who ultimately control the entity.
<br>The Company must also identify and verify the Beneficial Owners (BOs) to ensure transparency regarding control and ownership.
<br>Third-Party Reliance for CDD:
<br>The Company may rely on third-party CDD for account-based relationships if:
<br>* The third party provides CDD information within two days or via the Central KYC Records Registry.
<br>* The third party is regulated, supervised, and complies with CDD and record-keeping requirements as per the Prevention of Money Laundering Act, 2002.
<br>* The third party is not located in high-risk jurisdictions.
<br>* The ultimate responsibility for CDD remains with the Company.
<br>
<strong>Specific Account Types:</strong><br>
<br><strong>1. Trust/Nominee or Fiduciary Accounts:</strong><br>
* The Company must ensure the customer is not acting on behalf of others to bypass identification procedures.
<br>* For trust accounts, verify the identities of trustees, settlors, protectors, beneficiaries, and signatories. For foundations, ensure founders, managers, directors, and defined beneficiaries are identified.
<br><strong>2. Accounts of Companies and Firms:</strong><br>
Assess the control structure, identify natural persons with controlling interests, and trace the source of funds. Public companies may have moderated requirements.
<br><strong>3. Client Accounts Opened by Professional Intermediaries:</strong><br>
*For single-client accounts, identify the specific client.
<br>* For pooled accounts, identify all beneficial owners. Intermediaries must be regulated and comply with KYC standards.
<br><strong>4. Politically Exposed Persons (PEPs):</strong><br>
* PEPs are individuals with prominent public functions outside India (e.g., heads of state, senior officials).
<br>* Verify their identity, source of funds, and public information.
<br>* Opening PEP accounts requires senior-level approval and enhanced ongoing monitoring.
<br>* The same norms apply to family members or close associates of PEPs.
<br><strong>5. Non-Face-to-Face Customers:</strong><br>
<br>Apply standard identification procedures with additional safeguards, such as:
<br>1. Document certification.
<br>2. Requiring initial payments from accounts held at KYC-compliant banks.
<br>3. Enhanced due diligence for cross-border customers.
<br>
 <strong>5. Customer Acceptance Policy (CAP)</strong>
<br>The guidelines for the Company’s Customer Acceptance Policy (CAP) are as follows:
<br>a. No account shall be opened in anonymous or fictitious/benami names.
<br>b. Accounts shall not be opened where the Company is unable to apply appropriate Customer Due Diligence ("CDD") measures, due to customer non-cooperation or the unreliability of provided documents/information.
<br>c. No transaction or account-based relationship shall be undertaken without following the CDD procedure.
<br>d. Mandatory information required for KYC purposes at the time of account opening and periodic updates shall be specified.
<br>e. Additional (optional) information shall be collected with the explicit consent of the customer after the account is opened.
<br>f. The Company shall apply the CDD procedure at the Unique Customer Identification Code ("UCIC") level. Hence, if an existing KYC-compliant customer of the Company or any other entity within the Group wishes to open another account, there shall be no need for a fresh CDD exercise.
<br>g. The CDD procedure shall be followed for all joint account holders at the time of opening a joint account.
<br>h. Circumstances under which a customer is permitted to act on behalf of another person/entity shall be clearly defined.
<br>i. Appropriate checks shall be conducted to ensure that the customer’s identity does not match any individual or entity listed on the sanction list circulated by the Reserve Bank of India.
<br>j. The Company shall not open or continue accounts where it is unable to apply appropriate customer due diligence measures due to non-cooperation or unreliable data. Any decision to close an account must be made at a senior level, with proper notice and explanation provided to the customer.
<br>k. The conditions under which a customer may act on behalf of another person/entity shall be defined in accordance with banking laws and practices. This includes situations where an account is operated by a mandate holder or opened by an intermediary acting in a fiduciary capacity. Checks shall be conducted to ensure the identity of such customers does not match any individuals with known criminal backgrounds or ties to banned entities (e.g., terrorists or terrorist organizations).
<br>l. The customer profile shall remain confidential, and its details shall not be used for cross-selling or any other unauthorized purposes.
<br>m. The Company shall create a profile for each new customer, capturing details such as identity, social/financial status, business activity, and the customer’s clients’ information. This profile shall be prepared based on the risk categorization, as specified in this policy, and only relevant information will be collected. Other non-intrusive information will be sought with the customer's explicit consent, after account opening.
<br>The Company shall ensure that the Customer Acceptance Policy does not result in the denial of financial facilities to genuine customers, especially those from disadvantaged backgrounds, without proper grounds.
<br>The Company shall not allow professional intermediaries (e.g., lawyers, chartered accountants) to open accounts on behalf of clients if they are unable to disclose the true identity of the account holder due to professional confidentiality obligations. Furthermore, any intermediary whose obligation prevents the Company from knowing or verifying the true identity of the client or the beneficial owner, or understanding the true nature of the transactions, will not be allowed to open accounts on behalf of clients.
<br>
<strong>6. Risk Management</strong>
<br>The Company shall classify customers into various risk categories and determine the acceptance criteria for each category. Risk categorization will be based on the following:
<br>a. Customers will be classified as low, medium, or high-risk, based on an assessment of their identity, social/financial status, business activity, and the nature of their transactions.
<br>b. For risk categorization, the following parameters will be considered:
<br>The ability to confirm identity documents through online verification services, where applicable.
<br><strong>i. High-Risk Category:</strong>
<br>High-risk customers typically include:
<br>* Non-resident customers
<br>* High-net-worth individuals without a documented occupation history of more than 3 years
<br>* Trusts, charitable organizations, NGOs, and those receiving donations
<br>* Companies with closely-held family ownership
<br>* Firms with sleeping partners
<br>* Politically Exposed Persons (PEPs), both domestic and foreign
<br>* Individuals with a dubious reputation or known involvement in illegal activities
<br>* Clients with poor credit histories or a history of cheque returns
<br><strong>ii. Medium-Risk Category:</strong>
<br>Medium-risk customers include:
<br>* Salaried individuals with variable income
<br>* Self-employed professionals with a sound business track record
<br>* New clients (within 3 months) in the broking industry
<br>* Individuals with a slightly below-average credit score
<br><strong>iii. Low-Risk Category:</strong>
<br>Low-risk customers typically include:
<br>* Salaried employees with stable and well-defined salary structures
<br>* Individuals working with government entities, regulators, or reputable private sector organizations
<br>* Clients from economically disadvantaged backgrounds with low account turnover
<br>* Individuals from Public Sector Units or reputable multinational companies
<br>* Customers with a good credit score
<br>In cases where an existing customer or beneficial owner becomes a PEP, senior management approval is required to continue the business relationship, along with enhanced monitoring.
<br>
<strong>7. Periodic Updation:</strong>
<br>* Full KYC will be updated at least every two years for high-risk individuals and entities.
<br>* Full KYC will be updated at least every ten years for low-risk customers and every eight years for medium-risk customers, considering previous customer due diligence efforts.
<br>* Physical presence will not be required for periodic updates.
<br>* Fresh photographs will be collected for minor customers upon reaching the age of majority.
<br>Certified proof of identity and address will be obtained at the time of periodic update, especially from individuals not eligible for Aadhaar.
<br>
<strong>7. Monitoring of Transactions</strong>
<br>Ongoing monitoring is a vital part of effective KYC procedures. The Company shall ensure it has a clear understanding of each customer's regular activity to identify any unusual or suspicious transactions. Special attention will be given to transactions that are unusually large, complex, or lack an apparent lawful purpose.
<br>Transactions exceeding predefined threshold limits will be given extra scrutiny. The Company will conduct periodic reviews of customer risk categorization at least every six months.
<br>
<strong>8. Record Management</strong>
<br>The Company shall retain transaction records for at least five years, in compliance with the Prevention of Money Laundering Act (PMLA), 2002. These records will include:
<br>* Transaction details: nature, amount, currency, date, and parties involved
<br>* Customer identification records and documents
<br>* Suspicious transactions shall be reported to the relevant law enforcement authorities.
<br>
<strong>9. Internal Control Systems</strong>
<br>The Company will implement an independent evaluation of its compliance with KYC/AML policies. Additionally, internal audits will be conducted to ensure adherence to procedures, with findings presented to the Board or Audit Committee.
<br>
<strong>10. Hiring and Training of Employees</strong>
<br>The Company shall screen employees during recruitment to ensure that criminal activity is prevented. An ongoing training program will be conducted to ensure that all staff members understand KYC procedures, AML standards, and the importance of customer due diligence.
<br>
<strong>11. Maintenance of Records of Transactions</strong>
<br>The Company shall maintain accurate and accessible records of customer accounts and transactions, as outlined in the PMLA, 2002. This includes preserving records of transactions for at least five years and ensuring these records are readily available for regulatory authorities.
<br>
<strong>12. Reporting to Financial Intelligence Unit-India (FIU-IND)</strong>
<br>As required by the PMLA, 2002, the Company will report suspicious and cash transactions to FIU-IND. The Company will ensure no operational restrictions are placed on accounts where a Suspicious Transaction Report (STR) has been filed and that there is no tipping off to the customer. These cash transactions also include instances where there has been forgery involving valuable securities or documents, which may be reported to FIU-IND in plain text format.
<br>The Company will pay particular attention to complex, unusual, or large transactions, as well as any patterns that appear unusual and lack an apparent economic or lawful purpose. It is emphasized that the background, including all relevant documents, office records, and memorandums related to such transactions and their intended purpose, should be thoroughly examined where possible. Findings at both the branch level and by the Principal Officer must be properly documented. These records are to be retained for five years, in accordance with the amended PMLA Act, 2002. Such records and associated documents will be available for scrutiny by auditors and relevant authorities, including the Reserve Bank.
<br>In cases where transactions are abandoned or aborted by customers upon being asked to provide further information or documents, the Company will file Suspicious Transaction Reports (STRs) for these attempted transactions, regardless of whether the transactions were completed or not, and irrespective of the transaction amount.
<br>The Company will also file STRs when there are reasonable grounds to suspect that a transaction involves proceeds of crime, regardless of the transaction's amount or the threshold limits set for predicate offenses under Part B of the PMLA, 2002 Schedule.
<br><strong>13. COMBATING FINANCING OF TERRORISM (“CFT”)</strong>
<br>In accordance with PMLA Rules, suspicious transactions include those that raise reasonable suspicion of financing activities related to terrorism. The Company shall therefore establish a robust system to monitor accounts potentially linked to terrorism, enabling swift identification of such transactions and prompt reporting to the Financial Intelligence Unit – India (FIU-IND).
<br>When the Reserve Bank circulates a list of individuals and entities approved by the United Nations' Security Council Committee, pursuant to various Security Council Resolutions (UNSCRs), the Company shall promptly update its consolidated list based on the information provided by the RBI. Before opening any new account, the Company must ensure that the proposed customer’s name does not appear on this list. Additionally, the Company shall conduct a thorough scan of all existing accounts to ensure no account is held by or connected to any individuals or entities on the list. Any matching accounts must be reported immediately to the RBI and FIU-IND. KYC norms, AML standards, and CFT procedures are in place to prevent the misuse of financial systems by criminals. The Company will implement adequate screening measures as part of the recruitment and hiring process for employees.
<br>The Company shall also be vigilant about the risks arising from the deficiencies in the AML/CFT regimes of certain countries such as Iran, Angola, the Democratic People’s Republic of Korea (DPRK), Ecuador, Ethiopia, Pakistan, Turkmenistan, and Sao Tome and Principe, as well as any additional countries listed by the RBI.
<br>To promote awareness of KYC/AML measures and generate alerts for suspicious activities, the Company will refer to the indicative list of suspicious actions in Annex II.
<br>
<strong>14. GENERAL CUSTOMER EDUCATION</strong>
<br>KYC procedures may require the Company to request personal information that customers may have never been asked for before, which could lead to inquiries about the purpose of collecting such data. The Company will educate customers on the objectives of the KYC program, and front desk staff will receive special training to handle such situations effectively.
<br><strong>ACCOUNTS OF POLITICALLY EXPOSED PERSONS (PEPs):</strong>
<br>Customer Due Diligence (CDD) measures will apply to Politically Exposed Persons (PEPs) and their close family members or associates. If an existing customer or beneficial owner becomes a PEP, the Company will obtain senior management approval to continue the business relationship and apply the necessary CDD measures, including enhanced ongoing monitoring.
<br><strong>APPLICABILITY TO BRANCHES AND SUBSIDIARIES OUTSIDE INDIA:</strong>
<br>KYC/AML guidelines issued by the Reserve Bank of India apply to the Company's branches and majority-owned subsidiaries outside India, especially in countries that inadequately apply FATF Recommendations, as long as local laws permit. If there is a discrepancy between the KYC/AML standards of the Reserve Bank and local regulations, the stricter guidelines will be adopted.
<br><strong>KYC FOR EXISTING ACCOUNTS:</strong>
<br>KYC guidelines will apply to new customers, and to existing customers on the basis of materiality and risk. Existing customer transactions will be continuously monitored for any unusual patterns.
<br><strong>APPOINTMENT OF COMPLIANCE OFFICER/PRINCIPAL OFFICER/DESIGNATED DIRECTOR:</strong>
<br>A senior management officer, designated as Compliance/Principal Officer, will oversee the monitoring and reporting of all transactions, ensuring compliance with the law. The Officer will liaise with enforcement agencies, banks, and institutions involved in combating money laundering and terrorism financing. As per the Prevention of Money Laundering (Amendment) Act, 2012, the Company will designate a "Designated Director" to ensure overall compliance with PMLA obligations.
<br><strong>UPDATING THE KYC POLICY:</strong>
<br>Upon receiving approval from the Board of Directors, the Company will amend its KYC/AML/CFT Policy or other related guidelines to align with updates or amendments from the RBI or other relevant authorities.
<br><strong>SUSPICION OF MONEY LAUNDERING/TERRORIST FINANCING:</strong>
<br>To prevent misuse by criminal elements, ASPL will conduct full-scale customer due diligence (CDD) before opening an account if there is suspicion of money laundering or terrorist financing, or if other factors suggest the customer poses a higher risk.
<br><strong>FILING OF SUSPICIOUS TRANSACTION REPORT (STR):</strong>
<br>If ASPL cannot apply appropriate CDD measures when opening or maintaining an account, it will consider not opening the account or closing an existing one. If ASPL no longer believes it knows the true identity of an account holder, it will file a STR with FIU-IND. A list of indicative suspicious activities can be found in Annexure II.
<strong>15. REVIEW/REVISION OF POLICY:</strong>
<br>In case of a conflict between the Policy and any regulations, guidelines, or directives issued by relevant authorities, the interpretation of the regulatory provisions will prevail. If any amendments or clarifications to the regulations arise, the Policy will be updated accordingly. The Board reserves the right to alter, modify, add, delete, or amend any provisions of the Policy.
<br>
<strong>ANNEXURE - I: Customer Identification Procedure (CIP)</strong>
<br>A detailed list of documents required for verifying customer identities is provided below.
<br><strong>KYC CHECKLIST</strong>
<br>The documents required for verifying identity, address, and other details for customers, including individuals and entities, are specified under the respective categories.
<br>
<strong>ANNEXURE – II: Indicative List of Suspicious Activities</strong>
<br>The following activities may raise suspicion:
<br>* Large cash transactions inconsistent with normal commercial operations.
<br>* Transactions that lack economic sense.
<br>* Immediate withdrawals of funds after deposit without plausible business justification.
<br>* Unusual activity in accounts with large volumes of credits not aligned with the nature of business.
<br>* Attempts to circumvent reporting/record-keeping requirements, including reluctance to provide information for mandatory reports.
<br>* Funds originating from countries known for money laundering.
<br>* Customers who provide insufficient or suspicious information.
<br>* Employees engaging in suspicious activities, such as a lavish lifestyle unsupported by their salary.


                            
                            </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="knowledge-sidebar">
                        <div class="adv-img">
                            <img src="{{asset('public/frontend/images/adv.png')}}" class="img-fluid" style="width:100%;">
                        </div>
                        <div class="sidebar-form-wrap">
                            <div class="banner-form">
        						<h3>Maximise Your Returns with <span>Zero Brokerage*</span></h3>
						        <h5>Get started</h5>
        						<form action="{{ route('send_account_enquiry') }}" method="post">
        						    @csrf
        							<div class="row clearfix">
        								<div class="col-lg-12 col-md-12 col-sm-12 left-column">
        									<div class="left-content">
        										<div class="form-group">
        											<input type="text" placeholder="Mobile Number*" name="mobile_no" oninput="validate_mobile_number(this);" required>
        										</div>
        										<!--<div class="form-group">
        											<input type="text" name="code" placeholder="Referral Code (Optional)" required="" aria-required="true">
        										</div>-->
        									</div>
        								</div>
        							</div>
        							<!--<div class="check-box">-->
        							<!--	<input class="check" type="checkbox" id="checkbox1" checked>-->
        							<!--	<label for="checkbox1">By proceeding, you agree to all <a href="{{ route('pricing') }}" target="_blank">T&C*</a></label>-->
        							<!--</div>-->
        							<div class="message-btn">
        								<button type="submit" class="theme-btn btn-three" name="submit-form"><span>Open An Account</span></button>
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
        .custom-bullet 
        {
            list-style-type: none;
        }
        
        .custom-bullet::before 
        {
            content: "•";
            color: #116A9A;
            margin-right: 5px;
        }
    </style>
@endsection