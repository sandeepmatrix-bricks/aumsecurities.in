@extends('layouts.app')
@section('title', 'Client Acceptance Policy – Account Opening Guidelines | AUM Securities')

@section('meta_description', 'Read AUM Securities’ Client Acceptance Policy outlining eligibility, documentation, and compliance criteria for secure and transparent account onboarding.')

@section('meta')
    <meta name="description" content="Read AUM Securities’ Client Acceptance Policy outlining eligibility, documentation, and compliance criteria for secure and transparent account onboarding.">
@endsection
@section('content')
    <section class="breadcrumb-wrap">
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h2 class="breadcrumb-text">
                        Client Acceptance Policy
                    </h2>
                </div>
                <div class="col-sm-6">
                    <div class="breadcrumb-list">
                        <ul>
                            <li><a href="{{ route('/') }}">Home</a></li>
                            <li><a>Client Acceptance Policy</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <h1 style="margin-top:30px; margin-left:80px;">Client Acceptance/Onboarding Policy</h1>
    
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
                            
                    		Policy Statement: At AUM SECURITIES PVT. LTD , we are committed to establishing and maintaining positive, ethical, and mutually beneficial relationships with our customers. Our customer acceptance policy is designed to ensure that we serve our customers effectively while adhering to legal and ethical standards. This policy covers the following key principles:
Scope of Policy: Customer Acceptance Policy is meant to outline the criteria for accepting new Clients and stipulates the Client categorization criteria which shall be adhered to by the Company and especially by the employees who are involved in the Client Account Opening process.
Know Your Customer Standards: Our KYC policy incorporates the following four elements:
■ Customer Acceptance Policy (CAP)
■ Customer Identification Procedures (CIP)
■ Monitoring of Transactions
■ Risk Management

