<?php

    namespace App\Http\Controllers;
    use Session;
    use Illuminate\Http\Request;
    use Illuminate\Support\Str;
    use Carbon\Carbon;
    use Illuminate\Support\Facades\Hash;
    use App\Mail\ContactEnquiry;
    use App\Mail\AccountEnquiry;
    use Illuminate\Support\Facades\Mail;
    use DB;
    use DateTime;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\URL;
    use GuzzleHttp\Client;
    use Illuminate\Support\Facades\Http;
    use Illuminate\Support\Facades\Log;
      use App\Models\Referral;
      use Symfony\Component\HttpFoundation\StreamedResponse;

    class FrontendController extends Controller
    {
        //  Home
        public function index()
        {
            /*$nse_sectoral_indices_api_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetSectoralIndicesData?ExCode=NE83D51S&IndexCodes=123&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            $bse_sectoral_indices_api_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetSectoralIndicesData?ExCode=BE49H6S&IndexCodes=1&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $nse_sectoral_indices_data = $nse_sectoral_indices_api_response->json();
            $bse_sectoral_indices_data = $bse_sectoral_indices_api_response->json();*/
            
            return view('welcome');
        }

public function investor_grievance_tracking_mechanism()
        {
            
            
            return view('investor_grievance_tracking_mechanism');
        }

public function facsimile_scanned_signature()
        {
            
            
            return view('facsimile_scanned_signature');
        }
        public function client_unpaid_securities()
        {
            
            
            return view('client_unpaid_securities');
        }
        public function escalation_matrix()
        {
            
            
            return view('escalation_matrix');
        }
        public function referral_policy()
        {
            
            
            return view('referral_policy');
        }
        public function internal_storage_policy()
        {
            
            
            return view('internal_storage_policy');
        }
        public function outsourcing_of_any_function()
        {
            
            
            return view('outsourcing_of_any_function');
        }
 public function management_of_conflict_of_interests()
        {
            
            
            return view('management_of_conflict_of_interests');
        }
        
        
        public function unauthentic_new_circulation()
        {
            
            
            return view('unauthentic_new_circulation');
        }
        //  Search Result
        public function search(Request $request)
        {
            $keyword = $request->input('keyword');
            
            $nse_data = $this->fetch_nse_data($keyword);
            $bse_data = $this->fetch_bse_data($keyword);

            $data = [
                'nse' => $nse_data,
                'bse' => $bse_data,
            ];

            return view('search-result', compact('data'));
        }

        private function fetch_nse_data($keyword)
        {
            $client = new Client();
            $response = $client->get("https://stock.accordwebservices.com/NSEStock/GetCompanyList", [
                'query' => [
                    'SearchTxt' => $keyword,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            
            // dd('NSE Data:', $result);
            return $result['Table'] ?? [];
        }

        private function fetch_bse_data($keyword)
        {
            $client = new Client();
            $response = $client->get("https://stock.accordwebservices.com/BSEStockXV/GetCompanyList", [
                'query' => [
                    'SearchTxt' => $keyword,
                    'token' => 'HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX'
                ]
            ]);

            $result = json_decode($response->getBody(), true);
            return $result['Table'] ?? [];
        }

        // live search option
        public function liveSearch(Request $request)
        {
            $keyword = $request->input('keyword');
            
            $nse_data = $this->fetch_nse_data($keyword);
            $bse_data = $this->fetch_bse_data($keyword);
        
            $combined_data = array_merge($nse_data, $bse_data);
        
            $results = array_map(function ($item) {
                return ['name' => $item['compname']]; 
            }, $combined_data);
        
            return response()->json($results);
        }


        //  NSE Holiday Calendar
        public function nse_cal()
        {
            return view('nse-calendar');
        }
        
        
         //  BSE Holiday Calendar
        public function bse_cal()
        {
            return view('bse-calendar');
        }

 //  forms_formats
        public function forms_formats()
        {
            return view('forms-formats');
        }


        //  Research
        public function research()
        {
            return view('research');
        }
        
              //  Support Center
        public function support_center()
        {
            return view('support-center');
        }

       
        //  Become Associate
        public function associate()
        {
            return view('become-associate');
        }



        //  Open Account
        public function open_account()
        {
            return view('open-account');
        }

    
        //  Equity
        public function equity()
        {
            return view('equity.equity');
        }
        
        
        //  Equity - Sector Performance
        public function sector_performance()
        {
            return view('equity.sector-performance');
        }
        
        public function list_sector_performance($nse_bse, $slug)
        {
            $sector_name = $this->generate_sector_name($slug);
            
            if($nse_bse == "NSE")
            {
                $api_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetIndexList?ExCode=NE83D51S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            }
            else
            {
                $api_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetIndexList?ExCode=BE49H6S&IndexCode=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            }
            
            $data = $api_response->json();
        
            $matched_sector = collect($data['Table'])->first(function ($item) use ($sector_name) {
                return strcasecmp($item['INDICES'], $sector_name) === 0;
            });
            
            return view('equity.list-sector-performance', compact('nse_bse', 'slug', 'matched_sector'));
        }
        
        private function generate_sector_name($slug)
        {
            return str_replace('-', ' ', $slug);
        }
        

        //  Equity - Price Analysis
        public function top_gainers_and_losers()
        {
            return view('equity.price-analysis.top-gainers-and-losers');
        }
        
        
        public function outperformers_and_underperformers()
        {
            return view('equity.price-analysis.outperformers-and-underperformers');
        }
        
        public function nse_bse_buyers_and_sellers()
        {
            return view('equity.price-analysis.nse-bse-buyers-and-sellers');
        }
        
        public function highest_lowest_stock_price()
        {
            return view('equity.price-analysis.highest-lowest-stock-price');
        }
        
        public function advances_and_declines()
        {
            return view('equity.price-analysis.advances-and-declines');
        }
        
        public function five_days_up_and_down()
        {
            return view('equity.price-analysis.five-days-up-and-down');
        }
        
        public function historical_returns_stock_price()
        {
            return view('equity.price-analysis.historical-returns-stock-price');
        }
        
        
        //  Equity - Volume Analysis
        public function nse_bse_active_volume_analysis()
        {
            return view('equity.volume-analysis.nse-bse-active-volume-analysis');
        }
        
        public function nse_bse_block_deals()
        {
            return view('equity.volume-analysis.nse-bse-block-deals');
        }
        
        public function nse_bse_bulk_deals()
        {
            return view('equity.volume-analysis.nse-bse-bulk-deals');
        }
        
        public function highest_lowest_delivery()
        {
            return view('equity.volume-analysis.highest-lowest-delivery');
        }
        
        
        //  Equity - News Analysis
        public function stock_market_news_today()
        {
            return view('equity.news-analysis.stock-market-news-today');
        }
        
        
        public function stock_market_opening_bell()
        {
            return view('equity.news-analysis.stock-market-opening-bell');
        }
        
        public function stock_market_midday_review()
        {
            return view('equity.news-analysis.stock-market-midday-review');
        }
        
        public function stock_market_closing_bell()
        {
            return view('equity.news-analysis.stock-market-closing-bell');
        }
        
        public function other_stock_market_news()
        {
            return view('equity.news-analysis.other-stock-market-news');
        }
        
        public function stock_market_corporate_news()
        {
            return view('equity.news-analysis.stock-market-corporate-news');
        }
        
        public function stock_market_pulse_news()
        {
            return view('equity.news-analysis.stock-market-pulse-news');
        }
        
        public function stock_market_economy_news()
        {
            return view('equity.news-analysis.stock-market-economy-news');
        }
        
        public function company_quarterly_results()
        {
            return view('equity.news-analysis.company-quarterly-results');
        }
        
        public function fii_data_trading_nse_bse()
        {
            return view('equity.news-analysis.fii-data-trading-nse-bse');
        }
        
        public function global_stock_market_news()
        {
            return view('equity.news-analysis.global-stock-market-news');
        }
        
        public function current_affairs_and_political_news()
        {
            return view('equity.news-analysis.current-affairs-and-political-news');
        }
        
        
        //  Equity - Corporate Action
        public function bse_corporate_announcements()
        {
            return view('equity.corporate-action.bse-corporate-announcements');
        }
        
        public function forthcoming_board_meetings()
        {
            return view('equity.corporate-action.forthcoming-board-meetings');
        }
        
        public function forthcoming_bonus_issues()
        {
            return view('equity.corporate-action.forthcoming-bonus-issues');
        }
        
        public function rights_issues()
        {
            return view('equity.corporate-action.rights-issues');
        }
        
        public function split_of_face_value()
        {
            return view('equity.corporate-action.split-of-face-value');
        }
        
        public function dividends_details()
        {
            return view('equity.corporate-action.dividend-details');
        }
        
        public function bse_nse_delisted_companies()
        {
            return view('equity.corporate-action.bse-nse-delisted-companies');
        }
        
        public function company_name_change_list()
        {
            return view('equity.corporate-action.company-name-change-list');
        }
        
        public function book_closures()
        {
            return view('equity.corporate-action.book-closures');
        }
        
        
        //  Equity - Index Analysis
        public function nse_bse_live_indices()
        {
            return view('equity.index-analysis.nse-bse-live-indices');
        }
        
        public function rising_vdp()
        {
            return view('equity.index-analysis.rising-vdp');
        }
        
        public function rise_volume_delivery_and_fall_in_price()
        {
            return view('equity.index-analysis.rise-volume-delivery-and-fall-in-price');
        }
        
        public function price_shockers_nse_bse()
        {
            return view('equity.index-analysis.price-shockers-nse-bse');
        }
        
        public function volume_shockers_nse_bse()
        {
            return view('equity.index-analysis.volume-shockers-nse-bse');
        }
        
        public function delivery_shockers()
        {
            return view('equity.index-analysis.delivery-shockers');
        }
        
        
        //  Equity - Fundamental Analysis
        public function fundamental_analysis()
        {
            return view('equity.fundamental-analysis');
        }
        
        // public function fundamental_analysis_details($slug, $fin_code)
        // {
        //     //  API URL
        //     $quotes_details_response = Http::get("https://company.accordwebservices.com/Company/GetQuotesEOD?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");

        //     $company_background_response = Http::get("https://company.accordwebservices.com/Company/ShowCompanyBackground?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");

        //     $company_about_response = Http::get("https://company.accordwebservices.com/Company/GetCOMPANY_BRIEF?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");

        //     $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");

            
        //     //  API Response
        //     $quotes_details_data = $quotes_details_response->json();

        //     $company_background_data = $company_background_response->json();

        //     $company_about_data = $company_about_response->json();

        //     $nse_data = $nse_response->json();
            
        //     return view('equity.fundamental-analysis-details', compact('fin_code', 'quotes_details_data', 'company_background_data', 'company_about_data', 'nse_data'));
        // }
        
        
        public function fundamental_analysis_details($slug, $fin_code)
{
    // Log incoming request
    Log::info("Company Page Hit", [
        'slug' => $slug,
        'fin_code' => $fin_code
    ]);

    // Company Meta Array
    $metaData = [
        'pix-transmissions-ltd' => [
            'title' => 'Pix Transmissions Ltd – Company Profile, Share Price & Financials | AUM Securities',
            'description' => 'Get detailed insights on Pix Transmissions Ltd including stock price, financial performance, shareholding pattern, and key company information.',
        ],
        'rossell-india-ltd' => [
            'title' => 'Rossell India Ltd – Share Price, Financials & Company Overview | AUM Securities',
            'description' => 'View Rossell India Ltd’s stock performance, financial reports, and corporate profile. Analyze share price trends and company fundamentals.',
        ],
        'shilchar-technologies-ltd' => [
            'title' => 'Shilchar Technologies Ltd – Stock Price, Financial Data & Insights | AUM Securities',
            'description' => 'Check Shilchar Technologies Ltd share price, balance sheet, and market performance. Access key financial ratios and business overview.',
        ],
 'shivalik-bimetal-controls-ltd' => [
            'title' => 'Shivalik Bimetal Controls Ltd – Company Details & Share Insights | AUM Securities',
            'description' => 'Analyze Shivalik Bimetal Controls Ltd’s share price, financial data, and company information. Stay informed with real-time stock insights.',
        ],
        'racl-geartech-ltd' => [
            'title' => 'RACL Geartech Ltd – Share Price, Financial Performance & Overview | AUM Securities',
            'description' => 'Track RACL Geartech Ltd’s stock price, financial highlights, and corporate details. Get insights into the company’s performance and valuation.',
        ],
        'sandur-manganese-iron-ores-ltd' => [
            'title' => 'Sandur Manganese & Iron Ores Ltd – Company Profile & Stock Data | AUM Securities',
            'description' => 'View Sandur Manganese & Iron Ores Ltd stock details, market performance, and company financials for informed investment decisions.',
        ],
        'kovai-medical-center-hospital-ltd' => [
            'title' => 'Kovai Medical Center & Hospital Ltd – Stock Price & Company Info | AUM Securities',
            'description' => 'Get Kovai Medical Center & Hospital Ltd share price, financial results, and business overview. Analyze stock trends and market performance.',
        ],
        'ngl-fine-chem-ltd' => [
            'title' => 'NGL Fine-Chem Ltd – Financials, Stock Price & Company Overview | AUM Securities',
            'description' => 'Check NGL Fine-Chem Ltd stock performance, quarterly results, and key financial data. Review company insights for informed investment decisions.',
        ],
        'permanent-magnets-ltd' => [
            'title' => 'Permanent Magnets Ltd – Company Profile, Share Price & Analysis | AUM Securities',
            'description' => 'Access Permanent Magnets Ltd share price, financial statements, and company overview. Stay updated with the latest stock data and performance.',
        ],    ];

    // Dynamic meta fetch from array
    $title = $metaData[$slug]['title'] ?? 'Company Details | AUM Securities';
    $description = $metaData[$slug]['description'] ?? 'Get company details, stock performance and financial insights on AUM Securities.';

    // Log meta output for confirmation
    Log::info("Meta Loaded", [
        'title' => $title,
        'description' => $description,
        'slug' => $slug
    ]);

    // API Calls
    $quotes_details_data = Http::get("https://company.accordwebservices.com/Company/GetQuotesEOD?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX")->json();
    $company_background_data = Http::get("https://company.accordwebservices.com/Company/ShowCompanyBackground?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX")->json();
    $company_about_data = Http::get("https://company.accordwebservices.com/Company/GetCOMPANY_BRIEF?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX")->json();
    $nse_data = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX")->json();

    return view(
        'equity.fundamental-analysis-details',
        compact('title','description','fin_code','quotes_details_data','company_background_data','company_about_data','nse_data')
    );
}
        
        
        //  Equity - Other Market
        public function fii_investments_trading_activity()
        {
            return view('equity.other-market.fii-investments-trading-activity');
        }
        
        public function dii_investments_trading_activity()
        {
            return view('equity.other-market.dii-investments-trading-activity');
        }
        
        public function nse_bse_stock_market_india()
        {
            return view('equity.other-market.nse-bse-stock-market-india');
        }
        
        public function live_world_indices()
        {
            return view('equity.other-market.live-world-indices');
        }
        
        public function adr_prices_stock_market()
        {
            return view('equity.other-market.adr-prices-stock-market');
        }
        
        
        //  Equity - Company Details
        public function company_details($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $company_background_response = Http::get("https://company.accordwebservices.com/Company/ShowCompanyBackground?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $share_holding_response = Http::get("https://company.accordwebservices.com/company/Getshareholding_New?mode=&fincode=$fin_code&YearCount=&sOpt1=&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $stock_summary_response = Http::get("https://company.accordwebservices.com/Company/GetQuoteFinder?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
        
            $about_company_response = Http::get("https://company.accordwebservices.com/Company/GetCOMPANY_BRIEF?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $quater_financial_response = Http::get("https://company.accordwebservices.com/Company/GetResults_New?Mode=S&FinCode=$fin_code&YearCount=&RType=Q&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $annual_financial_response = Http::get("https://company.accordwebservices.com/Company/GetResults_New?Mode=S&FinCode=$fin_code&YearCount=&RType=A&sOpt2=&sOpt3=&sOpt4=&sOpt5=&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            $company_background_data = $company_background_response->json();
            
            $share_holding_data = $share_holding_response->json();
            
            $stock_summary_data = $stock_summary_response->json();
            
            $about_company_data = $about_company_response->json();
            
            $quater_financial_data = $quater_financial_response->json();
            
            $annual_financial_data = $annual_financial_response->json();
            
            return view('equity.company-details',compact('slug', 'fin_code', 'nse_data', 'bse_data', 'company_background_data', 'share_holding_data', 'stock_summary_data', 'about_company_data', 'quater_financial_data', 'annual_financial_data'));
        }
        
        public function company_news($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.company-news',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function comparison($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.comparison',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function share_holding($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.share-holding',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function financial_ratios($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.financial-ratios',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function bonus_issues($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.bonus-issues',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function book_closure($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.book-closure',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        public function board_meeting($slug, $fin_code)
        {
            //  API URL
            $nse_response = Http::get("https://stock.accordwebservices.com/NSEStock/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $bse_response = Http::get("https://stock.accordwebservices.com/BSEStockXV/GetQuoteFinder?fincode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $nse_data = $nse_response->json();
            
            $bse_data = $bse_response->json();
            
            return view('equity.board-meeting',compact('slug', 'fin_code', 'nse_data', 'bse_data'));
        }
        
        
        //  Equity - Advance & Decline Details
        public function advance_decline_details($index_code, $index_group, $exchange)
        {
            return view('equity.price-analysis.advance-decline-details',compact('index_code', 'index_group', 'exchange'));
        }
        
        
        //  IPO
        public function ipo()
        {
            return view('ipo.ipo');
        }
        
        
        //  IPO - IPO Issues
        public function current_issues_ipo_bse_nse()
        {
            return view('ipo.ipo-issues.current-issues-ipo-bse-nse');
        }
        
        public function forthcoming_ipo_issues()
        {
            return view('ipo.ipo-issues.forthcoming-ipo-issues');
        }
        
        public function closed_ipo_issues()
        {
            return view('ipo.ipo-issues.closed-ipo-issues');
        }
        
        public function new_listings_ipo_nse_bse()
        {
            return view('ipo.ipo-issues.new-listings-ipo-nse-bse');
        }
        
        
        //  IPO - Performance
        public function best_performers_ipo_nse_bse()
        {
            return view('ipo.performance.best-performers-ipo-nse-bse');
        }
        
        public function ipo_performance_nse_bse()
        {
            return view('ipo.performance.ipo-performance-nse-bse');
        }
        
        
        //  IPO - News & Analysis
        public function nse_bse_ipo_news()
        {
            return view('ipo.news-and-analysis.nse-bse-ipo-news');
        }
        
        public function ipo_performance_research()
        {
            return view('ipo.news-and-analysis.ipo-performance-research');
        }
        
        public function ipo_draft_prospectus()
        {
            return view('ipo.news-and-analysis.ipo-draft-prospectus');
        }
        
        
        //  IPO - IPO Details
        public function ipo_details($slug, $fin_code)
        {
            //  API URL
            $ipo_details_response = Http::get("https://ipo.accordwebservices.com/IPO/GetIPOSnapshotDetails?FinCode=$fin_code&token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            
            //  API Response
            $ipo_details_data = $ipo_details_response->json();
            
            return view('ipo.ipo-details',compact('slug', 'fin_code', 'ipo_details_data'));
        }
        
        
        //  F&O
        public function derivatives()
        {
            return view('derivatives.derivatives');
        }
        
        public function instrument_details($slug)
        {
            $instrument_name = $this->generate_instrument_name($slug);
            
            $api_response = Http::get("https://derivatives.accordwebservices.com/Derivative/GetInstName?token=HHYVeUXbMW9lRHkKphW9D8RjXzPk99CX");
            
            $data = $api_response->json();
        
            $matched_instrument = collect($data['Table'])->first(function ($item) use ($instrument_name) {
                return strcasecmp($item['InstDesc'], $instrument_name) === 0;
            });
            
            return view('derivatives.instrument-details', compact('slug', 'matched_instrument'));
        }
        
        private function generate_instrument_name($slug)
        {
            return str_replace('-', ' ', $slug);
        }
        
        
        //  Derivatives - Updates
        public function get_quotes()
        {
            return view('derivatives.updates.get-quotes');
        }
        
        public function nse_nifty_futures_india()
        {
            return view('derivatives.updates.nse-nifty-futures-india');
        }
        
        public function derivative_summary_bse_nse()
        {
            return view('derivatives.updates.derivative-summary-bse-nse');
        }
        
        public function fii_statistics_bse_nse()
        {
            return view('derivatives.updates.fii-statistics-bse-nse');
        }
        
        public function daily_settlement_price_bse_nse()
        {
            return view('derivatives.updates.daily-settlement-price-bse-nse');
        }
        
        public function list_of_underlying_bse_nse()
        {
            return view('derivatives.updates.list-of-underlying-bse-nse');
        }
        
        public function put_call_ratio_bse_nse()
        {
            return view('derivatives.updates.put-call-ratio-bse-nse');
        }
        
        public function derivative_market_news()
        {
            return view('derivatives.updates.derivative-market-news');
        }
        
        public function most_active_calls_nse_bse()
        {
            return view('derivatives.updates.most-active-calls-nse-bse');
        }
        
        public function most_active_puts_bse_nse()
        {
            return view('derivatives.updates.most-active-puts-bse-nse');
        }
        
        
        //  Derivatives - Market Report
        public function most_active_contracts_bse_nse()
        {
            return view('derivatives.market-report.most-active-contracts-bse-nse');
        }
        
        public function all_index_futures_price()
        {
            return view('derivatives.market-report.all-index-futures-price');
        }
        
        public function nse_bse_top_gainers()
        {
            return view('derivatives.market-report.nse-bse-top-gainers');
        }
        
        public function top_losers()
        {
            return view('derivatives.market-report.top-losers');
        }
        
        public function top_value()
        {
            return view('derivatives.market-report.top-value');
        }
        
        public function top_volume()
        {
            return view('derivatives.market-report.top-volume');
        }
        
        
        //  Derivatives - Overview
        public function open_interest_live_nse_bse()
        {
            return view('derivatives.overview.open-interest-live-nse-bse');
        }
        
        public function contracts_available_nse_bse()
        {
            return view('derivatives.overview.contracts-available-nse-bse');
        }
        
        public function basis_in_futures_nse_bse()
        {
            return view('derivatives.overview.basis-in-futures-nse-bse');
        }


        //  Support
        public function support()
        {
            return view('support');
        }


        //  Support Videos
        public function support_videos()
        {
            return view('support-videos');
        }


        //  Knowledge Base
        public function knowledge_base()
        {
            return view('knowledge-base');
        }


        //  About Us
        public function about_us()
        {
            return view('about-us');
        }
        
        public function our_founders_show()
        {
            return view('our-founders');
        }


        //  Mutual Funds
        public function mutual_funds()
        {
            return view('mutual-funds.mutual-funds');
        }
        
        
        //  Investguru
        public function investguru()
        {
            return view('investguru');
        }
        
        public function why_should_you_invest()
        {
            return view('investguru.why-should-you-invest');
        }
        
        public function where_should_you_invest()
        {
            return view('investguru.where-should-you-invest');
        }
        
        public function why_should_purchase_insurance()
        {
            return view('investguru.why-should-purchase-insurance');
        }
        
        public function stocks()
        {
            return view('investguru.stocks');
        }
        
        public function bonds()
        {
            return view('investguru.bonds');
        }
        
        public function real_estate()
        {
            return view('investguru.real-estate');
        }
        
        public function gold()
        {
            return view('investguru.gold');
        }
        
        public function insurance()
        {
            return view('investguru.insurance');
        }


        //  Market Turnover
        public function market_turnover()
        {
            return view('market-turnover');
        }
        
        
        //  Contact Us
        public function contact_us()
        {
            return view('contact-us');
        }
        
        
        public function refer_a_friend()
        {
            return view('refer-a-friend');
        }
     public function sendReferal(Request $request)
{
    $request->validate([
        'user.name' => 'required|string|max:255',
        'user.email' => 'required|email|max:255',
        'user.mobile_no' => 'required|string|max:15',
        'user.client_code' => 'nullable|string|max:50',
        'referrals' => 'required|array|min:1',
        'referrals.*.name' => 'required|string|max:255',
        'referrals.*.email' => 'required|email|max:255',
        'referrals.*.mobile_no' => 'required|string|max:15',
    ]);

    // âœ… Save the main user with client_code
    $user = Referral::create([
        'name'        => $request->user['name'],
        'email'       => $request->user['email'],
        'mobile_no'   => $request->user['mobile_no'],
        'client_code' => $request->user['client_code'],
        'type'        => 'user',
        'parent_id'   => null,
    ]);

    // âœ… Save each referral WITHOUT client_code
    foreach ($request->referrals as $ref) {
        Referral::create([
            'name'        => $ref['name'],
            'email'       => $ref['email'],
            'mobile_no'   => $ref['mobile_no'],
            'client_code' => null,   // donâ€™t insert client_code
            'type'        => 'referral',
            'parent_id'   => $user->id,
        ]);
    }

    return redirect()->route('thank_you')->with('success', 'Referral submitted successfully!');
}





public function referralsList()
{
    // Fetch users who referred others (main users with client_code)
    $users = DB::table('referrals')
        ->whereNotNull('client_code')
        ->orderBy('id', 'desc')
        ->paginate(10);

    // Attach their referrals (linked by parent_id or user_id instead of created_at)
    foreach ($users as $user) {
        $user->referrals = DB::table('referrals')
            ->where('parent_id', $user->id) // ðŸ‘ˆ make sure you store parent_id when adding referrals
            ->get();
    }

    return view('referrals-list', compact('users'));
}




        public function send_enquiry(Request $request)
    	{
    		$name = $request->input('name');
    		$email = $request->input('email');
    		$mobile_no = $request->input('mobile_no');
    		$user_subject = $request->input('user_subject');
    		$user_message = $request->input('user_message');

            // Send Mail
            $recipients = ['leads@aumsecurities.in', 'yash@aumsecurities.in'];
            
            Mail::to($recipients)->send(new ContactEnquiry($name,$email,$mobile_no,$user_subject,$user_message));

            return redirect()->route('thank_you');
    	}
    

public function exportReferrals()
{
    $fileName = "referrals_" . date('Y-m-d_H-i-s') . ".csv";

    // Fetch users with their referrals by self-join
    $referrals = DB::table('referrals as r')
        ->leftJoin('referrals as u', 'r.parent_id', '=', 'u.id')
        ->select(
            'u.name as user_name',
            'u.client_code as user_client_code',
            'u.email as user_email',
            'u.mobile_no as user_mobile',
            'u.created_at as user_registered',
            'r.name as referral_name',
            'r.mobile_no as referral_mobile',
            'r.email as referral_email',
            'r.created_at as referral_registered'
        )
        ->where('r.type', 'referral')
        ->orderBy('r.id', 'desc')
        ->get();

    $headers = [
        "Content-type"        => "text/csv",
        "Content-Disposition" => "attachment; filename=$fileName",
        "Pragma"              => "no-cache",
        "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
        "Expires"             => "0"
    ];

    $columns = [
        'User Name',
        'Client Code',
        'User Email',
        'User Mobile',
        'User Registered Date',
        'Referral Name',
        'Referral Mobile',
        'Referral Email',
        'Referral Registered Date'
    ];

    $callback = function() use ($referrals, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($referrals as $ref) {
            fputcsv($file, [
                $ref->user_name,
                $ref->user_client_code,
                $ref->user_email,
                $ref->user_mobile,
                $ref->user_registered,
                $ref->referral_name,
                $ref->referral_mobile,
                $ref->referral_email,
                $ref->referral_registered
            ]);
        }
        fclose($file);
    };

    return new StreamedResponse($callback, 200, $headers);
}

    	public function send_account_enquiry(Request $request)
    	{
    		$mobile_no = $request->input('mobile_no');
    		
    		// Send Mail
            $recipients = ['leads@aumsecurities.in', 'yash@aumsecurities.in'];
            
            Mail::to($recipients)->send(new AccountEnquiry($mobile_no));

            return redirect()->route('thank_you');
    	}
    	
    	public function thank_you()
        {
            return view('thank-you');
        }
        
        
        //  Disclaimer
        public function disclaimer()
        {
            return view('disclaimer');
        }
        
        
        //  Privacy Policy
        public function privacy_policy()
        {
            return view('privacy-policy');
        }
        
        //  terms and conditions
        public function terms_conditions()
        {
            return view('terms-conditions');
        }
        
        
         //  terms and conditions
        public function refer_a_frd_terms_conditions()
        {
            return view('refer-a-frd-terms-conditions');
        } 
        
        
        //  Terms Of Use
        public function terms_of_use()
        {
            return view('terms-of-use');
        }
        
        
        //  Rules & Regulations
        public function rules_and_regulations()
        {
            return view('rules-and-regulations');
        }
        
        
        //  Disclosure
        public function disclosure()
        {
            return view('disclosure');
        }
        
        
        //  Grievances
        public function grievances()
        {
            return view('grievances');
        }
        
        
        //  SEBI Scores
        public function sebi_scores()
        {
            return view('sebi-scores');
        }
        
         //  Investor Charter
        public function investor_charter()
        {
            return view('investor-charter');
        }
        
        //  Depositories
        public function depositories()
        {
            return view('depositories');
        }
        
        //  Research Analyst
        public function research_analyst()
        {
            return view('research-analyst');
        }
        
        
        //  Stock Brokers
        public function stock_brokers()
        {
            return view('stock-brokers');
        }
        
        
        //  AML & CMF
        public function aml_cft()
        {
            return view('aml_ft');
        }
        
            
        //  Surveillance Policy
        public function surveillance()
        {
            return view('surveillance');
        }
        
        
        //  Good till Cancelled Policy
        public function good_till_cancelled()
        {
            return view('good_till_cancelled');
        }
        
        
        //  Comming Soon
        public function comming_soon()
        {
            return view('comming-soon');
        }
        
        
        //  Dos and Don'ts While Dealing With Investment Advisor
        public function dos_and_donts()
        {
            return view('dos-and-donts');
        }
        
        
        //  Policies & Prodcedures
        public function policies_and_procedures()
        {
            return view('policies-and-procedures');
        }
        
        
        //  Rights & Obligations
        public function rights_and_obligations()
        {
            return view('rights-and-obligations');
        }
        
        //  Rights & Obligations owner
        public function rights_and_obligations_owner()
        {
            return view('rights-and-obligations-owners');
        }
        //  Risk Management Policy
        public function risk_management_policy()
        {
            return view('risk-management-policy');
        }
        
        
        //  Pricing
        public function pricing()
        {
            return view('pricing');
        }
        
        
        //  Other Charges
        public function other_charges()
        {
            return view('other-charges');
        }
        
        public function updated_stocks_on_ticker()
        {
            return view('updated-stocks');
        }
        public function client_acceptance_policy()
        {
            return view('client-acceptance-policy');
        }
        public function client_code_modification_policy()
        {
            return view('client-code-modification-policy');
        }
        public function inactive_trading_account_policy()
        {
            return view('inactive-trading-account-policy');
        }
        public function sorm_policy()
        {
            return view('sorm-policy');
        }
        public function pre_funded_policy()
        {
            return view('pre-funded-policy');
        }
        public function voluntary_freeze_policy()
        {
            return view('voluntary-freeze-policy');
        }
        public function kyc_aml_policy()
        {
            return view('kyc-aml-policy');
        }
        
          public function refund_policy()
        {
            return view('refund-policy');
        }
        
        
         public function bank_account()
        {
            return view('client-bank-account');
        }
        
         public function pmla()
        {
            return view('pmla');
        }
        
        public function SOP_surveillance_policy()
        {
            return view('SOP-surveillance-policy');
        }
    }
?>