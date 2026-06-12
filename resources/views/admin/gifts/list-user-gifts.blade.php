@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List User Gifts</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>User Name</th>
									<th>Astrologer Name</th>
									<th>Gift</th>
									<th>Amount</th>
									<th>Date</th>
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_user_gifts) > 0)
									@foreach($list_user_gifts as $list_user_gifts_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_user_gifts_ind->user_name}}</td>
											<td>{{$list_user_gifts_ind->astrologer_name}}</td>
											<td>{{$list_user_gifts_ind->gift_name}}</td>
											<td>{{round($list_user_gifts_ind->amount)}}</td>
											<td>{{date('d-m-Y', strtotime($list_user_gifts_ind->created_at))}}</td>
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
				
