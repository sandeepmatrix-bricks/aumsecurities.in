<?php

use Illuminate\Support\Facades\Route;

/*  Frontend Routes   */
    //  Home
    Route::get('/', 'App\Http\Controllers\FrontendController@index')->name('/');

    //  Search Result
    Route::post('search-result', [App\Http\Controllers\FrontendController::class, 'search'])->name('search');
    Route::get('/search/live', [App\Http\Controllers\FrontendController::class, 'liveSearch']);

    //  Research
    Route::get('research', [App\Http\Controllers\FrontendController::class, 'research'])->name('research');
    
        //  Support Center
    Route::get('support-center', [App\Http\Controllers\FrontendController::class, 'support_center'])->name('support.center');

    //  Open Account
    Route::get('open-account', [App\Http\Controllers\FrontendController::class, 'open_account'])->name('open_account');
    
    //  Equity
    Route::get('equity', [App\Http\Controllers\FrontendController::class, 'equity'])->name('equity');
    
    Route::get('updated-stocks', [App\Http\Controllers\FrontendController::class, 'updated_stocks_on_ticker'])->name('updated_stocks_on_ticker');
    
    //  Equity - Sector Performance
    Route::get('equity/sector-performance', [App\Http\Controllers\FrontendController::class, 'sector_performance'])->name('sector_performance');
    Route::get('list-sector-performance/{nse_bse?}/{slug?}', [App\Http\Controllers\FrontendController::class, 'list_sector_performance'])->name('list_sector_performance');

    //  Equity - Price Analysis
    Route::get('equity/top-gainers-and-losers', [App\Http\Controllers\FrontendController::class, 'top_gainers_and_losers'])->name('top_gainers_and_losers');
    Route::get('equity/outperformers-and-underperformers', [App\Http\Controllers\FrontendController::class, 'outperformers_and_underperformers'])->name('outperformers_and_underperformers');
    Route::get('equity/nse-bse-buyers-and-sellers', [App\Http\Controllers\FrontendController::class, 'nse_bse_buyers_and_sellers'])->name('nse_bse_buyers_and_sellers');
    Route::get('equity/highest-lowest-stock-price', [App\Http\Controllers\FrontendController::class, 'highest_lowest_stock_price'])->name('highest_lowest_stock_price');
    Route::get('equity/advances-and-declines', [App\Http\Controllers\FrontendController::class, 'advances_and_declines'])->name('advances_and_declines');
    Route::get('equity/five-days-up-and-down', [App\Http\Controllers\FrontendController::class, 'five_days_up_and_down'])->name('five_days_up_and_down');
    Route::get('equity/historical-returns-stock-price', [App\Http\Controllers\FrontendController::class, 'historical_returns_stock_price'])->name('historical_returns_stock_price');
    
    //  Equity - Volume Analysis
    Route::get('equity/nse-bse-active-volume-analysis', [App\Http\Controllers\FrontendController::class, 'nse_bse_active_volume_analysis'])->name('nse_bse_active_volume_analysis');
    Route::get('equity/nse-bse-block-deals', [App\Http\Controllers\FrontendController::class, 'nse_bse_block_deals'])->name('nse_bse_block_deals');
    Route::get('equity/nse-bse-bulk-deals', [App\Http\Controllers\FrontendController::class, 'nse_bse_bulk_deals'])->name('nse_bse_bulk_deals');
    Route::get('equity/highest-lowest-delivery', [App\Http\Controllers\FrontendController::class, 'highest_lowest_delivery'])->name('highest_lowest_delivery');
    
    //  Equity - News Analysis
    Route::get('stock-market-news-today', [App\Http\Controllers\FrontendController::class, 'stock_market_news_today'])->name('stock_market_news_today');
    Route::get('stock-market-opening-bell', [App\Http\Controllers\FrontendController::class, 'stock_market_opening_bell'])->name('stock_market_opening_bell');
    Route::get('stock-market-midday-review', [App\Http\Controllers\FrontendController::class, 'stock_market_midday_review'])->name('stock_market_midday_review');
    Route::get('stock-market-closing-bell', [App\Http\Controllers\FrontendController::class, 'stock_market_closing_bell'])->name('stock_market_closing_bell');
    Route::get('other-stock-market-news', [App\Http\Controllers\FrontendController::class, 'other_stock_market_news'])->name('other_stock_market_news');
    Route::get('news/stock-market-corporate-news', [App\Http\Controllers\FrontendController::class, 'stock_market_corporate_news'])->name('stock_market_corporate_news');
    Route::get('stock-market-pulse-news', [App\Http\Controllers\FrontendController::class, 'stock_market_pulse_news'])->name('stock_market_pulse_news');
    Route::get('stock-market-economy-news', [App\Http\Controllers\FrontendController::class, 'stock_market_economy_news'])->name('stock_market_economy_news');
    Route::get('company-quarterly-results', [App\Http\Controllers\FrontendController::class, 'company_quarterly_results'])->name('company_quarterly_results');
    Route::get('fii-data-trading-nse-bse', [App\Http\Controllers\FrontendController::class, 'fii_data_trading_nse_bse'])->name('fii_data_trading_nse_bse');
    Route::get('global-stock-market-news', [App\Http\Controllers\FrontendController::class, 'global_stock_market_news'])->name('global_stock_market_news');
    Route::get('current-affairs-and-political-news', [App\Http\Controllers\FrontendController::class, 'current_affairs_and_political_news'])->name('current_affairs_and_political_news');
    
    //  Equity - Corporate Action
    Route::get('news/bse-corporate-announcements', [App\Http\Controllers\FrontendController::class, 'bse_corporate_announcements'])->name('bse_corporate_announcements');
    Route::get('news/forthcoming-board-meetings', [App\Http\Controllers\FrontendController::class, 'forthcoming_board_meetings'])->name('forthcoming_board_meetings');
    Route::get('news/forthcoming-bonus-issues', [App\Http\Controllers\FrontendController::class, 'forthcoming_bonus_issues'])->name('forthcoming_bonus_issues');
    Route::get('equity/rights-issues', [App\Http\Controllers\FrontendController::class, 'rights_issues'])->name('rights_issues');
    Route::get('equity/split-of-face-value', [App\Http\Controllers\FrontendController::class, 'split_of_face_value'])->name('split_of_face_value');
    Route::get('equity/dividend-details', [App\Http\Controllers\FrontendController::class, 'dividends_details'])->name('dividends_details');
    Route::get('equity/bse-nse-delisted-companies', [App\Http\Controllers\FrontendController::class, 'bse_nse_delisted_companies'])->name('bse_nse_delisted_companies');
    Route::get('equity/company-name-change-list', [App\Http\Controllers\FrontendController::class, 'company_name_change_list'])->name('company_name_change_list');
    Route::get('equity/book-closures', [App\Http\Controllers\FrontendController::class, 'book_closures'])->name('book_closures');
    
    //  Equity - Index Analysis
    Route::get('equity/nse-bse-live-indices', [App\Http\Controllers\FrontendController::class, 'nse_bse_live_indices'])->name('nse_bse_live_indices');
    Route::get('equity/rising-vdp', [App\Http\Controllers\FrontendController::class, 'rising_vdp'])->name('rising_vdp');
    Route::get('equity/rise-volume-delivery-and-fall-in-price', [App\Http\Controllers\FrontendController::class, 'rise_volume_delivery_and_fall_in_price'])->name('rise_volume_delivery_and_fall_in_price');
    Route::get('equity/price-shockers-nse-bse', [App\Http\Controllers\FrontendController::class, 'price_shockers_nse_bse'])->name('price_shockers_nse_bse');
    Route::get('equity/volume-shockers-nse-bse', [App\Http\Controllers\FrontendController::class, 'volume_shockers_nse_bse'])->name('volume_shockers_nse_bse');
    Route::get('equity/delivery-shockers', [App\Http\Controllers\FrontendController::class, 'delivery_shockers'])->name('delivery_shockers');
    
    //  Equity - Fundamental Analysis
    Route::get('fundamental-analysis', [App\Http\Controllers\FrontendController::class, 'fundamental_analysis'])->name('fundamental_analysis');
    Route::get('company-details/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'fundamental_analysis_details'])->name('fundamental_analysis_details');
    
    //  Equity - Other Market
    Route::get('equity/fii-investments-trading-activity', [App\Http\Controllers\FrontendController::class, 'fii_investments_trading_activity'])->name('fii_investments_trading_activity');
    Route::get('equity/dii-investments-trading-activity', [App\Http\Controllers\FrontendController::class, 'dii_investments_trading_activity'])->name('dii_investments_trading_activity');
    Route::get('india-market/nse-bse-stock-market-india', [App\Http\Controllers\FrontendController::class, 'nse_bse_stock_market_india'])->name('nse_bse_stock_market_india');
    Route::get('equity/live-world-indices', [App\Http\Controllers\FrontendController::class, 'live_world_indices'])->name('live_world_indices');
    Route::get('equity/adr-prices-stock-market', [App\Http\Controllers\FrontendController::class, 'adr_prices_stock_market'])->name('adr_prices_stock_market');
    
    //  Equity - Company Details
    Route::get('company/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'company_details'])->name('company_details');
    Route::get('company-news/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'company_news'])->name('company_news');
    Route::get('comparison/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'comparison'])->name('comparison');
    Route::get('share-holding/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'share_holding'])->name('share_holding');
    Route::get('financial-ratios/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'financial_ratios'])->name('financial_ratios');
    Route::get('bonus-issues/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'bonus_issues'])->name('bonus_issues');
    Route::get('book-closure/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'book_closure'])->name('book_closure');
    Route::get('board-meeting/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'board_meeting'])->name('board_meeting');
    
    //  Equity - Advance & Decline Details
    Route::get('equity/advance-decline-details/{index_code?}/{index_group?}/{exchange?}', [App\Http\Controllers\FrontendController::class, 'advance_decline_details'])->name('advance_decline_details');
    
    //  IPO
    Route::get('ipo', [App\Http\Controllers\FrontendController::class, 'ipo'])->name('ipo');
    
    //  IPO - IPO Issues
    Route::get('ipo/current-issues-ipo-bse-nse', [App\Http\Controllers\FrontendController::class, 'current_issues_ipo_bse_nse'])->name('current_issues_ipo_bse_nse');
    Route::get('ipo/forthcoming-ipo-issues', [App\Http\Controllers\FrontendController::class, 'forthcoming_ipo_issues'])->name('forthcoming_ipo_issues');
    Route::get('ipo/closed-ipo-issues', [App\Http\Controllers\FrontendController::class, 'closed_ipo_issues'])->name('closed_ipo_issues');
    Route::get('ipo/new-listings-ipo-nse-bse', [App\Http\Controllers\FrontendController::class, 'new_listings_ipo_nse_bse'])->name('new_listings_ipo_nse_bse');
    
    //  IPO - Performance
    Route::get('ipo/best-performers-ipo-nse-bse', [App\Http\Controllers\FrontendController::class, 'best_performers_ipo_nse_bse'])->name('best_performers_ipo_nse_bse');
    Route::get('ipo/ipo-performance-nse-bse', [App\Http\Controllers\FrontendController::class, 'ipo_performance_nse_bse'])->name('ipo_performance_nse_bse');
    
    //  IPO - News & Analysis
    Route::get('ipo/nse-bse-ipo-news', [App\Http\Controllers\FrontendController::class, 'nse_bse_ipo_news'])->name('nse_bse_ipo_news');
    Route::get('ipo/ipo-performance-research', [App\Http\Controllers\FrontendController::class, 'ipo_performance_research'])->name('ipo_performance_research');
    Route::get('ipo/ipo-draft-prospectus', [App\Http\Controllers\FrontendController::class, 'ipo_draft_prospectus'])->name('ipo_draft_prospectus');
    
    //  Equity - IPO Details
    Route::get('ipo/{slug?}/{fin_code?}', [App\Http\Controllers\FrontendController::class, 'ipo_details'])->name('ipo_details');
    
    //  F&O
    Route::get('f-and-o', [App\Http\Controllers\FrontendController::class, 'derivatives'])->name('derivatives');
    Route::get('instrument-details/{slug?}', [App\Http\Controllers\FrontendController::class, 'instrument_details'])->name('instrument_details');
    
    //  F&O - Updates
    Route::get('derivative/get-quotes', [App\Http\Controllers\FrontendController::class, 'get_quotes'])->name('get_quotes');
    Route::get('derivative/nse-nifty-futures-india', [App\Http\Controllers\FrontendController::class, 'nse_nifty_futures_india'])->name('nse_nifty_futures_india');
    Route::get('derivative/derivative-summary-bse-nse', [App\Http\Controllers\FrontendController::class, 'derivative_summary_bse_nse'])->name('derivative_summary_bse_nse');
    Route::get('derivative/fii-statistics-bse-nse', [App\Http\Controllers\FrontendController::class, 'fii_statistics_bse_nse'])->name('fii_statistics_bse_nse');
    Route::get('derivative/daily-settlement-price-bse-nse', [App\Http\Controllers\FrontendController::class, 'daily_settlement_price_bse_nse'])->name('daily_settlement_price_bse_nse');
    Route::get('derivative/list-of-underlying-bse-nse', [App\Http\Controllers\FrontendController::class, 'list_of_underlying_bse_nse'])->name('list_of_underlying_bse_nse');
    Route::get('derivative/put-call-ratio-bse-nse', [App\Http\Controllers\FrontendController::class, 'put_call_ratio_bse_nse'])->name('put_call_ratio_bse_nse');
    Route::get('derivative/f-and-o-news', [App\Http\Controllers\FrontendController::class, 'derivative_market_news'])->name('derivative_market_news');
    Route::get('derivative/most-active-calls-nse-bse', [App\Http\Controllers\FrontendController::class, 'most_active_calls_nse_bse'])->name('most_active_calls_nse_bse');
    Route::get('derivative/most-active-puts-bse-nse', [App\Http\Controllers\FrontendController::class, 'most_active_puts_bse_nse'])->name('most_active_puts_bse_nse');
    
    //  F&O - Market Report
    Route::get('derivative/most-active-contracts-bse-nse', [App\Http\Controllers\FrontendController::class, 'most_active_contracts_bse_nse'])->name('most_active_contracts_bse_nse');
    Route::get('derivative/all-index-futures-price', [App\Http\Controllers\FrontendController::class, 'all_index_futures_price'])->name('all_index_futures_price');
    Route::get('derivative/nse-bse-top-gainers', [App\Http\Controllers\FrontendController::class, 'nse_bse_top_gainers'])->name('nse_bse_top_gainers');
    Route::get('derivative/top-losers', [App\Http\Controllers\FrontendController::class, 'top_losers'])->name('top_losers');
    Route::get('derivative/top-value', [App\Http\Controllers\FrontendController::class, 'top_value'])->name('top_value');
    Route::get('derivative/top-volume', [App\Http\Controllers\FrontendController::class, 'top_volume'])->name('top_volume');
    
   // Escalation Matrix
    Route::get('escalation-matrix', [App\Http\Controllers\FrontendController::class, 'escalation_matrix'])->name('escalation_matrix'); 

    //  F&O - Overview
    Route::get('derivative/open-interest-live-nse-bse', [App\Http\Controllers\FrontendController::class, 'open_interest_live_nse_bse'])->name('open_interest_live_nse_bse');
    Route::get('derivative/contracts-available-nse-bse', [App\Http\Controllers\FrontendController::class, 'contracts_available_nse_bse'])->name('contracts_available_nse_bse');
    Route::get('derivative/basis-in-futures-nse-bse', [App\Http\Controllers\FrontendController::class, 'basis_in_futures_nse_bse'])->name('basis_in_futures_nse_bse');

    //  Support
    Route::get('support', [App\Http\Controllers\FrontendController::class, 'support'])->name('support');

    //  Support Videos
    Route::get('support-videos', [App\Http\Controllers\FrontendController::class, 'support_videos'])->name('support_videos');

    //  Knowledge Base
    Route::get('knowledge-base', [App\Http\Controllers\FrontendController::class, 'knowledge_base'])->name('knowledge_base');

    //  About Us
    Route::get('about-us', [App\Http\Controllers\FrontendController::class, 'about_us'])->name('about_us');
    
    //our founders
    Route::get('our-founders', [App\Http\Controllers\FrontendController::class, 'our_founders_show'])->name('our_founders_show');

    //  Mutual Funds
    Route::get('mutual-funds', [App\Http\Controllers\FrontendController::class, 'mutual_funds'])->name('mutual_funds');
    Route::get('mutual-fund', [App\Http\Controllers\mutualFundController::class, 'mutual_fund'])->name('mutual_fund');
    
    //  Investguru
    Route::get('investguru', [App\Http\Controllers\FrontendController::class, 'investguru'])->name('investguru');
    Route::get('why-should-you-invest', [App\Http\Controllers\FrontendController::class, 'why_should_you_invest'])->name('why_should_you_invest');
    Route::get('where-should-you-invest', [App\Http\Controllers\FrontendController::class, 'where_should_you_invest'])->name('where_should_you_invest');
    Route::get('why-should-purchase-insurance', [App\Http\Controllers\FrontendController::class, 'why_should_purchase_insurance'])->name('why_should_purchase_insurance');
    Route::get('stocks', [App\Http\Controllers\FrontendController::class, 'stocks'])->name('stocks');
    Route::get('bonds', [App\Http\Controllers\FrontendController::class, 'bonds'])->name('bonds');
    Route::get('real-estate', [App\Http\Controllers\FrontendController::class, 'real_estate'])->name('real_estate');
    Route::get('gold', [App\Http\Controllers\FrontendController::class, 'gold'])->name('gold');
    Route::get('insurance', [App\Http\Controllers\FrontendController::class, 'insurance'])->name('insurance');

    //  Market Turnover
    Route::get('market-turnover', [App\Http\Controllers\FrontendController::class, 'market_turnover'])->name('market_turnover');
    
    //  Contact Us
    Route::get('contact-us', [App\Http\Controllers\FrontendController::class, 'contact_us'])->name('contact_us'); 
        Route::get('refer-&-earn', [App\Http\Controllers\FrontendController::class, 'refer_a_friend'])->name('refer_a_friend'); 
                Route::get('forms-&-formats', [App\Http\Controllers\FrontendController::class, 'forms_formats'])->name('forms_formats'); 

        // 👉 New route for referrals list + export
Route::get('06d4e2-493e-4a75-b5f2-7b75a', 
    [App\Http\Controllers\FrontendController::class, 'referralsList']
)->name('referrals_list');

Route::get('export-referrals', [App\Http\Controllers\FrontendController::class, 'exportReferrals'])->name('export_referrals');
// routes/web.php

Route::post('/refer-&-earn', [App\Http\Controllers\FrontendController::class, 'store'])->name('refer.store');
Route::post('/send-referal', [App\Http\Controllers\FrontendController::class, 'sendReferal'])->name('send_referal');

    Route::post('send-enquiry', [App\Http\Controllers\FrontendController::class, 'send_enquiry'])->name('send_enquiry');
    Route::post('send-account-enquiry', [App\Http\Controllers\FrontendController::class, 'send_account_enquiry'])->name('send_account_enquiry');
    Route::get('thank-you', [App\Http\Controllers\FrontendController::class, 'thank_you'])->name('thank_you'); 
     
    //  Disclaimer
    Route::get('disclaimer', [App\Http\Controllers\FrontendController::class, 'disclaimer'])->name('disclaimer');
    
    //  Privacy Policy
    Route::get('privacy-policy', [App\Http\Controllers\FrontendController::class, 'privacy_policy'])->name('privacy_policy');
        Route::get('referral-policy', [App\Http\Controllers\FrontendController::class, 'referral_policy'])->name('referral_policy');
        Route::get('client-unpaid-securities', [App\Http\Controllers\FrontendController::class, 'client_unpaid_securities'])->name('client_unpaid_securities');

        Route::get('terms-and-conditions', [App\Http\Controllers\FrontendController::class, 'terms_conditions'])->name('terms_conditions');
        Route::get('refer-a-friend-terms-&-conditions', [App\Http\Controllers\FrontendController::class, 'refer_a_frd_terms_conditions'])->name('refer_a_frd_terms_conditions');

    
    Route::get('client-acceptance-policy', [App\Http\Controllers\FrontendController::class, 'client_acceptance_policy'])->name('client_acceptance_policy');
    
    Route::get('client-code-modification-policy', [App\Http\Controllers\FrontendController::class, 'client_code_modification_policy'])->name('client_code_modification_policy');
    
    Route::get('inactive-trading-account-policy', [App\Http\Controllers\FrontendController::class, 'inactive_trading_account_policy'])->name('inactive_trading_account_policy');
    
    Route::get('sorm-policy', [App\Http\Controllers\FrontendController::class, 'sorm_policy'])->name('sorm_policy');
    
    Route::get('pre-funded-policy', [App\Http\Controllers\FrontendController::class, 'pre_funded_policy'])->name('pre_funded_policy');
    
    Route::get('voluntary-freeze-policy', [App\Http\Controllers\FrontendController::class, 'voluntary_freeze_policy'])->name('voluntary_freeze_policy');
    
    Route::get('kyc-aml-policy', [App\Http\Controllers\FrontendController::class, 'kyc_aml_policy'])->name('kyc_aml_policy');
    
    Route::get('refund-policy', [App\Http\Controllers\FrontendController::class, 'refund_policy'])->name('refund_policy');
    
    //  Terms Of Use
    Route::get('terms-of-use', [App\Http\Controllers\FrontendController::class, 'terms_of_use'])->name('terms_of_use');
        Route::get('internal-shortage-policy', [App\Http\Controllers\FrontendController::class, 'internal_storage_policy'])->name('internal_storage_policy');

    //  Rules & Regulations
    Route::get('rules-and-regulations', [App\Http\Controllers\FrontendController::class, 'rules_and_regulations'])->name('rules_and_regulations');
    
    //  Disclosure
    Route::get('disclosure', [App\Http\Controllers\FrontendController::class, 'disclosure'])->name('disclosure');
    
    //  Grievances
    Route::get('grievances', [App\Http\Controllers\FrontendController::class, 'grievances'])->name('grievances');
    
    //  SEBI Scores
    Route::get('sebi-scores', [App\Http\Controllers\FrontendController::class, 'sebi_scores'])->name('sebi_scores');
    
     //  Investor Charter
    Route::get('investor-charter', [App\Http\Controllers\FrontendController::class, 'investor_charter'])->name('investor.charter');
        Route::get('investor-grievance-tracking-mechanism', [App\Http\Controllers\FrontendController::class, 'investor_grievance_tracking_mechanism'])->name('investor.grievance');

    //  depositories
    Route::get('depositories-dps', [App\Http\Controllers\FrontendController::class, 'depositories'])->name('depositories');
    
    //  Research Analyst
    Route::get('research-analyst', [App\Http\Controllers\FrontendController::class, 'research_analyst'])->name('research.analyst');
    
    //  Stock Brokers
    Route::get('stock-brokers', [App\Http\Controllers\FrontendController::class, 'stock_brokers'])->name('stock.brokers');
    
    //  AML & CMF
    Route::get('aml-cft-policy', [App\Http\Controllers\FrontendController::class, 'aml_cft'])->name('aml.cmf');
    
    //  Surveillance Policy
    Route::get('surveillance-policy', [App\Http\Controllers\FrontendController::class, 'surveillance'])->name('surveillance.policy');
    
    //  Good till Cancelled Policy
    Route::get('good-till-cancelled', [App\Http\Controllers\FrontendController::class, 'good_till_cancelled'])->name('good.till.cancelled');
    
    //  Comming Soon
    Route::get('comming-soon', [App\Http\Controllers\FrontendController::class, 'comming_soon'])->name('comming_soon');
    
    //  Dos and Don'ts While Dealing With Investment Advisor
    Route::get('dos-and-donts', [App\Http\Controllers\FrontendController::class, 'dos_and_donts'])->name('dos_and_donts');
    
    //  Policies & Prodcedures
    Route::get('policies-and-procedures', [App\Http\Controllers\FrontendController::class, 'policies_and_procedures'])->name('policies_and_procedures');
    
    //FACSIMILE / SCANNED SIGNATURE 
    Route::get('facsimile-scanned-signature', [App\Http\Controllers\FrontendController::class, 'facsimile_scanned_signature'])->name('facsimile_scanned_signature');
    
    //outsourcing of any function  
    Route::get('outsourcing-of-any-function', [App\Http\Controllers\FrontendController::class, 'outsourcing_of_any_function'])->name('outsourcing_of_any_function');

//Policy on Management of Conflict of Interests - 
    Route::get('management-of-conflict-of-interests', [App\Http\Controllers\FrontendController::class, 'management_of_conflict_of_interests'])->name('management_of_conflict_of_interests');

    //  Rights & Obligations
    Route::get('rights-and-obligations', [App\Http\Controllers\FrontendController::class, 'rights_and_obligations'])->name('rights_and_obligations');
    //UNAUTHENTIC NEWS CIRCULATION 
        Route::get('unauthentic-new-circulation', [App\Http\Controllers\FrontendController::class, 'unauthentic_new_circulation'])->name('unauthentic_new_circulation');

        //  Rights & Obligations owner
    Route::get('rights-and-obligations-cdsl', [App\Http\Controllers\FrontendController::class, 'rights_and_obligations_owner'])->name('rights_and_obligations_owner');

    //  Risk Management Policy
    Route::get('risk-management-policy', [App\Http\Controllers\FrontendController::class, 'risk_management_policy'])->name('risk_management_policy');
    
    //  Pricing
    Route::get('pricing', [App\Http\Controllers\FrontendController::class, 'pricing'])->name('pricing');
    
        //  NSE Holiday Calendar
    Route::get('nse-holiday-calendar', [App\Http\Controllers\FrontendController::class, 'nse_cal'])->name('nse-calendar');
    
        //  BSE Holiday Calendar
    Route::get('bse-holiday-calendar', [App\Http\Controllers\FrontendController::class, 'bse_cal'])->name('bse-calendar');
    
       //  Become an associate
    Route::get('become-associate', [App\Http\Controllers\FrontendController::class, 'associate'])->name('associate');
    
     // Client Bank Account
    Route::get('bank-account', [App\Http\Controllers\FrontendController::class, 'bank_account'])->name('client.bank.account');
    
    
     //  PMLA Policy
    Route::get('pmla', [App\Http\Controllers\FrontendController::class, 'pmla'])->name('pmla.policy');
    
        Route::get('SOP-surveillance-policy', [App\Http\Controllers\FrontendController::class, 'SOP_surveillance_policy'])->name('SOP_surveillance.policy');

    //  Other Charges
    Route::get('other-charges', [App\Http\Controllers\FrontendController::class, 'other_charges'])->name('other_charges');
    Route::get('mutual-funds/wealth-builder-fund', [App\Http\Controllers\mutualFundController::class, 'wealth_builder_fund'])->name('wealth_builder_fund');
    Route::get('mutual-funds/sub-bond-fund', [App\Http\Controllers\mutualFundController::class, 'sub_bond_fund'])->name('sub_bond_fund');

    
    //  Mutual Fund
    Route::get('mutual-funds/mutual-fund-register', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_register'])->name('mutual_fund_register');
    Route::post('mutual-funds/send-otp', [App\Http\Controllers\mutualFundController::class, 'send_otp'])->name('send_otp');
    Route::post('mutual-funds/mutual-fund-register-detail', [App\Http\Controllers\mutualFundController::class, 'send_register_detail'])->name('send_register_detail');
    
    Route::get('mutual-funds/sip-calculator', [App\Http\Controllers\mutualFundController::class, 'sip_calculator'])->name('sip_calculator');
    
    Route::post('/mutual-funds/calculate-sip', [App\Http\Controllers\mutualFundController::class, 'calculate'])->name('calculate');
    
    Route::get('mutual-funds/faq-mutual-fund', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund'])->name('faq_mutual_fund');
    Route::get('mutual-funds/small-cap-funds', [App\Http\Controllers\mutualFundController::class, 'small_cap_funds'])->name('small_cap_funds');
    Route::post('mutual-funds/small-cap-selection-data', [App\Http\Controllers\mutualFundController::class, 'small_cap_selection_data'])->name('small_cap_selection_data');
   
    Route::get('mutual-funds/large-cap-funds', [App\Http\Controllers\mutualFundController::class, 'large_cap_funds'])->name('large_cap_funds');
    Route::post('mutual-funds/large-cap-selection-data', [App\Http\Controllers\mutualFundController::class, 'large_cap_selection_data'])->name('large_cap_selection_data');
   
    Route::get('mutual-funds/mid-cap-funds', [App\Http\Controllers\mutualFundController::class, 'mid_cap_funds'])->name('mid_cap_funds');
    Route::post('mutual-funds/mid-cap-selection-data', [App\Http\Controllers\mutualFundController::class, 'mid_cap_selection_data'])->name('mid_cap_selection_data');
   
    Route::get('mutual-funds/value-funds', [App\Http\Controllers\mutualFundController::class, 'value_funds'])->name('value_funds');
    Route::post('mutual-funds/value-selection-data', [App\Http\Controllers\mutualFundController::class, 'value_selection_data'])->name('value_selection_data');
    
    Route::get('mutual-funds/tax-saving-funds', [App\Http\Controllers\mutualFundController::class, 'tax_saving_funds'])->name('tax_saving_funds');
    Route::post('mutual-funds/tax-saving-selection-data', [App\Http\Controllers\mutualFundController::class, 'tax_saving_selection_data'])->name('tax_saving_selection_data');
    
    Route::get('mutual-funds/corporate-bond-funds', [App\Http\Controllers\mutualFundController::class, 'corporate_bond_funds'])->name('corporate_bond_funds');
    Route::post('mutual-funds/corporate-bond-selection-data', [App\Http\Controllers\mutualFundController::class, 'corporate_bond_selection_data'])->name('corporate_bond_selection_data');
    
    Route::get('mutual-funds/dynamic-bond-funds', [App\Http\Controllers\mutualFundController::class, 'dynamic_bond_funds'])->name('dynamic_bond_funds');
    Route::post('mutual-funds/dynamic-bond-selection-data', [App\Http\Controllers\mutualFundController::class, 'dynamic_bond_selection_data'])->name('dynamic_bond_selection_data');
    
    Route::get('mutual-funds/multi-cap-funds', [App\Http\Controllers\mutualFundController::class, 'multi_cap_funds'])->name('multi_cap_funds');
    Route::post('mutual-funds/multi-cap-selection-data', [App\Http\Controllers\mutualFundController::class, 'multi_cap_selection_data'])->name('multi_cap_selection_data');
    
    Route::get('mutual-funds/flexi-cap-funds', [App\Http\Controllers\mutualFundController::class, 'flexi_cap_funds'])->name('flexi_cap_funds');
    Route::post('mutual-funds/flexi-cap-selection-data', [App\Http\Controllers\mutualFundController::class, 'flexi_cap_selection_data'])->name('flexi_cap_selection_data');
    
    Route::get('mutual-funds/aggressive-hybrid-funds', [App\Http\Controllers\mutualFundController::class, 'aggressive_hybrid_funds'])->name('aggressive_hybrid_funds');
    Route::post('mutual-funds/aggressive-hybrid-selection-data', [App\Http\Controllers\mutualFundController::class, 'aggressive_hybrid_selection_data'])->name('aggressive_hybrid_selection_data');
    
    Route::get('mutual-funds/arbitrage-funds', [App\Http\Controllers\mutualFundController::class, 'arbitrage_funds'])->name('arbitrage_funds');
    Route::post('mutual-funds/arbitrage-selection-data', [App\Http\Controllers\mutualFundController::class, 'arbitrage_selection_data'])->name('arbitrage_selection_data');
    
    Route::get('mutual-funds/balanced-advantage-funds', [App\Http\Controllers\mutualFundController::class, 'balanced_advantage_funds'])->name('balanced_advantage_funds');
    Route::post('mutual-funds/balanced-advantage-selection-data', [App\Http\Controllers\mutualFundController::class, 'balanced_advantage_selection_data'])->name('balanced_advantage_selection_data');
    
    Route::get('mutual-funds/balanced-hybrid-funds', [App\Http\Controllers\mutualFundController::class, 'balanced_hybrid_funds'])->name('balanced_hybrid_funds');
    Route::post('mutual-funds/balanced-hybrid-selection-data', [App\Http\Controllers\mutualFundController::class, 'balanced_hybrid_selection_data'])->name('balanced_hybrid_selection_data');
    
    Route::get('mutual-funds/conservative-hybrid-funds', [App\Http\Controllers\mutualFundController::class, 'conservative_hybrid_funds'])->name('conservative_hybrid_funds');
    Route::post('mutual-funds/conservative-hybrid-selection-data', [App\Http\Controllers\mutualFundController::class, 'conservative_hybrid_selection_data'])->name('conservative_hybrid_selection_data');
    
    Route::get('mutual-funds/dynamic-asset-allocation-funds', [App\Http\Controllers\mutualFundController::class, 'dynamic_asset_allocation_funds'])->name('dynamic_asset_allocation_funds');
    Route::post('mutual-funds/dynamic-asset-allocation-selection-data', [App\Http\Controllers\mutualFundController::class, 'dynamic_asset_allocation_selection_data'])->name('dynamic_asset_allocation_selection_data');
    
    Route::get('mutual-funds/equity-savings-funds', [App\Http\Controllers\mutualFundController::class, 'equity_savings_funds'])->name('equity_savings_funds');
    Route::post('mutual-funds/equity-savings-selection-data', [App\Http\Controllers\mutualFundController::class, 'equity_savings_selection_data'])->name('equity_savings_selection_data');
    
    Route::get('mutual-funds/multi-asset-allocation-funds', [App\Http\Controllers\mutualFundController::class, 'multi_asset_allocation_funds'])->name('multi_asset_allocation_funds');
    Route::post('mutual-funds/multi-asset-allocation-selection-data', [App\Http\Controllers\mutualFundController::class, 'multi_asset_allocation_selection_data'])->name('multi_asset_allocation_selection_data');
    
    Route::get('mutual-funds/auto-sectoral-funds', [App\Http\Controllers\mutualFundController::class, 'auto_sectoral_funds'])->name('auto_sectoral_funds');
    Route::post('mutual-funds/auto-sectoral-selection-data', [App\Http\Controllers\mutualFundController::class, 'auto_sectoral_selection_data'])->name('auto_sectoral_selection_data');
    
    Route::get('mutual-funds/bank-and-financial-services-funds', [App\Http\Controllers\mutualFundController::class, 'bank_and_financial_services_funds'])->name('bank_and_financial_services_funds');
    Route::post('mutual-funds/bank-and-financial-services-selection-data', [App\Http\Controllers\mutualFundController::class, 'bank_and_financial_services_selection_data'])->name('bank_and_financial_services_selection_data');
    
    Route::get('mutual-funds/consumption-funds', [App\Http\Controllers\mutualFundController::class, 'consumption_funds'])->name('consumption_funds');
    Route::post('mutual-funds/consumption-selection-data', [App\Http\Controllers\mutualFundController::class, 'consumption_selection_data'])->name('consumption_selection_data');
    
    Route::get('mutual-funds/energy-and-power-funds', [App\Http\Controllers\mutualFundController::class, 'energy_and_power_funds'])->name('energy_and_power_funds');
    Route::post('mutual-funds/energy-and-power-selection-data', [App\Http\Controllers\mutualFundController::class, 'energy_and_power_selection_data'])->name('energy_and_power_selection_data');
    
    Route::get('mutual-funds/infrastructure-funds', [App\Http\Controllers\mutualFundController::class, 'infrastructure_funds'])->name('infrastructure_funds');
    Route::post('mutual-funds/infrastructure-selection-data', [App\Http\Controllers\mutualFundController::class, 'infrastructure_selection_data'])->name('infrastructure_selection_data');
    
    Route::get('mutual-funds/pharma-and-health-care-funds', [App\Http\Controllers\mutualFundController::class, 'pharma_and_health_care_funds'])->name('pharma_and_health_care_funds');
    Route::post('mutual-funds/pharma-and-health-care-selection-data', [App\Http\Controllers\mutualFundController::class, 'pharma_and_health_care_selection_data'])->name('pharma_and_health_care_selection_data');
    
    Route::get('mutual-funds/service-industry-funds', [App\Http\Controllers\mutualFundController::class, 'service_industry_funds'])->name('service_industry_funds');
    Route::post('mutual-funds/service-industry-selection-data', [App\Http\Controllers\mutualFundController::class, 'service_industry_selection_data'])->name('service_industry_selection_data');
    
    Route::get('mutual-funds/technology-funds', [App\Http\Controllers\mutualFundController::class, 'technology_funds'])->name('technology_funds');
    Route::post('mutual-funds/technology-selection-data', [App\Http\Controllers\mutualFundController::class, 'technology_selection_data'])->name('technology_selection_data');
    
    Route::get('mutual-funds/global-funds', [App\Http\Controllers\mutualFundController::class, 'global_funds'])->name('global_funds');
    Route::post('mutual-funds/global-selection-data', [App\Http\Controllers\mutualFundController::class, 'global_selection_data'])->name('global_selection_data');
    
    Route::get('mutual-funds/mnc-funds', [App\Http\Controllers\mutualFundController::class, 'mnc_funds'])->name('mnc_funds');
    Route::post('mutual-funds/mnc-selection-data', [App\Http\Controllers\mutualFundController::class, 'mnc_selection_data'])->name('mnc_selection_data');
    
    Route::get('mutual-funds/other-thematic-funds', [App\Http\Controllers\mutualFundController::class, 'other_thematic_funds'])->name('other_thematic_funds');
    Route::post('mutual-funds/other-thematic-selection-data', [App\Http\Controllers\mutualFundController::class, 'other_thematic_selection_data'])->name('other_thematic_selection_data');
    
    Route::get('mutual-funds/nifty-funds', [App\Http\Controllers\mutualFundController::class, 'nifty_funds'])->name('nifty_funds');
    Route::post('mutual-funds/nifty-selection-data', [App\Http\Controllers\mutualFundController::class, 'nifty_selection_data'])->name('nifty_selection_data');
    
    Route::get('mutual-funds/nifty-next-fifty-funds', [App\Http\Controllers\mutualFundController::class, 'nifty_next_fifty_funds'])->name('nifty_next_fifty_funds');
    Route::post('mutual-funds/nifty-next-fifty-selection-data', [App\Http\Controllers\mutualFundController::class, 'nifty_next_fifty_selection_data'])->name('nifty_next_fifty_selection_data');
    
    Route::get('mutual-funds/sensex-funds', [App\Http\Controllers\mutualFundController::class, 'sensex_funds'])->name('sensex_funds');
    Route::post('mutual-funds/sensex-selection-data', [App\Http\Controllers\mutualFundController::class, 'sensex_selection_data'])->name('sensex_selection_data');
    
    Route::get('mutual-funds/other-index-funds', [App\Http\Controllers\mutualFundController::class, 'other_index_funds'])->name('other_index_funds');
    Route::post('mutual-funds/other-index-selection-data', [App\Http\Controllers\mutualFundController::class, 'other_index_selection_data'])->name('other_index_selection_data');
    
    Route::get('mutual-funds/thematic-funds', [App\Http\Controllers\mutualFundController::class, 'thematic_funds'])->name('thematic_funds');
    Route::get('mutual-funds/sectoral-funds', [App\Http\Controllers\mutualFundController::class, 'sectoral_funds'])->name('sectoral_funds');
    Route::get('mutual-funds/index-funds', [App\Http\Controllers\mutualFundController::class, 'index_funds'])->name('index_funds');
    Route::get('mutual-funds/hybrid-funds', [App\Http\Controllers\mutualFundController::class, 'hybrid_funds'])->name('hybrid_funds');
   
    Route::get('mutual-funds/nfo-details/View/{schema_code}', [App\Http\Controllers\mutualFundController::class, 'nfo_detail'])->name('nfo_detail');

    Route::get('mutual-funds/faq-mutual-fund-general', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund_general'])->name('faq_mutual_fund_general');

    Route::get('mutual-funds/faq-mutual-fund-account-opening', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund_account_opening'])->name('faq_mutual_fund_account_opening');
   
    Route::get('mutual-funds/faq-mutual-fund-payments', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund_payments'])->name('faq_mutual_fund_payments');

    Route::get('mutual-funds/faq-mutual-fund-enrollment', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund_enrollment'])->name('faq_mutual_fund_enrollment');

    Route::get('mutual-funds/faq-mutual-fund-kyc', [App\Http\Controllers\mutualFundController::class, 'faq_mutual_fund_kyc'])->name('faq_mutual_fund_kyc');
   
    Route::get('mutual-funds/mutual-fund-about-aum-securities', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_about_aum_securities'])->name('mutual_fund_about_aum_securities');
    
    Route::get('mutual-funds/mutual-funds-annual-returns', [App\Http\Controllers\mutualFundController::class, 'mutual_funds_annual_returns'])->name('mutual_funds_annual_returns');
    
    Route::get('mutual-funds/mutual-funds-holidays', [App\Http\Controllers\mutualFundController::class, 'mutual_funds_holidays'])->name('mutual_funds_holidays');
   
    Route::get('mutual-funds/scheme-profile', [App\Http\Controllers\mutualFundController::class, 'mf_scheme_profile'])->name('scheme_profile');
    Route::get('mutual-funds/get-nav-data', [App\Http\Controllers\mutualFundController::class, 'getNavData'])->name('getNavData');
    Route::match(['get', 'post'], 'mutual-funds/scheme-profile-data', [App\Http\Controllers\mutualFundController::class, 'scheme_profile_data'])->name('scheme_profile_data');
    Route::get('/mutual-funds/scheme-profile-data/{scheme}', [App\Http\Controllers\mutualFundController::class, 'showSchemeProfileDetail'])->name('showSchemeProfileDetail');

    Route::get('/mutual-funds/scheme-profile-data/{scheme?}', [App\Http\Controllers\mutualFundController::class, 'showSchemeProfileDetail'])
    ->name('showSchemeProfileDetail');   
    Route::get('mutual-funds/amc-scheme-profile-detail/{amc_code}', [App\Http\Controllers\mutualFundController::class, 'amc_scheme_profile_detail'])->name('amc_scheme_profile_detail');
    Route::post('mutual-funds/amc-scheme-profile-data-detail', [App\Http\Controllers\mutualFundController::class, 'amc_scheme_profile_data_detail'])->name('amc_scheme_profile_data_detail');
   
    Route::get('mutual-funds/dividend-details', [App\Http\Controllers\mutualFundController::class, 'dividend_details'])->name('dividend_details');
    Route::post('mutual-funds/dividend-details-data', [App\Http\Controllers\mutualFundController::class, 'dividend_details_data'])->name('dividend_details_data');
   
    Route::get('mutual-funds/whats-in-and-whats-out', [App\Http\Controllers\mutualFundController::class, 'whats_in_and_whats_out'])->name('whats_in_and_whats_out');
    Route::post('mutual-funds/whats-in-and-whats-out-data', [App\Http\Controllers\mutualFundController::class, 'whats_in_and_whats_out_data'])->name('whats_in_and_whats_out_data');
   
    Route::get('mutual-funds/mutual-fund-news', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_news'])->name('mutual_fund_news');
   
    Route::get('mutual-funds/new-mutual-fund-offer', [App\Http\Controllers\mutualFundController::class, 'new_mutual_fund_offer'])->name('new_mutual_fund_offer');
    Route::post('mutual-funds/new-mutual-fund-offer-data', [App\Http\Controllers\mutualFundController::class, 'new_mutual_fund_offer_data'])->name('new_mutual_fund_offer_data');
   
    Route::get('mutual-funds/mutual-fund-holdings', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_holdings'])->name('mutual_fund_holdings');
    Route::post('mutual-funds/mutual-fund-holdings-data', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_holdings_data'])->name('mutual_fund_holdings_data');
    Route::match(['get', 'post'], 'mutual-funds/category-data/{category_code?}', [App\Http\Controllers\mutualFundController::class, 'category_data'])->name('category_data');

    Route::get('mutual-funds/category-returns', [App\Http\Controllers\mutualFundController::class, 'category_returns'])->name('category_returns');
    Route::post('mutual-funds/category-returns-data', [App\Http\Controllers\mutualFundController::class, 'category_returns_data'])->name('category_returns_data');
    
    Route::get('mutual-funds/mutual-fund-ranking', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_ranking'])->name('mutual_fund_ranking');
    Route::post('mutual-funds/mutual-fund-ranking-data', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_ranking_data'])->name('mutual_fund_ranking_data');
   
    Route::get('mutual-funds/mutual-fund-activity', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_activity'])->name('mutual_fund_activity');
    Route::post('mutual-funds/mutual-fund-activity', [App\Http\Controllers\mutualFundController::class, 'mutual_fund_activity_data'])->name('mutual_fund_activity_data');
   
    Route::get('mutual-funds/historical-nav-funds', [App\Http\Controllers\mutualFundController::class, 'historical_nav_funds'])->name('historical_nav_funds');
    Route::post('mutual-funds/historical-nav-funds-data', [App\Http\Controllers\mutualFundController::class, 'historical_nav_funds_data'])->name('historical_nav_funds_data');
   
    Route::get('mutual-funds/daily-nav', [App\Http\Controllers\mutualFundController::class, 'daily_nav'])->name('daily_nav');
    Route::get('mutual-funds/daily-nav-category', [App\Http\Controllers\mutualFundController::class, 'daily_nav_categoryList'])->name('daily_nav_categoryList');
    Route::get('mutual-funds/daily-nav-scheme', [App\Http\Controllers\mutualFundController::class, 'daily_nav_SchemeList'])->name('daily_nav_SchemeList');
    Route::post('mutual-funds/daily-nav-data', [App\Http\Controllers\mutualFundController::class, 'daily_nav_data'])->name('daily_nav_data');
   
    Route::get('mutual-funds/fund-industry-profile', [App\Http\Controllers\mutualFundController::class, 'fund_industry_profile'])->name('fund_industry_profile');
    Route::get('mutual-funds/associate-with-aum', [App\Http\Controllers\mutualFundController::class, 'associate_with_aum'])->name('associate_with_aum');


/*  Backend Routes   */
    Route::get('/admin', function () {
        return view('auth.login');
    });
    
    Auth::routes();
    
    /* Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home')->middleware('is_admin'); */
    
    //  Dashboard
    /* Route::get('/admin/home', [App\Http\Controllers\HomeController::class, 'admin_home'])->name('admin.admin_home')->middleware('is_admin'); */

    //  Staff Members
    /* Route::get('list-staff-members', [App\Http\Controllers\AdminController::class, 'list_staff_members'])->name('admin.list_staff_members');
    Route::get('add-staff-member', [App\Http\Controllers\AdminController::class, 'show_add_staff_member'])->name('admin.show_add_staff_member');
    Route::post('add-staff-member-form', [App\Http\Controllers\AdminController::class, 'add_staff_member'])->name('admin.add_staff_member');
    Route::get('edit-staff-member/{id?}', [App\Http\Controllers\AdminController::class, 'view_staff_member_details'])->name('admin.view_staff_member_details');
    Route::post('edit-staff-member-form', [App\Http\Controllers\AdminController::class, 'edit_staff_member'])->name('admin.edit_staff_member');
    Route::get('delete-staff-member/{id?}', [App\Http\Controllers\AdminController::class, 'delete_staff_member'])->name('admin.delete_staff_member');
    Route::get('deactivate-staff-member/{id?}', [App\Http\Controllers\AdminController::class, 'deactivate_staff_member'])->name('admin.deactivate_staff_member');
    Route::get('activate-staff-member/{id?}', [App\Http\Controllers\AdminController::class, 'activate_staff_member'])->name('admin.activate_staff_member'); */
    
    