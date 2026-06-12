@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Products</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>Image</th>
									<th>Product Name</th>
									<th>Amount</th> 
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_products) > 0)
									@foreach($list_products as $list_products_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td><img src="{{asset('public/assets/images/products/'.$list_products_ind->img_src)}}" style="width: 150px; height:100px;"></td>
											<td>{{$list_products_ind->name}}</td>
											<td>{{round($list_products_ind->amount)}}</td> 
											<td>
												<a href="{{route('admin.view_product_details')}}/{{$list_products_ind->id}}" class="btn btn-xs btn-warning" title="Edit"><i class="fa fa-pencil" aria-hidden="true"></i></a>

												<a href="javascript:void(0)" class="btn btn-xs btn-danger" title="Delete" onclick="confirm_delete({{$list_products_ind->id}})"><i class="fa fa-trash" aria-hidden="true"></i></a>

												@if($list_products_ind->status == 1)
													<a href="{{route('admin.deactivate_product')}}/{{$list_products_ind->id}}" class="btn btn-xs btn-danger" title="Deactivate Product"><i class="fa fa-thumbs-down" aria-hidden="true"></i></a>
												@else
													<a href="{{route('admin.activate_product')}}/{{$list_products_ind->id}}" class="btn btn-xs btn-success" title="Activate Product"><i class="fa fa-thumbs-up" aria-hidden="true"></i></a>
												@endif

												<script>
													function confirm_delete(id) 
													{
														var confirmation = confirm("Are you sure you want to delete this product?");
														
														if(confirmation)
														{
															window.location.href = "{{route('admin.delete_product')}}/"+id;
														}
													}
												</script>
											</td> 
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
				
