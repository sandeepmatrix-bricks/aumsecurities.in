@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Orders</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Name</th>
									<th>Mobile No.</th>
									<th>Order Amount</th>
									<th>Order Date</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_orders) > 0)
									@foreach($list_orders as $list_orders_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{ $list_orders_ind->name }}</td>
											<td>{{$list_orders_ind->mobile_no}}</td>
											<td>Rs.{{round($list_orders_ind->total_order_amount)}}</td> 
											<td>{{ date('d-M-Y', strtotime($list_orders_ind->created_at))}}</td>
											<td>
												<a href="{{route('admin.view_order_details')}}/{{$list_orders_ind->id}}" class="btn btn-sm btn-primary" title="View Order Details"><i class="fa fa-eye" aria-hidden="true"> View Order Details</i></a>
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
				
