@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Recharge Packages</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Name</th>
									<th>Amount</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_recharge_packages) > 0)
									@foreach($list_recharge_packages as $list_recharge_packages_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_recharge_packages_ind->name}}</td>
											<td>{{round($list_recharge_packages_ind->amount)}}</td> 
											<td>
												<a href="{{route('admin.view_recharge_package_details')}}/{{$list_recharge_packages_ind->id}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_recharge_packages_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this package?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_recharge_package')}}/"+id;
														}
													}
												</script>
											</td> 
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
				