1. General Principles of the Customer Acceptance Policy
The General Principles of the Client Acceptance Policy are formed keeping in mind the following points before accepting the KYC form of a probable client are as follows:
1.1.1The Company shall not conduct transactions in anonymous or fictitious names.
2.1.2The Company shall classify Clients into various risk categories and based on the risk perception decide on the acceptance criteria for each category of Client.
3.1.3Where the Client is a new Client, an account can be activated only after the relevant due diligence and identification measures and procedures have been conducted, according to the principles and procedures set forth in the AML (Anti Money Laundering) Guideline
4.1.4All documents and data required to be obtained pursuant to the Company’s Client Acceptance Policy must be collected before accepting a new client.
5.1.5No client shall be accepted in a fictitious / benami name or on an anonymous basis.
2. Criteria for accepting new clients (Based on risk)
2.1 This Section describes the criteria for accepting new Clients based on their risk Categorization.
Low Risk Clients	Medium Risk Clients	High Risk Clients
The Company shall accept Clients who are categorized as low risk Clients if the general principles set forth in this CAP are implemented.	The Company shall accept Clients who are categorized as (normal) Medium risk Clients if the general principles set forth hereinafter are implemented.	The Company shall accept Clients who are categorized as high-risk Clients if the general principles set forth hereinafter are implemented. Moreover, the Company shall apply the Enhanced Client Identification and Due Diligence measures for high risk Clients as applicable.
3. Low Risk Clients:
1.3.1The following types of Clients can be classified as low risk Clients with respect to the Money laundering and terrorist financing risks, which the Company may face:
2.3.2Non-PEP clients.
3.3.3Clients other than Hi-net worth clients.
4.3.4Entities whose identities and sources of wealth can be easily identified.
5.3.5Entities whose accounts by and large conform to the known profile
6.3.6Clients not on any sanctions list(s).
7.3.7Clients who are resident in India.
The illustrative examples of low risk customers could be salaried employees whose salary structures are well defined, people belonging to lower economic strata of the society whose accounts show small balances and low turnover, Religious trust/endowment board registered as such with any government authority, educational trust having a standing of not less than 10 years and good reputation in the locality where it is situated, Government Departments and Government owned companies, regulators and statutory bodies, and such other entities of irrefutable reputation the documentation for establishing identification include certified true copies of Memorandum and Articles of Association and Certificate of Incorporation. However, identification of the authorised signatory shall be on the lines of low risk individual customers. In such cases, only the basic requirements of verifying the identity and location of the customer shall be met.
4. Medium Risk Clients:
1.4.1The following types of Clients can be classified as (normal) Medium risk Clients with respect to the money laundering and terrorist financing risks, which the Company may face. Customers that are likely to pose a higher than average risk to the broker may be categorized as medium or high risk depending on customer’s background, nature and location of activity, country of origin, sources of funds and his client profile etc; such as:
2.4.2Any client who does not fall under the “low risk Clients” or “High risk Clients” categories set forth herein.
3.4.3Persons in business/industry or trading activity where the area of his residence or place of
4.business has a scope or history of unlawful trading/business activity.
5.4.4Where the client profile of the person/s opening the account, according to the perception of the branch is uncertain and/or doubtful/dubious.
5. High Risk Clients
1.5.1The dealers may apply enhanced due diligence measures based on the risk assessment, thereby requiring intensive ‘due diligence’ for higher risk customers, especially those for whom the sources of funds are not clear.
2.5.2The following types of Clients can be classified as high-risk Clients with respect to the money laundering and terrorist financing risks, which the Company may face:
a.5.2.1Non Resident Clients.
b.5.2.2High Net worth Individuals.
c.5.2.3Trusts, charities, NGOs and organizations receiving donation.
d.5.2.4Companies having close family shareholding or beneficial ownership.
e.5.2.5Firms with ‘sleeping partners’.
f.5.2.6Politically Exposed Persons (PEPs) of foreign origin.
g.5.2.7Non-face to face customers.
h.5.2.8Those with dubious reputation as per public information available etc.
i.5.2.9Any other Client determined by the Company itself to be classified as such.
j.5.2.10Clients who have defaulted in the past.
k.5.2.11Clients who have a suspicious background.
l.5.2.12Clients in high risk countries.
6. Unacceptable Clients
1.6.1The following list predetermines the types of Clients who are not acceptable for establishing a Business Relationship with the Company.
2.6.2Clients who fail or refuse to submit, the requisite data and information for the verification of their identity and the creation of their economic profile, without adequate justification.
3.6.3The Company shall not conduct transactions in cases where the identity of the client matches with any person with known criminal background or with banned entities such as individual terrorists or terrorist organization’s etc. whose name appear in the lists/s published from time to time.
4.6.4Any other Clients that their nature of business entail a higher risk of money laundering or terrorist financing.
5.6.5Any other Clients that their nature entail a higher risk of money laundering or terrorist financing.
6.6.6Clients from countries that is considered inadequately the FATF and its rules & Regulations.
7.6.7Any other Client determined by the Company itself to be classified as such.
8.6.8SEBI, Exchange (s), Depository (s), and other verifiable Public data of Appropriate authority of Debarred Client list, Such client shall not allowing opening an account with us.
7. Transactions by Politically Exposed Persons (PEPs)
1.7.1PEPs or Politically Exposed Persons are individuals who are or have been entrusted with prominent public functions in India or a foreign country e.g. Heads of States or of Governments, Senior Politicians / Government  / Judicial, important political officials etc.
2.7.2Before accepting PEP as a customer, the Company will identify him/her and confirm the sources of funds.
3.7.3The decision to continue business relations with PEPs would be taken at Board level.
8. CSC – Clients of Special category
1.8.1Such clients include the following :
2.
a.8.1.1Non-resident clients
b.8.1.2High net worth clients
c.8.1.3Trust, Charities, NGOs and organizations receiving donations
d.8.1.4Companies having close family shareholdings or beneficial ownership
e.8.1.5Politically exposed persons (PEP) of foreign origin
f.8.1.6Current / Former Head of State, Current or Former Senior High profile politicians and connected persons (immediate family, Close advisors and companies in which such individuals have interest or significant influence)
g.8.1.7Companies offering foreign exchange.
h.8.1.8Clients in high risk countries (where existence / effectiveness of money laundering controls is suspect, where there is unusual banking secrecy, Countries active in narcotics production, Countries where corruption (as per transparency International Corruption Perception Index) is highly prevalent, Countries against which government sanctions are applied, Countries reputed to be any of the following – Havens / sponsors of international terrorism, offshore financial centers, tax havens, countries where fraud is highly prevalent.
i.8.1.9  Non face-to-face clients
j.8.1.10Clients with dubious reputation as per public information available etc. The above-mentioned list is only illustrative and we have to exercise independent judgment to ascertain whether new clients should be classified as CSC or not.
The dealers shall collect documents and other information from the customer depending on perceived risk and keeping in mind the requirements of AML Act, 2002 and guidelines issued by RBI from time to time.
The dealers shall close an existing account or shall not open a new account where it is unable to apply appropriate customer due diligence measures i.e., branch is unable to verify the identity and/or obtain documents required as per the risk categorization due to non-cooperation of the customer or non-reliability of data / information furnished to the branch.
The dealers shall, however, ensure that these measures do not lead to the harassment of the customer. However, in case the account is required to be closed on this ground, the dealers shall do so only after permission of Senior Official of their concerned Offices is obtained. Further, the customer should be given a prior notice of at least 20 days wherein reasons for closure of his account should also be mentioned.
The dealers shall make necessary checks before opening a new account so as to ensure that the identity of the customer does not match with any person with known criminal background or with banned entities such as individual terrorists or terrorist organizations etc. RBI has been circulating lists of terrorist entities notified by the Government of India so that brokers exercise caution against any transaction detected with such entities. The dealers shall invariably consult such lists to ensure that prospective person/s or organizations desirous to establish relationship with the broker are not in any way involved in any unlawful activity and that they do not appear in such lists.
The dealers shall prepare a profile for each new customer based on risk categorization. The broker has devised a revised Composite Account Opening Form for recording and maintaining the profile of each new customer. Revised form is separate for Individuals, Partnership Firms, Corporate and other legal entities, etc. The nature and extent of due diligence shall depend on the risk perceived by the dealer. The dealers should continue to follow strictly the instructions issued by the broker regarding secrecy of customer information. The dealers should bear in mind that the adoption of customer acceptance policy and its implementation does not become too restrictive and should not result in denial of brokering services to general public, especially to those, who are financially or socially disadvantaged.
9. Client Application due diligence and identification procedures
1.9.1The Company shall duly apply Client identification procedures and Client due diligence measures in the following instances:
2.
a.9.1.1When establishing a Business Relationship.
b.9.1.2When there is a suspicion of money laundering or terrorist financing, regardless of the amount of the transaction.
c.9.1.3When there are doubts about the veracity or adequacy of previously Client identification data.
10. Customer Identification Procedure (CIP)
1.10.1The Company’s customers need to be verified in line with Customer identification means identifying the customer and verifying his/her identity by using reliable, independent source documents, data or information. Sufficient information needs to be obtained to the satisfaction, which is necessary to establish, the identity of each new customer, whether regular or occasional, and the purpose of the intended nature of relationship.
2.10.2While opening the account of the customer or during periodic updating, the Company shall seek ‘mandatory’ information required for KYC purpose, which the customer is obliged to give.
3.
4.10.3The following table will be referred for customer identification and verification procedure:
5.
Client Category	Proof of identity	Proof of Address	Others
Individual	1. Pan card	1. Copy of bank Statement etc.	1. N.A
Company	1.Pan card
2.Certificate of Incorporation
3. Memorandum & Articles
4. Board Resolution	1.. As Above	1. Proof of Identity of
Directors/others
authorized to trade
Partnership Firm	1. Pan Card
2. Registration certificate
3. partnership deed	1.. As Above	1. Proof of Identity of
partners/others authorized
to trade
Trust	1. Pan Card
2. Registration certificate
3. Trust deed	1.. As Above	1. Proof of Identity of
trustees/others authorized
to trade
AOP/BOI	1 Pan Card
2. Resolution of Management
3. Certificate of legal Existence	1.. As Above	1 Proof of Identity of
persons/others authorized
to trade
Notes:
All Pan cards data to be verified from Income Tax sites before the account is opened. If a potential customer refuses to provide the above details or wilfully provides misleading details, then our firm has right to refuse their account opening request.
Client records will be maintained for 10 years after closure of Trading / Demat account of any client Reluctance on the part of the client to provide necessary information or cooperate in verification process could generate a red flag for the member for additional monitoring.
11. Monitoring & Reporting of Suspicious Transactions:
1.11.1On-going monitoring of accounts is an essential element of an effective Anti Money Laundering framework. Such monitoring should result in identification and detection of apparently abnormal transactions, based on laid down parameters. Members should devise and generate necessary reports/alerts based on their client’s profile, nature of business, trading pattern of clients for identifying and detecting such transactions. These reports/alerts should be analysed to establish suspicion or otherwise for the purpose of reporting such transactions .On-going monitoring is an essential element of effective KYC procedures. Risk can be effectively controlled and reduced after understanding the normal and reasonable activity of the customer vis-a-vis transactions that fall outside the regular pattern of activity. However, the extent of monitoring shall depend on the risk sensitivity of the account.
On-going due diligence with respect to the business relationship with every client shall be exercised and the transactions shall be examined closely to ensure that they are consistent with their knowledge of the client, his business and risk profile and where necessary, the source of funds On-going monitoring is an essential element of effective KYC procedures. Risk can be effectively controlled and reduced after understanding the normal and reasonable activity of the customer vis- a-vis transactions that fall outside the regular pattern of activity. However, the extent of monitoring shall depend on the risk sensitivity of the account. On-going due diligence with respect to the business relationship with every client shall be exercised and the transactions shall be examined closely to ensure that they are consistent with their knowledge of the client, his business and risk profile and where necessary, the source of funds.
12. A list of circumstances, which may be in the nature of suspicious transactions, is given below. This list is only
1.12.1Illustrative and whether a particular transaction is suspicious or not will depend upon the Background, details of the transactions and other facts and circumstances:
2.
i.Clients whose identity verification seems difficult or clients appear not to cooperate.
ii.Substantial increase in activity without any apparent cause.
iii.Large number of accounts having common parameters such as common partners / directors / promoters / address / email Address / telephone numbers / introducers or authorized signatories.
iv.Transactions with no apparent economic or business rationale.
v.Sudden activity in dormant accounts.
vi.Source of funds are doubtful or inconsistency in payment pattern.
vii.Unusual and large cash deposits made by an individual or business.
viii.Transfer of investment proceeds to apparently unrelated third parties.
ix.Multiple transactions of value just below the threshold limit specified in PMLA so as to avoid possible reporting.
x.Unusual transactions by CSCs and businesses undertaken by shell corporations, offshore banks /financial services businesses reported to be in the nature of export-import of small items.
xi.Asset management services for clients where the source of the funds is not clear or not in keeping with clients apparent standing /business activity.
xii.Clients in high-risk jurisdictions or clients introduced by banks or affiliates or other clients based in high risk jurisdictions.
xiii.Clients transferring large sums of money to or from overseas locations with instructions for payment in cash.
xiv.Purchases made on own account transferred to a third party through off market transactions through DP Accounts.
xv.Suspicious off market transactions.
xvi.Large deals at prices away from the market.
xvii.Accounts used as ‘pass through’. Where no transfer of ownership of securities or trading is occurring in the account and the account is being used only for funds transfers/layering purposes.
xviii.Non respond of Notice (with in stipulated time) which conveyed by us particular of Suspicious activity observed during the transactions.
xix.Trading activity in accounts of high risk clients based on their profile, business pattern and industry segment.
xx.None provide of satisfactory answer or adequate explanation which could lead to a suspicious. In such circumstances, Principal Officer may consider making a suspicious activity report.
3.12.2Illustrative and whether a particular transaction is suspicious or not will depend upon the Background, details of the transactions and other facts and circumstances:
4.
■ Suspicious criminal background of the client.
■ Multiple accounts having common account holder or introducer or authorized signatory with no rationale.
■ Unusual activity in dormant accounts or in aberration to past activities.
■ Source of funds are doubtful.
■ Appears to be case of insider trading.
■ Suspicious off-market transactions.
■ Value of transaction being inconsistent to client’s financial standing.
13. Reporting of Suspicious Transactions to FIU IND
1.13.1The Company undertakes to report any Suspicious Activities in line with the requirements of the Financial Intelligence Centre (FIC).Information to be reported concerning property associated with terrorist and related activities. Processes for alert generation, examination and reporting should include:
2.
a.13.1.1Audit trail for all alerts generated till they are reported to FIU / closed.
b.13.1.2Clear enunciation of responsibilities at each stage of process from generation,examination, recording and reporting.
c.13.1.3Escalation through the organization to the principal officer designated for PMLA.
d.13.1.4Confidentiality of STRs filed.
e.13.1.5Retention of records.
f.13.1.6Reporting of Suspicious Transactions.
g.13.1.7Cash threshold reporting.
h.13.1.8All cash transaction requiring reporting will be done in CTR format and in the manner and at intervals prescribed by FIU IND. We will make a note of all transactions that have not been explained to the satisfaction of our principal officer and thereafter report the same to FIU IND. Wherever we have reason to suspect any criminal activity, illegal activity, activity involving evasion of PMLA regulations and unlawful business activity, then the same would be tracked and reported promptly. As and when any suspicious transactions or any transaction whether within the permissible regulation limits but constituting an anomaly would be tracked and reported to FIU/BSE/SEBI/CDSL or concerned regulatory bodies. For CDSL-“BLNG_FIU” file should be monitored for abnormal DP transactions on fortnightly basis or as and when received from CDSL. Any aberrations should be noted. Possibility of fraudulent or suspicious trades should be traced, inquired for and then reported to the concerned authority.
i.13.1.9In terms of the PML Rules, intermediaries are required to report information relating to cash and suspicious transactions to the Director, Financial Intelligence Unit-India (FIU-IND) at the following address:
Director, FIU-IND,
Financial Intelligence Unit – India
6th Floor, Tower-2, Jeevan Bharati Building,
Connaught Place, New Delhi-110001, INDIA
Website : https://fiuindia.gov.in
Intermediaries shall carefully go through all the reporting requirements and formats enclosed with this circular. These requirements and formats are divided into two parts- Manual Formats and Electronic Formats. Details of these formats are given in the documents (Cash Transaction Report- version 2.0 and Suspicious Transactions Report version 2.0) which are also enclosed with this circular. These documents contain detailed directives on the compilation and manner / procedure of submission of the manual / electronic reports to FIU-IND. The related hardware and technical requirement for preparing reports in manual / electronic format, the related data files and data structures thereof are also detailed in these documents. Intermediaries, which are not in a position to immediately file electronic reports, may file manual reports with FIU-IND as per the formats prescribed. While detailed instructions for filing all types of reports are given in the instructions part of the related formats, intermediaries shall adhere to the following:
The Cash Transaction Report (CTR) (wherever applicable) for each month shall be submitted to FIU-IND by 15th of the succeeding month. The Suspicious Transaction Report (STR) shall be submitted within 7th days of arriving at a conclusion that any transaction, whether cash or non-cash, or a series of transactions integrally connected are of suspicious nature. The Principal Officer shall record his reasons for treating any transaction or a series of transactions as suspicious. It shall be ensured that there is no undue delay in arriving at such a conclusion. The Principal Officer will be responsible for timely submission of CTR and STR to FIU-IND; Utmost confidentiality shall be maintained in filing of CTR and STR to FIU-IND. The reports may be transmitted by speed/registered post/fax at the notified address. No nil reporting needs to be made to FIU-IND in case there are no cash / suspicious transactions to be reported.
Intermediaries shall not put any restrictions on operations in the accounts where an STR has been made. Intermediaries and their directors, officers and employees (permanent and temporary) shall be prohibited from disclosing (“tipping off”) the fact that a STR or related information is being reported or provided to the FIU-IND. This prohibition on tipping off extends not only to the filing of the STR and/or related information but even before, during and after the submission of an STR. Thus, it shall be ensured that there is no tipping off to the client at any level. It is clarified that the registered intermediaries, irrespective of the amount of transaction and / or the threshold limit envisaged for predicate offences specified in part B of Schedule of PMLA, 2002, shall file STR if they have reasonable grounds to believe that the transactions involve proceeds of crime.
14. AML Record keeping
1.14.1STR Maintenance and confidentiality:
Confidentiality of STRs and other supporting documents will be maintained. Only law enforcement or regulatory authorities need be informed about it. Any request for STR information would not be entertained and request will be informed to FIU IND immediately. Separate filing for STRs will be maintained. Principal Officer will handle all requests related to it.
2.14.2Responsibility for AML records and SAR filing
Principal Officer will be in charge of record keeping of STRs.
3.14.3Records required
As part of our AML program, our firm will create and maintain STRs and CTRs and other relevant documentation about customer identity / verification. Such records will be maintained for at least ten years.
15. Record maintenance: Record keeping / Retention of records / Freezing of Records
1.15.1The principal officer should maintain such records that are sufficient to permit reconstruction of individual transactions (including the amounts and types of currencies involved, if any) so as to provide, if necessary, evidence for prosecution of criminal behaviour. Should there be any suspected drug related or other laundered money or terrorist property, the competent investigating authorities would need to trace through the audit trail for reconstructing a financial profile of the suspect account.
2.15.2To enable this reconstruction, registered intermediaries should retain the following information for the accounts of their customers in order to maintain a satisfactory audit trail:
a.the beneficial owner of the account.
b.the volume of the funds flowing through the account.
c.And for selected transactions:
■ The origin of the funds.
■ The form in which the funds were offered or withdrawn, e.g. cash, cheques, etc.
■ The identity of the person undertaking the transaction.
■ The destination of the funds.
■ The form of instruction and authority.
3.15.3Registered Intermediaries should ensure that all customer and transaction records and information are available on a timely basis to the competent investigating authorities. Where appropriate, they should consider retaining certain records, e.g. customer identification, account files, and business correspondence, for periods which may exceed that required under the SEBI Act, Rules and Regulations framed there-under PMLA 2002, other relevant legislations, Rules and Regulations or Exchange bye-laws or circulars.
4.15.4More specifically, all the intermediaries shall put in place a system of maintaining proper record of transactions prescribed under Rule 3, notified under the Prevention of Money Laundering Act (PMLA), 2002 as mentioned below:
i.All cash transactions of the value of more than rupees ten lakh or its equivalent in foreign currency.
ii.All series of cash transactions integrally connected to each other, which have been valued below rupees ten lakh or its equivalent in foreign currency where such series of transactions have taken place within a month and the aggregate value of such transactions exceeds rupees ten lakh.
iii. All cash transactions where forged or counterfeit currency notes or bank notes have been used as genuine and where any forgery of a valuable security has taken place.
iv.All suspicious transactions whether or not made in cash and by way of as mentioned in the Rules.
5.15.5Intermediaries are required to maintain and preserve the following information in respect of transactions referred to in Rule 3 of PMLA Rules:
i.The nature of the transactions.
ii.The amount of the transaction and the currency in which it denominated.
iii.The date on which the transaction was conducted.
iv.The parties to the transaction.
6.15.6Retention of Records Intermediaries should take appropriate steps to evolve an internal mechanism for proper maintenance and preservation of such records and information in a manner that allows easy and quick retrieval of data as and when requested by the competent authorities. Further, the records mentioned in Rule 3 of PMLA Rules have to be maintained and preserved for a period of ten years from the date of cessation of the transactions between the client and intermediary.
7.15.7As stated in para 5.5, intermediaries are required to formulate and implement the client identification program containing the requirements as laid down in Rule 9 and such other additional requirements that it considers appropriate. The records of the identity of clients have to be maintained and preserved for a period of ten years from the date of cessation of the transactions between the client and intermediary.
8.15.8Thus the following document retention terms should be observed:
a.All necessary records on transactions, both domestic and international, should be maintained at least for the minimum period prescribed under the relevant Act (PMLA, 2002 as well SEBI Act, 1992) and other legislations, Regulations or exchange bye-laws or circulars.
b.Records on customer identification (e.g. copies or records of official identification documents like passports, identity cards, driving licenses or similar documents), account files and business correspondence should also be kept for the same period.
9.15.9In situations where the records relate to on-going investigations or transactions which have been the subject of a suspicious transaction reporting, they should be retained until it is confirmed that the case has been closed.
16. On-going training to Employees:
16.1 Principal Officer would be responsible to impart necessary training to employees. Employees will be sensitized of the requirements under PMLA and the procedures laid down by the member.
16.2 Principal Officer will be ensured that all the operating and management staff fully understands their responsibilities under PMLA for strict adherence to customer due diligence requirements from establishment of new accounts to transaction monitoring and reporting suspicious transactions to the FIU.
16.2 Principal Officer will be ensured that all the operating and management staff fully understands their responsibilities under PMLA for strict adherence to customer due diligence requirements from establishment of new accounts to transaction monitoring and reporting suspicious transactions to the FIU.
16.4 Training may include written materials like pamphlets, audio/video CD, in-person lectures and professional seminars. Employees of the compliance department should be asked to attend BSE / NSE / CDSL Compliance training program.
17. Reliance on third party for carrying out Client Due Diligence (CDD)
17.1 Registered intermediaries may rely on a third party for the purpose of
a.Identification and verification of the identity of a client and
b.Determination of whether the client is acting on behalf of a beneficial owner, identification of the beneficial owner and verification of the identity of the beneficial owner. Such third party shall be regulated, supervised or monitored for, and have measures in place for compliance with CDD and record-keeping requirements in line with the obligations under the PML Act. Such reliance shall be subject to the conditions that are specified in Rule 9 (2) of the PML Rules and shall be in accordance with the regulations and circulars/ guidelines issued by SEBI from time to time. Further, it is clarified that the registered intermediary shall be ultimately responsible for CDD and undertaking enhanced due diligence measures, as applicable. Regular review of CDD to be undertaken annually or as and when any important notification/s is/are issued by the authorities.
18. E-KYC Authentication facility under section 11A of the Prevention of Money Laundering Act, 2002 by Entities in the securities market for Resident Investors
18.1 Circular # SEBI/HO/MIRSD/DOP/CIR/P/2019/123 November 05, 2019
18.2 Entities in the securities market, as may be notified by the Central Government, shall be allowed to undertake Aadhaar Authentication under section 11A of the PMLA. SEBI Registered intermediaries for reasons such as online on-boarding of clients, customer convenience, increased efficiency and reduced time for client on-boarding would prefer to use Aadhaar based e-KYC facility to complete the KYC of the client.
18.1 Circular # SEBI/HO/MIRSD/DOP/CIR/P/2019/123 November 05, 2019
18.3 These entities would be registered with UIDAI as KYC user agency (“KUA”) and shall allow all the SEBI registered intermediaries / mutual fund distributors to undertake Aadhaar Authentication of their clients for the purpose of KYC through them. For detailed procedure SEBI Circular # SEBI/HO/MIRSD/DOP/CIR/P/2019/123 November 05, 2019, should be referred.
19. Policy to share KYC Information as permitted by Law 
SEBI CIR/ IMD/ FIIC/ 11/ 2014- June 16, 2014, Process to be followed by DDPs to share the relevant KYC documents of FPIs with the banks and record of transfer of documents.
19.1 In the light of the above circular, it has been decided as follows:
a.DDPs are advised to share the relevant KYC documents with the banks concerned based on written authorization from the FPIs.
b.Accordingly, a set of hard copies of the relevant KYC documents furnished by the FPIs to DDPs may be transferred to the concerned bank through their authorised representative.
c.While transferring such documents, DDPs shall certify that the documents have been duly verified with the original or notarized documents have been obtained, where applicable. In this regard, a proper record of transfer of documents, both at the level of the DDP as well as at the bank, under signatures of the officials of the transferor and transferee entities, may be kept.
20. Compliance:
Company will comply with all relevant laws and regulations governing customer on boarding, including anti-money laundering (AML) and know-your-customer (KYC) requirements.
We are committed to strict compliance with Client Acceptance Policy. This Includes all outlined guidelines, rules, and regulations. We will regularly review and update our procedures to ensure on going adherence. Non-Compliance may result in appropriate actions, as specified in the policy.
Review and Updates: We will regularly review and update our customer acceptance policy to adapt to changing regulatory environments and emerging risks.
By adhering to this policy, SPREAD X aims to protect our business, our customers, and our reputation while fostering trust and transparency in all our interactions.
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