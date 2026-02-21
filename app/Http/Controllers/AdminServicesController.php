<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Stage;
use App\Models\lead;
use App\Models\adminlead;
use App\Models\followsup;
use App\Models\FollowUp;
use App\Models\newLead;
use App\Models\Industry;
use App\Models\phone_number;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Validator;

class AdminServicesController extends Controller
{



    public function addAdminLeads(Request $request)
    {


        $validator = Validator::make(
            $request->all(),
            [
                'customer' => 'required|string',
                'orginazation' => 'required|string',
                'service' => 'required|string',
                'description' => 'required|string',
                'mobile' => 'required|string',
                'email' => 'required|email',
                'leadsource'    => 'required|in:JustDail,Google,Facebook,Linkedin',
                'priotity' => 'required|in:Cold,Hot,Warm',
            ],
            [
                'leadsource.in' => 'The selected leadsource is invalid. Allowed values: JustDail, Google, Facebook, Linkedin.',
                'leadsource.required' => 'Please select a leadsource.',
                'priotity.in' => 'The selected priotity is invalid. Allowed values: Cold, Hot, Warm.',
                'priotity.required' => 'Please select a priotity.',



                'description.required' => 'Description is required.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error' => 'Validation Error',
                'message' => $validator->errors()->first()
            ]);
        }


