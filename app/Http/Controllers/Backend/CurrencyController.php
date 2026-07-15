<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\CurrencyRequest;
use App\Models\Currency;
use Illuminate\Http\Request;

class CurrencyController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.currencies.index')->only(['index']);
        $this->middleware('permission:admin.currencies.create')->only(['create', 'store']);
        $this->middleware('permission:admin.currencies.edit')->only(['update']);
        $this->middleware('permission:admin.currencies.delete')->only(['destroy']);
    }

    /**
     * Display a listing of the currencies.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $columns = ['id', 'currency_name', 'code', 'currency_symbol', 'exchange_rate', 'decimal_numbers', 'status', 'default'];
            $limit = $request->length;
            $start = $request->start;
            $order = 'currency_name'; // default order
            $dir = 'asc'; // default direction
            if (isset($request->order[0]['column']) && isset($columns[$request->order[0]['column']])) {
                $order = $columns[$request->order[0]['column']];
                $dir = isset($request->order[0]['dir']) ? $request->order[0]['dir'] : 'asc';
            }
            $search = $request['search']['value'];

            $query = Currency::query();

            $totalData = $query->count();
            $totalFiltered = $totalData;

            if ($request->filled('search.value')) {
                $search = trim($request->search['value']);

                $query->where(function ($query) use ($search) {
                    $query->where('currency_name', 'LIKE', "%{$search}%")
                        ->orWhere('code', 'LIKE', "%{$search}%")
                        ->orWhere('currency_symbol', 'LIKE', "%{$search}%")
                        ->orWhere('exchange_rate', 'LIKE', "%{$search}%");
                });
            }

            if ($request->has('currency_name') && !empty($request->currency_name)) {
                $query->where('currency_name', $request->currency_name);
            }

            if ($request->has('code') && !empty($request->code)) {
                $query->where('code', $request->code);
            }

            if ($request->has('exchange_rate') && !empty($request->exchange_rate)) {
                $query->where('exchange_rate', $request->exchange_rate);
            }

            $totalFiltered = $query->count();

            $currencies = $query->orderBy($order, $dir)
                ->offset($start)
                ->limit($limit)
                ->get();

            $data = [];
            foreach ($currencies as $currency) {
                $row['currency_name'] = $currency->currency_name;
                $row['code'] = $currency->code;
                $row['currency_symbol'] = $currency->currency_symbol;
                $row['exchange_rate'] = $currency->exchange_rate;
                $row['decimal_numbers'] = $currency->decimal_numbers;
                $row['status'] = $currency->status === 'active' ? '<span class="badge badge-soft-success">Active</span>' : '<span class="badge badge-soft-danger">Inactive</span>';
                $row['default'] = $currency->is_default ? '<span class="badge badge-soft-success">Yes</span>' : '<span class="badge badge-soft-danger">No</span>';

                $actionButtons = '<div class="d-flex gap-2">';
                if (auth()->guard('admin')->user()->can('admin.currencies.edit')) {
                    $disabled = $currency->code === 'USD' ? 'disabled' : '';
                    $title = $currency->code === 'USD' ? 'title="Cannot edit base currency (USD)"' : '';
                    $actionButtons .= '<button type="button" data-id="'.$currency->id.'" data-currency_name="'.$currency->currency_name.'" data-code="'.$currency->code.'" data-status="'.$currency->status.'" data-currency_symbol="'.$currency->currency_symbol.'" data-exchange_rate="'.$currency->exchange_rate.'" data-decimal_numbers="'.$currency->decimal_numbers.'" data-default="'.$currency->is_default.'" data-bs-toggle="modal" data-bs-target="#currencyModal" class="btn btn-sm btn-success '.$disabled.'" '.$title.'><i class="icon-mdi-pencil"></i></button>';
                }
                if (auth()->guard('admin')->user()->can('admin.currencies.delete')) {
                    $disabled = $currency->code === 'USD' ? 'disabled' : '';
                    $title = $currency->code === 'USD' ? 'title="Cannot delete base currency (USD)"' : '';
                    $actionButtons .= '<button type="button" data-id="'.$currency->id.'" class="btn btn-sm btn-danger delete-btn '.$disabled.'" '.$title.'><i class="icon-mdi-delete"></i></button>';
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

        return view('backend.currencies.index');
    }

    /**
     * Show the form for creating a new currency.
     */
    public function create()
    {
        return view('backend.currencies.create');
    }

    /**
     * Store a newly created currency in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function store(CurrencyRequest $request)
    {
        // Prevent setting default currency - USD must remain default
        if ($request->is_default) {
            return response()->json(['success' => false, 'message' => 'USD must remain the default currency. Cannot change default currency.']);
        }

        Currency::create($request->validated());

        return response()->json(['success' => true, 'message' => 'Currency created successfully.']);
    }

    /**
     * Update the specified currency in storage.
     */
    public function update(CurrencyRequest $request, Currency $currency)
    {
        // Prevent editing base currency (USD)
        if ($currency->code === 'USD') {
            return response()->json(['success' => false, 'message' => 'Cannot edit base currency (USD).']);
        }

        // Prevent changing default currency - USD must remain default
        if ($currency->code === 'USD' && !$request->is_default) {
            return response()->json(['success' => false, 'message' => 'USD must remain the default currency. Cannot remove default status.']);
        }

        if ($currency->code !== 'USD' && $request->is_default) {
            return response()->json(['success' => false, 'message' => 'USD must remain the default currency. Cannot set another currency as default.']);
        }

        // For USD, keep is_default as true
        if ($currency->code === 'USD') {
            $request->merge(['is_default' => true]);
        }

        // For other currencies, keep is_default as false
        if ($currency->code !== 'USD') {
            $request->merge(['is_default' => false]);
        }

        $currency->update($request->validated());

        return response()->json(['success' => true, 'message' => 'Currency updated successfully.']);
    }

    /**
     * Remove the specified currency from storage.
     */
    public function destroy(Currency $currency)
    {
        // Don't allow deleting default currency (USD)
        if ($currency->is_default || $currency->code === 'USD') {
            return response()->json(['success' => false, 'message' => 'Cannot delete USD as it is the default currency.']);
        }

        $currency->delete();

        return response()->json(['success' => true, 'message' => 'Currency deleted successfully.']);
    }
}
