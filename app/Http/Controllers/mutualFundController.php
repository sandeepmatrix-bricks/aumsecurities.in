<?php

    
    namespace App\Http\Controllers;
    use Session;
    use Illuminate\Http\Request;
    use Illuminate\Support\Str;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Hash;
    use App\Mail\RegisterDetailsMail;
    use App\Mail\SendOTP;
    use Illuminate\Support\Facades\Mail;
    use Illuminate\Support\Facades\Log;

    use DB;
    use DateTime;
    use App\Mail\AccountEnquiry;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\URL;
    use GuzzleHttp\Client;
    use Illuminate\Pagination\LengthAwarePaginator;
    use Illuminate\Support\Collection;
    
    class mutualFundController extends Controller
    {
        //  Home
         public function wealth_builder_fund()
        {
            return view('mutual-funds.wealth-builder-fund');
        }
         public function sub_bond_fund()
        {
            return view('mutual-funds.sub-bond-fund');
        }
        public function mutual_funds_holidays()
        {
            return view('mutual-funds.mutual-funds-holidays');
        }
        
        public function mutual_fund_register()
        {
            return view('mutual-funds.mutual-fund-register');
        }


  

        //  About Us
        public function about_us()
        {
            return view('about-us');
        }


        //  Mutual Funds
        public function mutual_fund()
        {
            return view('mutual-funds');
        }


        //  annual return
        public function mutual_funds_annual_returns()
        {
            return view('mutual-funds.mutual-fund-annual-return');
        }
        //  about-aum securities-mutual-fund
        public function mutual_fund_about_aum_securities()
        {
            return view('mutual-funds.mutual-fund-about-aum-securities');
        }
        //  about-aum securities-mutual-fund
        public function faq_mutual_fund()
        {
            return view('mutual-funds.faq-mutual-fund');
        }
        //  about-aum securities-mutual-fund
        public function faq_mutual_fund_kyc()
        {
            return view('mutual-funds.faq-mutual-fund-kyc');
        }
        public function faq_mutual_fund_enrollment()
        {
            return view('mutual-funds.faq-mutual-fund-enrollment');
        }
        public function faq_mutual_fund_account_opening()
        {
            return view('mutual-funds.faq-mutual-fund-account-opening');
        }
        public function faq_mutual_fund_payments()
        {
            return view('mutual-funds.faq-mutual-fund-payments');
        }
        public function faq_mutual_fund_general()
        {
            return view('mutual-funds.faq-mutual-fund-general');
        }

        //  fund_industry_profile
public function fund_industry_profile(Request $request)
{    
    $page = $request->input('page', 1);
    $pageSize = 10;
    $offset = ($page - 1) * $pageSize;

    try {
        $client = new Client([
            'timeout' => 120, // Increase timeout to 120 seconds
            'connect_timeout' => 30, // Increase connection timeout to 30 seconds
        ]);

        $response = $client->get("https://mf.accordwebservices.com/MF/GetMFSynopsis?", [
            'query' => [
                'PageNo' => $page,
                'PageSize' => $pageSize,
                'SortExpression' => '',
                'SortDirection' => '',
                'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
        ]);

        $result = json_decode($response->getBody(), true);

        $data = isset($result['Table']) && is_array($result['Table'])? $result['Table'] : [];

        // Calculate total items and pages based on fetched data
        $totalItems = count($data);
        $totalPages = ceil($totalItems / $pageSize);

        if ($request->ajax()) {
            // If AJAX request, return JSON response
            return response()->json([
                'data' => $data,
                'totalPages' => $totalPages,
            ]);
        }

    } catch (RequestException $e) {
        Log::error('RequestException: ' . $e->getMessage());
        $data = [];
        $totalPages = 0;
    } catch (\Exception $e) {
        Log::error('Exception: ' . $e->getMessage());
        $data = [];
        $totalPages = 0;
    }

    return view('mutual-funds.fund-industry-profile', compact('data', 'page', 'totalPages'));
}
        
        public function mutual_fund_news(Request $request)
        {
            $page = $request->input('page', 1);
            $pageSize = 10;
            $offset = ($page - 1) * $pageSize;
    
            try {
                $client = new Client();
                $response = $client->get("https://news.accordwebservices.com/News/GetNewsSection", [
                    'query' => [
                        'Top' => '',
                        'PageNo' => $page,
                        'PageSize' => $pageSize,
                        'SecId' => '2',
                        'SubSecId' => '3',
                        'NewsID' => '',
                        'FromDate' => '',
                        'ToDate' => '',
                        'Fincode' => '',
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
    
                $result = json_decode($response->getBody(), true);
    
                $data = isset($result['Table']) && is_array($result['Table'])? $result['Table'] : [];
    
                // Calculate total items and pages based on fetched data
                $totalItems = count($data);
                $totalPages = ceil($totalItems / $pageSize);
    
                if ($request->ajax()) {
                    // If AJAX request, return JSON response
                    return response()->json([
                        'data' => $data,
                        'totalPages' => $totalPages,
                    ]);
                }
    
            } catch (\Exception $e) {
                $data = [];
                $totalPages = 0;
            }
    
            // For regular requests, return the view
            return view('mutual-funds.mutual-fund-news', compact('data', 'page', 'totalPages'));
        }
    
        public function mf_scheme_profile()
        {
            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
                'query' => [
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                ]
            ]);
    
            $result = json_decode($response->getBody(), true);

            $funds = isset($result['Table']) && is_array($result['Table']) ? $result['Table'] : [];
    
            return view('mutual-funds.mutual-fund-scheme-profile', compact('funds'));
        }
        
        public function scheme_profile_data(Request $request)
        {
            

            $scheme = $request->input('scheme');
           
            $category = $request->input('category');

            $per_plane = $request->input('per_plane');
            
            if(empty($per_plane))
            {
                $per_plane ="1";
            }

            $client = new Client();
        
            try {
                $response1 = $client->get("https://mf.accordwebservices.com/MF/GetMFSnapShotSummary", [
                    'query' => [
                        'Schemecode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result1 = json_decode($response1->getBody(), true);
                $SnapShot1 = isset($result1['Table']) && is_array($result1['Table']) ? $result1['Table'] : [];
                $SnapShot65 = isset($result1['Table1']) && is_array($result1['Table1']) ? $result1['Table1'] : [];

                
                $response2 = $client->get("https://mf.accordwebservices.com/MF/GetMFNAVDetails", [
                    'query' => [
                        'Schemecode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result2 = json_decode($response2->getBody(), true);
                $SnapShot2 = isset($result2['Table']) && is_array($result2['Table']) ? $result2['Table'] : [];

                $response3 = $client->get("https://mf.accordwebservices.com/MF/ShowSnapshotPerformance", [
                    'query' => [
                        'Schemecode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result3 = json_decode($response3->getBody(), true);
                $SnapShot3 = isset($result3['Table']) && is_array($result3['Table']) ? $result3['Table'] : [];
                $SnapShot4 = isset($result3['Table1']) && is_array($result3['Table1']) ? $result3['Table1'] : [];
                $SnapShot6 = isset($result3['Table2']) && is_array($result3['Table2']) ? $result3['Table2'] : [];
                $SnapShot7 = isset($result3['Table3']) && is_array($result3['Table3']) ? $result3['Table3'] : [];
                

                $response4 = $client->get("https://mf.accordwebservices.com/MF/ShowPortFolioConcentration", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result4 = json_decode($response4->getBody(), true);
                $SnapShot5 = isset($result4['Table4']) && is_array($result4['Table4']) ? $result4['Table4'] : [];
        
                $response5 = $client->get("https://mf.accordwebservices.com/MF/Getportfoliodetails", [
                    'query' => [
                        'schemecode' => $scheme,
                        'Top' => "",
                        'pageno' => "1",
                        'pagesize' => "10",
                        'sortexpression' => "",
                        'sortdirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result5 = json_decode($response5->getBody(), true);
                

                $SnapShot8 = isset($result5['Table7']) && is_array($result5['Table7']) ? $result5['Table7'] : [];
                $SnapShot17 = isset($result5['Table5']) && is_array($result5['Table5']) ? $result5['Table5'] : [];
                $SnapShot18 = isset($result5['Table6']) && is_array($result5['Table6']) ? $result5['Table6'] : [];
                    $divTypes = array_unique(array_column($SnapShot18, 'DIV_TYPE'));

                    // Prepare the unique div types for the Blade template
                    $uniqueDivTypes = [];
                    foreach ($divTypes as $divType) {
                    foreach ($SnapShot18 as $data) {
                    if ($data['DIV_TYPE'] == $divType) {
                    $uniqueDivTypes[] = $data;
                    break; // Break to ensure only one entry per DIV_TYPE
                    }
                    }
                    }

                $SnapShot12 = isset($result5['Table1']) && is_array($result5['Table1']) ? $result5['Table1'] : [];
                $SnapShot14 = isset($result5['Table']) && is_array($result5['Table']) ? $result5['Table'] : [];
        
              
                $response6 = $client->get("https://mf.accordwebservices.com/MF/Getportfoliodetails", [
                    'query' => [
                        'schemecode' => $scheme,
                        'Top' => "",
                        'pageno' => "1",
                        'pagesize' => "10",
                        'sortexpression' => "",
                        'sortdirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result6 = json_decode($response6->getBody(), true);
                

                $SnapShot9 = isset($result5['Table8']) && is_array($result5['Table8']) ? $result5['Table8'] : [];

                $response40 = $client->get("https://mf.accordwebservices.com/MF/GetAMC_Catcode?", [
                    'query' => [
                        'schemecode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result40 = json_decode($response40->getBody(), true);

               
                

                $SnapShot40 = isset($result40['Table']) && is_array($result40['Table']) ? $result40['Table'] : [];

                $fundddd=$SnapShot40[0]['AMC_Code'];

                if(empty($category))
                {  
                    $category=$SnapShot40[0]['classcode'];
                }
                    $response50 = $client->get("https://mf.accordwebservices.com/MF/GetCategory?", [
                        'query' => [
                            'Fund' => $fundddd,
                            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                        ]
                    ]);
                 
                    $result50 = json_decode($response50->getBody(), true);

                    $SnapShot50 = isset($result50['Table']) && is_array($result50['Table']) ? $result50['Table'] : [];

                    if(empty($SnapShot50))
                    {
                        $SnapShot50 ="";
                    }

                    $response51 = $client->get("https://mf.accordwebservices.com/MF/GetScheme?", [
                        'query' => [
                            'Fund' => $fundddd,
                            'Category' => $category,
                            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                        ]
                    ]);
                 
                    $result51 = json_decode($response51->getBody(), true);

                    $SnapShot51 = isset($result51['Table']) && is_array($result51['Table']) ? $result51['Table'] : [];
                

                $response7 = $client->get("https://mf.accordwebservices.com/MF/GetSchemProfile", [
                    'query' => [
                        'CategoryCode' => $category,
                        'OPT_CODE' => "1",
                        'PageNo' => "1",
                        'PageSize' => "100",
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result7 = json_decode($response7->getBody(), true);
        

                $SnapShot10 = isset($result7['Table1']) && is_array($result7['Table1']) ? $result7['Table1'] : [];
                $SnapShot010 = isset($result7['Table']) && is_array($result7['Table']) ? $result7['Table'] : [];
    
                $response8 = $client->get("https://mf.accordwebservices.com/MF/GetRatioDetails", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result8 = json_decode($response8->getBody(), true);

                $response10 = $client->get("https://mf.accordwebservices.com/MF/SHOW_QUANTITATIVE_INDICATORS", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result10 = json_decode($response10->getBody(), true);

                
                $response11 = $client->get("https://mf.accordwebservices.com/MF/GetNFODetails", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result11 = json_decode($response11->getBody(), true);

                
                $response12 = $client->get("https://mf.accordwebservices.com/MF/MF_SHOW_INVESTMENT_PATTERN", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result12 = json_decode($response12->getBody(), true);


                $SnapShot19 = isset($result12['Table']) && is_array($result12['Table']) ? $result12['Table'] : [];
                $SnapShot16 = isset($result11['Table2']) && is_array($result11['Table2']) ? $result11['Table2'] : [];
                $SnapShot20 = isset($result11['Table1']) && is_array($result11['Table1']) ? $result11['Table1'] : [];

                $SnapShot15 = isset($result10['Table']) && is_array($result10['Table']) ? $result10['Table'] : [];


                $SnapShot11 = isset($result8['Table']) && is_array($result8['Table']) ? $result8['Table'] : [];
    
                $response9 = $client->get("https://mf.accordwebservices.com/MF/GetAssetAllocationChart", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $result9 = json_decode($response9->getBody(), true);

                

                $SnapShot13 = isset($result9['Table']) && is_array($result9['Table']) ? $result9['Table'] : [];
                

                // Group $SnapShot13 by Instrument
                $groupedSnapShot13 = [];
                foreach ($SnapShot13 as $data) {
               
                    $instrument = $data['ASECT_TYPE']; // Assuming 'Instrument' is the key to group by
                  
                    // Check if the instrument key exists in $groupedSnapShot13, if not create it
                    if (!isset($groupedSnapShot13[$instrument])) {
                        $groupedSnapShot13[$instrument] = [];
                    }
                
                    // Push data into the respective instrument group
                    $groupedSnapShot13[$instrument][] = $data;
                }

                $graph = $client->get("https://mf.accordwebservices.com/MF/GetAssetAllocationChart", [
                    'query' => [
                        'SchemeCode' => $scheme,
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
             
                $graph_res = json_decode($graph->getBody(), true);

                $graph_result = isset($graph_res['Table']) && is_array($graph_res['Table']) ? $graph_res['Table'] : [];

                
                // Store data in the session
                session([
                    'SnapShot1' => $SnapShot1,
                    'SnapShot2' => $SnapShot2,
                    'SnapShot3' => $SnapShot3,
                    'SnapShot4' => $SnapShot4,
                    'SnapShot5' => $SnapShot5,
                    'SnapShot6' => $SnapShot6,
                    'SnapShot7' => $SnapShot7,
                    'SnapShot8' => $SnapShot8,
                    'SnapShot9' => $SnapShot9,
                    'SnapShot010' => $SnapShot010,
                    'SnapShot10' => $SnapShot10,
                    'SnapShot11' => $SnapShot11,
                    'SnapShot12' => $SnapShot12,
                    'SnapShot13' => $SnapShot13, // Store the original data
                    'SnapShot14' => $SnapShot14, // Store the original data
                    'SnapShot15' => $SnapShot15, // Store the original data
                    'SnapShot16' => $SnapShot16, // Store the original data
                    'SnapShot17' => $SnapShot17, // Store the original data
                    'SnapShot19' => $SnapShot19, // Store the original data
                    'SnapShot20' => $SnapShot20, // Store the original data
                    'uniqueDivTypes' => $uniqueDivTypes, // Store the original data
                    'groupedSnapShot13' => $groupedSnapShot13, // Store the grouped data
                    'SnapShot50' => $SnapShot50, // Store the grouped data
                    'SnapShot65' => $SnapShot65, // Store the grouped data
                    'per_plane' => $per_plane,
                    'graph_result' => $graph_result
                ]);
                
                $responsefun1 = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
                    'query' => [
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $redfun = json_decode($responsefun1->getBody(), true);
                $funds = isset($redfun['Table']) && is_array($redfun['Table']) ? $redfun['Table'] : [];
                return view('mutual-funds.mutual-fund-scheme-profile-detail',compact('funds',
                'SnapShot1',
                'SnapShot2',
                'SnapShot3',
                'SnapShot4',
                'SnapShot5',
                'SnapShot6',
                'SnapShot7',
                'SnapShot8',
                'SnapShot9',
                'SnapShot10',
                'SnapShot11',
                'SnapShot12',
                'SnapShot13',
                'SnapShot14',
                'SnapShot15',
                'SnapShot16',
                'SnapShot17',
                'SnapShot19',
                'SnapShot20',
                'uniqueDivTypes',
                'groupedSnapShot13',
                'per_plane',
                'fundddd',
                'category',
                'SnapShot50',
                'SnapShot51',
                'SnapShot65',
                'scheme',
                'graph_result'
            ));


            } catch (\Exception $e) {

                return redirect()->back();
            }
        }
    

        public function getNavData(Request $request)
        {
            $scheme1 = $request->input('scheme1'); // Retrieve SchemeCode from request
            $period = $request->input('period'); // Retrieve period from request
            $rawType = $request->input('rawType'); // Retrieve rawType from request
        
            try {
                // Initialize Guzzle HTTP client
                $client = new Client();
        
                // Query external API with fetched NAV data
                $nav_ass = $client->get("https://mf.accordwebservices.com/MF/GetMFNAVGraph", [
                    'query' => [
                        'SchemeCode' => $scheme1,
                        'Period' => $period,
                        'ChType' => $rawType,
                        'DateOption' => "", // Add appropriate date option if needed
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                // Decode the response from the API
                $nav_ass_result = json_decode($nav_ass->getBody(), true);
        
                // Extract 'Table' data from API response
                $nav = isset($nav_ass_result['Table']) && is_array($nav_ass_result['Table']) ? $nav_ass_result['Table'] : [];
        
                return response()->json(['nav' => $nav]);
            } catch (RequestException $e) {
                // Log the error or handle it as needed
                return response()->json(['error' => 'API request failed: ' . $e->getMessage()], 500);
            } catch (\Exception $e) {
                // Handle general exceptions
                return response()->json(['error' => 'An error occurred: ' . $e->getMessage()], 500);
            }
        }
        
    
        
        //  daily_nav
        public function daily_nav(Request $request)
        {
            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
                'query' => [
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                ]
            ]);
            $result = json_decode($response->getBody(), true);
            if (isset($result['Table']) && is_array($result['Table'])) {
                $funds = $result['Table'];
            } else {
                $funds = []; // Default to an empty array if the response format is incorrect
            }
            $scheme = "";
            $data = $request->session()->get('data', []); // Retrieve the 'data' session variable
            
            return view('mutual-funds.daily-nav', compact('funds', 'scheme', 'data'));
        }

        //  daily_nav_category_list
        public function daily_nav_categoryList(Request $request)
        {
        $fund = $request->fund;

        $client = new Client();

        try {
        $response = $client->get("https://mf.accordwebservices.com/MF/GetCategory", [
        'query' => [
        'Fund' => $fund,
        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
        ]
        ]);

        $result = json_decode($response->getBody(), true);

        if (isset($result['Table']) && is_array($result['Table'])) {
        $funds = $result['Table'];
        } else {
        $funds = []; // Default to an empty array if the response format is incorrect
        }



        return response()->json(['funds' => $funds]);
        } catch (\Exception $e) {
        // Log the error message
        \Log::error('Error fetching category list: ' . $e->getMessage());

        // Return a meaningful error message to the frontend
        return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
        }
        }
        
        //  daily_nav_SCHEME_list
        public function daily_nav_SchemeList(Request $request)
        {
        $fund = $request->fund;
        $cat = $request->category;

        $client = new Client();

        try {
        $response = $client->get("https://mf.accordwebservices.com/MF/GetScheme", [
        'query' => [
        'Fund' => $fund,
        'Category' => $cat,
        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
        ]
        ]);

        $result = json_decode($response->getBody(), true);

        if (isset($result['Table']) && is_array($result['Table'])) {
        $scheme = $result['Table'];
        } else {
        $scheme = []; // Default to an empty array if the response format is incorrect
        }



        return response()->json(['scheme' => $scheme]);
        } catch (\Exception $e) {
        // Log the error message
        \Log::error('Error fetching category list: ' . $e->getMessage());

        // Return a meaningful error message to the frontend
        return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
        }
        }

        public function daily_nav_data(Request $request)
        {
            $Alphabet = "";
            
            $fund = $request->fund ?: "";
            $cat = $request->category ?: "";
            $scheme = $request->scheme ?: "";
            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetLatestNAV", [
                    'query' => [
                        'Alphabet' => $Alphabet,
                        'Fund' => $fund,
                        'Category' => $cat,
                        'Scheme' => $scheme,
                        'PageNo' => $pageNo,
                        'Pagesize' => $pageSize,
                        'SortExp' => "",
                        'SortDirect' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);

        
                if (isset($result['Table1']) && is_array($result['Table1'])) {
                    $scheme = $result['Table1'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'fund' => $fund,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }


        //  scheme_profile_data
        public function historical_nav_funds()
        {    

            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
            'query' => [
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);
    
            $result = json_decode($response->getBody(), true);
    
            if (isset($result['Table']) && is_array($result['Table'])) {
            $funds = $result['Table'];
            } else {
            $funds = []; // Default to an empty array if the response format is incorrect
            }
        return view('mutual-funds.historical-nav-funds',compact('funds'));
        }

        //  scheme_profile_data
        public function historical_nav_funds_data(Request $request)
        {    
            $Alphabet = "";
            $fund = $request->fund;

            
            $cat = $request->category;
           
            $scheme = $request->scheme;

            $StartDate = $request->start_date;

            $EndDate = $request->end_date;
                  // Set the page number and page size
                  $pageNo = $request->input('PageNo', 1);
                  $pageSize = 10;
              
            $client = new Client();
    
            try {
            $response = $client->get("https://mf.accordwebservices.com/MF/GetHistoricalNAV", [
            'query' => [
            'Alphabet' => $Alphabet,
            'Fund' => $fund,
            'Category' => $cat,
            'Scheme' => $scheme,
            'StartDate' => $StartDate,
            'EndDate' => $EndDate,
            'PageNo' => $pageNo,
            'Pagesize' => $pageSize,
            'SortExp' => "",
            'SortDirect' => "",
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);
    
    
            $result = json_decode($response->getBody(), true);
        
            if (isset($result['Table']) && is_array($result['Table'])) {
                $scheme = $result['Table'];
                $totalRecords = $result['TotalRecords'] ?? count($scheme);
            } else {
                $scheme = [];
                $totalRecords = 0;
            }
    
            $totalPages = ceil($totalRecords / $pageSize);
    
            return response()->json([
                'scheme' => $scheme,
                'totalPages' => $totalPages,
                'currentPage' => $pageNo
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
        }
    }



        //  scheme_profile_data
        public function category_returns()
        {    
            $asset_type = "Equity";

            $options = "1";
               
            $client = new Client();
    
            try {
            $response = $client->get("https://mf.accordwebservices.com/MF/GetCategoryReturns", [
            'query' => [
            'OptionType' => $options,
            'Type' => $asset_type,
            'PageNo' => 1,
            'Pagesize' => 10,
            'SortExpression' => "",
            'SortDirection' => "",
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);
    
            $result = json_decode($response->getBody(), true);
            if (isset($result['Table']) && is_array($result['Table'])) {
            $scheme = $result['Table'];
            } else {
            $scheme = []; // Default to an empty array if the response format is incorrect
            }
    
            return view('mutual-funds.category-returns',compact('scheme'));

    
            } catch (\Exception $e) {
            // Log the error message
            \Log::error('Error fetching category list: ' . $e->getMessage());
    
            // Return a meaningful error message to the frontend
            return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
            }
    
        }

        //  scheme_profile_data
        public function category_returns_data(Request $request)
        {    

              // Set the page number and page size
              $pageNo = $request->input('PageNo', 1);
              $pageSize = 10;
          
                  
            $asset_type = $request->asset_type;

            $options = $request->option;

            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;

            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetCategoryReturns", [
                    'query' => [
                        'OptionType' => $options,
                        'Type' => $asset_type,
                        'PageNo' => $pageNo,
                        'Pagesize' => $pageSize,
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);
        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                    $totalRecords = $result['TotalRecords'] ?? count($scheme);
                } else {
                    $scheme = [];
                    $totalRecords = 0;
                }
        
                $totalPages = ceil($totalRecords / $pageSize);
        
                return response()->json([
                    'scheme' => $scheme,
                    'totalPages' => $totalPages,
                    'currentPage' => $pageNo
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
            }
        }

               
    


        //  dividend_details
        public function dividend_details()
        {     

            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
            'query' => [
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);

            $result = json_decode($response->getBody(), true);

            if (isset($result['Table']) && is_array($result['Table'])) {
            $funds = $result['Table'];
            } else {
            $funds = []; // Default to an empty array if the response format is incorrect
            }

            return view('mutual-funds.mutual-fund-dividend-details',compact('funds'));
        }

        //  dividend_details_data


        public function dividend_details_data(Request $request)
        {
            $FundCode = $request->fund ?? "";
            $category = $request->category ?? "";
            $scheme = $request->scheme ?? "";
            $start_date = $request->start_date ?? "";
            $end_date = $request->end_date ?? "";

            
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetDividendDetails", [
                    'query' => [
                        'FundCode' => $FundCode,
                        'CategoryCode' => $category,
                        'SchemeCode' => $scheme,
                        'StartDate' => $start_date,
                        'EndDate' => $end_date,
                        'PageNo' => $pageNo,
                        'Pagesize' => $pageSize,
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);
        
                if (isset($result['Table1']) && is_array($result['Table1'])) {
                    $scheme = $result['Table1'];
                    $totalRecords = $result['TotalRecords'] ?? count($scheme);
                } else {
                    $scheme = [];
                    $totalRecords = 0;
                }
        
                $totalPages = ceil($totalRecords / $pageSize);
        
                return response()->json([
                    'scheme' => $scheme,
                    'totalPages' => $totalPages,
                    'currentPage' => $pageNo
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
            }
        }
   


     
        //  Mutual Fund Ranking
        public function mutual_fund_ranking()
        {
            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
            'query' => [
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);
    
            $result = json_decode($response->getBody(), true);
    
            if (isset($result['Table']) && is_array($result['Table'])) {
            $funds = $result['Table'];
            } else {
            $funds = []; // Default to an empty array if the response format is incorrect
            }

            return view('mutual-funds.mutual-fund-ranking',compact('funds'));
        }

        //  Mutual Fund Ranking

        public function mutual_fund_ranking_data(Request $request)
        {
            $fund_type = $request->fund_type;
            $fund = $request->fund ?: "";
            $category = $request->category ?: "";
            $return = $request->return;
        
            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/MF_SHOW_FUNDRANKING", [
                    'query' => [
                        'Type' => $fund_type,
                        'AMC' => $fund,
                        'Category' => $category,
                        'Return' => $return,
                        'PageNo' => $pageNo, // Use the requested page number
                        'Pagesize' => $pageSize, // Set the page size
                        'SortExp' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);

        
                if (isset($result['Table1']) && is_array($result['Table1'])) {
                    $scheme = $result['Table1'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'scheme' => $scheme,
                    'fund_type' => $fund_type,
                    'category' => $category,
                    'return' => $return,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        

     
        //  Mutual Fund Ranking
        public function mutual_fund_activity()
        {
            return view('mutual-funds.mutual-fund-activity');
        }
    
        public function mutual_fund_activity_data(Request $request)
        {
            $start_date = $request->start_date;
            $end_date = $request->end_date;
                $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            if (empty($start_date)) {
                $start_date = "";
            }
    
            if (empty($end_date)) {
                $end_date = "";
            }
    
            $client = new Client();
    
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetMFActivity", [
                    'query' => [
                        'StartDate' => $start_date,
                        'EndDate' => $end_date,
                        'PageNo' => $pageNo,
                        'Pagesize' => $pageSize,
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
    
                $result = json_decode($response->getBody(), true);
    
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
    
                return response()->json([
                    'start_date' => $start_date,
                    'end_date' => $end_date,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }


     
        //  Mutual Fund mutual_fund_holdings
        public function mutual_fund_holdings()
        {
            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
            'query' => [
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);
    
            $result = json_decode($response->getBody(), true);
    
            if (isset($result['Table']) && is_array($result['Table'])) {
            $funds = $result['Table'];
            } else {
            $funds = []; // Default to an empty array if the response format is incorrect
            }
    
            $scheme="";

            return view('mutual-funds.mutual-fund-holdings',compact('funds'));
        }
    
        public function mutual_fund_holdings_data(Request $request)
        {
            $fund = $request->fund;
            $category = $request->category;
            $SchemeCode = $request->scheme;
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
            $Top = "";
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetMFTop10", [
                    'query' => [
                        'SchemeCode' => $SchemeCode,
                        'Top' => $Top,
                        'PageNo' => $pageNo,
                        'Pagesize' => $pageSize,
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);
        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                    $totalRecords = $result['TotalRecords'] ?? count($scheme);
                } else {
                    $scheme = [];
                    $totalRecords = 0;
                }
        
                $totalPages = ceil($totalRecords / $pageSize);
        
                return response()->json([
                    'scheme' => $scheme,
                    'totalPages' => $totalPages,
                    'currentPage' => $pageNo
                ]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
            }
        }



          //  whats_in_and_whats_out
          public function whats_in_and_whats_out()
          {     
              $client = new Client();
              $response = $client->get("https://mf.accordwebservices.com/MF/GetFunds", [
              'query' => [
              'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
              ]
              ]);
  
              $result = json_decode($response->getBody(), true);
  
              if (isset($result['Table']) && is_array($result['Table'])) {
              $funds = $result['Table'];
              } else {
              $funds = []; // Default to an empty array if the response format is incorrect
              }
  
              return view('mutual-funds.whats-in-and-whats-out',compact('funds')); 
          }

  
          //  whats_in_and_whats_out
  
          public function whats_in_and_whats_out_data(Request $request)
          {
            $wise = $request->wise;
            $fund = $request->f_wise_fund;
            $s_fund = $request->s_wise_fund;
            $s_category = $request->s_category;
            $s_scheme = $request->scheme;

        
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            if ($wise == "fund_wise") {
                try {
                    $response = $client->get("https://mf.accordwebservices.com/MF/Get_INOUT_HOLDINGS_Fundwise", [
                        'query' => [
                            'FundCode' => $fund,
                            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                        ]
                    ]);
        
                    $result = json_decode($response->getBody(), true);
        
                    if (isset($result['Table0']) && is_array($result['Table0'])) {
                        $data1 = $result['Table0'];
                    } else {
                        $data1 = [];
                    }
        
                    if (isset($result['Table1']) && is_array($result['Table1'])) {
                        $data2 = $result['Table1'];
                    } else {
                        $data2 = [];
                    }
        
                    $totalPages = ceil(count($data1) / $pageSize); // Calculate total pages
        
                    return response()->json([
                        'data1' => $data1,
                        'data2' => $data2,
                        'totalPages' => $totalPages,
                        'currentPage' => $pageNo
                    ]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
                }
            } 
            elseif ($wise == "scheme_wise") {

                
                try {
                    $response = $client->get("https://mf.accordwebservices.com/MF/Get_InOut_Holdings_Schemewise", [
                        'query' => [
                            'SchemeCode' => $s_scheme,
                            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                        ]
                    ]);
        
                    $result = json_decode($response->getBody(), true);

            
                    if (isset($result['Table0']) && is_array($result['Table0'])) {
                        $data1 = $result['Table0'];
                    } else {
                        $data1 = [];
                    }
        
                    if (isset($result['Table1']) && is_array($result['Table1'])) {
                        $data2 = $result['Table1'];
                    } else {
                        $data2 = [];
                    }
        
                    $totalPages = ceil(count($data1) / $pageSize); // Calculate total pages
        
                    return response()->json([
                        'data1' => $data1,
                        'data2' => $data2,
                        'totalPages' => $totalPages,
                        'currentPage' => $pageNo
                    ]);
                } catch (\Exception $e) {
                    return response()->json(['error' => 'Failed to fetch category list. Please try again later.'], 500);
                }
            }
        }


        public function new_mutual_fund_offer()
        {
            return view('mutual-funds.new-mutual-fund-offer');
        }
        

        public function new_mutual_fund_offer_data(Request $request)
        {

        $Selectnfo = $request->Selectnfo ?? "";
        $category = $request->category ?? "";
        $period = $request->period ?? "";

        $pageNo = $request->input('PageNo', 1);
        $pageSize = 10;

        $client = new Client();
        $data1 = [];
        $data2 = [];
        $totalPages = 0;

        try {
        if ($Selectnfo == "existing_nfo" || $Selectnfo == "forthcoming_nfo") {
        $Selectnfo1 = ($Selectnfo == "existing_nfo") ? "ENFO" : "FNFO";
        $response = $client->get("https://mf.accordwebservices.com/MF/GetNewFundOffers", [
        'query' => [
        'FundCode' => "",
        'CatCode' => $category,
        'Option' => $Selectnfo1,
        'PageNo' => $pageNo,
        'Pagesize' => $pageSize,
        'SortExp' => "",
        'SortDirect' => "",
        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
        ]
        ]);
        $result = json_decode($response->getBody(), true);
        if (isset($result['Table']) && is_array($result['Table'])) {
        $data1 = $result['Table'];
        }
        $totalPages = ceil(count($data1) / $pageSize);
        } elseif ($Selectnfo == "latest_fmp_series") {
        $response = $client->get("https://mf.accordwebservices.com/MF/Show_FixedMaturity_Plans", [
        'query' => [
        'Period' => $period,
        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
        ]
        ]);
        $result = json_decode($response->getBody(), true);

        if (isset($result['Table']) && is_array($result['Table'])) {
        $data2 = $result['Table'];
        }

        $totalPages = ceil(count($data2) / $pageSize);
        }

        return response()->json([
        'data1' => $data1,
        'data2' => $data2,
        'totalPages' => $totalPages,
        'currentPage' => $pageNo
        ]);
        } catch (\Exception $e) {
        return response()->json(['error' => 'Failed to fetch data. Please try again later.'], 500);
        }
        }



        public function amc_scheme_profile_detail(Request $request, $amc_code)
        {
            $page = $request->input('page', 1);
            $pageSize = 10;
            $offset = ($page - 1) * $pageSize;
        
            try {
                $client = new Client();
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemDetails?", [
                    'query' => [
                        'Fund' => $amc_code,
                        'PageNo' => $page,
                        'PageSize' => $pageSize,
                        'SortExp' => '',
                        'SortDirec' => '',
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);
        
                $data = isset($result['Table']) && is_array($result['Table']) ? $result['Table'] : [];
                $data2 = isset($result['Table4']) && is_array($result['Table4']) ? $result['Table4'] : [];
                $data3 = isset($result['Table3']) && is_array($result['Table3']) ? $result['Table3'] : [];
                $data4 = isset($result['Table2']) && is_array($result['Table2']) ? $result['Table2'] : [];
        
                $totalItems = count($data);
                $totalPages = ceil($totalItems / $pageSize);
        
                if ($request->ajax()) {
                    return response()->json([
                        'data' => $data,
                        'totalPages' => $totalPages,
                    ]);
                }
            } catch (\Exception $e) {
                $data = [];
                $totalPages = 0;
            }
            
        
            return view('mutual-funds.mf-scheme-detail', compact('data', 'page', 'totalPages','data2','data3','data4'));
        }
        
        
        
        public function nfo_detail($schema_code)
        {

            $client = new Client();
            $response = $client->get("https://mf.accordwebservices.com/MF/GetNFODetails", [
            'query' => [
            'SchemeCode' => $schema_code,
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);

            $result1 = json_decode($response->getBody(), true);

            if (isset($result1['Table']) && is_array($result1['Table'])) {
            $data = $result1['Table'];
            } else {
            $data = []; // Default to an empty array if the response format is incorrect
            }
            $response2 = $client->get("https://mf.accordwebservices.com/MF/MF_SHOW_INVESTMENT_PATTERN", [
            'query' => [
            'SchemeCode' => $schema_code,
            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
            ]
            ]);

            $result2 = json_decode($response2->getBody(), true);

            if (isset($result2['Table']) && is_array($result2['Table'])) {
            $data1 = $result2['Table'];
            } else {
            $data1 = []; // Default to an empty array if the response format is incorrect
            }


            return view('mutual-funds.nfo-details',compact('data','data1'));
        }
        
        public function small_cap_funds()
        {
            return view('mutual-funds.small-cap-funds');
        }
        public function small_cap_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

 // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 33,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        public function large_cap_funds()
        {
            return view('mutual-funds.large-cap-funds');
        }
        
        public function large_cap_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

 // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 31,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        public function mid_cap_funds()
        {
            return view('mutual-funds.mid-cap-funds');
        }
        
        public function mid_cap_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

 // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 32,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        public function value_funds()
        {
            return view('mutual-funds.value-funds');
        }
        
        public function value_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 62,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function tax_saving_funds()
        {
            return view('mutual-funds.tax-saving-funds');
        }
        
        public function tax_saving_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 8,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function corporate_bond_funds()
        {
            return view('mutual-funds.corporate-bond-funds');
        }
        
        public function corporate_bond_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 70,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function dynamic_bond_funds()
        {
            return view('mutual-funds.dynamic-bond-funds');
        }
        
        public function dynamic_bond_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 69,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function multi_cap_funds()
        {
            return view('mutual-funds.multi-cap-funds');
        }
        
        public function multi_cap_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 49,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function flexi_cap_funds()
        {
            return view('mutual-funds.flexi-cap-funds');
        }
        
        public function flexi_cap_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 83,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function aggressive_hybrid_funds()
        {
            return view('mutual-funds.aggressive-hybrid-funds');
        }
        
        public function aggressive_hybrid_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 12,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function arbitrage_funds()
        {
            return view('mutual-funds.arbitrage-funds');
        }
        
        public function arbitrage_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 19,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function balanced_advantage_funds()
        {
            return view('mutual-funds.balanced-advantage-funds');
        }
        
        public function balanced_advantage_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 75,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function balanced_hybrid_funds()
        {
            return view('mutual-funds.balanced-hybrid-funds');
        }
        
        public function balanced_hybrid_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 13,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function conservative_hybrid_funds()
        {
            return view('mutual-funds.conservative-hybrid-funds');
        }
        
        public function conservative_hybrid_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 14,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function dynamic_asset_allocation_funds()
        {
            return view('mutual-funds.dynamic-asset-allocation-funds');
        }
        
        public function dynamic_asset_allocation_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 74,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function equity_savings_funds()
        {
            return view('mutual-funds.equity-savings-funds');
        }
        
        public function equity_savings_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 57,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function multi_asset_allocation_funds()
        {
            return view('mutual-funds.multi-asset-allocation-funds');
        }
        
        public function multi_asset_allocation_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 54,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function auto_sectoral_funds()
        {
            return view('mutual-funds.auto-sectoral-funds');
        }
        
        public function auto_sectoral_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 2,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function bank_and_financial_services_funds()
        {
            return view('mutual-funds.bank-and-financial-services-funds');
        }
        
        public function bank_and_financial_services_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 3,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function consumption_funds()
        {
            return view('mutual-funds.consumption-funds');
        }
        
        public function consumption_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 9,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function energy_and_power_funds()
        {
            return view('mutual-funds.energy-and-power-funds');
        }
        
        public function energy_and_power_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 5,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function infrastructure_funds()
        {
            return view('mutual-funds.infrastructure-funds');
        }
        
        public function infrastructure_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 42,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function pharma_and_health_care_funds()
        {
            return view('mutual-funds.pharma-and-health-care-funds');
        }
        
        public function pharma_and_health_care_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 10,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function service_industry_funds()
        {
            return view('mutual-funds.service-industry-funds');
        }
        
        public function service_industry_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 39,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function technology_funds()
        {
            return view('mutual-funds.technology-funds');
        }
        
        public function technology_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 6,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function global_funds()
        {
            return view('mutual-funds.global-funds');
        }
        
        public function global_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 38,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function mnc_funds()
        {
            return view('mutual-funds.mnc-funds');
        }
        
        public function mnc_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 37,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function other_thematic_funds()
        {
            return view('mutual-funds.other-thematic-funds');
        }
        
        public function other_thematic_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 64,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function nifty_funds()
        {
            return view('mutual-funds.nifty-funds');
        }
        
        public function nifty_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 7,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function nifty_next_fifty_funds()
        {
            return view('mutual-funds.nifty-next-fifty-funds');
        }
        
        public function nifty_next_fifty_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 78,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function sensex_funds()
        {
            return view('mutual-funds.sensex-funds');
        }
        
        public function sensex_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 34,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function other_index_funds()
        {
            return view('mutual-funds.other-index-funds');
        }
        
        public function other_index_selection_data(Request $request)
        {
            $scheme_option = $request->scheme_option;
            
            if(empty($scheme_option))
            {
                $scheme_option="";
            }
           
            $plan_type = $request->plan_type;
            if(empty($plan_type))
            {
                $plan_type="";
            }

            // Set the page number and page size
            $pageNo = $request->input('PageNo', 1);
            $pageSize = 10;
        
            $client = new Client();
        
            try {
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemeDetails_Filter?", [
                    'query' => [
                    'SchemeCode' => "",
                    'AmcCode' => "",
                    'AssetType' => "",
                    'CatCode' => 79,
                    'Risk' => "",
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'SortExp' => "1YRRET",
                    'SortDir' => "Desc",
                    'PageNo' => $pageNo,
                    'PageSize' => $pageSize,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                    ]);
        
                $result = json_decode($response->getBody(), true);


        
                if (isset($result['Table']) && is_array($result['Table'])) {
                    $scheme = $result['Table'];
                } else {
                    $scheme = []; // Default to an empty array if the response format is incorrect
                }
        
                return response()->json([
                    'OptCode' => $scheme_option,
                    'PlanType' => $plan_type,
                    'scheme' => $scheme,
                    'totalPages' => ceil(count($scheme) / $pageSize) // Calculate total pages
                ]);
            } catch (\Exception $e) {
                // Handle the exception as needed
                return response()->json(['error' => 'Error fetching data'], 500);
            }
        }
        
        
        public function thematic_funds()
        {
            return view('mutual-funds.thematic-funds');
        }
        
        public function sectoral_funds()
        {
            return view('mutual-funds.sectoral-funds');
        }
        
        public function index_funds()
        {
            return view('mutual-funds.index-funds');
        }
        
        public function hybrid_funds()
        {
            return view('mutual-funds.hybrid-funds');
        }
        

        public function category_data(Request $request, $category_code = null)
        {
            $page = $request->input('page', 1);
            $pageSize = 100;
            $category = $request->input('category', $category_code); // Use $category_code as a fallback
        
            try {
                $client = new Client();
                $response = $client->get("https://mf.accordwebservices.com/MF/GetSchemProfile", [
                    'query' => [
                        'CategoryCode' => $category,
                        'OPT_CODE' => "1",
                        'PageNo' => $page,
                        'PageSize' => $pageSize,
                        'SortExpression' => "",
                        'SortDirection' => "",
                        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                    ]
                ]);
        
                $result = json_decode($response->getBody(), true);
                $data = isset($result['Table1']) && is_array($result['Table1']) ? $result['Table1'] : [];
                $catval = []; // Initialize catval here
        
                if (!empty($data)) {
                    $amcCode = $data[0]['Amc_Code'];
                    $response1 = $client->get("https://mf.accordwebservices.com/MF/GetCategory", [
                        'query' => [
                            'Fund' => $amcCode,
                            'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                        ]
                    ]);
        
                    $result1 = json_decode($response1->getBody(), true);
                    $catval = isset($result1['Table']) && is_array($result1['Table']) ? $result1['Table'] : [];
                }
        
                $totalItems = count($data);
                $totalPages = ceil($totalItems / $pageSize);
        
                if ($request->ajax()) {
                    return response()->json([
                        'data' => $data,
                        'totalPages' => $totalPages,
                        'category' => $category,
                        'catval' => $catval,
                        'category_code' => $category_code,
                    ]);
                }
            } catch (\Exception $e) {
                $data = [];
                $totalPages = 0;
                $catval = [];
                $category_code = null;
            }
        
            return view('mutual-funds.category-detail', compact('category_code', 'data', 'category', 'catval', 'totalPages'));
        }

   
        public function sip_calculator()
        {
            return view('mutual-funds.sip-calculator');
        }

        public function calculate(Request $request)
        { 
        $validated = $request->validate([
        'sip_amount' => 'required|numeric',
        'expected_return' => 'required|numeric',
        'investment_duration' => 'required|numeric',
        ]);
        
        // Make an API call to get SIP calculation data
        $client = new Client();
        $response = $client->get("https://mf.accordwebservices.com/tools/GetSipCalculator", [
        'query' => [
        'InvAmount' => $validated['sip_amount'],
        'TimeHorizon' => $validated['investment_duration'],
        'Return' => $validated['expected_return'],
        'Inflation' => "Y",
        'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
        ]
        ]);
        
        // Decode the API response
        $result = json_decode($response->getBody(), true);
        
        // Extract relevant data
        $data = isset($result['Table1']) && is_array($result['Table1']) ? $result['Table1'] : [];
        
        // Return the response as JSON
        return response()->json([
        'Table1' => $data // Ensure that 'Table1' key is present in the response
        ]);
        }
        
         public function associate_with_aum()
        {
            return view('mutual-funds.associate-with-aum');
        }

        

        public function send_otp(Request $request)
        {
        $otpCreate = $request->input('otp_create');
        
        Mail::to(['shikha@matrixbricks.com', 'shweta@matrixbricks.com'])->send(new SendOTP($otpCreate));
        
        return response()->json(['success' => true, 'message' => 'OTP sent successfully']);
        }
        
public function send_register_detail(Request $request)
{
    $otp = $request->input('otp');
    $otpCreate = $request->input('otp_create');
    $as_a = $request->input('as_a');

    Log::info('Received data', [
        'otp' => $otp,
        'otpCreate' => $otpCreate,
        'as_a' => $as_a,
    ]);

    if ($otp == $otpCreate) {
        if ($as_a == "Investor") {
            $name = $request->input('name');
            $email = $request->input('email');
            $mobileNo = $request->input('mobile_no');
            $product = $request->input('product');

            Log::info('Sending mail for Investor', [
                'name' => $name,
                'email' => $email,
                'mobileNo' => $mobileNo,
                'product' => $product,
            ]);

            // Send Mail
            Mail::to(['shikha@matrixbricks.com', 'shweta@matrixbricks.com'])->send(new RegisterDetailsMail($name, $email, $mobileNo, $product, $as_a));

            return redirect()->route('thank_you');
        } elseif ($as_a == "Associate") {
            $name = $request->input('name');
            $email = $request->input('email1'); // Make sure this field is correct
            $mobileNo = $request->input('mobile_no');
            $product = $request->input('comments');

            Log::info('Sending mail for Associate', [
                'name' => $name,
                'email' => $email,
                'mobileNo' => $mobileNo,
                'product' => $product,
            ]);

            // Send Mail
            Mail::to(['shikha@matrixbricks.com','shweta@matrixbricks.com'])->send(new RegisterDetailsMail($name, $email, $mobileNo, $product, $as_a));

            return redirect()->route('thank_you');
        } else {
            Log::error('Invalid as_a value', ['as_a' => $as_a]);
            return back()->withErrors(['otp' => 'Invalid OTP']);
        }
    } else {
        Log::error('Invalid OTP', ['otp' => $otp, 'otpCreate' => $otpCreate]);
        return back()->withErrors(['otp' => 'Invalid OTP']);
    }
            
        }
    }




    
        
?>