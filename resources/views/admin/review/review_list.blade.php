@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Staff Members</h4>
					<div class="table-responsive">
						<table class="table datatable table-bordered">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>User Name</th>
									<th>Astrologer Name</th>
									<th>Comment</th>
									<th>Action</th> 
								</tr> 
							</thead> 
							<tbody> 
							<?php
							
							$review =DB::table('review')
							->select('review.*','u1.id as u1_id','u1.name','u2.name as astro_name')
                            ->join('users as u1', 'u1.id', '=', 'review.user_id')
                            ->join('users as u2', 'u2.id', '=', 'review.astro_id')
                            ->whereNull('review.deleted_dt')
							->get();
							
							?>
								<?php $i = 1; ?>
								@if(COUNT($review) > 0)
									@foreach($review as $val)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$val->name}}</td>
											<td>{{$val->astro_name}}</td>
											<td>{{$val->comment}}</td>
											<td>
												@if($val->status == 1)
													<a href="{{ route('admin.deactivate_review', ['id' => $val->id]) }}" class="btn btn-xs btn-danger" title="Deactivate"><i class="fa fa-thumbs-down" aria-hidden="true"></i></a>
												@else
													<a href="{{ route('admin.activate_review', ['id' => $val->id]) }}" class="btn btn-xs btn-success" title="Activate"><i class="fa fa-thumbs-up" aria-hidden="true"></i></a>
												@endif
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
				
