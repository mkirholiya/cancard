<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\AddToQuoteItemRequest;
use App\Http\Requests\Frontend\QuoteRequest;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productoptions;
use App\Models\Quote;
use App\Models\Quoteitem;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewQuoteSubmittedNotification;
use App\Notifications\QuoteSubmittedMailNotification;
use App\Services\AdminNotifier;
use App\Services\ProductAccessoryService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use Auth;
use DB;
use Mail;

class QuoteController extends Controller
{
    /**
     * Summary of AddToQuoteitem
     * @param Request $request
     * @param mixed $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function AddToQuoteitem(AddToQuoteItemRequest $request, $id)
    {
        $sessionid = Session::getId();
        $qty = (int) $request->validated()['qty'];

        $product = Product::findOrFail($id);
        $productoption = '';
        if ($product) {
            $accResult = ProductAccessoryService::validateForCart((int) $id, $request->input('accessories_json'));
            if (!$accResult['ok']) {
                return response()->json(['error' => $accResult['message']]);
            }
            $accCanon = $accResult['canonical'];

            if (isset($request->optionid)) {
                $productoption = Productoptions::findOrFail($request->optionid);
                if ($productoption) {

                } else {
                    return response()->json(['error' => 'Something went wrong. Pease try again']);
                }

                $checkcartitem = $this->findMatchingQuoteRow($sessionid, (int) $id, $request->optionid, $accCanon);
            } else {
                $checkcartitem = $this->findMatchingQuoteRow($sessionid, (int) $id, null, $accCanon);

            }
            if ($checkcartitem) {

                $itemqty = (int) $checkcartitem->qty + $qty;
                Quoteitem::findorfail($checkcartitem->id)->update([
                    'qty' => $itemqty,
                ]);
                return response()->json([
                    'success' => 'Successfully added in you quote list',
                    'redirect' => route('requestquotelist')
                ]);
            } else {
                if ($productoption) {
                    $optionid = $request->optionid;
                } else {
                    $optionid = null;
                }
                Quoteitem::create([
                    'productid' => $id,
                    'quoteid' => $sessionid,
                    'qty' => $qty,
                    'optionid' => $optionid,
                    'accessories_json' => $accCanon,
                ]);

                if ($request->ajax()) {
                    return response()->json([
                        'success' => 'Successfully added in your quote list',
                        'redirect' => route('requestquotelist')
                    ]);
                }

                return response()->json([
                    'success' => 'Successfully added in your quote list',
                    'redirect' => route('requestquotelist')
                ]);
            }

        } else {
            return response()->json(['error' => 'Something went wrong. Please try again']);
        }
    }

    /**
     * Summary of requestquotelist
     * @return \Illuminate\Contracts\View\View
     */
    public function requestquotelist()
    {
        $sessionid = Session::getId();
        $checkcartitem = Quoteitem::where('quoteid', $sessionid)->get();
        $quoteitems = DB::table('quoteitems')
            ->join('products', 'quoteitems.productid', '=', 'products.id')
            ->where('quoteitems.quoteid', $sessionid)
            ->select(
                'products.catids',
                'products.slug',
                'products.productname',
                'products.productimage',
                'products.productimagealttext',
                'quoteitems.id',
                'quoteitems.productid',
                'quoteitems.qty',
                'quoteitems.optionid',
                'quoteitems.accessories_json'
            )
            ->get();

        foreach ($quoteitems as $item) {
            $item->optionname = '';
            if ($item->optionid != null || $item->optionid != '') {
                $itemoptiondetail = Productoptions::findorfail($item->optionid);
                if ($itemoptiondetail) {
                    $item->optionname = $itemoptiondetail->optionname;
                }

            }
        }
        ProductAccessoryService::attachAccessoryLabelsToQuoteRows($quoteitems);

        return view('frontend.requestquotelist', compact('quoteitems'));
    }

    /**
     * Summary of removequoteitem
     * @param Request $request
     * @param mixed $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function removequoteitem(Request $request, $id)
    {
        Quoteitem::findorfail($id)->delete();
        return redirect()->route('requestquotelist');
    }

    /**
     * Summary of updatequoteitem
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatequoteitem(Request $request)
    {

        $sessionid = Session::getId();
        $itemqty = $request->quantity;
        foreach ($itemqty as $key => $value) {
            $checkcartitem = Quoteitem::where('quoteid', $sessionid)->where('id', $key)->first();
            if ($checkcartitem) {
                Quoteitem::findorfail($key)->update([
                    'qty' => $value,
                ]);
            }
        }
        return redirect()->route('requestquotelist');
    }

    /**
     * Summary of myquotecount
     * @return int
     */
    public function myquotecount()
    {
        $sessionid = Session::getId();
        $checkcartitem = Quoteitem::where('quoteid', $sessionid)->count();
        if ($checkcartitem) {
            return $checkcartitem;
        } else {
            return 0;
        }
    }