        try {

            $add_campus = adminlead::create([

                'customer' => $request->customer,
                'organization' => $request->orginazation,
                'title' => $request->service,
                'description' => $request->description,
                'mobile' => $request->mobile,
                'email' => $request->email,
                'leadsource' => $request->leadsource,
                'priotity' => $request->priotity,

            ]);

            if ($add_campus) {
                return response()->json([
                    'status' => true,
                    'message' => 'Record Added Saved',
                ], 200);
            } else {

                return response()->json([
                    'status' => false,
                    'message' => 'Record Not Saved',
                ], 200);
            }
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 200);
        }
    }


    public function update(Request $request, $id)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'customer'      => 'required|string',
                'orginazation'  => 'required|string',
                'title'       => 'required|string',
                'description'   => 'required|string',
                'mobile'        => 'required|string',
                'email'         => 'required|email',
                'leadsource'    => 'required|in:JustDail,Google,Facebook,Linkedin',
                'priotity'      => 'required|in:Cold,Hot,Warm',
            ],
            [
                'leadsource.in'      => 'The selected leadsource is invalid. Allowed values: JustDail, Google, Facebook, Linkedin.',
                'leadsource.required' => 'Please select a leadsource.',
                'priotity.in'        => 'The selected priotity is invalid. Allowed values: Cold, Hot, Warm.',
                'priotity.required'  => 'Please select a priotity.',
                'description.required' => 'Description is required.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'error' => 'Validation Error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $lead = adminlead::find($id);

            if (!$lead) {
                return response()->json([
                    'status' => false,
                    'message' => 'Lead Not Found',
                ], 404);
            }

            $lead->update([
                'customer'      => $request->customer,
                // 'orginazation'  => $request->orginazation,
                'organization' => $request->orginazation,
                'title'       => $request->service,
                'description'   => $request->description,
                'mobile'        => $request->mobile,
                'email'         => $request->email,
                'leadsource'    => $request->leadsource,
                'priotity'      => $request->priotity,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Record Updated Successfully',
                'data' => $lead
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    public function deleteLead($id)
    {

        //   try {

        //     $campus = newLead::find($id);

        //     if (!$campus) {
        //         return response()->json([
        //             'status' => false,
        //             'message' => 'Lead Not Found',
        //         ]);
        //     }

        //     $campus->delete();

        //     return response()->json([
        //         'status' => true,
        //         'message' => 'Lead Deleted Successfully',
        //     ]);
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => $e->getMessage(),
        //     ]);
        // }

        try {
            $lead = DB::table('newleads')->where('id', $id)->first();

            if (!$lead) {
                return response()->json([
                    'status' => false,
                    'message' => 'Lead Not Found',
                ]);
            }

            DB::table('newleads')->where('id', $id)->delete();

            return response()->json([
                'status' => true,
                'message' => 'Lead Deleted Successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function admindeleteLead($id)
    {

        //   try {

        //     $campus = newLead::find($id);

        //     if (!$campus) {
        //         return response()->json([
        //             'status' => false,
        //             'message' => 'Lead Not Found',
        //         ]);
        //     }

        //     $campus->delete();

        //     return response()->json([
        //         'status' => true,
        //         'message' => 'Lead Deleted Successfully',
        //     ]);
        // } catch (\Exception $e) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => $e->getMessage(),
        //     ]);
        // }

        try {
            $lead = DB::table('adminleads')->where('id', $id)->first();

            if (!$lead) {
                return response()->json([
                    'status' => false,
                    'message' => 'Lead Not Found',
                ]);
            }

            DB::table('adminleads')->where('id', $id)->delete();

            return response()->json([
                'status' => true,
                'message' => 'Lead Deleted Successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function getStats()
    {

        $adminaddedleads = DB::table('adminleads')->count();  // orginazation leads
        $staff_leads = DB::table('leads')->count();  // staff  book


        $adminaddedleads_hot_leads = DB::table('adminleads')->where('priotity', 'Hot')->count();

        $staff_hot_leads = DB::table('leads')->where('lead_stage', 'Hot')->count();

        $total_hot_leads = $adminaddedleads_hot_leads + $staff_hot_leads;
        $total_leads = $adminaddedleads + $staff_leads;


        // org leads from adminleads table


        return response()->json([
            'status' => true,
            'data' => [
                'totalLeads' => $total_leads,
                'hotLeads'   => $total_hot_leads,
                'staffLeads' => $staff_leads,
                'orgLeads'   => $adminaddedleads,
            ]
        ]);
    }




    public function listAdminLeads($id = null)
    {

        if ($id) {
            // Get single record by ID
            $campus = adminlead::find($id);

            if (!$campus) {
                return response()->json([
                    'status' => false,
                    'message' => 'Lead Not Found',
                ], 404);
            }

            return response()->json([
                'status' => true,
                'data' => $campus,
            ]);
        }

        // If no ID, return paginated list in DESC order (by id)
        $campuses = adminlead::orderBy('id', 'desc')
            ->paginate(10);

        return response()->json([
            'status' => true,
            'data' => $campuses,
        ]);
    }



    public function getLeadsForAdminCompany(Request $request)
    {
        try {
            // Get all user IDs for this company
            $userIds = DB::table('users')
                ->where('company_id', '0e50bf95c9a1')
                ->pluck('id');

            // Get leads where staff_id is in these user IDs
            $leads = DB::table('leads')
                ->whereIn('staff_id', $userIds)
                ->get();

            $total_leads = DB::table('leads')
                ->whereIn('staff_id', $userIds)
                ->count();

            return response()->json([
                'status' => true,
                'total_leads' => $total_leads,
                'data' => $leads
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,

                'message' => 'Failed to fetch leads',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    public function getLeadsForAdminCompany2(Request $request)
    {
        try {
            // Get all user IDs for this company


            // $leads = DB::table('leads')
            //      ->where('company_id', '0e50bf95c9a1')
            //     ->get();


            $leads = lead::with(['staff:id,name,email'])
                ->where('company_id', '0e50bf95c9a1')
                ->get();

            $total_leads = DB::table('leads')
                ->where('company_id', '0e50bf95c9a1')
                ->count();

            return response()->json([
                'status' => true,
                'total_leads' => $total_leads,
                'data' => $leads
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,

                'message' => 'Failed to fetch leads',
                'error' => $e->getMessage()
            ], 500);
        }
    }



    // Get services based on company_id
    public function getServices(Request $request)
    {
        try {
            // Get the company_id of the authenticated user
            $adminId = Auth::user()->company_id;

            // Fetch services based on the company_id
            $services = Service::where('company_id', $adminId)->get();

            // Check if no services are found
            if ($services->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No services found for this admin.'
                ], 200);
            }

            // Return services data
            return response()->json([
                'status' => true,
                'message' => 'Services fetched successfully.',
                'data' => $services
            ], 200);
        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => $e->getMessage() . $e->getLine(),
            ], 200);
        }
    }

    // Get stages based on company_id
    public function getStages(Request $request)
    {
        try {
            // Get the company_id of the authenticated user
            $adminId = Auth::user()->company_id;

            // Fetch stages based on the company_id
            $stages = Stage::where('company_id', $adminId)->get();

            // Check if no stages are found
            if ($stages->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No stages found for this admin.'
                ], 200);
            }

            // Return stages data
            return response()->json([
                'status' => true,
                'message' => 'Stages fetched successfully.',
                'data' => $stages
            ], 200);
        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while fetching the stages.',
            ], 200);
        }
    }

    // Get industries based on company_id
    public function getIndustries(Request $request)
    {
        try {
            // Get the company_id of the authenticated user
            $adminId = Auth::user()->company_id;

            // Fetch industries based on the company_id
            $industries = Industry::where('company_id', $adminId)->get();

            // Check if no industries are found
            if ($industries->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No industries found for this admin.'
                ], 200);
            }

            // Return industries data
            return response()->json([
                'status' => true,
                'message' => 'Industries fetched successfully.',
                'data' => $industries
            ], 200);
        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while fetching the industries.',
            ], 200);
        }
    }
    public function add_phone_number(Request $request)
    {
        // Check package expiry (consistent with your other API)
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'status'  => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        // Validation rules — removed 'users' field
        $validator = Validator::make($request->all(), [
            'name'   => 'required|string|max:255',
            'number' => 'required|digits:10',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Check for duplicate phone number within the same company
        $companyId = Auth::user()->company_id;

        $exists = DB::table('phone_numbers')
            ->where('number', $request->number)
            ->where('company_id', $companyId)
            ->exists();

        if ($exists) {
            return response()->json([
                'status'  => false,
                'message' => 'Phone number already exists.',
            ], 409);
        }

        // Create the phone number record
        // staff_id comes from authenticated user (same as in add_followup)
        $phoneNumber = phone_number::create([
            'number'     => $request->number,
            'staff_id'   => Auth::user()->id,
            'name'       => $request->name,
            'company_id' => $companyId,
        ]);

        if ($phoneNumber) {
            return response()->json([
                'status'  => true,
                'message' => 'Phone Number Assigned Successfully...!',
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Something went wrong...!',
        ], 500);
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
            'date' => 'required|date|date_format:Y-m-d|after_or_equal:' . now()->format('Y-m-d'),
            'staff_id' => 'required',
            'name' => 'required',
            'remarks' => 'required',
            'status' => 'required',
            'type_of_follow_up' => 'required|exists:follow_up_types,id'
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $get_phone = lead::where('id', $req->lead_id)->value('number');
        //d($get_phone);

        $create_followup = FollowUp::create([
            'lead_id' => $req->lead_id,
            'date' => $req->date,
            'time' => $req->time,
            'name' => $req->name,
            'remarks' => $req->remarks,
            'type_of_follow_up' => $req->type_of_follow_up,
            'staff_id' => Auth()->user()->id,
            'phone' => $get_phone,
            'status' => $req->status,

        ]);

        if ($create_followup) {
            return response()->json([
                'status' => true,
                'message' => 'Follow-up saved successfully',
                'data' => $create_followup
            ]);
        } else {


            return response()->json([
                'status' => false,
                'message' => 'something went wrong please try again'

            ]);
        }
    }
    public function edit_followup(Request $req, $id)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $validator = Validator::make($req->all(), [
            'lead_id'           => 'sometimes',
            'date'              => 'sometimes|required|date|date_format:Y-m-d|after_or_equal:' . now()->format('Y-m-d'),
            'time'              => 'sometimes|nullable|string', // e.g. "11:00 AM" or "14:30"
            'name'              => 'sometimes|required|string',
            'remarks'           => 'sometimes|required|string',
            'status'            => 'sometimes|required|string', // or |in:open,closed,missed,...
            'type_of_follow_up' => 'sometimes|required|exists:follow_up_types,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Find the followup - must belong to current user
        $followup = FollowUp::where('id', $id)
            ->where('staff_id', Auth()->user()->id)
            ->first();

        if (!$followup) {
            return response()->json([
                'status'  => false,
                'message' => 'Follow-up not found or you do not have permission to edit it.',
            ], 404);
        }

        // Optional: if lead_id is changed → update phone number
        if ($req->filled('lead_id')) {
            $phone = Lead::where('id', $req->lead_id)->value('number');
            $followup->phone = $phone ?? $followup->phone;
        }

        // Update only the fields that were sent
        $followup->update($req->only([
            'lead_id',
            'date',
            'time',
            'name',
            'remarks',
            'status',
            'type_of_follow_up',
        ]));

        $followup->refresh();

        return response()->json([
            'status'  => true,
            'message' => 'Follow-up updated successfully',
            'data'    => $followup
        ]);
    }
    /**
     * Delete a specific follow-up (only if it belongs to the authenticated user)
     * 
     * @param Request $req
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function delete_followup(Request $req, $id)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        // Find the follow-up - must belong to the current authenticated user
        $followup = FollowUp::where('id', $id)
            ->where('staff_id', Auth()->user()->id)
            ->first();

        if (!$followup) {
            return response()->json([
                'status'  => false,
                'message' => 'Follow-up not found or you do not have permission to delete it.',
            ], 404);
        }


        $deleted = $followup->delete();

        if ($deleted) {
            return response()->json([
                'status'  => true,
                'message' => 'Follow-up deleted successfully',
                // 'data'    => $followup  // ← usually not returned after delete
            ]);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Something went wrong while deleting the follow-up. Please try again.',
        ], 500);
    }
    public function follow_up_list(Request $request)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }


        $stageName = $request->query('stagename');
        $status    = $request->query('status');


        $normalizedStatus = $status ? strtolower(trim($status)) : null;

        $list_of_followups = FollowUp::where('staff_id', Auth()->user()->id)

            // Status filter (case-insensitive)
            ->when($normalizedStatus, function ($query) use ($normalizedStatus) {
                $query->whereRaw('LOWER(status) = ?', [$normalizedStatus]);
            })->orderBy('date', 'desc')
            ->paginate(10);

        // Preserve query parameters in pagination links
        $list_of_followups->appends([
            'stagename' => $stageName,
            'status'    => $status,          // keep original casing in URL
        ]);

        return response()->json([
            'status' => true,
            'data'   => $list_of_followups,
        ]);
    }
    /**
     * Get single follow-up by ID
     * Example: GET /api/follow-up/{id}
     */
    public function show_follow_up(Request $request, $id)
    {
        $expiryDate = Carbon::parse(Auth()->user()->expTime);

        if ($expiryDate->isPast()) {
            return response()->json([
                'success' => false,
                'message' => 'Your pack expired, please contact your admin.'
            ], 200);
        }

        $followup = FollowUp::with(['followup_type:id,type'])->where('staff_id', Auth()->user()->id)     // ← important: only own records
            ->where('id', $id)
            ->first();

        if (!$followup) {
            return response()->json([
                'status'  => false,
                'message' => 'Follow-up not found or you do not have access to it.',
            ], 404);
        }
        $data = $followup->toArray();
        $data['type_of_follow_up'] = $followup->followup_type?->type ?? 'Unknown';
        return response()->json([
            'status' => true,
            'message' => 'folow-up Fetched Successfully.',
            'data'   => $data,
        ]);
    }
}
