<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Batch;
use App\Jobs\ProcessBatchJob;
use App\Models\User;

class BatchController extends Controller
{
    // SHOW PAGE
    public function index()
    {
        $batches = User::latest()->get();

        return view('batches', compact('batches'));
    }

    // STORE DATA
    public function store(Request $request)
    {
        $request->validate([
            'batch_name' => 'required',
        ]);

        // FILE UPLOAD
        $filePath = null;

        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('batches', 'public');
        }

        // SAVE TO DATABASE
        $batch = User::create([
            'batch_name' => $request->batch_name,
            'description' => $request->description,
            'status' => 'Running',
            'file_path' => $filePath,
        ]);

        // DISPATCH QUEUE JOB
        ProcessBatchJob::dispatch($batch);

        return redirect()->back();
    }

    // DELETE
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return redirect()->back();
    }
}
