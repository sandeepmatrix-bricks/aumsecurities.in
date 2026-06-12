@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Users</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Name</th>
									<th>Mobile No.</th> 
									<th>Email</th>
									<th>Wallet Amount</th>
									<th>Action</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_users) > 0)
									@foreach($list_users as $list_users_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_users_ind->name}}</td>
											<td>{{$list_users_ind->mobile_no}}</td> 
											<td>{{$list_users_ind->email}}</td>
											<td>Rs.{{round($list_users_ind->wallet_amount)}}</td>
											<td>
												<a href="{{route('admin.show_recharge_user_wallet',['id' => $list_users_ind->id])}}" class="btn btn-xs btn-success" title="Recharge Wallet">Recharge Wallet</a>

												<a href="{{route('admin.list_user_wallet_transaction_history',['id' => $list_users_ind->id])}}" class="btn btn-xs btn-primary" title="Wallet History">Wallet History</a>
												
												<a href="{{route('admin.show_send_user_notification',['id' => $list_users_ind->id])}}" class="btn btn-xs btn-info" title="Send Notification">Send Notification</a>
											</td>
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="6" class="text-danger text-center">List Is Empty!</td>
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
				
