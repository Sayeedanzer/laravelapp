<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\user;
use App\Models\phone_number;
use App\Models\lead;
use App\Models\followsup;
use App\Models\FollowUp;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ApiUserController extends Controller
{
    //



    public function profile()
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        return response()->json(auth()->user());
    }

    public function get_my_details(Request $request)
    {


        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $data = phone_number::all();

        $today_added_numbers = phone_number::whereDate('date_added', now())
            ->where('staff_id', auth()->user()->id)
            ->count();

        $pending_calls = phone_number::where('call_status', 'pending')
            ->where('staff_id', auth()->user()->id)
            ->count();

        $all_numbers = phone_number::where('staff_id', auth()->user()->id)
            ->when(
                $request->filled('call_status'),
                fn($q) => $q->whereRaw('LOWER(call_status) = ?', [strtolower($request->call_status)]),
                fn($q) => $q->whereRaw('LOWER(call_status) = ?', ['pending'])
            )
            ->paginate(10);






        // $all_numbers = phone_number::where('call_status', 'pending')
        //     ->where('staff_id', auth()->user()->id)
        //     ->paginate(10);    


        $lead_count = lead::withoutGlobalScopes()
            ->where('staff_id', auth()->user()->id)
            ->count();

        $followup_count = FollowUp::where('staff_id', auth()->user()->id)
            ->count();

        return response()->json([
            'status' => true,
            'message' => 'Dashboard Details fetched successfully.',
            'today_calls' => $today_added_numbers,
            'pending_calls' => $pending_calls,
            'lead_count' => $lead_count,
            'followup_count' => $followup_count,
            'phone_numbers' => $all_numbers,

        ]);
    }


    public function get_my_details_not_lifting()
    {


        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $data = phone_number::all();

        $today_added_numbers = phone_number::whereDate('date_added', now())
            ->where('staff_id', auth()->user()->id)
            ->count();

        $pending_calls = phone_number::where('call_status', 'Not Lifting')
            ->where('staff_id', auth()->user()->id)
            ->count();

        $all_numbers = phone_number::where('call_status', 'Not Lifting')
            ->where('staff_id', auth()->user()->id)
            ->paginate(10); // Paginate with 10 items per page






        // $all_numbers = phone_number::where('call_status', 'pending')
        //     ->where('staff_id', auth()->user()->id)
        //     ->paginate(10);    


        $lead_count = lead::where('staff_id', auth()->user()->id)
            ->count();

        $followup_count = FollowUp::where('staff_id', auth()->user()->id)
            ->count();

        return response()->json([
            'status' => true,
            'today_calls' => $today_added_numbers,
            'pending_calls' => $pending_calls,
            'lead_count' => $lead_count,
            'followup_count' => $followup_count,
            'phone_numbers' => $all_numbers, // Includes pagination metadata

        ]);
    }



    // public function  update_call_status_api(Request $req)
    // {

    //     $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

    //     // Compare the expiry date with the current date
    //     if ($expiryDate->isPast()) {
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Your pack expired, please contact your admin.'
    //         ], 200);
    //     }




    //     $validator = Validator::make($req->all(), [
    //         'call_status' => 'required|string',
    //         // 'called_status'=>'string',
    //         'call_duration' => 'required',
    //         'id' => 'required|exists:phone_numbers,id'
    //     ]);


    //     $called_status = "";
    //     if ($req->call_status == 'pending') {
    //         $called_status = "not_called";
    //     } else {
    //         $called_status = "called";
    //     }

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status'  => false,
    //             'message' => $validator->errors()->first(),
    //         ], 422);
    //     }


    //     $update_details = phone_number::where('id', $req->id)->update([
    //         'call_status' => $req->call_status,
    //         'called_status' => $called_status,
    //         'call_duration' => $req->call_duration,
    //         'id' => $req->id,
    //         'latest_update' => now(),




    //     ]);
    //     if ($req->call_status == 'Interested') {
    //         $create_followup = lead::create([
    //             'number' => $update_details->number,
    //             'name' => $update_details->name,
    //             'staff_id' => Auth()->user()->id,
    //             'call_status' => 'interested',
    //             'called_status' => 'called',
    //             'lead_stage_id' => 10,
    //         ]);
    //     }
    //     if ($req->call_status == 'call back') {
    //         $create_followup = FollowUp::create([
    //             'lead_id' => $create_followup->id,
    //             'date' => now()->toDateString(),
    //             'time' => now()->toTimeString(),
    //             'name' => $update_details->name,

    //             'staff_id' => Auth()->user()->id,
    //             'phone' => $update_details->number,


    //         ]);
    //     }

    //     if ($update_details == 1) {
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'Status Updated Successfully'

    //         ]);
    //     } else {

    //         return response()->json([
    //             'status' => false,
    //             'message' => 'Nothing Updated'
    //         ]);
    //     }
    // }
    public function update_call_status_api(Request $req)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $validator = Validator::make($req->all(), [
            'call_status'   => 'required|string',
            'call_duration' => 'required',
            'id'            => 'required|exists:phone_numbers,id'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Get record FIRST
        $phone = phone_number::find($req->id);

        if (!$phone) {
            return response()->json([
                'status' => false,
                'message' => 'Phone number not found'
            ]);
        }

        // Set called_status
        $called_status = $req->call_status == 'pending' ? 'not_called' : 'called';

        // Update record
        $phone->update([
            'call_status'   => $req->call_status,
            'called_status' => $called_status,
            'call_duration' => $req->call_duration,
            'latest_update' => now(),
        ]);

        // If Interested → Create Lead
        if ($req->call_status == 'Interested') {

            $lead = lead::create([
                'number'        => $phone->number,
                'name'          => $phone->name,
                'staff_id'      => Auth()->user()->id,
                'call_status'   => 'interested',
                'called_status' => 'called',
                'lead_stage_id' => 10,
            ]);
        }

        // If Call Back → Create FollowUp
        if ($req->call_status == 'call back') {

            FollowUp    ::create([
                'lead_id'  => $lead->id ?? null,
                'date'     => now()->toDateString(),
                'time'     => now()->toTimeString(),
                'name'     => $phone->name,
                'staff_id' => Auth()->user()->id,
                'phone'    => $phone->number,
            ]);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Status Updated Successfully'
        ]);
    }


    public function leaderBoard()
    {

        // $get_data=lead::with('get_user_name')->where('staff_id',Auth()->user()->id)->count();

        // $get_data = lead::select('staff_id')
        //     ->with('get_user_name:id,username') // Load only the necessary fields
        //     ->where('staff_id', Auth()->user()->id)
        //     ->get();

        // $count = $get_data->count();
        // $names = $get_data->pluck('get_user_name.username');


        // return response()->json([
        //     'status'=>true,
        //     // 'data'=>$get_data,
        //     'count'=>$count,
        //      'name'=>$names


        //     ]);

        //   $get_data = lead::with('get_user_name')
        //     ->select('staff_id', \DB::raw('COUNT(*) as count')) // Group and count leads per staff_id
        //     ->groupBy('staff_id') // Group by staff_id
        //      ->orderBy('count', 'desc')
        //     ->get()
        //     ->map(function ($lead) {
        //         return [
        //             'name' => $lead->get_user_name->username ?? 'N/A', // Get the user's name
        //             'count' => $lead->count, // Get the lead count
        //         ];
        //     });

        // // Return the response as JSON
        // return response()->json($get_data);

        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }




        $get_data = lead::with('get_user_name')
            ->select('staff_id', DB::raw('COUNT(*) as count')) // Group and count leads per staff_id
            ->groupBy('staff_id') // Group by staff_id
            ->orderBy('count', 'desc')
            ->paginate(10); // Set the desired number of items per page

        // Map the paginated data
        $get_data->getCollection()->transform(function ($lead) {
            return [
                'name' => $lead->get_user_name->name ?? 'N/A', // Get the user's name
                'photo' => $lead->get_user_name->photo ?? null, // Get the user's name
                'count' => $lead->count, // Get the lead count
            ];
        });

        return response()->json($get_data);
    }

    public function calledHistory(Request $request)
    {








        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $dateAdded = $request->input('date_added'); // Filter for 'date_added'
        $latestUpdate = $request->input('latest_update'); // Filter for 'latest_update'

        // Initialize the query for fetching phone numbers
        $query = phone_number::select('number', 'date_added', 'call_status', 'called_status','remarks','call_duration', 'latest_update')
            ->where('staff_id', Auth::user()->id);

        // Apply 'date_added' filter if provided
        if ($dateAdded) {
            $query->whereDate('date_added', Carbon::parse($dateAdded));
        }

        // Apply 'latest_update' filter if provided
        if ($latestUpdate) {
            $query->whereDate('latest_update', Carbon::parse($latestUpdate));
        }

        // Order by latest_update descending (latest calls first)
        $query->orderBy('latest_update', 'desc');

        // Retrieve paginated results
        $historyToday = $query->paginate(10);

        // Map the data for formatting
        $historyToday->getCollection()->transform(function ($item) {
            // Format date_added
            $item->date_added = Carbon::parse($item->date_added)->format('M j Y g:i A');
            $item->latest_update = Carbon::parse($item->latest_update)->format('M j Y g:i A');

            // Format call_duration
            $duration = (int) $item->call_duration;
            if ($duration === 0) {
                $item->call_duration = "0 sec";
            } elseif ($duration < 60) {
                $item->call_duration = "$duration sec";
            } elseif ($duration < 3600) {
                $minutes = floor($duration / 60);
                $seconds = $duration % 60;
                $item->call_duration = $seconds > 0 ? "$minutes min $seconds sec" : "$minutes min";
            } else {
                $hours = floor($duration / 3600);
                $minutes = floor(($duration % 3600) / 60);
                $seconds = $duration % 60;
                if ($seconds > 0) {
                    $item->call_duration = "$hours hr $minutes min $seconds sec";
                } elseif ($minutes > 0) {
                    $item->call_duration = "$hours hr $minutes min";
                } else {
                    $item->call_duration = "$hours hr";
                }
            }

            return $item;
        });

        // Keep filters in pagination links
        $historyToday->appends([
            'latest_update' => $latestUpdate,
            'date_added' => $dateAdded
        ]);

        // Return response
        return response()->json([
            'status' => true,
            'data' => $historyToday
        ]);
    }


    public function get_lead_calls()
    {



        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $searchStage = request()->get('stagename'); // Get the 'stagename' parameter from the request

        $leads_Calling = lead::with('stage_name', 'latestFollowupDetail') // Load related data
            ->where('staff_id', auth()->user()->id) // Filter by staff ID
            ->where('deal_status', 'open')
            ->where('active_status', 1)
            ->when($searchStage, function ($query) use ($searchStage) {
                $query->whereHas('stage_name', function ($q) use ($searchStage) {
                    $q->where('stage_name', 'LIKE', "%$searchStage%"); // Search by stage_name with partial match
                });
            })
            ->orderBy('date_added', 'desc') // Sort by date_added descending
            ->paginate(10); // Paginate results

        // Retain the query parameter in the pagination links
        $leads_Calling->appends(['stagename' => $searchStage]);







        $leadStages = DB::table('lead_stages')->select('stage_name')->get();

        return response()->json([
            'status' => true,
            'data' => $leads_Calling,
            // 'list'=>$leadStages
        ]);
    }


    public function add_followup(Request $req)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }



        $validator = Validator::make($req->all(), [
            'lead_id' => 'required|exists:leads,id',

            //   'followup_date' => 'required|date|date_format:Y-m-d H:i:s|after_or_equal:'.now()->format('Y-m-d H:i:s'),
            'followup_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . now()->format('Y-m-d'),
            'staff_id' => 'required',
            'name' => 'required',
            'remarks' => 'required',
            'status' => 'required|in:0,1,2'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $get_phone = lead::where('id', $req->lead_id)->value('number');
        //d($get_phone);

        $create_followup = followsup::create([
            'lead_id' => $req->lead_id,
            'followup_date' => $req->followup_date,
            'name' => $req->name,
            'remarks' => $req->remarks,
            'staff_id' => Auth()->user()->id,
            'phone' => $get_phone


        ]);

        if ($create_followup) {
            return response()->json([
                'status' => true,
                'message' => 'Follow-up saved successfully'

            ]);
        } else {


            return response()->json([
                'status' => false,
                'message' => 'something went wrong please try again'

            ]);
        }
    }

    public function add_lead(Request $req)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }



        $validator = Validator::make($req->all(), [
            //   'number'=>'required|digits:10',
            'number' => 'required|regex:/^[0-9]{10}$/',
            //   'number' => 'required|regex:/^[0-9]{10}$/|unique:leads,number',
            'lead_stage_id' => 'required|in:10,11,12',
            'name' => 'required|string',
            'followup_date' => 'required|date|date_format:Y-m-d|after_or_equal:' . now()->format('Y-m-d'),

            'remarks' => 'required'



        ]);



        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $formattedDate = $req->followup_date;



        if ($req->followup_date == null) {

            $create_followup = lead::create([
                'number' => $req->number,
                'name' => $req->name,
                'staff_id' => Auth()->user()->id,
                'call_status' => 'interested',
                'called_status' => 'called',
                'lead_stage_id' => $req->lead_stage_id,
                'remarks' => $req->remarks


            ]);

            if ($create_followup) {
                return response()->json([
                    'status' => true,
                    'message' => 'Lead saved successfully',
                    'data' => $create_followup,

                ]);
            } else {


                return response()->json([
                    'status' => false,
                    'message' => 'something went wrong please try again'

                ]);
            }
        } else {

            $create_followup = lead::create([
                'number' => $req->number,
                'name' => $req->name,
                'staff_id' => Auth()->user()->id,
                'call_status' => 'interested',
                'called_status' => 'called',
                'lead_stage_id' => $req->lead_stage_id,
                'remarks' => $req->remarks
            ]);

            $lastInsertId = $create_followup->id;

            $create_followup = followsup::create([
                'lead_id' => $lastInsertId,
                'followup_date' => $formattedDate,
                'name' => $req->name,
                'staff_id' => Auth()->user()->id,
                'phone' => $req->number
                //   'remarks'=>$req->remarks

            ]);


            if ($create_followup) {
                return response()->json([
                    'status' => true,
                    'message' => 'Lead saved successfully',
                    'data' => $create_followup,
                ]);
            } else {


                return response()->json([
                    'status' => false,
                    'message' => 'something went wrong please try again'

                ]);
            }
        }
    }
    public function update_lead(Request $req)
    {

        $expiryDate = \Carbon\Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $validator = Validator::make($req->all(), [
            'lead_id'        => 'required|exists:leads,id',
            'name'           => 'required|string',
            'remarks'        => 'required',
            'lead_stage_id'  => 'required|in:10,11,12',
            'deal_stage'     => 'nullable',
            'stage_type'     => 'nullable',
            'active_status'  => 'required',
            'service_type'   => 'nullable',
            'industry_type'  => 'nullable',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }


        $lead = lead::find($req->lead_id);

        if (!$lead) {
            return response()->json([
                'status' => false,
                'message' => 'Lead not found'
            ], 404);
        }


        $lead->update([
            'name'          => $req->name,
            'remarks'       => $req->remarks,
            'lead_stage_id' => $req->lead_stage_id,
            'deal_status'    => $req->deal_stage,
            'stage_type'    => $req->stage_type,
            'active_status' => $req->active_status,
            'service_type'  => $req->service_type,
            'industry_type' => $req->industry_type,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Lead updated successfully',
            'data'    => $lead
        ]);
    }
    public function inactivate_lead(Request $req)
    {

        $expiryDate = \Carbon\Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $validator = Validator::make($req->all(), [
            'lead_id'        => 'required|exists:leads,id',
            'name'           => 'required|string',
            'remarks'        => 'required',
            'active_status'  => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }


        $lead = lead::find($req->lead_id);

        if (!$lead) {
            return response()->json([
                'status' => false,
                'message' => 'Lead not found'
            ], 404);
        }


        $lead->update([
            'name'          => $req->name,
            'remarks'       => $req->remarks,
            'active_status' => $req->active_status,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Lead Inactivated successfully',
            'data'    => $lead
        ]);
    }
    public function view_info($id)
    {

        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $leads_Calling = lead::with('stage_name', 'latestFollowupDetail','service','industry','stage')->where('id', $id)->get();

        return response()->json([
            'status' => true,
            'message' => 'Info Fetched Successfully.',
            'data' => $leads_Calling
        ]);
    }


    public function update_info(Request $req)
    {


        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $validator = Validator::make($req->all(), [
            'name' => 'required|string',
            'remarks' => 'required',
            'deal_stage' => 'required|in:open,closed,cancel',
            'lead_stage_id' => 'required|in:10,11,12',
            'lead_id' => 'required|exists:leads,id'



        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $update_data = lead::where('id', $req->lead_id)->update([
            'name' => $req->name,
            'remarks' => $req->remarks,
            'lead_stage_id' => $req->lead_stage_id,
            'deal_status' => $req->deal_stage

        ]);

        if ($update_data == 1) {

            return response()->json([
                'status' => true,
                'message' => 'Lead Updated Successfully'


            ]);
        } else {

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong. please try again.'


            ]);
        }
    }


    // public function update_profile(Request $req, $id)
    // {

    //     $validator = Validator::make($req->all(), [
    //         'username' => [
    //             'required',
    //             'string',
    //             Rule::unique('users')->ignore($id),
    //         ],
    //         'email' => [
    //             'required',
    //             'email',
    //             Rule::unique('users')->ignore($id),
    //         ],
    //         'password' => 'nullable',



    //         'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    //         'id' => 'id|exists:users,id'





    //     ]);


    //     if ($validator->fails()) {
    //         return response()->json(['status' => false, 'message' => $validator->errors()], 422);
    //     }

    //     $update = user::where('id', $req->id)->update([
    //         'username' => $req->username,
    //         'email' => $req->email,
    //         'photo' => $req->photo,
    //         'password' => Hash::make($req->password),




    //     ]);

    //     if ($update == 1) {
    //         return response()->json([
    //             'status' => true,
    //             'message' => 'User Updated Successfully'
    //         ]);
    //     } else {
    //         return response()->json([
    //             'status' => false,
    //             'message' => 'User Not Updated'
    //         ]);
    //     }
    // }



    public function updateUser(Request $req, $id)
    {
        // Validate the input


        // $req->validate([

        //      'username'=>[
        //                     'required',
        //                     'string',
        //                     Rule::unique('users')->ignore($id),
        //                 ],
        //          'email' => [
        //                     'required',
        //                     'email',
        //                     Rule::unique('users')->ignore($id),
        //                 ],
        //         'password'=>'nullable',        



        //           'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        //         //  'id'=>'id|exists:users,id'







        // ]);

        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }



        $validator = Validator::make($req->all(), [
            'name' => [
                'required',
                'string',
                Rule::unique('users')->ignore($id),
            ],
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($id),
            ],
            'password' => 'nullable',



            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',






        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }





        // Find the user to update
        $user = User::findOrFail($id);

        // dd($user);

        // Handle photo upload
        if ($req->hasFile('photo')) {
            // Delete the old photo if it exists


            if ($user->photo) {
                Storage::disk('public')->delete($user->photo);
            }

            // Upload the new photo
            $newPhotoPath = $req->file('photo')->store('uploads', 'public');



            $update_user = User::where('id', $id)->update([
                'name' => $req->name,
                'email' => $req->email,
                'profile_image' => $newPhotoPath, // Use the new photo if uploaded, otherwise keep the old one
                'password' => $req->password ? Hash::make($req->password) : $user->password, // Update password only if provided


            ]);





            return response()->json([
                'status' => true,
                'message' => 'User updated successfully',
                'data' => $update_user
            ]);
        } else {

            $update_user = User::where('id', $id)->update([
                'name' => $req->name,
                'email' => $req->email,
                // 'profile_image' => $newPhotoPath, // Use the new photo if uploaded, otherwise keep the old one
                'password' => $req->password ? Hash::make($req->password) : $user->password,


            ]);


            return response()->json([
                'status' => true,
                'message' => 'User updated successfully',
                'data' => $update_user
            ]);
        }
    }


    public function follow_up_list()
    {

        // $list_of_followups=followsup::with('lead_type.stage_name')->where('staff_id',Auth()->user()->id)->get();


        //         $list_of_followups = Followsup::with(['lead_type' => function ($query) {
        //     $query->select('id', 'lead_stage_id','number')->with(['stage_name:id,stage_name']);
        // }])
        // ->where('staff_id', Auth()->user()->id)
        // ->orderBy('followup_date', 'desc')
        // ->get();


        //         return response()->json([
        //                 'status'=>true,
        //                 'data'=>$list_of_followups

        //             ]);



        // $list_of_followups = Followsup::with(['lead_type' => function ($query) {
        //     $query->select('id', 'lead_stage_id', 'number')
        //         ->with(['stage_name:id,stage_name']);
        // }])
        // ->where('staff_id', Auth()->user()->id)
        // ->orderBy('followup_date', 'desc')
        // ->paginate(2); // Paginate with 10 items per page

        // $stageName = request()->get('stagename'); // Get 'stagename' query parameter

        // $list_of_followups = Followsup::with(['lead_type' => function ($query) use ($stageName) {
        //     $query->select('id', 'lead_stage_id', 'number') // Select necessary columns from lead_type
        //         ->with(['stage_name:id,stage_name']); // Load the stage_name relationship

        //     // Apply 'stage_name' filter if provided
        //     if ($stageName) {
        //         // Use whereHas to filter based on the related 'stage_name' data
        //         $query->whereHas('stage_name', function ($q) use ($stageName) {
        //             $q->where('stage_name', 'LIKE', "%$stageName%"); // Filter stage_name using partial match
        //         });
        //     }
        // }])
        // ->where('staff_id', Auth()->user()->id)
        // ->orderBy('followup_date', 'desc')
        // ->paginate(2);

        // // Append query params to the pagination links
        // $list_of_followups->appends(['stagename' => $stageName]);


        $expiryDate = Carbon::parse(Auth()->user()->expTime);  // Parse the expiry_date from the database

        // Compare the expiry date with the current date
        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }



        $stageName = request()->get('stagename'); // Get 'stagename' query parameter

        $list_of_followups = FollowUp::with(['lead_type' => function ($query) use ($stageName) {
            $query->select('id', 'lead_stage_id', 'number') // Select necessary columns from lead_type
                ->with(['stage_name:id,stage_name']); // Load the stage_name relationship

            // Apply 'stage_name' filter if provided
            if ($stageName) {
                $query->whereHas('stage_name', function ($q) use ($stageName) {
                    $q->where('stage_name', 'LIKE', "%$stageName%"); // Filter stage_name using partial match
                });
            }
        }])
            ->where('staff_id', Auth()->user()->id)
            ->when($stageName, function ($query) {
                // Only return the results if a stage_name filter is provided
                return $query->whereHas('lead_type.stage_name');
            })
            ->whereHas('lead_type') // Ensure the 'lead_type' relationship is not null
            ->orderBy('followup_date', 'desc')
            ->paginate(10);

        // Append query params to the pagination links
        $list_of_followups->appends(['stagename' => $stageName]);



        // Return the result as a JSON response




        return response()->json([
            'status' => true,
            'data' => $list_of_followups, // Includes pagination metadata
        ]);
    }


    // Update the user

}
