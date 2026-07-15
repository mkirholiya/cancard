<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Subscriber;
use Illuminate\Http\Request;

class SubscriberController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.subscribers.index')->only(['index']);
        $this->middleware('permission:admin.subscribers.create')->only(['create', 'store']);
        $this->middleware('permission:admin.subscribers.edit')->only(['edit', 'update']);
        $this->middleware('permission:admin.subscribers.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the subscribers.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $columns = ['id', 'email', 'status', 'created_at', 'updated_at'];
            $limit = $request->length;
            $start = $request->start;
            $order = $columns[$request->order[0]['column']];
            $dir = $request->order[0]['dir'];
            $search = $request['search']['value'];

            $query = Subscriber::query();

            $totalData = $query->count();
            $totalFiltered = $totalData;

            if ($request->filled('search.value')) {
                $search = trim($request->search['value']);

                $query->where(function ($query) use ($search) {
                    $query->where('email', 'LIKE', "%{$search}%");
                });
            }

            if ($request->has('email') && !empty($request->email)) {
                $query->where('email', 'like', '%' . $request->email . '%');
            }

            if ($request->filled('status')) {
                $query->where('status', $request->status == 0 ? '0' : '1');
            }

            $totalFiltered = $query->count();

            $subscribers = $query->orderBy($order, $dir)
                ->offset($start)
                ->limit($limit)
                ->get();
            $data = [];

            foreach ($subscribers as $subscriber) {
                $row['id'] = $subscriber->id;
                $row['email'] = $subscriber->email;
                $row['status'] = $subscriber->status ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-danger">Inactive</span>';
                $row['created_at'] = $subscriber->created_at ? formatDate($subscriber->created_at) : '';

                $actionButtons = '<div class="d-flex gap-2">';
                if (auth()->guard('admin')->user()->can('admin.subscribers.edit')) {
                    $actionButtons .= '<button type="button" data-id="'.$subscriber->id.'" data-email="'.$subscriber->email.'" data-status="'.$subscriber->status.'" data-bs-toggle="modal" data-bs-target="#subscriberModal" class="btn btn-sm btn-success"><i class="icon-mdi-pencil"></i></button>';
                }
                if (auth()->guard('admin')->user()->can('admin.subscribers.delete')) {
                    $actionButtons .= '<button type="button" data-id="'.$subscriber->id.'" class="btn btn-sm btn-danger delete-btn"><i class="icon-mdi-delete"></i></button>';
                }
                $actionButtons .= '</div>';
                $row['actions'] = $actionButtons;
                $data[] = $row;
            }

            $json_data = [
                'draw' => intval($request->draw),
                'recordsTotal' => intval($totalData),
                'recordsFiltered' => intval($totalFiltered),
                'data' => $data,
            ];

            return response()->json($json_data);
        }

        return view('backend.subscribers.index');
    }

    /**
     * Show the form for creating a new subscriber.
     */
    public function create()
    {
        return view('backend.subscribers.create');
    }

    /**
     * Store a newly created subscriber in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter,email',
            'status' => 'boolean'
        ]);

        Subscriber::create([
            'email' => $request->email,
            'status' => $request->status ?? true
        ]);

        return response()->json(['success' => true, 'message' => 'Subscriber created successfully.']);
    }

    /**
     * Show the form for editing the specified subscriber.
     */
    public function edit(Subscriber $subscriber)
    {
        return view('backend.subscribers.edit', compact('subscriber'));
    }

    /**
     * Update the specified subscriber in storage.
     */
    public function update(Request $request, Subscriber $subscriber)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletter,email,' . $subscriber->id,
            'status' => 'boolean'
        ]);

        $subscriber->update([
            'email' => $request->email,
            'status' => $request->status ?? $subscriber->status
        ]);

        return response()->json(['success' => true, 'message' => 'Subscriber updated successfully.']);
    }

    /**
     * Remove the specified subscriber from storage.
     */
    public function destroy(Subscriber $subscriber)
    {
        $subscriber->delete();

        return response()->json(['success' => true, 'message' => 'Subscriber deleted successfully.']);
    }

}
