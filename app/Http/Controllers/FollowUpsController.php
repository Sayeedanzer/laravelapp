<?php

namespace App\Http\Controllers;

use App\Models\FollowUp;
use App\Models\FollowUpType;
use Carbon\Carbon;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Validator;

class FollowUpsController extends Controller
{

    // Store a new follow-up
    public function store(Request $request)
    {
        try {
            // Validate the request
            $validator = Validator::make($request->all(), [
                'staff_id' => 'required',
                'lead_id' => 'required',
                'name' => 'required',
                'date' => 'required',
                'phone' => 'required',
                'time' => 'required',
                'type_of_follow_up' => 'required',  // Ensure the type exists in the follow_up_types table
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                ], 200);  // 422 for validation errors
            }

            // Create a new follow-up record
            $followUp = FollowUp::create([
                'staff_id' => $request->staff_id,
                'lead_id' => $request->lead_id,
                'name' => $request->name,
                'phone' => $request->phone,
                'date' => $request->date,
                'time' => $request->time,
                'type_of_follow_up' => $request->type_of_follow_up,
                'remarks' => $request->remarks,
            ]);

            // Return the created follow-up data
            return response()->json([
                'status' => true,
                'message' => 'Follow-up added successfully.',
            ], 200);  // 200 for success response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while adding the follow-up.',
            ], 200);  // 200 status even for error handling
        }
    }

    // Get follow-ups with optional status filter
    public function index(Request $request)
    {
        try {
            // Get the status filter from the query parameter (default to 'open')
            $status = $request->get('status', 'open');
            $today = Carbon::now()->toDateString();
            // Fetch follow-ups based on the status
            $followUps = FollowUp::whereDate('created_at', $today) // Limit statuses to these three
                ->when(function ($query) use ($status) {
                    return $query->where('status', $status);  // Filter by the status
                })
                ->orderBy('date', 'desc')  // Order by date (latest first)
                ->paginate(10);  // Paginate with 10 items per page

            // Return the follow-ups data
            return response()->json([
                'status' => true,
                'message' => 'Follow-ups fetched successfully.',
                'data' => $followUps
            ], 200);  // 200 for success response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while fetching the follow-ups.',
            ], 200);  // 200 status even for error handling
        }
    }
    public function getAllFollowUpsForSelected($leadId)
    {
        try {
            // Fetch all follow-ups for the selected follow-up ID, ordered by created_at (desc)
            $followUps = FollowUp::where('lead_id', $leadId)
                ->orderBy('created_at', 'desc')  // Order by created_at in descending order
                ->get();  // Get all the data

            // Return the follow-ups data
            return response()->json([
                'status' => true,
                'message' => 'Follow-up history fetched successfully.',
                'data' => $followUps
            ], 200);  // 200 for success response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while fetching the follow-up history.',
            ], 200);  // 200 status even for error handling
        }
    }

    public function getFollowUpById($id)
    {
        try {
            $followUp = FollowUp::findOrFail($id);

            $typeOfFollowUp =FollowUpType::where('id', $followUp->type_of_follow_up)  // Match the ID
                ->first();  // Get the first match
            $followUp->type_of_follow_up = $typeOfFollowUp ? $typeOfFollowUp->type : 'N/A';
            return response()->json([$followUp], 200);
        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while getting the follow-up.',
            ], 200);  // 200 status even for error handling
        }
    }
    // Update an existing follow-up
    public function update(Request $request, $id)
    {
        try {
            // Validate the request
            $validator = Validator::make($request->all(), [
                'staff_id' => 'required',
                'lead_id' => 'required',
                'name' => 'required',
                'date' => 'required',
                'time' => 'required',
                'type_of_follow_up' => 'required',
                'status' => 'required',  // Ensure status is provided
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'status' => false,
                    'message' => $validator->errors()->first(),
                ], 200);  // 422 for validation errors
            }

            // Find the follow-up by ID
            $followUp = FollowUp::findOrFail($id);

            // Update the follow-up record
            $followUp->update([
                'staff_id' => $request->staff_id,
                'lead_id' => $request->lead_id,
                'name' => $request->name,
                'date' => $request->date,
                'time' => $request->time,
                'type_of_follow_up' => $request->type_of_follow_up,
                'status' => $request->status,
                'remarks' => $request->remarks,
            ]);

            // Return the updated follow-up data
            return response()->json([
                'status' => true,
                'message' => 'Follow-up updated successfully.',
            ], 200);  // 200 for success response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while updating the follow-up.',
            ], 200);  // 200 status even for error handling
        }
    }

    // Delete a follow-up
    public function destroy($id)
    {
        try {
            // Find the follow-up by ID
            $followUp = FollowUp::findOrFail($id);

            // Delete the follow-up record
            $followUp->delete();

            // Return a success message
            return response()->json([
                'status' => true,
                'message' => 'Follow-up deleted successfully.',
            ], 200);  // 200 for success response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while deleting the follow-up.',
            ], 200);  // 200 status even for error handling
        }
    }

    public function getFollowUpTypes()
    {
        try {
            // Get the company_id of the authenticated user
            $adminId = auth()->user()->company_id;

            // Fetch follow-up types based on the company_id
            $followUpTypes = FollowUpType::where('company_id', $adminId)->get();

            // Check if any follow-up types are found
            if ($followUpTypes->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No follow-up types found for this admin.'
                ], 200);  // Return 404 if no types are found
            }

            // Return the follow-up types data
            return response()->json([
                'status' => true,
                'message' => 'Follow-up types fetched successfully.',
                'data' => $followUpTypes
            ], 200);  // 200 for successful response

        } catch (\Exception $e) {
            // Catch any errors and return a response
            return response()->json([
                'status' => false,
                'message' => 'Error occurred while fetching follow-up types.',
            ], 200);  // 500 for internal server error
        }
    }
}
