@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<h4 class="box-title"><u>Add SEO Tag</u></h4>
						<div class="card-content">
							<form action="{{route('admin.add_seo_tag')}}" method="post">
							{{csrf_field()}}
								<div class="row">
									<div class="col-md-12">
										<div class="form-group row">
											<div class="col-md-12">
												<label>Page Name <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="page_name" placeholder="Enter Your Page Name" required>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Page URL <span class="text-danger"> *</span></label>
												<input type="text" class="form-control" name="page_url" placeholder="Enter Your Page URL" required>
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Title</label>
												<input type="text" class="form-control" name="meta_title" placeholder="Enter Your Meta Title">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Description</label>
												<input type="text" class="form-control" name="meta_description" placeholder="Enter Your Meta Description">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Keywords</label>
												<input type="text" class="form-control" name="meta_keywords" placeholder="Enter Your Meta Keywords">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Meta Author</label>
												<input type="text" class="form-control" name="meta_author" placeholder="Enter Your Meta Author">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Canonical Tag</label>
												<input type="text" class="form-control" name="canonical_tag" placeholder="Enter Your Canonical Tag">
											</div>
										</div>
										<div class="form-group row">
											<div class="col-md-12">
												<label>Hreflang Tag</label>
												<input type="text" class="form-control" name="hreflang_tag" placeholder="Enter Your Hreflang Tag">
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