    /**
     * Summary of requestquote
     * @param QuoteRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function requestquote(QuoteRequest $request)
    {
        $sessionid = Session::getId();
        $userid = null;
        if (Auth::check()) {
            $user = Auth::user();
            $userid = $user->id;
        }
        $latestquote = Quote::orderBy('created_at', 'DESC')->first();
        $nextQuoteNumericId = $latestquote ? ((int) $latestquote->id + 1) : 1;
        $quoteno = '#1' . str_pad($nextQuoteNumericId, 8, '0', STR_PAD_LEFT);
        $quoteid = Quote::insertGetId([
            'quoteno' => $quoteno,
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'phone' => $request->phone,
            'company_name' => $request->company_name,
            'message' => $request->message,
            'created_at' => Carbon::now(),
            //  'userid' => $userid,
        ]);

        Quoteitem::where('quoteid', $sessionid)->update(['userid' => $userid, 'quoteid' => $quoteid]);

        if ($quoteid) {
            try {
                $contactName = trim($request->firstname.' '.$request->lastname);
                AdminNotifier::notifyAllActive(new NewQuoteSubmittedNotification(
                    (int) $quoteid,
                    $quoteno,
                    (string) $request->email,
                    $contactName
                ));
            } catch (\Exception $ex) {
                \Log::warning('Admin notification (new quote) failed: '.$ex->getMessage());
            }
            $messagetype = "alertsuccess";
            $message = "Thank you for your quote request. We will get back to you soon";
            $quoteitems = DB::table('quoteitems')
                ->join('products', 'quoteitems.productid', '=', 'products.id')
                ->where('quoteitems.quoteid', $quoteid)
                ->select(
                    'products.catids',
                    'products.slug',
                    'products.productname',
                    'products.productimage',
                    'quoteitems.id',
                    'quoteitems.productid',
                    'quoteitems.qty',
                    'quoteitems.optionid',
                    'quoteitems.accessories_json'
                )
                ->get();
            foreach ($quoteitems as $item) {
                $item->optionname = '';
                if ($item->optionid != null || $item->optionid != '') {
                    $itemoptiondetail = Productoptions::findorfail($item->optionid);
                    if ($itemoptiondetail) {
                        $item->optionname = $itemoptiondetail->optionname;
                    }
                }
            }
            ProductAccessoryService::attachAccessoryLabelsToQuoteRows($quoteitems);

            try {
                $details = [
                    'quoteno' => $quoteno,
                    'firstname' => $request->firstname,
                    'lastname' => $request->lastname,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'company_name' => $request->company_name,
                    'comment' => $request->message,
                    'quoteitems' => $quoteitems,
                    'sendtocustomer' => 0,
                ];
                Notification::route('mail', env('ADMIN_EMAIL'))->notify(new QuoteSubmittedMailNotification($details));
                $details['sendtocustomer'] = 1;
                Notification::route('mail', $request->email)->notify(new QuoteSubmittedMailNotification($details));

            } catch (\Exception $ex) {
                \Log::error('Failed to send quote email: ' . $ex->getMessage());

                $messagetype = "alerterror";
                $message = "Something went wrong. Please try again";

                // If AJAX request, return JSON response
                if ($request->ajax()) {
                    return response()->json([
                        'success' => null,
                        'error' => $message,
                        'redirect' => route('requestquotelist')
                    ]);
                }

                return redirect()->route('requestquotelist')->with($messagetype, $message);
            }
        } else {
            $messagetype = "alerterror";
            $message = "Something went wrong. Please try again";
        }

        // If AJAX request, return JSON response
        if ($request->ajax()) {
            return response()->json([
                'success' => $messagetype === 'alertsuccess' ? $message : null,
                'error' => $messagetype === 'alerterror' ? $message : null,
                'redirect' => route('requestquotelist')
            ]);
        }

        return redirect()->route('requestquotelist')->with($messagetype, $message);
    }

    /**
     * Match quote line the same way as cart: product + option + canonical accessories JSON.
     */
    private function findMatchingQuoteRow(string $sessionQuoteId, int $productId, $optionId, ?string $accessoriesCanonical)
    {
        $q = Quoteitem::where('quoteid', $sessionQuoteId)->where('productid', $productId);
        if ($optionId !== null && $optionId !== '') {
            $q->where('optionid', $optionId);
        } else {
            $q->where(function ($qq) {
                $qq->whereNull('optionid')->orWhere('optionid', '');
            });
        }
        if ($accessoriesCanonical === null || $accessoriesCanonical === '') {
            $q->where(function ($qq) {
                $qq->whereNull('accessories_json')->orWhere('accessories_json', '');
            });
        } else {
            $q->where('accessories_json', $accessoriesCanonical);
        }

        return $q->first();
    }
}
