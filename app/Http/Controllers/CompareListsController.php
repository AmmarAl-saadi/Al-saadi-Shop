<?php

namespace App\Http\Controllers;

use App\Models\CompareList;
use App\Models\Helper\Response;
use App\Models\Helper\Utils;
use App\Models\Helper\Validation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;

class CompareListsController extends Controller
{
    public function action(Request $request)
    {
        try {

            $lang = $request->header('language');

            $validate = Validation::user_wishlist($request);
            if ($validate){
                return response()->json($validate);
            }

            $user = Auth::user();

            $list = CompareList::where('product_id', $request->product_id)
                ->where('user_id', $user->id)
                ->get()
                ->first();

            $doCompare = filter_var($request->compare, FILTER_VALIDATE_BOOLEAN);


            if ($doCompare || is_null($list)) {

                if(is_null($list)) {
                    $request['user_id'] = $user->id;
                    $list = CompareList::create($request->all());
                }

                return Validation::success($request,
                    __('lang.compare_success', [], $lang),
                    $list);
            } else {
                CompareList::where('product_id', $request->product_id)
                    ->where('user_id', $user->id)
                    ->delete();

                return Validation::success($request,
                    __('lang.compare_removed', [], $lang),
                    null);
            }

        } catch (\Exception $ex) {
            return response()->json(Validation::error($request->token, $ex->getMessage()));
        }
    }


    public function all(Request $request)
    {

        try {
            $lang = $request->header('language');

            $user = Auth::user();

            $query = CompareList::query();

            if ($lang) {
                $query = $query->with(['product' => function ($query) use ($lang) {

                    $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                        $join->on('pl.product_id', '=', 'products.id');
                        $join->where('pl.lang', $lang);
                    })
                    ->leftJoin('flash_sale_products', 'products.id', '=', 'flash_sale_products.product_id')
                    ->leftJoin('flash_sales', function ($join) {
                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id')
                            ->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                            ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                    })
                        ->with(['brand', 'inventory'])
                        ->select(['products.*', 'pl.title', 'flash_sale_products.price',
                            'flash_sales.end_time']);

                }]);
            } else {
                $query = $query->with(['product.brand', 'product.inventory']);
            }


            $data = $query->where('user_id', $user->id)
                ->orderBy($request->order_by, $request->type)
                ->paginate(Config::get('constants.api.PAGINATION'));

            if ($request->time_zone) {
                foreach ($data as $item) {
                    $item['created'] = Utils::formatDate(Utils::convertTimeToUSERzone($item->created_at, $request->time_zone));
                }

            } else {
                foreach ($data as $item) {
                    $item['created'] = Utils::formatDate($item->created_at);
                }
            }

            return response()->json(new Response($request->token, $data));


        } catch (\Exception $ex) {
            return response()->json(Validation::error($request->token, $ex->getMessage()));
        }
    }


}
