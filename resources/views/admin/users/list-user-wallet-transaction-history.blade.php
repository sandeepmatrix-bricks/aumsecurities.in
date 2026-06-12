@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">Wallet Transaction History - {{$fetch_user_details->name}}</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Amount</th>
									<th>Transaction Type</th>
									<th>Remark</th>
									<th>Date</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_user_wallet_transaction_history) > 0)
									@foreach($list_user_wallet_transaction_history as $list_user_wallet_transaction_history_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>Rs.{{round($list_user_wallet_transaction_history_ind->amount)}}</td>
											<td>{{ucfirst($list_user_wallet_transaction_history_ind->transaction_type)}}</td>
											<td>{{$list_user_wallet_transaction_history_ind->remark}}</td>
											<td>{{date('d-M-Y', strtotime($list_user_wallet_transaction_history_ind->created_at))}}</td>
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="5" class="text-danger text-center">List Is Empty!</td>
									</tr>
								@endif
							</tbody> 
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
				
