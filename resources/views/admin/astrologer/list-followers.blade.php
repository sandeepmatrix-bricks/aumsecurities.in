@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Followers</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>User Name</th>
									<th>Mobile No.</th> 
									<th>Email</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_followers) > 0)
									@foreach($list_followers as $list_followers_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_followers_ind->name}}</td>
											<td>{{$list_followers_ind->mobile_no}}</td> 
											<td>{{$list_followers_ind->email}}</td> 
										</tr> 
									@endforeach
								@else
									<tr>
										<td colspan="4" class="text-danger text-center">List Is Empty!</td>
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
<style>
	.banner-section 
	{
		display: flex;
		justify-content: space-between;
		align-items: center;
	}
</style>
				
