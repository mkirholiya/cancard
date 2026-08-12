<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\BrochureRequest;
use Illuminate\Http\Request;
use App\Exports\BrochureRequestsExport;
use Maatwebsite\Excel\Facades\Excel;

class BrochureRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
        $this->middleware('permission:admin.brochure-requests.index', ['only' => ['index']]);
        $this->middleware('permission:admin.brochure-requests.delete', ['only' => ['destroy']]);
        $this->middleware('permission:admin.brochure-requests.export', ['only' => ['export']]);
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = BrochureRequest::with('product');

            if ($request->has('search') && !empty($request->search['value'])) {
                $search = $request->search['value'];
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%")
                        ->orWhere('company_name', 'like', "%$search%")
                        ->orWhereHas('product', function($pq) use ($search) {
                            $pq->where('productname', 'like', "%$search%");
                        });
                });
            }

            $totalRecords = $query->count();

            $leads = $query->orderBy('id', 'DESC')
                            ->skip($request->start ?? 0)
                            ->take($request->length ?? 10)
                            ->get();

            $data = $leads->map(function ($lead) {
                $productName = $lead->product ? $lead->product->productname : 'N/A';
                if ($lead->product) {
                    $productName = '<a href="' . route('productdetail', $lead->product->slug) . '" target="_blank">' . $productName . '</a>';
                }

                $actions = '';
                if (auth('admin')->user()->can('admin.brochure-requests.delete')) {
                    $actions .= '<button type="button" class="btn btn-danger btn-sm delete-lead" data-id="' . $lead->id . '">
                                    <i class="icon-mdi-delete"></i>
                                </button>';
                }
                
                return [
                    'id' => $lead->id,
                    'product' => $productName,
                    'name' => $lead->name,
                    'email' => $lead->email,
                    'contact_no' => $lead->contact_no,
                    'company_name' => $lead->company_name,
                    'lang' => strtoupper($lead->lang),
                    'created_at' => formatDate($lead->created_at, 'm-d-Y H:i:s'),
                    'actions' => '<div class="d-flex gap-2">' . $actions . '</div>',
                ];
            });

            return response()->json([
                'success' => true,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data,
            ]);
        }

        return view('backend.brochure_requests.index');
    }

    public function destroy($id)
    {
        $lead = BrochureRequest::findOrFail($id);
        $lead->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lead deleted successfully',
        ]);
    }

    public function export()
    {
        return Excel::download(new BrochureRequestsExport, 'Brochure_Requests_' . date('Y-m-d') . '.xlsx');
    }
}
