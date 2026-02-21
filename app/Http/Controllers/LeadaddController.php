<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\newlead;

use Illuminate\Support\Facades\Validator;

class LeadaddController extends Controller
{
    //
    
    public function store(Request $request){
    
       
        
        $validator = Validator::make(
        $request->all(),
        [
         
            'category'    => 'required|in:JustDail,Google,Facebook,Linkedin',
            'description' => 'required|string',
        ],
        [
            'category.in' => 'The selected category is invalid. Allowed values: JustDail, Google, Facebook, Linkedin.',
            'category.required' => 'Please select a category.',
            'description.required' => 'Description is required.',
        ]
    );

        if($validator->fails()){
            return response()->json([
                'status'=>false,
                'error'=>'Validation Error',
                'message'=> $validator->errors()->first()
            ]);
        }

     
        try {

            $add_campus=newlead::create([
                
             
                'category'=>$request->category,
                'description'=>$request->description,
              
            ]);

            if($add_campus){
                      return response()->json([
                        'status'=>true,
                        'message'=>'Record Added Saved',
                    ], 200);
            }else{

                    return response()->json([
                        'status'=>false,
                        'message'=>'Record Not Saved',
                    ], 200);
            }   


        }
         catch (\Exception $e) {
                    return response()->json([
                        'status'=>false,
                        'message'=>$e->getMessage(),
                    ], 200);
                }


    } 
    
    
    public function index(Request $request)
{
    try {
        $query = newlead::query();

        // 🔍 Filter by phone
        if ($request->filled('phone')) {
            $query->where('phone', 'LIKE', "%{$request->phone}%");
        }

        // 🔍 Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 🔍 Filter by description keyword
        if ($request->filled('description')) {
            $query->where('description', 'LIKE', "%{$request->description}%");
        }

        // 📌 Pagination (default 10 per page)
        $perPage = $request->get('per_page', 10);

        $leads = $query->orderBy('created_at', 'desc')->paginate($perPage);

        return response()->json([
            'status' => true,
            'data'   => $leads
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}
    public function indexNew(Request $request)
{
    try {

        $leads = newLead::orderBy('created_at', 'desc')->get();

        return response()->json([
            'status' => true,
            'count'=> newLead::count(),
            'data'   => $leads
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status'  => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


public function destroy($id)
{
    try {
        $lead = newlead::find($id);

        if (!$lead) {
            return response()->json([
                'status' => false,
                'message' => 'Record Not Found',
            ], 404);
        }

        $lead->delete(); // hard delete

        return response()->json([
            'status' => true,
            'message' => 'Record Deleted Successfully',
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}

    
    
}
