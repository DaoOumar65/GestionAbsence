<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class RequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $type = $request->query('type');
        $query = RequestModel::with(['user', 'approver'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc');

        if ($type) {
            $query->where('type', $type);
        }

        $requests = $query->get();
        $stats = $this->getStats();

        return view('requests.index', compact('requests', 'stats', 'type'));
    }

    public function create(Request $request)
    {
        $type = $request->query('type', 'conge');
        return view('requests.create', compact('type'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:conge,absence',
            'category' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        RequestModel::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'category' => $validated['category'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'start_time' => $validated['start_time'] ?? null,
            'end_time' => $validated['end_time'] ?? null,
            'reason' => $validated['reason'] ?? null,
            'attachment' => $attachmentPath,
            'status' => 'pending',
        ]);

        return redirect()->route('requests.index', ['type' => $validated['type']])
            ->with('success', 'Demande créée avec succès.');
    }

    public function show($id)
    {
        $requestModel = RequestModel::with(['user', 'approver'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('requests.show', compact('requestModel'));
    }

    public function edit($id)
    {
        $requestModel = RequestModel::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        return view('requests.edit', compact('requestModel'));
    }

    public function update(Request $request, $id)
    {
        $requestModel = RequestModel::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        $validated = $request->validate([
            'category' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i',
            'reason' => 'nullable|string|max:1000',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('attachment')) {
            if ($requestModel->attachment) {
                Storage::disk('public')->delete($requestModel->attachment);
            }
            $validated['attachment'] = $request->file('attachment')->store('attachments', 'public');
        }

        $requestModel->update($validated);

        return redirect()->route('requests.index', ['type' => $requestModel->type])
            ->with('success', 'Demande mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $requestModel = RequestModel::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->findOrFail($id);

        if ($requestModel->attachment) {
            Storage::disk('public')->delete($requestModel->attachment);
        }

        $type = $requestModel->type;
        $requestModel->delete();

        return redirect()->route('requests.index', ['type' => $type])
            ->with('success', 'Demande supprimée avec succès.');
    }

    public function approve($id)
    {
        $requestModel = RequestModel::findOrFail($id);

        $requestModel->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'decision_date' => now(),
        ]);

        return back()->with('success', 'Demande approuvée avec succès.');
    }

    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $requestModel = RequestModel::findOrFail($id);

        $requestModel->update([
            'status' => 'rejected',
            'approved_by' => Auth::id(),
            'decision_date' => now(),
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return back()->with('success', 'Demande rejetée avec succès.');
    }

    private function getStats()
    {
        $userId = Auth::id();
        
        return [
            'total' => RequestModel::where('user_id', $userId)->count(),
            'pending' => RequestModel::where('user_id', $userId)->pending()->count(),
            'approved' => RequestModel::where('user_id', $userId)->approved()->count(),
            'rejected' => RequestModel::where('user_id', $userId)->rejected()->count(),
            'conges_pending' => RequestModel::where('user_id', $userId)->conge()->pending()->count(),
            'absences_pending' => RequestModel::where('user_id', $userId)->absence()->pending()->count(),
        ];
    }
}
