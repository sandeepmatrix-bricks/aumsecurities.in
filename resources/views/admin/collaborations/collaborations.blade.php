@extends('layouts.admin-header')

@section('content')
<div id="wrapper">
	<div class="main-content">
		<div class="row row-inline-block small-spacing">
			<div class="col-xs-12">
				<div class="box-content">
					<div class="col-md-12">
						<button class="accordion" id="manage_basic_details">Collaboration Basic Details</button>
                        <div class="accordion_list" id="basic_details">
                            
                        </div>

                        <button class="accordion" id="manage_collaborations">List Collaborations</button>
                        <div class="accordion_list" id="collaborations">

                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $("#manage_basic_details").click(function() {
                var accordion_list = $(this).next(".accordion_list");

                if(accordion_list.is(":visible")) 
                {
                    accordion_list.slideUp();
                    $(this).removeClass("active");
                } 
                else 
                {
                    accordion_list.slideDown();
                    $(this).addClass("active");

                    if(accordion_list.children().length === 0) 
                    {
                        $.ajax({
                            url: "{{ route('admin.view_collaboration_basic_details')}}",
                            method: "GET",
                            success: function(data) {
                                accordion_list.html(data);
                            }
                        });
                    }
                }
            });

            $("#manage_collaborations").click(function() {
                var accordion_list = $(this).next(".accordion_list");

                if(accordion_list.is(":visible")) 
                {
                    accordion_list.slideUp();
                    $(this).removeClass("active");
                } 
                else 
                {
                    accordion_list.slideDown();
                    $(this).addClass("active");

                    if(accordion_list.children().length === 0) 
                    {
                        $.ajax({
                            url: "{{ route('admin.list_collaborations')}}",
                            method: "GET",
                            success: function(data) {
                                accordion_list.html(data);
                            }
                        });
                    }
                }
            });
        });
    </script>

    <style>
        .accordion_list
        {
            margin-top: 20px;
        }
        .accordion 
        {
            background-color: #eee;
            color: #444;
            cursor: pointer;
            padding: 18px;
            width: 100%;
            border: none;
            text-align: left;
            outline: none;
            font-size: 15px;
            transition: 0.4s;
        }

        .active, .accordion:hover 
        {
            background-color: #ccc; 
        }

        .accordion_list 
        {
            padding: 0 18px;
            display: none;
            background-color: white;
            overflow: hidden;
        }
    </style>
