@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Recharge Wallet</u></h4>
						<div class="card-content">
							<form action="{{route('admin.recharge_user_wallet')}}" method="post">
							{{csrf_field()}}
								<input type="hidden" name="user_id" value="{{$fetch_user_details->id}}">
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-6">
												<label>Recharge Pack <span class="text-danger"> *</span></label>
												<select class="form-control" name="wallet_amount">
													<option value="">Select Recharge Pack</option>
													@php
														$list_recharge_packs = DB::table('master_recharge_packs')
																			->where('status','=','1')
																			->get();
													@endphp

													@foreach($list_recharge_packs AS $list_recharge_packs_ind)
														@php
															$formatted_amount = number_format($list_recharge_packs_ind->amount, 2, '.', '');
															$formatted_amount = rtrim($formatted_amount, '0');
															$formatted_amount = rtrim($formatted_amount, '.');
														@endphp
														
														<option value="{{$list_recharge_packs_ind->amount}}">{{$list_recharge_packs_ind->name}} - {{$formatted_amount}}</option>
													@endforeach
												</select>

												@if ($errors->has('wallet_amount'))
													<span class="text-danger">{{ $errors->first('wallet_amount') }}</span>
												@endif
											</div>
										</div>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-md-12">
										<button type="submit" name="submit" class="btn btn-primary btn-sm waves-effect waves-light">Submit</button>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
