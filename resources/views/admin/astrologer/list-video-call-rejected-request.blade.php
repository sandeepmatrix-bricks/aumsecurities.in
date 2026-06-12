@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<h4 class="box-title">List Video Call Rejected Request</h4>
					<div class="table-responsive">
                        @if(COUNT($list_video_call_rejected_request) > 0)
                            @php $datatable = " datatable"; @endphp
                        @else
                            @php $datatable = ""; @endphp
                        @endif
						
                        <table class="table table-bordered {{ $datatable }}">
							<thead> 
								<tr> 
									<th>Sr No.</th>
									<th>User Name</th>
									<th>Astrologer Name</th>
                                    <th>Reason</th> 
									<th>Date</th> 
								</tr> 
							</thead> 
							<tbody> 
								<?php $i = 1; ?>
								@if(COUNT($list_video_call_rejected_request) > 0)
									@foreach($list_video_call_rejected_request as $list_video_call_rejected_request_ind)
										<tr> 
											<th scope="row">{{$i++}}</th>
											<td>{{$list_video_call_rejected_request_ind->user_name}}</td>
											<td>{{$list_video_call_rejected_request_ind->astrologer_name}}</td> 
											<td>{{$list_video_call_rejected_request_ind->remark}}</td>
                                            <td>{{date('d-m-Y', strtotime($list_video_call_rejected_request_ind->created_at))}}</td> 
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
				
