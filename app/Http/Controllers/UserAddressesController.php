<?php

namespace App\Http\Controllers;

use App\Models\Helper\Response;
use App\Models\Helper\Validation;
use App\Models\UserAddress;
use Illuminate\Http\Request;

class UserAddressesController extends Controller
{
    public function byUser(Request $request, $userId)
    {
        try {
            $data = UserAddress::where('user_id', $userId)->get();

            return response()->json(new Response($request->token, $data));
        } catch (\Exception $ex) {
            return response()->json(Validation::error($request->token, $ex->getMessage()));
        }
    }

    public function action(Request $request, UserAddress $userAddress)
    {
        try {
            $validate = Validation::user_address($request);
            if ($validate){
                return response()->json($validate);
            }

            if ($userAddress->id) {
                $filtered = array_filter($request->all(), function ($element) {
                    return !is_array($element) && '' !== trim($element);
                });

                $userAddress->update(array_filter($filtered));

            } else {
                $data = $request->all();
                if (empty($data['zip'])) {
                    $data['zip'] = 'NA';
                }
                if (empty($data['city'])) {
                    $data['city'] = 'NA';
                }
                if (empty($data['state'])) {
                    $data['state'] = 'NA';
                }
                $userAddress = UserAddress::create($data);
            }

            return response()->json(new Response($request->token, $userAddress));
        } catch (\Exception $ex) {
            return response()->json(Validation::error($request->token, $ex->getMessage()));
        }
    }

    public function delete(Request $request, $id)
    {
        try {

            $lang = $request->header('language');
            $userAddress = UserAddress::find($id);

            if (is_null($userAddress))
                return response()->json(Validation::nothingFoundLang($lang));


            if ($userAddress->delete()) {
                return response()->json(new Response($request->token, $userAddress));
            }

            return response()->json(Validation::errorTokenLang($request->token, $lang));

        } catch (\Exception $ex) {
            return response()->json(Validation::error($request->token, $ex->getMessage()));
        }
    }
}
