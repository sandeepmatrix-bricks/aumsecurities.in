<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use DB;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
	//	Staff Members
    /*public function list_staff_members()
	{
		$list_staff_members = DB::table('users')
							->where('role_id','=','4')
							->get();

		return view('admin.staff-members.list-staff-members',compact('list_staff_members'));
	}

	public function show_add_staff_member()
	{
		return view('admin.staff-members.add-staff-member');
	}

	public function add_staff_member(Request $request)
	{
		$name = $request->input('name');
		$mobile_no = $request->input('mobile_no');
		$email_addr = $request->input('email_addr');
		$designation = $request->input('designation');
		$img_src = $request->file('img_src');

		$validatedData = $request->validate([
			'name' => 'required',
			'mobile_no' => 'required|regex:/^[6-9]\d{9}$/',
			'email_addr' => 'required',
			'designation' => 'required',
			'img_src' => 'required|image|mimes:jpeg,png,jpg,webp',
		],
		[
			'name.required' => 'Please enter name',
			'mobile_no.required' => 'Please enter mobile number',
			'mobile_no.regex' => 'Please enter a valid mobile number',
			'email_addr.required' => 'Please enter email address',
			'designation.required' => 'Please enter designation',
			'img_src.required' => 'Please upload image'
		]);

		if($request->hasFile('img_src')) 
		{
            $uploaded_img_src = Str::random(20).'.'.$img_src->getClientOriginalExtension();
            $img_src->move(public_path('assets/images/staff-members'), $uploaded_img_src);
        }

		$password = Str::random(8);
		$enc_password = Hash::make($password);

		$values=array('name'=>$name,'mobile_no'=>$mobile_no,'email'=>$email_addr,'designation'=>$designation,'img_src'=>$uploaded_img_src,'password'=>$enc_password,'role_id'=>'4','is_admin'=>'1');
		
		$insert_query 	= DB::table('users')
						->insert($values);

		// Send Mail
		Mail::to($email_addr)->send(new StaffMembersLoginCredentials($email_addr, $password));
		
		return redirect()->route('admin.list_staff_members');
	}

	public function view_staff_member_details($id)
	{
		$staff_member_id = $id;
		
		$fetch_staff_member_details = DB::table('users')
									->where('id','=',$staff_member_id)
									->first();
		
		return view('admin.staff-members.edit-staff-member',compact('fetch_staff_member_details'));
	}

	public function edit_staff_member(Request $request)
	{
		$staff_member_id = $request->input('staff_member_id');
		$name = $request->input('name');
		$mobile_no = $request->input('mobile_no');
		$email_addr = $request->input('email_addr');
		$designation = $request->input('designation');
		$img_src = $request->file('img_src');
		$old_img_src = $request->input('old_img_src');

		$validatedData = $request->validate([
			'name' => 'required',
			'mobile_no' => 'required|regex:/^[6-9]\d{9}$/',
			'email_addr' => 'required',
			'designation' => 'required',
		],
		[
			'name.required' => 'Please enter name',
			'mobile_no.required' => 'Please enter mobile number',
			'mobile_no.regex' => 'Please enter a valid mobile number',
			'email_addr.required' => 'Please enter email address',
			'designation.required' => 'Please enter designation'
		]);

		if($request->hasFile('img_src')) 
		{
            $uploaded_img_src = Str::random(20).'.'.$img_src->getClientOriginalExtension();
            $img_src->move(public_path('assets/images/staff-members'), $uploaded_img_src);
        }
		else
		{
			$uploaded_img_src = $old_img_src;
		}

		$updated_at = now()->timezone('Asia/Kolkata');

		$values=array('name'=>$name,'mobile_no'=>$mobile_no,'email'=>$email_addr,'designation'=>$designation,'img_src'=>$uploaded_img_src,'updated_at'=>$updated_at);
		
		$update_query 	= DB::table('users')
						->where('id','=',$staff_member_id)
						->update($values);
		
		return redirect()->route('admin.list_staff_members');
	}

	public function delete_staff_member($id)
	{
		$staff_member_id = $id;
		
		$delete_query 	= DB::table('users')
						->where('id','=',$staff_member_id)
						->limit(1)
						->delete();
		
		return redirect()->back();
	}

	public function deactivate_staff_member($id)
	{
		$staff_member_id = $id;

		//$updated_by = Auth::id();
		$updated_at = now()->timezone('Asia/Kolkata');

		$values=array('status'=>'0','updated_at'=>$updated_at);
		
		$update_query 	= DB::table('users')
						->where('id','=',$staff_member_id)
						->update($values);
		
		return redirect()->back();
	}

	public function activate_staff_member($id)
	{
		$staff_member_id = $id;

		//$updated_by = Auth::id();
		$updated_at = now()->timezone('Asia/Kolkata');

		$values=array('status'=>'1','updated_at'=>$updated_at);
		
		$update_query 	= DB::table('users')
						->where('id','=',$staff_member_id)
						->update($values);
		
		return redirect()->back();
	}*/
}
