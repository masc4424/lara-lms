<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\CourseStructureModel;
use App\Models\ActivityLog;

class CourseStructureOrderingController extends Controller
{
    public function updateOrder(Request $request)
    {
        // Validate and get data from request
        $validated = $request->validate([
            'new_order' => 'required|array',
            'new_order.*' => 'integer',
            'sorting_type' => 'required|string|in:structure,content',
        ]);

        $newOrder = $request->input('new_order'); // Array of IDs in new order
        $sortingType = $request->input('sorting_type'); // Determine whether it's structure or content

        // Determine the table to update based on sorting_type
        if ($sortingType === 'structure') {
            $tableName = 'adm_tran_course_structure';
            $idColumn = 'course_structure_id';
        } elseif ($sortingType === 'content') {
            $tableName = 'adm_tran_course_structure_content_session'; 
            $idColumn = 'course_structure_content_session_id';
        }

        // Fetch existing order
        $existingOrder = DB::table($tableName)
            ->orderBy('ordering')
            ->pluck($idColumn)
            ->toArray();
        $existingOrderSubset = array_values(array_intersect($existingOrder, $newOrder));

        // Check if the new order is different from the existing order
        if ($newOrder === $existingOrderSubset) {
            return response()->json([
                'success' => false,
                'message' => 'No changes to the sorting order.',
            ]);
        }

        // Update the ordering column based on the new order
        try {
            foreach ($newOrder as $index => $id) {
                DB::table($tableName)
                    ->where($idColumn, $id)
                    ->update(['ordering' => $index + 1]); // Index starts from 0, so add 1
                    ActivityLog::create_activity_log('update', 'Course Structure Order', $id);

            }

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully.',
                'new_order' => $newOrder, // Optional: return the new order of IDs
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update the order.',
            ], 500); // 500 Internal Server Error
        }
    }     
}