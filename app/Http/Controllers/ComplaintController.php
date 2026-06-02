<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Response;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ComplaintController extends Controller
{

    public function index()
    {
        if (auth()->user()->role === 'admin') {
            $complaints = Complaint::all();
        } else {
            $complaints = Complaint::where('user_id', auth()->id())->get();
        }
        return view('complaints.complaints', compact('complaints'));
    }

    public function create()
    {
        return view('complaints.complaints_add');
    }

    public function show_complaint($id): View
    {
        $response = Complaint::FindorFail($id);
        return view('response.response', compact('response'));
    }
    public function store(Request $request)
    {
        dd($request->all());

        $request->validate([
            'title' => 'required|min:3',
            'desc' => 'required|min:3',
            'location' => 'required|min:3',

        ]);


        Complaint::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'desc' => $request->desc,
            'location' => $request->location
        ]);
        return redirect()->route('complaints.index')->with('success', 'Data Sudah di tambah kan');
    }

    public function responStore(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'response' => 'required|min:10',
            'status' => 'required',
        ]);

        $complaints = Complaint::FindOrFail($id);

        $complaints->update([
            'response' => $request->response,
            'status' => $request->status,
        ]);

        Response::create([
            'complaint_id' => $complaints->id,
            'admin_id' => auth()->id(),
            'response' => $request->response

        ]);

        return redirect()->route('complaint.index');
    }
}
