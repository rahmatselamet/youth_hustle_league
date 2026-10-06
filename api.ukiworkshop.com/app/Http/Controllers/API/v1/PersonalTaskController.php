<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PersonalTask;
use Auth;
use Validator;

class PersonalTaskController extends Controller
{
    // List personal task untuk user login
    public function index(Request $request)
    {
        $user = Auth::user();
        // Jika role_id 1 (Super Admin) atau 6 (Admin Branch), ambil semua task di branch yang sama
        if (in_array($user->role_id, [1, 6])) {
            $tasks = PersonalTask::with(['user', 'creator']) // <-- tambahkan ini
                ->where('branch_id', $user->branch_id)
                ->orderBy('created_at', 'desc')
                ->get();
        } else {
            // User biasa, hanya lihat task sendiri
            $tasks = PersonalTask::with(['user', 'creator']) // <-- tambahkan ini
                ->where('user_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }
        return successResp('', $tasks);
    }

    // Create personal task
    public function store(Request $request)
    {
        $user = Auth::user();
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'note' => 'nullable',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:very,important,lite',
            'user_id' => 'required|exists:users,id',
            'branch_id' => 'required|exists:branches,id',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }
        $task = PersonalTask::create([
            'user_id' => $request->user_id,
            'branch_id' => $request->branch_id,
            'title' => $request->title,
            'note' => $request->note,
            'deadline' => $request->deadline,
            'completed' => $request->completed ?? false,
            'priority' => $request->priority,
            'created_by' => $user->id,
        ]);

        // Push notif ke user yang dituju jika bukan diri sendiri
        if ($request->user_id != $user->id) {
            pushNotif([
                "branch_id" => $request->branch_id,
                "user_id" => $request->user_id,
                "title" => "New Personal Tasks",
                "message" => "There is a new personal task from " . $user->name . ". Please check it.",
                "module_type" => "PERSONAL_TASK",
                "module_id" => $task->id
            ]);
        }

        return successResp('Task created', $task);
    }

    // Update personal task
    public function update($id, Request $request)
    {
        $user = Auth::user();
        $task = PersonalTask::find($id);
        if (!$task) {
            return errorResp('Task not found', 404);
        }
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'note' => 'nullable',
            'deadline' => 'nullable|date',
            'priority' => 'required|in:very,important,lite',
            'completed' => 'boolean',
        ]);
        if ($validator->fails()) {
            return errorResp(implode(',', $validator->messages()->all()), 422);
        }
        $task->update($request->only([
            'title', 'note', 'deadline', 'priority', 'completed'
        ]));
        return successResp('Task updated', $task);
    }

    // Delete personal task
    public function delete($id)
    {
        $task = PersonalTask::find($id);
        if (!$task) {
            return errorResp('Task not found', 404);
        }
        $task->delete();
        return successResp('Task deleted');
    }
}