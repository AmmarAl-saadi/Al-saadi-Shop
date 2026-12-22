<?php

namespace App\Http\Controllers;

use App\Models\Attribute;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ContactUs;
use App\Models\Quotation;
use App\Models\CustomScript;
use App\Models\FlashSale;
use App\Models\FlashSaleProduct;
use App\Models\FooterImageLink;
use App\Models\FooterLink;
use App\Models\HeaderLink;
use App\Models\Helper\FileHelper;
use App\Models\Helper\Response;
use App\Models\Helper\Utils;
use App\Models\Helper\Validation;
use App\Models\HomeSlider;
use App\Models\Language;
use App\Models\Order;
use App\Models\Page;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductCollection;
use App\Models\RatingReview;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use App\Models\ShippingRule;
use App\Models\SiteFeature;
use App\Models\SiteSetting;
use App\Models\Store;
use App\Models\SubCategory;
use App\Models\Tag;
use App\Models\UpdatedInventory;
use App\Models\UserFollowStore;
use App\Models\UserWishlist;
use App\Models\Voucher;
use App\Events\QuotationRequested;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;


class FrontendController extends Controller
{
    public function all(Request $request)
    {
        try {

            $lang = $request->header('language');

            $query = Product::query();
            $query = $query->leftJoin('flash_sales', function ($join) {

                $join->on('products.id', '=', 'flash_sale_products.product_id');

                $join->leftJoin('flash_sale_products', function ($join) {
                    $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                });
                $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                    ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
            })
                ->groupBy('products.id');


            $allShipping = null;
            $allCollection = null;
            $allBrand = null;
            $sidebarData = $request->sidebar_data === 'true';


            if ($lang) {


                $queryCat = Category::query();


                $queryCat = $queryCat->leftJoin('category_langs as cl', function ($join) use ($lang) {
                    $join->on('cl.category_id', '=', 'categories.id');
                    $join->where('cl.lang', $lang);
                });
                $queryCat = $queryCat->select('categories.*', 'cl.title');

                $queryCat = $queryCat->with(['child' => function ($queryCat) use ($lang) {
                    $queryCat->leftJoin('category_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.category_id', '=', 'categories.id');
                        $join->where('cl.lang', $lang);
                    });
                    $queryCat->select('categories.*', 'cl.title');
                }, 'public_sub_categories' => function ($q) use ($lang) {
                    $q->leftJoin('category_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.category_id', '=', 'categories.id');
                        $join->where('cl.lang', $lang);
                    });
                    $q->select('categories.*', 'cl.title');
                }]);


                $queryCat = $queryCat->orderBy('categories.created_at', 'desc')
                    ->where('categories.status', Config::get('constants.status.PUBLIC'));
                $category = $queryCat->where('slug', $request->category)->first();


                $query = $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                    $join->on('pl.product_id', '=', 'products.id');
                    $join->where('pl.lang', $lang);
                });


                $query = $query->select('products.id', 'products.slug', 'pl.title', 'products.badge',
                    'products.selling', 'products.price_text', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time');


                if ($sidebarData) {

                    $allBrand = Brand::leftJoin('brand_langs as b', function ($join) use ($lang) {
                        $join->on('b.brand_id', '=', 'brands.id');
                        $join->where('b.lang', $lang);
                    })
                        ->where('brands.status', Config::get('constants.status.PUBLIC'))
                        ->select('brands.id', 'brands.title', 'b.title')
                        ->get();

                    $allCollection = ProductCollection::leftJoin('product_collection_langs as pcl',
                        function ($join) use ($lang) {
                            $join->on('pcl.product_collection_id', '=', 'product_collections.id');
                            $join->where('pcl.lang', $lang);
                        })
                        ->where('product_collections.status', Config::get('constants.status.PUBLIC'))
                        ->select('product_collections.id', 'product_collections.title', 'pcl.title')
                        ->get();

                    $allShipping = ShippingRule::leftJoin('shipping_rule_langs as srl',
                        function ($join) use ($lang) {
                            $join->on('srl.shipping_rule_id', '=', 'shipping_rules.id');
                            $join->where('srl.lang', $lang);
                        })
                        ->select('shipping_rules.id', 'shipping_rules.title', 'srl.title')
                        ->get();
                }

            } else {


                $category = null;

                if ($request->sub_category) {
                    $subCategory = SubCategory::with('category')
                        ->where('slug', $request->sub_category)
                        ->first();

                    if ($subCategory) {
                        $query = $query->where('products.subcategory_id', $subCategory->id);
                    }
                }

                if ($request->category) {
                    $category = Category::with(['child', 'public_sub_categories'])
                        ->orderBy('created_at', 'desc')
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->where('slug', $request->category)
                        ->first();
                }


                //$query = $query->where('products.category_id', $category->id);

                $query = $query->select('products.id', 'products.title', 'products.slug',
                    'products.badge',
                    'products.selling', 'products.price_text', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time');


                if ($sidebarData) {

                    $allBrand = Brand::where('status', Config::get('constants.status.PUBLIC'))
                        ->select('id', 'title')
                        ->get();

                    $allCollection = ProductCollection::where('status', Config::get('constants.status.PUBLIC'))
                        ->select('id', 'title')
                        ->get();

                    $allShipping = ShippingRule::select('id', 'title')->get();

                }
            }


            if ($request->brand) {
                $query = $query->whereIn('products.brand_id', explode(',', $request->brand));
            }

            if ($request->collection) {
                $query = $query
                    ->rightJoin('collection_with_products as cwp', function ($join) {
                        $join->on('products.id', '=', 'cwp.product_id');
                    })
                    ->rightJoin('product_collections as pc', function ($join) use ($request) {
                        $join->on('pc.id', '=', 'cwp.product_collection_id');
                        $join->where('pc.status', Config::get('constants.status.PUBLIC'))
                            ->whereIn('pc.id', explode(',', $request->collection));
                    });
            }


            if ($request->category) {
                if ($category) {
                    $categoryIds = [$category->id];
                    $pendingParents = [$category->id];

                    // Include all descendant categories so parent pages show child products too.
                    while (!empty($pendingParents)) {
                        $children = Category::whereIn('parent', $pendingParents)
                            ->pluck('id')
                            ->toArray();

                        $newChildren = array_values(array_diff($children, $categoryIds));
                        if (empty($newChildren)) {
                            break;
                        }

                        $categoryIds = array_merge($categoryIds, $newChildren);
                        $pendingParents = $newChildren;
                    }

                    $productIds = ProductCategory::whereIn('category_id', $categoryIds)
                        ->pluck('product_id')
                        ->toArray();

                    $legacySubCategoryIds = SubCategory::whereIn('category_id', $categoryIds)
                        ->pluck('id')
                        ->toArray();

                    $query = $query->where(function ($q) use ($productIds, $categoryIds, $legacySubCategoryIds) {
                        $q->whereIn('products.category_id', $categoryIds);

                        if (!empty($productIds)) {
                            $q->orWhereIn('products.id', $productIds);
                        }

                        if (!empty($legacySubCategoryIds)) {
                            $q->orWhereIn('products.subcategory_id', $legacySubCategoryIds);
                        }
                    });
                } else {
                    $subCatQuery = Category::query();
                    if (isset($lang) && $lang) {
                        $subCatQuery = $subCatQuery->leftJoin('category_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.category_id', '=', 'categories.id');
                            $join->where('cl.lang', $lang);
                        })->select('categories.*', 'cl.title');
                    }
                    
                    $subCat = $subCatQuery->where('slug', $request->category)->first();
                    if ($subCat) {
                        $productIds = ProductCategory::where('category_id', $subCat->id)
                            ->pluck('product_id')
                            ->toArray();

                        $query = $query->where(function ($q) use ($productIds, $subCat) {
                            $q->where('products.category_id', $subCat->id);

                            if (!empty($productIds)) {
                                $q->orWhereIn('products.id', $productIds);
                            }
                        });
                        $category = $subCat;
                    } else {
                        // Category not found
                        $query = $query->where('products.id', -1);
                    }
                }
            }

            if ($request->rating != 0) {
                $query = $query->where('products.rating', '>=', $request->rating);
            }

            if ($request->max > 0 || $request->min > 0) {
                if ($request->max == 0) {
                    $request->max = 999999;
                }

                $query = $query->where(function ($q) use ($request) {
                    $q->where(function ($qr) use ($request) {
                        $qr->whereNotNull('flash_sales.end_time');
                        $qr->whereBetween('flash_sale_products.price', [$request->min, $request->max]);

                    });
                    $q->orWhere(function ($qr) use ($request) {
                        $qr->whereNull('flash_sales.end_time');
                        $qr->where('products.offered', '=', 0);
                        $qr->whereBetween('products.selling', [$request->min, $request->max]);;

                    });
                    $q->orWhere(function ($qr) use ($request) {
                        $qr->whereNull('flash_sales.end_time');
                        $qr->where('products.offered', '>', 0);
                        $qr->whereBetween('products.offered', [$request->min, $request->max]);
                    });
                });
            }

            $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));


            if ($request->shipping) {
                $query = $query->whereIn('products.shipping_rule_id', explode(',', $request->shipping));
            }

            if ($request->sortby) {
                if ($request->sortby == 'price_low_to_high') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'asc');

                } else if ($request->sortby == 'price_high_to_low') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'desc');

                } else if ($request->sortby == 'avg_customer_review') {
                    $query = $query->orderBy('products.rating', 'desc');
                } else {
                    $query = $query->orderBy('products.created_at', 'desc');
                }
            } else {
                $query = $query->orderBy('products.updated_at', 'desc');
            }

            $pagination = Config::get('constants.listing.PAGINATION');

            $data['result'] = $query->paginate($pagination);

            //$data['sub_category'] = $subCategory;
            $data['category'] = $category;
            $data['shipping'] = $allShipping;
            $data['shipping'] = $allShipping;
            $data['brands'] = $allBrand;
            $data['collections'] = $allCollection;

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function productsByIds(Request $request)
    {
        try {
            $lang = $request->header('language');
            $ids = explode(',', $request->ids);

            $query = Product::query();
            $query = $query->leftJoin('flash_sales', function ($join) {
                $join->on('products.id', '=', 'flash_sale_products.product_id');
                $join->leftJoin('flash_sale_products', function ($join) {
                    $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                });
                $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                    ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
            })
            ->groupBy('products.id')
            ->whereIn('products.id', $ids);

            if ($lang) {
                $query = $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                    $join->on('pl.product_id', '=', 'products.id');
                    $join->where('pl.lang', $lang);
                });

                $query = $query->with(['brand', 'inventory'])->select('products.*', 'pl.title');
            } else {
                $query = $query->with(['brand', 'inventory'])->select('products.*');
            }

            $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));
            $data = $query->get();

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {
            return response()->json(Validation::error(null, $e->getMessage()));
        }
    }

    public function store(Request $request)
    {
        try {

            $lang = $request->header('language');
            $slug = $request->slug;

            if ($lang) {

                $store = Store::where('slug', $slug)
                    ->leftJoin('store_langs as sl', function ($join) use ($lang) {
                        $join->on('sl.store_id', '=', 'stores.id');
                        $join->where('sl.lang', $lang);
                    })
                    ->select('stores.*', 'sl.name', 'sl.meta_title', 'sl.meta_description', 'sl.meta_keywords')
                    ->first();


                $query = Product::query();
                $query = $query->leftJoin('flash_sales', function ($join) {

                    $join->on('products.id', '=', 'flash_sale_products.product_id');

                    $join->leftJoin('flash_sale_products', function ($join) {
                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                    });
                    $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                        ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                })
                    ->groupBy('products.id');

                $query = $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                    $join->on('pl.product_id', '=', 'products.id');
                    $join->where('pl.lang', $lang);
                });

                $query = $query->where('products.admin_id', $store->admin_id);
                $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));
                $query = $query->select('products.id', 'pl.title', 'products.slug', 'pl.badge',
                    'products.selling', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time');

            } else {


                $store = Store::where('slug', $slug)->first();
                $query = Product::query();
                $query = $query->leftJoin('flash_sales', function ($join) {

                    $join->on('products.id', '=', 'flash_sale_products.product_id');

                    $join->leftJoin('flash_sale_products', function ($join) {
                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                    });
                    $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                        ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                })
                    ->groupBy('products.id');


                $query = $query->where('products.admin_id', $store->admin_id);
                $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));
                $query = $query->select('products.id', 'products.title', 'products.slug', 'products.badge',
                    'products.selling', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time');
            }


            if ($request->sortby) {
                if ($request->sortby == 'price_low_to_high') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'asc');

                } else if ($request->sortby == 'price_high_to_low') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'desc');

                } else if ($request->sortby == 'avg_customer_review') {
                    $query = $query->orderBy('products.rating', 'desc');
                } else {
                    $query = $query->orderBy('products.created_at', 'desc');
                }
            } else {
                $query = $query->orderBy('products.updated_at', 'desc');
            }

            $pagination = Config::get('constants.listing.PAGINATION');

            $data['result'] = $query->paginate($pagination);
            $data['store'] = $store;

            $data['review'] = 0;


            if ($request->required_rating) {
                $data['review'] = Product::where('admin_id', $store->admin_id)
                    ->where('rating', '>', 0)
                    ->avg('rating');
            }

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function countriesPhones(Request $request)
    {
        try {

            $cacheKey = 'countries-phones';

            $resp = Utils::cacheRemember($cacheKey, function () use ($request) {

                $countries = file_get_contents(base_path() . '/storage/resources/countries.json');
                $phones = file_get_contents(base_path() . '/storage/resources/phones.json');


                $data['countries'] = json_decode($countries, true);
                $data['phones'] = json_decode($phones, true);


                return $data;

            });

            return response()->json(new Response(null, $resp));


        } catch (\Exception $e) {

            return response()->json(Validation::error($request->token, $e->getMessage()));
        }
    }


    public function resource(Request $request, $name)
    {
        try {

            $cacheKey = $name;

            $resp = Utils::cacheRemember($cacheKey, function () use ($request, $name) {

                $data = file_get_contents(base_path() . '/storage/resources/' . $name . '.json');

                return json_decode($data, true);

            });

            return response()->json(new Response(null, $resp));


        } catch (\Exception $e) {

            return response()->json(Validation::error($request->token, $e->getMessage()));
        }
    }


    public function localization(Request $request)
    {
        try {

            $langCode = $request->locale_code;

            $cacheKey = "frontend-lang" . $langCode;
            if (!$langCode) {
                $cacheKey = "frontend-lang";
            }

            $resp = Utils::cacheRemember($cacheKey, function () use ($request, $langCode) {

                $data = file_get_contents(base_path() . '/resources/lang/' . $langCode . '/frontend.json');

                return json_decode($data, true);

            });

            return response()->json(new Response(null, $resp));

        } catch (\Exception $e) {

            return response()->json(Validation::error($request->token, $e->getMessage()));
        }
    }


    public function localizationAdmin(Request $request)
    {
        try {

            $langCode = $request->locale_code;

            $cacheKey = "admin-lang" . $langCode;
            if (!$langCode) {
                $cacheKey = "admin-lang";
            }

            $resp = Utils::cacheRemember($cacheKey, function () use ($request, $langCode) {

                $data = file_get_contents(base_path() . '/resources/lang/' . $langCode . '/admin.json');

                return json_decode($data, true);

            });

            return response()->json(new Response(null, $resp));

        } catch (\Exception $e) {

            return response()->json(Validation::error($request->token, $e->getMessage()));
            //return response()->json(Validation::error($request->token, __('lang.lang_err_msg')));
        }
    }


    public function paymentGateway(Request $request)
    {
        try {
            $columns = Schema::getColumnListing('payments');
            $remove = [
                'razorpay_secret', 'stripe_secret', 'paypal_secret',
                'payfast_base_url', 'payfast_merchant_id', 'payfast_merchant_key', 'payfast_passphrase',
                'ip_api_key', 'ip_base_url', 'ip_secret_key',
                'fw_environment', 'fw_secret_key', 'fw_encryption_key'
            ];

            $select = array_diff($columns, $remove);

            $data = Payment::select($select)->first();

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }

    public function categories(Request $request)
    {
        try {
            $lang = $request->header('language');


            $query = Category::query();

            if ($lang) {

                $query = $query->leftJoin('category_langs as scl', function ($join) use ($lang) {
                    $join->on('scl.category_id', '=', 'categories.id');
                    $join->where('scl.lang', $lang);
                });
                $query = $query->select('categories.id', 'categories.slug',
                    'categories.image', DB::raw('IFNULL(scl.title, categories.title) as title'), 'scl.meta_title', 'scl.meta_description', 'scl.meta_keywords');


            } else {
                $query = $query->select('categories.title', 'categories.image', 'categories.slug', 'categories.id');
            }


            $query = $query->where('categories.status', Config::get('constants.status.PUBLIC'))
                ->where(function($q) {
                    $q->where('categories.parent', 0)->orWhereNull('categories.parent');
                });
            $data = $query->paginate(Config::get('constants.frontend.PAGINATION'));

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function category(Request $request, $slug)
    {
        try {
            $lang = $request->header('language');

            $query = Category::where('slug', $slug)
                ->where('status', Config::get('constants.status.PUBLIC'));

            if ($lang) {
                $query = $query->leftJoin('category_langs as cl', function ($join) use ($lang) {
                    $join->on('cl.category_id', '=', 'categories.id');
                    $join->where('cl.lang', $lang);
                })->select('categories.*', 'cl.title', 'cl.meta_title', 'cl.meta_description', 'cl.meta_keywords');
            }

            $category = $query->first();

            if (!$category) {
                return response()->json(Validation::nothingFoundLang($lang));
            }

            // Fetch children (sub-categories)
            $subCatsQuery = Category::where('parent', $category->id)
                ->where('status', Config::get('constants.status.PUBLIC'));

            if ($lang) {
                $subCatsQuery = $subCatsQuery->leftJoin('category_langs as cl', function ($join) use ($lang) {
                    $join->on('cl.category_id', '=', 'categories.id');
                    $join->where('cl.lang', $lang);
                })->select('categories.*', 'cl.title');
            }

            $category->sub_categories = $subCatsQuery->get();

            return response()->json(new Response(null, $category));

        } catch (\Exception $e) {
            return response()->json(Validation::error(null, $e->getMessage()));
        }
    }


    public function brands(Request $request)
    {
        try {
            $lang = $request->header('language');


            $query = Brand::query();


            if ($lang) {
                $query = $query->leftJoin('brand_langs as b', function ($join) use ($lang) {
                    $join->on('b.brand_id', '=', 'brands.id');
                    $join->where('b.lang', $lang);
                });
                $query = $query->select('brands.*', DB::raw('IFNULL(b.title, brands.title) as title'));
            } else {
                $query = $query->select('brands.*');
            }


            $query = $query->where('brands.status', Config::get('constants.status.PUBLIC'));
            $query = $query->orderBy('brands.id', 'desc');
            $data = $query->paginate(Config::get('constants.frontend.PAGINATION'));

            return response()->json(new Response($request->token, $data));


        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }

    public function search(Request $request)
    {
        try {
            $lang = $request->header('language');

            $data['product'] = [];
            $data['suggested'] = [];
            $data['category'] = [];

            if ($request->q) {
                $queryC = Category::query();
                $queryP = Product::query();


                if ($lang) {
                    $queryC = $queryC->leftJoin('category_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.category_id', '=', 'categories.id');
                        $join->where('cl.lang', $lang);
                    });
                    $queryC = $queryC->select('categories.id', 'categories.image', 'cl.title', 'categories.slug');

                    $queryP = $queryP->leftJoin('product_langs as pl', function ($join) use ($lang) {
                        $join->on('pl.product_id', '=', 'products.id');
                        $join->where('pl.lang', $lang);
                    });

                    $queryP = $queryP->select('products.id', 'pl.title', 'products.slug',
                        'products.selling', 'products.offered',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');

                    $queryP = $queryP->where(function ($q) use ($request) {
                        $q->where('pl.title', 'LIKE', "%{$request->q}%")
                            ->orWhere('products.tags', 'LIKE', "%{$request->q}%");
                    });

                } else {

                    $queryC = $queryC->where('title', 'LIKE', "%{$request->q}%");
                    $queryC = $queryC->select('id', 'image', 'title', 'slug');

                    $queryP = $queryP->select('products.id', 'products.title', 'products.slug',
                        'products.selling', 'products.offered',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');

                    $queryP = $queryP->where(function ($q) use ($request) {
                        $q->where('products.title', 'LIKE', "%{$request->q}%")
                            ->orWhere('products.tags', 'LIKE', "%{$request->q}%");
                    });
                }

                $queryC = $queryC->where('status', Config::get('constants.status.PUBLIC'));
                $queryC = $queryC->limit(Config::get('constants.pagination.FRONTEND_SEARCH'));


               // $queryC = $queryC->orderByRaw("CASE WHEN title LIKE '%$request->q%' THEN 1 ELSE 2 END");

                $data['category'] = $queryC->get();

                $queryT = Tag::query();
                $queryT = $queryT->where(function ($q) use ($request) {
                    $q->where('title', 'LIKE', "%{$request->q}%");
                });
                $queryT = $queryT->limit(Config::get('constants.pagination.FRONTEND_SEARCH'));
                $queryT = $queryT->select('id', 'title');
                $data['suggested'] = $queryT->get();

                $queryP = $queryP->leftJoin('flash_sales', function ($join) {
                    $join->on('products.id', '=', 'flash_sale_products.product_id');
                    $join->leftJoin('flash_sale_products', function ($join) {
                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                    });
                    $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                        ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                });



                $queryP = $queryP->limit(Config::get('constants.pagination.FRONTEND_SEARCH'));
                $queryP = $queryP->where('products.status', Config::get('constants.status.PUBLIC'));

                $data['product'] = $queryP->get();
            }

            return response()->json(new Response($request->token, $data));


        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function products(Request $request)
    {
        try {

            $lang = $request->header('language');


            $query = Product::query();
            $query = $query->leftJoin('flash_sales', function ($join) {

                $join->on('products.id', '=', 'flash_sale_products.product_id');

                $join->leftJoin('flash_sale_products', function ($join) {
                    $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                });
                $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                    ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
            })
                ->groupBy('products.id');


            $sourceResponse = null;
            $allCategories = null;
            $category = null;
            $allShipping = null;
            $allCollection = null;
            $allBrand = null;
            $source = null;

            $sidebarData = $request->sidebar_data === 'true' ? true : false;
            $hasAllCategories = $request->all_categories === 'true' ? true : false;

            if ($lang) {


                if ($request->q) {
                    $query = $query->where(function ($q) use ($request) {
                        $q->where('pl.title', 'LIKE', "%{$request->q}%")
                            ->orWhere('products.tags', 'LIKE', "%{$request->q}%");
                    });
                } else if ($request->home_spm || $request->banner) {



                    if ($request->home_spm) {
                        // Products of slider
                        $source = HomeSlider::with('source_brands.brand')
                            ->leftJoin('home_slider_langs as cl', function ($join) use ($lang) {
                                $join->on('cl.home_slider_id', '=', 'home_sliders.id');
                                $join->where('cl.lang', $lang);
                            })
                            ->select('home_sliders.*', 'cl.title')
                            ->with(['source_categories.category'])
                            ->with('source_products.product')
                            ->find($request->home_spm);

                    } else {
                        $source = Banner::with('source_brands.brand')
                            ->leftJoin('banner_langs as cl', function ($join) use ($lang) {
                                $join->on('cl.banner_id', '=', 'banners.id');
                                $join->where('cl.lang', $lang);
                            })
                            ->select('banners.*', 'cl.title')
                            ->with(['source_categories.category'])
                            ->with('source_products.product')
                            ->find($request->banner);



                    }
                }


                $query = $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                    $join->on('pl.product_id', '=', 'products.id');
                    $join->where('pl.lang', $lang);
                });

                $query = $query->select(['products.id', 'products.slug', 'products.category_id', 'pl.badge', 'pl.title',
                    'products.selling', 'products.price_text', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time'])
                    ->with('category');


                if ($hasAllCategories) {
                    $allCategories = Category::leftJoin('category_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.category_id', '=', 'categories.id');
                        $join->where('cl.lang', $lang);
                    })
                        ->select('categories.id', 'cl.title', 'categories.slug')
                        ->where('parent', 0)
                        ->orWhere('parent', null)
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->get();
                }


                if ($sidebarData) {

                    $allBrand = Brand::leftJoin('brand_langs as b', function ($join) use ($lang) {
                        $join->on('b.brand_id', '=', 'brands.id');
                        $join->where('b.lang', $lang);
                    })
                        ->where('brands.status', Config::get('constants.status.PUBLIC'))
                        ->select('brands.id', 'brands.title', 'b.title')
                        ->get();

                    $allCollection = ProductCollection::leftJoin('product_collection_langs as pcl',
                        function ($join) use ($lang) {
                            $join->on('pcl.product_collection_id', '=', 'product_collections.id');
                            $join->where('pcl.lang', $lang);
                        })
                        ->where('product_collections.status', Config::get('constants.status.PUBLIC'))
                        ->select('product_collections.id', 'product_collections.title', 'pcl.title')
                        ->get();

                    $allShipping = ShippingRule::leftJoin('shipping_rule_langs as srl',
                        function ($join) use ($lang) {
                            $join->on('srl.shipping_rule_id', '=', 'shipping_rules.id');
                            $join->where('srl.lang', $lang);
                        })
                        ->select('shipping_rules.id', 'shipping_rules.title', 'srl.title')
                        ->get();

                }


            } else {

                if ($request->q) {
                    $query = $query->where(function ($q) use ($request) {
                        $q->where('products.title', 'LIKE', "%{$request->q}%")
                            ->orWhere('products.tags', 'LIKE', "%{$request->q}%");
                    });
                } else if ($request->home_spm || $request->banner) {



                    if ($request->home_spm) {
                        // Products of slider
                        $source = HomeSlider::with('source_brands.brand')
                            ->with(['source_categories.category'])
                            ->with('source_products.product')
                            ->find($request->home_spm);


                    } else {
                        $source = Banner::with('source_brands.brand')
                            ->with(['source_categories.category'])
                            ->with('source_products.product')
                            ->find($request->banner);


                    }

                }


                $query = $query->select(['products.id', 'products.badge', 'products.title', 'products.slug', 'products.category_id',
                    'products.selling', 'products.price_text', 'products.offered',
                    'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                    'flash_sales.end_time'])
                    ->with('category');


                if ($hasAllCategories) {
                    $allCategories = Category::where('status', Config::get('constants.status.PUBLIC'))
                        ->where('parent', 0)
                        ->select('id', 'title', 'slug')
                        ->orWhere('parent', null)
                        ->get();
                }

                if ($sidebarData) {

                    $allBrand = Brand::where('status', Config::get('constants.status.PUBLIC'))->select('id', 'title')->get();
                    $allCollection = ProductCollection::where('status', Config::get('constants.status.PUBLIC'))
                        ->select('id', 'title')->get();

                    $allShipping = ShippingRule::select('id', 'title')->get();
                }

            }


            if (!is_null($source)) {

                $sourceResponse['id'] = $source->id;
                $sourceResponse['title'] = $source->title;



                if ((int)$source['source_type'] === Config::get('constants.sliderSourceType.CATEGORY')) {

                    $itemIds = [];
                    foreach ($source['source_categories'] as $item) {
                        array_push($itemIds, $item['category_id']);
                    }

                    $query = $query->leftJoin('product_categories as pc', function ($join) use ($itemIds) {
                        $join->on('products.id', '=', 'pc.product_id');
                    })->whereIn('pc.category_id', $itemIds);

                } else if ((int)$source['source_type'] === Config::get('constants.sliderSourceType.BRAND')) {
                    $itemIds = [];
                    foreach ($source['source_brands'] as $item) {
                        array_push($itemIds, $item['brand']['id']);
                    }
                    $query = $query->whereIn('products.brand_id', $itemIds);
                } else if ((int)$source['source_type'] === Config::get('constants.sliderSourceType.TAG')) {
                    foreach (explode(',', $source->tags) as $tag) {
                        if ($tag) {
                            $query = $query->where('products.tags', 'LIKE', "%{$tag}%");
                        }
                    }
                } else if ((int)$source['source_type'] === Config::get('constants.sliderSourceType.PRODUCT')) {
                    $itemIds = [];
                    foreach ($source['source_products'] as $item) {
                        array_push($itemIds, $item['product']['id']);
                    }
                    $query = $query->whereIn('products.id', $itemIds);
                }
            }


            $data['source'] = $sourceResponse;


            if ($request->brand) {
                $query = $query->whereIn('products.brand_id', explode(',', $request->brand));
            }

            if ($request->collection) {
                $query = $query
                    ->rightJoin('collection_with_products as cwp', function ($join) {
                        $join->on('products.id', '=', 'cwp.product_id');
                    })
                    ->rightJoin('product_collections as pc', function ($join) use ($request) {
                        $join->on('pc.id', '=', 'cwp.product_collection_id');
                        $join->where('pc.status', Config::get('constants.status.PUBLIC'))
                            ->whereIn('pc.id', explode(',', $request->collection));
                    });
            }

            if ($request->rating != 0) {
                $query = $query->where('products.rating', '>=', $request->rating);
            }

            if ($request->max > 0 || $request->min > 0) {
                if ($request->max == 0) {
                    $request->max = 999999;
                }

                $query = $query->where(function ($q) use ($request) {
                    $q->where(function ($qr) use ($request) {
                        $qr->whereNotNull('flash_sales.end_time');
                        $qr->whereBetween('flash_sale_products.price', [$request->min, $request->max]);

                    });
                    $q->orWhere(function ($qr) use ($request) {
                        $qr->whereNull('flash_sales.end_time');
                        $qr->where('products.offered', '=', 0);
                        $qr->whereBetween('products.selling', [$request->min, $request->max]);;

                    });
                    $q->orWhere(function ($qr) use ($request) {
                        $qr->whereNull('flash_sales.end_time');
                        $qr->where('products.offered', '>', 0);
                        $qr->whereBetween('products.offered', [$request->min, $request->max]);
                    });
                });
            }

            $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));


            if ($request->shipping) {
                $query = $query->whereIn('products.shipping_rule_id', explode(',', $request->shipping));
            }

            if ($request->sortby) {
                if ($request->sortby == 'price_low_to_high') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'asc');

                } else if ($request->sortby == 'price_high_to_low') {

                    $query = $query
                        ->addSelect(DB::raw(
                            '(CASE
                        WHEN flash_sales.end_time IS NOT NULL
                            THEN flash_sale_products.price
                        WHEN products.offered=0 OR products.offered IS NULL
                            THEN products.selling
                        ELSE products.offered
                        END) AS current_price'
                        ))
                        ->orderBy('current_price', 'desc');

                } else if ($request->sortby == 'avg_customer_review') {
                    $query = $query->orderBy('products.rating', 'DESC');
                } else {
                    $query = $query->orderBy('products.updated_at', 'DESC');
                }
            } else {
                $query = $query->orderBy('products.updated_at', 'DESC');
            }

            $pagination = Config::get('constants.listing.PAGINATION');
            if ($request->is_home_page) {
                $pagination = Config::get('constants.homeProduct.PAGINATION');
            }


            $data['result'] = $query->paginate($pagination);
            $data['category'] = $category;
            $data['all_categories'] = $allCategories;
            $data['shipping'] = $allShipping;
            $data['brands'] = $allBrand;
            $data['collections'] = $allCollection;

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }

    public function common(Request $request)
    {
        try {
            $lang = $request->header('language');

            $cacheKey = "common" . $lang;
            if (!$lang) {
                $cacheKey = "common";
            }

            $commonData = Utils::cacheRemember($cacheKey, function () use ($request, $lang) {

                $languages = Language::where('status', Config::get('constants.status.PUBLIC'))
                    ->orderBy('default', 'DESC')
                    ->orderBy('created_at', 'DESC')
                    ->select('name', 'code', 'default', 'direction', 'predefined')
                    ->get();

                $data['languages'] = $languages;

                if (count($languages) > 0) {
                    $data['default_language'] = $languages[0];

                    if ($languages[0]->code == $lang) {
                        $lang = null;
                    }
                }

                // PAYMENT
                /*$paymentGateway = Payment::first();
                if ($paymentGateway) {
                    $data['payment_gateway'] = $paymentGateway;
                }*/

                $data['img_src_url'] = FileHelper::imgSrcUrl();
                $data['thumb_prefix'] = config('env.media.THUMB_PREFIX', 'thumb-');
                $data['default_image'] = config('env.media.DEFAULT_IMAGE', 'default-image.webp');

                if ($lang) {
                    // HEADER LINKS
                    $hl = HeaderLink::leftJoin('header_link_langs as hl', function ($join) use ($lang) {
                        $join->on('hl.header_link_id', '=', 'header_links.id');
                        $join->where('hl.lang', $lang);
                    })
                        ->orderBy('created_at', 'ASC')
                        ->select('header_links.*', 'hl.title')
                        ->get();

                    $headerLinks['left'] = [];
                    $headerLinks['right'] = [];

                    foreach ($hl as $i) {
                        if ((int)$i->type == Config::get('constants.headerLinkType.LEFT')) {
                            array_push($headerLinks['left'], $i);
                        } else {
                            array_push($headerLinks['right'], $i);
                        }
                    }
                    $data['header_links'] = $headerLinks;


                    // SETTING
                    $siteSetting = SiteSetting::leftJoin('site_setting_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.site_setting_id', '=', 'site_settings.id');
                        $join->where('cl.lang', $lang);
                    })
                        ->select('site_settings.*', 'cl.site_name', 'cl.copyright_text', 'cl.meta_title',
                            'cl.meta_description', 'cl.meta_keywords')
                        ->first();


                    // FOOTER CATEGORIES
                    $query = Category::query();

                    $query = $query->leftJoin('category_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.category_id', '=', 'categories.id');
                        $join->where('cl.lang', $lang);
                    });
                    $query = $query->select('categories.*', \DB::raw('COALESCE(cl.title, categories.title) as title'));

                    $query = $query->with(['in_footer_child' => function ($query) use ($lang) {
                        $query->leftJoin('category_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.category_id', '=', 'categories.id');
                            $join->where('cl.lang', $lang);
                        });
                        $query->select('categories.*', \DB::raw('COALESCE(cl.title, categories.title) as title'));
                    }]);


                    $query = $query->orderBy('categories.created_at', 'desc')
                        ->where('categories.status', Config::get('constants.status.PUBLIC'));

                    $query = $query->where('categories.in_footer', Config::get('constants.status.PUBLIC'));

                    $query = $query->where(function($q) {
                        $q->where('categories.parent', 0)->orWhereNull('categories.parent');
                    });


                    $categories = $query->get();

                    // Top banner
                    $data['top_banner'] = Banner::where('type', Config::get('constants.banner.BANNER_8'))->first();
                    $data['popup_banner'] = Banner::where('type', Config::get('constants.banner.BANNER_9'))->first();


                    $footerLinks = FooterLink::with(['page' => function ($query) use ($lang) {

                        $query->leftJoin('page_langs as pl', function ($join) use ($lang) {
                            $join->on('pl.page_id', '=', 'pages.id');
                            $join->where('pl.lang', $lang);
                        })
                            ->select('pages.*', 'pl.title');
                    }])
                        ->orderBy('created_at', 'DESC')
                        ->get();

                } else {

                    // HEADER LINKS
                    $hl = HeaderLink::orderBy('created_at', 'ASC')
                        ->get();


                    $headerLinks['left'] = [];
                    $headerLinks['right'] = [];

                    foreach ($hl as $i) {
                        if ((int)$i->type == Config::get('constants.headerLinkType.LEFT')) {
                            array_push($headerLinks['left'], $i);
                        } else {
                            array_push($headerLinks['right'], $i);
                        }
                    }
                    $data['header_links'] = $headerLinks;


                    // SETTING
                    $siteSetting = SiteSetting::first();

                    // FOOTER CATEGORIES
                    $categories = Category::with('in_footer_child')
                        ->orderBy('created_at', 'desc')
                        ->where('in_footer', Config::get('constants.status.PUBLIC'))
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->where(function($q) {
                            $q->where('parent', 0)->orWhereNull('parent');
                        })
                        ->select('id', 'title', 'slug')
                        ->get();

                    // Top banner
                    $data['top_banner'] = Banner::where('type', Config::get('constants.banner.BANNER_8'))->first();
                    $data['popup_banner'] = Banner::where('type', Config::get('constants.banner.BANNER_9'))->first();


                    $footerLinks = FooterLink::with('page')
                        ->orderBy('created_at', 'DESC')
                        ->get();
                }


                $data['custom_scripts'] = CustomScript::where('status', Config::get('constants.status.PUBLIC'))
                    ->get();


                if ($siteSetting) {
                    $data['site_setting'] = $siteSetting;
                }

                $data['site_setting']['api_base'] = url('/');


                // SETTING
                $setting = Setting::select('currency', 'currency_icon', 'currency_position', 'decimal_format',
                    'phone', 'email', 'address_1', 'address_2', 'city', 'state', 'zip', 'country',
                    'google_login', 'facebook_login', 'guest_checkout', 'enable_ga', 'ga_id',
                    'enable_pixel', 'pixel_id',
                    'default_state', 'default_country',
                    'vendor_registration', 'cookie_banner')
                    ->first();
                if ($setting) {
                    $data['setting'] = $setting;
                }


                $data['categories'] = $categories;


                // FOOTER PAGES
                $data['services'] = [];
                $data['about'] = [];
                foreach ($footerLinks as $item) {
                    if ($item->page->title) {
                        $page['id'] = $item->id;
                        $page['title'] = $item->page->title;
                        $page['slug'] = $item->page->slug;

                        if ((int)$item->type === Config::get('constants.footerLinkType.SERVICE')) {
                            array_push($data['services'], $page);
                        } else {
                            array_push($data['about'], $page);
                        }
                    }
                }

                $footerImageLinks = FooterImageLink::orderBy('created_at', 'desc')
                    ->where('status', Config::get('constants.status.PUBLIC'))
                    ->get();

                $data['payment'] = [];
                $data['social'] = [];
                foreach ($footerImageLinks as $item) {
                    if ((int)$item->type === Config::get('constants.footerImageLinkType.PAYMENT')) {
                        array_push($data['payment'], $item);
                    } else {
                        array_push($data['social'], $item);
                    }
                }

                $data['slider_autoplay'] = Config::get('constants.SLIDER_AUTOPLAY');

                /* return response()->json(new Response(null, $data));*/
                return $data;
            });

            return response()->json(new Response(null, $commonData))
                ->header('Cache-Control', 'public, max-age=300');


        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function home(Request $request)
    {
        try {

            $lang = $request->header('language');

            $cacheKey = $lang ? "home" . $lang : "home";

            $homeData = Utils::cacheRemember($cacheKey, function () use ($request, $lang) {
                if ($lang) {
                    // SLIDER
                    $sliders = HomeSlider::where('status', Config::get('constants.status.PUBLIC'))
                        ->leftJoin('home_slider_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.home_slider_id', '=', 'home_sliders.id');
                            $join->where('cl.lang', $lang);
                        })
                        ->select('home_sliders.*', 'cl.title')
                        ->orderBy('id', 'desc')
                        ->get();

                    // SITE FEATURES
                    $siteFeature = SiteFeature::where('status', Config::get('constants.status.PUBLIC'))
                        ->leftJoin('site_feature_langs as sf', function ($join) use ($lang) {
                            $join->on('sf.site_feature_id', '=', 'site_features.id');
                            $join->where('sf.lang', $lang);
                        })
                        ->select('site_features.*', 'sf.detail')
                        ->get();

                    // Banners

                    $data['banners'] = Banner::where('status', Config::get('constants.status.PUBLIC'))
                        ->leftJoin('banner_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.banner_id', '=', 'banners.id');
                            $join->where('cl.lang', $lang);
                        })
                        ->select('banners.*', 'cl.title')
                        ->get();

                    $featured_categories = Category::where('status', Config::get('constants.status.PUBLIC'))
            ->where('featured', 1)
            ->where(function($q) {
                $q->where('parent', 0)->orWhereNull('parent');
            })
            ->leftJoin('category_langs as cl', function ($join) use ($lang) {
                $join->on('cl.category_id', '=', 'categories.id');
                $join->where('cl.lang', $lang);
            })
            ->select('categories.*', 'cl.title')
            ->orderBy('categories.id', 'desc')
            ->limit(Config::get('constants.homePagePagination.FEATURED_CATEGORIES'))
            ->get();

                    // FLASH SALES
                    $flashSales = FlashSale::with(['products' => function($query) use ($lang){
                        $query->with(['product_data' => function ($query) use ($lang) {
                            $query->leftJoin('product_langs as avl',
                                function ($join) use ($lang) {
                                    $join->on('products.id', '=', 'avl.product_id');
                                    $join->where('avl.lang', $lang);
                                });

                            $query->select(['products.id', 'avl.title', 'avl.badge', 'products.selling',
                                'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                'products.rating'
                            ]);
                        }])->limit(Config::get('constants.homePagePagination.FLASH_PRODUCTS'));;
                    }])
                        ->leftJoin('flash_sale_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.flash_sale_id', '=', 'flash_sales.id');
                            $join->where('cl.lang', $lang);
                        })
                        ->select(['flash_sales.*', 'cl.title'])
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->where('end_time', '>=', date('Y-m-d H:i:s'))
                        ->get();


                    $data['collections'] = ProductCollection::query()
                        ->where('status', Config::get('constants.status.PUBLIC')) // Filter collections by status
                        ->with(['products' => function ($query) use ($lang)  {
                            $query->where('products.status', Config::get('constants.status.PUBLIC')) // Only public products
                            ->distinct()
                                ->leftJoin('flash_sales', function ($join) {
                                    $join->on('products.id', '=', 'flash_sale_products.product_id');
                                    $join->leftJoin('flash_sale_products', function($join) {
                                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                                    });
                                    $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                                        ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                                })
                                ->leftJoin('product_langs as pl',
                                     function ($join) use ($lang) {
                                         $join->on('products.id', '=', 'pl.product_id');
                                         $join->where('pl.lang', $lang);
                                     })
                                ->select(['products.id', 'pl.title', 'pl.badge', 'products.selling', 'products.price_text',
                                    'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                    'products.rating', 'products.shipping_rule_id',
                                    'flash_sale_products.price', 'flash_sales.end_time'
                                ])
                                ->orderBy('products.updated_at', 'DESC') // Sort products as needed
                                ->take(Config::get('constants.homePagePagination.COLLECTION')); // Limit to 8 products per collection
                        }])
                        ->get();

                    // FEATURED BRANDS
                    $featured_brands = Brand::leftJoin('brand_langs as bl', function ($join) use ($lang) {
                $join->on('bl.brand_id', '=', 'brands.id');
                $join->where('bl.lang', $lang);
            })
                ->select('brands.*', 'bl.title')
                ->where('status', Config::get('constants.status.PUBLIC'))
                ->where('featured', 1)
                ->orderBy('brands.id', 'desc')
                ->limit(Config::get('constants.homePagePagination.FEATURED_BRANDS'))
                ->get();

                } else {

                    // SLIDER
                    $sliders = HomeSlider::where('status', Config::get('constants.status.PUBLIC'))
                        ->select('home_sliders.*')
                        ->get();

                    // SITE FEATURE
                    $siteFeature = SiteFeature::where('status', Config::get('constants.status.PUBLIC'))
                        ->get();

                    // Banners
                    $data['banners'] = Banner::where('status', Config::get('constants.status.PUBLIC'))
                        ->select('banners.*')
                        ->get();

                    $featured_categories = Category::where('status', Config::get('constants.status.PUBLIC'))
                ->where('featured', 1)
                ->where(function($q) {
                    $q->where('parent', 0)->orWhereNull('parent');
                })
                ->orderBy('categories.id', 'desc')
                ->limit(Config::get('constants.homePagePagination.FEATURED_CATEGORIES'))
                ->get();


                    // FLASH SALES
                    $flashSales = FlashSale::with(['products' => function($query) use ($lang){
                        $query->with(['product_data' => function ($query) use ($lang) {
                            $query->select(['products.id', 'products.title', 'products.badge', 'products.selling',
                                'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                'products.rating'
                            ]);

                        }])->limit(Config::get('constants.homePagePagination.FLASH_PRODUCTS'));
                    }])
                        ->select(['flash_sales.*'])
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->where('end_time', '>=', date('Y-m-d H:i:s'))
                        ->get();


                    // PRODUCT COLLECTION
                    $data['collections'] = ProductCollection::query()
                        ->where('status', Config::get('constants.status.PUBLIC')) // Filter collections by status
                        ->with(['products' => function ($query) {
                            $query->where('products.status', Config::get('constants.status.PUBLIC')) // Only public products
                            ->distinct()
                                ->leftJoin('flash_sales', function ($join) {
                                    $join->on('products.id', '=', 'flash_sale_products.product_id');
                                    $join->leftJoin('flash_sale_products', function($join) {
                                        $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                                    });
                                    $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                                        ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                                })
                            ->select(['products.id', 'products.title', 'products.badge', 'products.selling', 'products.price_text',
                                'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                'products.rating', 'products.shipping_rule_id',
                                'flash_sale_products.price', 'flash_sales.end_time'
                            ])
                            ->orderBy('products.updated_at', 'DESC') // Sort products as needed
                            ->take(Config::get('constants.homePagePagination.COLLECTION')); // Limit to 8 products per collection
                        }])
                        ->get();

                    $featured_brands = Brand::where('status', Config::get('constants.status.PUBLIC'))
                ->where('featured', 1)
                ->select('brands.*')
                ->orderBy('brands.id', 'desc')
                ->limit(Config::get('constants.homePagePagination.FEATURED_BRANDS'))
                ->get();
                }


                $sliderImages['main'] = [];
                foreach ($sliders as $item) {
                    if ((int)$item->type === Config::get('constants.homeSlider.MAIN')) {
                        array_push($sliderImages['main'], $item);
                    } else if ((int)$item->type === Config::get('constants.homeSlider.RIGHT_TOP')) {
                        $sliderImages['right_top'] = $item;
                    } else if ((int)$item->type === Config::get('constants.homeSlider.RIGHT_BOTTOM')) {
                        $sliderImages['right_bottom'] = $item;
                    }
                }

                $data['site_features'] = $siteFeature;
                $data['slider'] = $sliderImages;


                $data['featured_categories'] = $featured_categories;


                $data['flash_sales'] = $flashSales;
               /* foreach ($flashSales as $item) {
                    if (count($item->public_products) > 0) {
                        array_push($data['flash_sales'], $item);
                    }
                }
               */

                $data['time_zone'] = Carbon::now()->timezoneName;


                $data['featured_brands'] = $featured_brands;

                /*return response()->json(new Response(null, $data));*/
                return $data;
            });

            return response()->json(new Response(null, $homeData));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function reviews(Request $request, $id)
    {
        try {
            if ($request->get_total && $request->get_total === 'true') {
                $data['total'] = RatingReview::select(DB::raw('count(id) as total'), DB::raw('rating'))
                    ->groupBy(DB::raw('rating'))
                    ->where('product_id', $id)
                    ->get();


                $data['banner'] = Banner::where('type', Config::get('constants.banner.BANNER_7'))
                    ->where('status', Config::get('constants.status.PUBLIC'))
                    ->first();
            }

            $data['all'] = RatingReview::with('user')
                ->with('guest_user')
                ->with('review_images')
                ->where('product_id', $id)
                ->orderBy($request->order_by, $request->type)
                ->paginate(Config::get('constants.pagination.FRONTEND_PRODUCT_RATING'));


            if ($request->time_zone) {
                foreach ($data['all'] as $item) {
                    $item['created'] = Utils::formatDate(Utils::convertTimeToUSERzone($item->created_at, $request->time_zone));
                }

            } else {
                foreach ($data['all'] as $item) {
                    $item['created'] = Utils::formatDate($item->created_at);
                }
            }

            return response()->json(new Response($request->token, $data));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }

    public function product(Request $request, $id)
    {
        try {

            $lang = $request->header('language');

            $cacheKey = 'detail.' . $id . $lang;
            if (!$lang) {
                $cacheKey = 'detail.' . $id;
            }

            $productData = Utils::cacheRemember($cacheKey, function () use ($request, $id, $lang) {

                if ($lang) {

                    $query = Product::query();

                    $query = $query->with(['brand' => function ($query) use ($lang) {
                        $query->leftJoin('brand_langs as bl',
                            function ($join) use ($lang) {
                                $join->on('brands.id', '=', 'bl.brand_id');
                                $join->where('bl.lang', $lang);
                            })
                            ->select('brands.*', 'bl.title');
                    }])
                        ->with(['store' => function ($query) use ($lang) {

                            $query->leftJoin('store_langs as sl', function ($join) use ($lang) {
                                $join->on('sl.store_id', '=', 'stores.id');
                                $join->where('sl.lang', $lang);
                            })
                                ->select('stores.*', 'sl.name');

                        }])
                        ->with(['bundle_deal' => function ($query) use ($lang) {

                            $query->leftJoin('bundle_deal_langs as pcl', function ($join) use ($lang) {
                                $join->on('pcl.bundle_deal_id', '=', 'bundle_deals.id');
                                $join->where('pcl.lang', $lang);
                            })
                                ->select('bundle_deals.id', 'bundle_deals.buy', 'bundle_deals.free', 'pcl.title');

                        }])
                        ->with('product_image_names.attributes')
                        ->with('shipping_rule.shipping_places')
                        ->with(['shipping_rule' => function ($query) use ($lang) {


                            $query->leftJoin('shipping_rule_langs as srl', function ($join) use ($lang) {
                                $join->on('srl.shipping_rule_id', '=', 'shipping_rules.id');
                                $join->where('srl.lang', $lang);
                            })
                                ->select('shipping_rules.id', 'srl.title');

                        }]);


                    $query = $query->leftJoin('flash_sales', function ($join) {

                        $join->on('products.id', '=', 'flash_sale_products.product_id');

                        $join->leftJoin('flash_sale_products', function ($join) {
                            $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                        });
                        $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                            ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                    });

                    $query = $query->leftJoin('product_langs as pl', function ($join) use ($lang) {
                        $join->on('pl.product_id', '=', 'products.id');
                        $join->where('pl.lang', $lang);
                    });

                    $query = $query->select('products.*', 'pl.title',
                        'pl.description', 'pl.overview', 'pl.unit', 'pl.badge', 'pl.meta_title',
                        'pl.meta_description', 'pl.meta_keywords',
                        'flash_sale_products.price', 'flash_sales.end_time');


                    $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));

                    $data = $query->find($id);

                    if (!$data) {
                        return response()->json(Validation::frontendError());
                    }


                    $productInventoryAttr = Attribute::whereHas('values', function ($q) use ($id) {
                        $q->join('inventory_attributes as ia', function ($join) {
                            $join->on('ia.attribute_value_id', '=', 'attribute_values.id');
                        })
                            ->join('updated_inventories as i', function ($join) use ($id) {
                                $join->on('i.id', '=', 'ia.inventory_id');
                                $join->where('i.product_id', $id);
                            });

                    })
                        ->leftJoin('attribute_langs as al', function ($join) use ($lang) {
                            $join->on('al.attribute_id', '=', 'attributes.id');
                            $join->where('al.lang', $lang);
                        })
                        ->select('attributes.*', 'al.title')
                        ->with(['values' => function ($q) use ($id, $lang) {
                            $q->join('inventory_attributes as ia', function ($join) {
                                $join->on('ia.attribute_value_id', '=', 'attribute_values.id');
                            })
                                ->join('updated_inventories as i', function ($join) use ($id) {
                                    $join->on('i.id', '=', 'ia.inventory_id');
                                    $join->where('i.product_id', $id);
                                })
                                ->groupBy('attribute_values.id')
                                ->leftJoin('attribute_value_langs as avl',
                                    function ($join) use ($lang) {
                                        $join->on('attribute_values.id', '=', 'avl.attribute_value_id');
                                        $join->where('avl.lang', $lang);
                                    })
                                ->select('attribute_values.*', 'i.*', 'ia.*', 'avl.title');
                        }])
                        ->get();


                    $data['inventory'] = UpdatedInventory::with('inventory_attributes')
                        ->where('product_id', $id)->get();

                    $currentTime = Carbon::now()->format('Y-m-d H:i:s');

                    $data['vouchers'] = Voucher::where('end_time', '>=', $currentTime)
                        ->where('start_time', '<=', $currentTime)
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->select('title', 'price', 'type', 'code', 'min_spend', 'usage_limit', 'limit_per_customer')
                        ->get();


                    $pcQuery = ProductCategory::query();

                    $primaryCategory = $pcQuery
                        ->with(['category.parent_data' => function ($q) use ($lang) {

                            $q->leftJoin('category_langs as cl', function ($join) use ($lang) {
                                $join->on('cl.category_id', '=', 'categories.id');
                                $join->where('cl.lang', $lang);
                            })
                                ->select('categories.id', 'categories.slug', 'categories.parent', 'cl.title');
                        }])
                        ->with(['category' => function ($pcQuery) use ($lang) {

                            $pcQuery->leftJoin('category_langs as cl', function ($join) use ($lang) {
                                $join->on('cl.category_id', '=', 'categories.id');
                                $join->where('cl.lang', $lang);
                            })
                                ->select('categories.id', 'categories.slug', 'categories.parent', 'cl.title');

                        }])
                        ->where('product_id', $id)
                        ->where('primary', Config::get('constants.status.PUBLIC'))
                        ->first();

                    $result = [];



                    if($primaryCategory) {
                        $treeData = $primaryCategory->category;

                        while ($treeData) {
                            array_push($result, [
                                'id' => $treeData->id,
                                'title' => $treeData->title,
                                'slug' => $treeData->slug,
                            ]);

                            $treeData = $treeData->parent_data;
                        }
                    }

                    $data['category_data'] = $result;


                    $currentCategories = Category::query();

                    if (count($result) > 1) {
                        $currentCategories = $currentCategories->where('parent', $result[count($result) - 1]);
                    }

                    $currentCategories = $currentCategories->leftJoin('category_langs as cl',
                        function ($join) use ($lang) {
                            $join->on('cl.category_id', '=', 'categories.id');
                            $join->where('cl.lang', $lang);
                        })
                        ->select('categories.id', 'categories.slug', 'cl.title');

                    $data['current_categories'] = $currentCategories->offset(0)
                        ->limit(10)
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->get();


                } else {

                    // $productData = Utils::cacheRemember('detail.' . $id, function () use ($request, $id) {
                    $query = Product::query();

                    $query = $query->with(['brand' => function ($query) {
                        $query->select('brands.id', 'brands.title', 'brands.image', 'brands.slug');
                    }])
                        ->with('store')
                        ->with('bundle_deal')
                        ->with('product_image_names.attributes')
                        ->with('shipping_rule.shipping_places')
                        ->with('category');

                    $query = $query->leftJoin('flash_sales', function ($join) {

                        $join->on('products.id', '=', 'flash_sale_products.product_id');

                        $join->leftJoin('flash_sale_products', function ($join) {
                            $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                        });
                        $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                            ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                    });

                    $query = $query->select('products.*', 'flash_sale_products.price',
                        'flash_sales.end_time');


                    $query = $query->where('products.status', Config::get('constants.status.PUBLIC'));

                    $data = $query->find($id);


                    $primaryCategory = ProductCategory::with(['category.parent_data'])
                        ->where('product_id', $id)
                        ->where('primary', Config::get('constants.status.PUBLIC'))
                        ->first();


                    $result = [];


                    if($primaryCategory) {
                        $treeData = $primaryCategory->category;

                        while ($treeData) {
                            array_push($result, [
                                'id' => $treeData->id,
                                'title' => $treeData->title,
                                'slug' => $treeData->slug,
                            ]);

                            $treeData = $treeData->parent_data;
                        }
                    }

                    $data['category_data'] = $result;

                    $currentCategories = Category::query();

                    if (count($result) > 1) {
                        $currentCategories = $currentCategories->where('parent', $result[count($result) - 1]);
                    }

                    $data['current_categories'] = $currentCategories->offset(0)
                        ->limit(10)
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->get();

                    if (!$data) {
                        return response()->json(Validation::frontendError());
                    }


                    $productInventoryAttr = Attribute::whereHas('values', function ($q) use ($id) {
                        $q->join('inventory_attributes as ia', function ($join) {
                            $join->on('ia.attribute_value_id', '=', 'attribute_values.id');
                        })
                            ->join('updated_inventories as i', function ($join) use ($id) {
                                $join->on('i.id', '=', 'ia.inventory_id');
                                $join->where('i.product_id', $id);
                            });

                    })
                        ->with(['values' => function ($q) use ($id) {
                            $q->join('inventory_attributes as ia', function ($join) {
                                $join->on('ia.attribute_value_id', '=', 'attribute_values.id');
                            })
                                ->join('updated_inventories as i', function ($join) use ($id) {
                                    $join->on('i.id', '=', 'ia.inventory_id');
                                    $join->where('i.product_id', $id);
                                })
                                ->groupBy('attribute_values.id');
                        }])
                        ->get();


                    $data['inventory'] = UpdatedInventory::with('inventory_attributes')
                        ->where('product_id', $id)->get();

                    $currentTime = Carbon::now()->format('Y-m-d H:i:s');

                    $data['vouchers'] = Voucher::where('end_time', '>=', $currentTime)
                        ->where('start_time', '<=', $currentTime)
                        ->where('status', Config::get('constants.status.PUBLIC'))
                        ->select('title', 'price', 'type', 'code', 'min_spend', 'usage_limit', 'limit_per_customer')
                        ->get();
                }


                if (!$data->image) {
                    $data->image = Config::get('constants.media.DEFAULT_IMAGE');
                }

                if (count($data->product_image_names) > 0) {
                    $data['images'] = $data->product_image_names;
                }

                $data['time_zone'] = Carbon::now()->timezoneName;

                $data['in_stock'] = false;

                $data['attribute'] = $productInventoryAttr;

                if (count($data['inventory']) > 0) {
                    foreach ($data['inventory'] as $i) {
                        if ($i['quantity'] > 0) {
                            $data['in_stock'] = true;
                            break;
                        }
                    }
                }


                //return response()->json(new Response(null, $data));
                return $data;

            });

            return response()->json(new Response(null, $productData));


        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function contactUs(Request $request)
    {
        try {
            ContactUs::create($request->all());

            return response()->json(new Response('', true));

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function priceQuotation(Request $request)
    {
        try {
            $name         = $request->input('name');
            $company      = $request->input('company', '');
            $email        = $request->input('email');
            $phone        = $request->input('phone');
            $productId    = $request->input('product_id');
            $productTitle = $request->input('product_title', 'N/A');
            $productPrice = $request->input('product_price', 'N/A');
            $quantity     = $request->input('quantity', 1);
            $totalPrice   = $request->input('total_price', $productPrice);
            $quotationNumber = 'WQ-' . date('ymdHis');

            // Helper to find image path (Live Server vs Local)
            $findImagePath = function($filename) {
                if (!$filename) return null;
                $paths = [
                    public_path('uploads/' . $filename),
                    base_path('uploads/' . $filename),
                    base_path('../uploads/' . $filename), // Common on cPanel
                ];
                foreach ($paths as $path) {
                    if (file_exists($path)) return $path;
                }
                return null;
            };

            // ─── NEW MULTI-ITEM logic ───
            $items = $request->input('items');
            $processedItems = [];
            $productImageBase64 = null;
            $productSlug = null;
            $productCatSlug = 'product';
            
            if ($items && is_array($items)) {
                $totalPriceNum = 0;
                $totalQtyNum = 0;
                $summaryTitles = [];
                foreach ($items as $item) {
                    $pId = $item['product_id'] ?? null;
                    $qty = $item['quantity'] ?? 1;
                    $price = $item['product_price'] ?? 0;
                    $title = $item['product_title'] ?? 'N/A';
                    $itemTotal = $price * $qty;
                    $totalPriceNum += $itemTotal;
                    $totalQtyNum += $qty;
                    
                    if (count($summaryTitles) < 2) {
                        $summaryTitles[] = "{$title} (x{$qty})";
                    }

                    // Process image filename/path for each item (do NOT convert to Base64 here to prevent large database payloads)
                    $imageFilename = null;
                    $itemSlug = null;
                    $categorySlug = 'product';
                    $itemProduct = Product::with('category')->find($pId);
                    if ($itemProduct) {
                        $itemSlug = $itemProduct->slug;
                        if ($itemProduct->category) {
                            $categorySlug = $itemProduct->category->slug;
                        }
                        if ($itemProduct->image) {
                            $imageFilename = $itemProduct->image;
                        }
                    }

                    $processedItems[] = [
                        'product_id'    => $pId,
                        'product_title' => $title,
                        'product_price' => $price,
                        'quantity'      => $qty,
                        'total_price'   => number_format($itemTotal, 2, '.', ''),
                        'product_image' => $imageFilename,
                        'product_slug'  => $itemSlug,
                        'category_slug' => $categorySlug,
                    ];
                }

                $quantity = $totalQtyNum;
                $totalPrice = number_format($totalPriceNum, 2, '.', '');
                
                // Set descriptive product title summary
                $remainingCount = count($items) - count($summaryTitles);
                $productTitle = implode(' + ', $summaryTitles);
                if ($remainingCount > 0) {
                    $productTitle .= " and {$remainingCount} more item(s)";
                }
                $productPrice = 'Multiple';
            } else {
                // Fetch product for image and slug (single-item fallback)
                $product = Product::with('category')->find($productId);
                if ($product) {
                    $productSlug = $product->slug;
                    if ($product->category) {
                        $productCatSlug = $product->category->slug;
                    }
                    if ($product->image) {
                        $imagePath = $findImagePath($product->image);
                        if ($imagePath) {
                            $imageData = base64_encode(file_get_contents($imagePath));
                            $productImageBase64 = 'data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
                        }
                    }
                }
            }

            // Get Logo as Base64 (from DB setting or fallback)
            $dbLogo = \App\Models\SiteSetting::first()->header_logo ?? null;
            $logoPath = $findImagePath($dbLogo) ?: $findImagePath('logo-jshop.png');
            $logoBase64 = null;
            if ($logoPath) {
                $logoData = base64_encode(file_get_contents($logoPath));
                $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . $logoData;
            }

            // 1. Save to quotations table
            $quotation = Quotation::create([
                'name'          => $name,
                'company'       => $company,
                'email'         => $email,
                'phone'         => $phone,
                'product_title' => $productTitle,
                'product_price' => $productPrice,
                'quantity'      => $quantity,
                'total_price'   => $totalPrice,
                'items'         => count($processedItems) > 0 ? json_encode($processedItems) : null,
            ]);

            // Dispatch real-time notification for admin (decoupled in try-catch so Pusher failures never block submissions)
            try {
                broadcast(new QuotationRequested($quotation));
            } catch (\Throwable $e) {
                \Log::warning("Failed to broadcast QuotationRequested event: " . $e->getMessage());
            }

            // 2. Save to contact_us table so it shows up in Admin Panel
            $contactMessage = "QUOTE#: {$quotationNumber}\nCOMPANY: {$company}\nPHONE: {$phone}\nTOTAL: {$totalPrice}\n\nITEMS:\n";
            if (count($processedItems) > 0) {
                foreach ($processedItems as $index => $item) {
                    $itemIndex = $index + 1;
                    $contactMessage .= "{$itemIndex}. {$item['product_title']}\n   QTY: {$item['quantity']} | UNIT PRICE: {$item['product_price']} | TOTAL: {$item['total_price']}\n";
                }
            } else {
                $contactMessage .= "1. {$productTitle}\n   QTY: {$quantity} | UNIT PRICE: {$productPrice} | TOTAL: {$totalPrice}\n";
            }

            ContactUs::create([
                'name'    => "[QUOTATION] " . $name . ($company ? " ({$company})" : ''),
                'email'   => $email,
                'phone'   => $phone,
                'subject' => count($processedItems) > 0 ? "Consolidated Quotation (Items: " . count($processedItems) . ")" : "Price Quotation: {$productTitle}",
                'message' => $contactMessage,
            ]);

            // 3. Generate PDF
            // Prepare PDF items with runtime Base64 images
            $pdfItems = [];
            if (count($processedItems) > 0) {
                foreach ($processedItems as $item) {
                    $itemImageBase64 = null;
                    if (isset($item['product_image']) && $item['product_image']) {
                        $imagePath = $findImagePath($item['product_image']);
                        if ($imagePath) {
                            $imageData = base64_encode(file_get_contents($imagePath));
                            $itemImageBase64 = 'data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
                        }
                    }
                    $pdfItems[] = array_merge($item, [
                        'product_image' => $itemImageBase64
                    ]);
                }
            }

            $totalPriceNum = (double)($totalPrice ?: 0);
            $priceBeforeTaxVal = $totalPriceNum / 1.16;
            $priceBeforeTax = number_format($priceBeforeTaxVal, 2, '.', '');
            $taxAmount = number_format($totalPriceNum - (double)$priceBeforeTax, 2, '.', '');

            $clientBaseUrl = env('CLIENT_BASE_URL', 'https://al-saadi-shop.example.com');

            $pdfData = [
                'name'             => $name,
                'company'          => $company,
                'email'            => $email,
                'phone'            => $phone,
                'product_title'    => $productTitle,
                'product_price'    => $productPrice,
                'quantity'         => $quantity,
                'total_price'      => $totalPrice,
                'price_before_tax' => $priceBeforeTax,
                'tax_amount'       => $taxAmount,
                'quotation_number' => $quotationNumber,
                'product_image'    => $productImageBase64,
                'product_slug'     => $productSlug,
                'category_slug'    => $productCatSlug,
                'product_id'       => $productId,
                'logo'             => $logoBase64,
                'items'            => count($pdfItems) > 0 ? $pdfItems : null,
                'client_base_url'  => $clientBaseUrl,
            ];

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quotation', $pdfData);
            $pdfOutput = $pdf->output();

            // 4. Send Email with Attachment
            try {
                $bodyText = "Dear Valued Customer,\n\nPlease find attached requested online quotation throughout our website.\n\nThank you for being interested in our Products\n\nBest regards,\nAmmar Al-Saadi Team";

                \Illuminate\Support\Facades\Mail::raw($bodyText, function ($message) use ($email, $name, $productTitle, $pdfOutput, $quotationNumber) {
                    $message->to($email, $name)
                            ->subject("Ammar Al-Saadi Shop | Online Quotation #{$quotationNumber}")
                            ->attachData($pdfOutput, "Quotation-{$quotationNumber}.pdf", [
                                'mime' => 'application/pdf',
                            ]);
                });
            } catch (\Throwable $mailError) {
                \Log::warning("Failed to send quotation email to {$email}: " . $mailError->getMessage());
            }

            // Save PDF to public/pdf directory for direct device download
            $pdfFilename = "Quotation-{$quotationNumber}.pdf";
            $pdfDir = public_path('pdf');
            if (!file_exists($pdfDir)) {
                mkdir($pdfDir, 0755, true);
            }
            $pdfFilePath = $pdfDir . DIRECTORY_SEPARATOR . $pdfFilename;
            file_put_contents($pdfFilePath, $pdfOutput);

            $downloadUrl = url('api/v1/quotation/download/' . $pdfFilename);

            return response()->json(new Response('', [
                'download_url' => $downloadUrl
            ]));

        } catch (\Exception $e) {
            return response()->json(Validation::error(null, $e->getMessage()));
        }
    }

    public function downloadQuotation($filename)
    {
        try {
            $filePath = public_path('pdf/' . $filename);
            if (file_exists($filePath)) {
                return response()->download($filePath, $filename, [
                    'Content-Type' => 'application/pdf',
                ]);
            }
            abort(404, 'File not found');
        } catch (\Exception $e) {
            abort(404, $e->getMessage());
        }
    }


    private function ensureProductPdfFonts(): void
    {
        $fontDir = storage_path('fonts');
        if (!is_dir($fontDir)) {
            @mkdir($fontDir, 0755, true);
        }

        $installedFontsPath = $fontDir . '/installed-fonts.json';
        $userFonts = is_readable($installedFontsPath)
            ? (json_decode(file_get_contents($installedFontsPath), true) ?: [])
            : [];

        $hasTahoma = false;
        if (isset($userFonts['tahoma']['normal'])) {
            $normalKey = $userFonts['tahoma']['normal'];
            if (str_contains((string) $normalKey, ':') || str_starts_with((string) $normalKey, '/')) {
                $hasTahoma = file_exists($normalKey . '.ttf') || file_exists((string) $normalKey);
            } else {
                $hasTahoma = file_exists($fontDir . '/' . $normalKey . '.ttf');
            }
        }

        if ($hasTahoma) {
            return;
        }

        $findFont = function (string $filename): ?string {
            foreach ([
                public_path('fonts/' . $filename),
                base_path('public/fonts/' . $filename),
                base_path('fonts/' . $filename),
            ] as $path) {
                if (file_exists($path)) {
                    return str_replace('\\', '/', realpath($path) ?: $path);
                }
            }

            return null;
        };

        $normalPath = $findFont('tahoma.ttf');
        $boldPath = $findFont('tahomabd.ttf');

        if (!$normalPath && !$boldPath) {
            return;
        }

        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML('<html><body></body></html>');
            $fontMetrics = $pdf->getDomPDF()->getFontMetrics();

            if ($normalPath) {
                $fontMetrics->registerFont(
                    ['family' => 'tahoma', 'weight' => 'normal', 'style' => 'normal'],
                    'file://' . $normalPath
                );
            }

            if ($boldPath) {
                $fontMetrics->registerFont(
                    ['family' => 'tahoma', 'weight' => 'bold', 'style' => 'normal'],
                    'file://' . $boldPath
                );
            }
        } catch (\Throwable $e) {
            \Log::warning('Tahoma font registration for product PDF failed: ' . $e->getMessage());
        }
    }


    public function productPdf(Request $request, $id)
    {
        try {
            $lang = $request->header('language') ?: 'en';

            $this->ensureProductPdfFonts();

            $product = Product::with(['brand', 'category', 'product_image_names'])->find($id);
            if (!$product) {
                return response()->json(['message' => 'Product not found'], 404);
            }

            // Find image path helper
            $findImagePath = function($filename) {
                if (!$filename) return null;
                $paths = [
                    public_path('uploads/' . $filename),
                    base_path('uploads/' . $filename),
                    base_path('../uploads/' . $filename),
                ];
                foreach ($paths as $path) {
                    if (file_exists($path)) return $path;
                }
                return null;
            };

            // Convert main product image to Base64
            $productImageBase64 = null;
            if ($product->image) {
                $imagePath = $findImagePath($product->image);
                if ($imagePath) {
                    $imageData = base64_encode(file_get_contents($imagePath));
                    $productImageBase64 = 'data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
                }
            }

            // ── Logo: use specific logo.png file ──
            $logoBase64 = null;
            $specificLogoPath = base_path('images/logo.png');
            if (!file_exists($specificLogoPath)) {
                $specificLogoPath = public_path('images/logo.png');
            }
            if (file_exists($specificLogoPath)) {
                $logoData   = base64_encode(file_get_contents($specificLogoPath));
                $logoBase64 = 'data:image/png;base64,' . $logoData;
            } else {
                // Fallback: try site setting logo
                $dbLogo   = \App\Models\SiteSetting::first()->header_logo ?? null;
                $logoPath = $findImagePath($dbLogo) ?: $findImagePath('logo-jshop.png');
                if ($logoPath) {
                    $logoData   = base64_encode(file_get_contents($logoPath));
                    $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . $logoData;
                }
            }

            // Convert brand logo to Base64
            $brandLogoBase64 = null;
            if ($product->brand && $product->brand->image) {
                $imagePath = $findImagePath($product->brand->image);
                if ($imagePath) {
                    $imageData       = base64_encode(file_get_contents($imagePath));
                    $brandLogoBase64 = 'data:image/' . pathinfo($imagePath, PATHINFO_EXTENSION) . ';base64,' . $imageData;
                }
            }

            // Convert additional gallery images to Base64 (max 5)
            $galleryImages = [];
            if ($product->product_image_names && $product->product_image_names->count() > 0) {
                foreach ($product->product_image_names->take(5) as $img) {
                    $imgPath = $findImagePath($img->image);
                    if ($imgPath) {
                        $imgData         = base64_encode(file_get_contents($imgPath));
                        $galleryImages[] = 'data:image/' . pathinfo($imgPath, PATHINFO_EXTENSION) . ';base64,' . $imgData;
                    }
                }
            }

            // Strip img tags from overview to prevent broken image boxes (square X) in PDF
            if ($product->overview) {
                $product->overview = preg_replace('/<img[^>]+>/i', '', $product->overview);
                // Inject custom dark blue bullet points in place of standard li tags so we can style them in DomPDF
                $product->overview = str_replace('<li>', '<li><span style="color:#1a3a6b; font-weight:bold; margin-right:4px;">&#x2022;</span> ', $product->overview);
            }

            // Load and initialize ArPHP for Arabic text reshaping to resolve backwards/separated lettering in DomPDF
            $arPhpPath = base_path('vendor/khaled.alshamaa/ar-php/src/Arabic.php');
            $arabicLine1 = 'الابداع الرقمي لتجارة وخدمات تكنولوجيا المعلومات';
            $arabicLine2 = 'شارع وصفي التل - مجمع 26 , عمان';
            $arabicFooter = 'شارع وصفي التل - مجمع 26, عمان';
            
            if (file_exists($arPhpPath)) {
                require_once $arPhpPath;
                if (class_exists('\ArPHP\I18N\Arabic')) {
                    $arabic = new \ArPHP\I18N\Arabic();
                    $arabicLine1 = $arabic->utf8Glyphs($arabicLine1);
                    $arabicLine2 = $arabic->utf8Glyphs($arabicLine2);
                    $arabicFooter = $arabic->utf8Glyphs($arabicFooter);
                }
            }

            // Helper: sanitize extracted text — remove garbled UTF-8 artifacts (Ã, ¥, Â, ?, etc.)
            $cleanText = function(string $text): string {
                // Detect and fix double-encoded UTF-8
                $decoded = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                // Strip non-printable ASCII control chars (keep newlines/tabs)
                $decoded = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $decoded);
                // Fix common Ã-based mojibake by re-encoding via latin1->utf8 fallback
                if (preg_match('/Ã[\x80-\xBF]/u', $decoded) || preg_match('/Â[\x80-\xFF]/u', $decoded)) {
                    $fixed = mb_convert_encoding($decoded, 'UTF-8', 'Windows-1252');
                    if (mb_check_encoding($fixed, 'UTF-8')) {
                        $decoded = $fixed;
                    }
                }
                // Remove leftover Ã, Â, ¥, ? isolated characters that are clearly garbage
                $decoded = preg_replace('/(?:Ã|Â(?!\w)|¥|â€(?:™|œ|\x9d)|\x{FFFD})/u', '', $decoded);
                return trim($decoded);
            };

            $sections = [];
            if ($product->description) {
                try {
                    $description = preg_replace('/<img[^>]+>/i', '', $product->description);

                    // Standardize headings to h3, matching the Nuxt frontend
                    $description = preg_replace('/<p>\s*<strong[^>]*>(.*?)<\/strong>\s*<\/p>/i', '<h3>$1</h3>', $description);
                    $description = preg_replace('/<p>\s*<b[^>]*>(.*?)<\/b>\s*<\/p>/i', '<h3>$1</h3>', $description);
                    $description = preg_replace('/<strong[^>]*>(.*?)<\/strong>\s*<br[^>]*>/i', '<h3>$1</h3>', $description);
                    $description = preg_replace('/<b[^>]*>(.*?)<\/b>\s*<br[^>]*>/i', '<h3>$1</h3>', $description);
                    $description = preg_replace('/<h[2456][^>]*>/i', '<h3>', $description);
                    $description = preg_replace('/<\/h[2456]>/i', '</h3>', $description);

                    $sectionsSplit = preg_split('/<h3[^>]*>/i', $description);

                    foreach ($sectionsSplit as $idx => $secStr) {
                        if ($idx === 0) continue; // Skip content before first heading

                        $parts = preg_split('/<\/h3>/i', $secStr, 2);
                        if (count($parts) < 2) continue;

                        $headingText = trim(strip_tags($parts[0]));
                        $bodyHtml = $parts[1];

                        if (strtolower($headingText) === 'general') {
                            $headingText = 'Specifications';
                        }

                        // Skip description sections
                        if (preg_match('/description/i', $headingText)) continue;

                        // Extract list items from body HTML
                        $bodyHtmlCleaned = preg_replace('/&nbsp;/i', ' ', $bodyHtml);
                        $bodyHtmlCleaned = str_replace("\xc2\xa0", ' ', $bodyHtmlCleaned);
                        $bodyHtmlCleaned = preg_replace('/\s+/', ' ', $bodyHtmlCleaned);
                        $bodyHtmlCleaned = preg_replace('/<img[\s\S]*?>/i', '', $bodyHtmlCleaned);

                        $rawItems = [];

                        if (stripos($bodyHtmlCleaned, '<tr') !== false) {
                            preg_match_all('/<tr[^>]*>([\s\S]*?)<\/tr>/i', $bodyHtmlCleaned, $trMatches);
                            foreach ($trMatches[1] as $tr) {
                                preg_match_all('/<td[^>]*>([\s\S]*?)<\/td>/i', $tr, $tdMatches);
                                if (count($tdMatches[1]) >= 2) {
                                    $cells = array_map(function($td) {
                                        return trim(strip_tags($td));
                                    }, $tdMatches[1]);
                                    $cells = array_filter($cells);
                                    if (count($cells) >= 2) {
                                        $rawItems[] = $cells[0] . ': ' . implode(' ', array_slice($cells, 1));
                                    } else if (count($cells) === 1) {
                                        $rawItems[] = $cells[0];
                                    }
                                } else {
                                    $content = trim(strip_tags($tr));
                                    if ($content) $rawItems[] = $content;
                                }
                            }
                        }
                        elseif (stripos($bodyHtmlCleaned, '<li') !== false) {
                            preg_match_all('/<li[^>]*>([\s\S]*?)<\/li>/i', $bodyHtmlCleaned, $liMatches);
                            foreach ($liMatches[1] as $li) {
                                $content = trim(strip_tags($li));
                                if ($content) $rawItems[] = $content;
                            }
                        }
                        else {
                            $delimited = preg_replace('/<\/p>/i', '|||', $bodyHtmlCleaned);
                            $delimited = preg_replace('/<br\s*\/?>/i', '|||', $delimited);
                            $partsArray = explode('|||', $delimited);
                            foreach ($partsArray as $part) {
                                $content = trim(strip_tags($part));
                                if ($content) $rawItems[] = $content;
                            }
                        }

                        $items = [];
                        foreach ($rawItems as $item) {
                            $c = preg_replace('/^[•\-\*\s✓:·]+/', '', $item);
                            $c = trim($c);
                            if ($c) {
                                $c = mb_strtoupper(mb_substr($c, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($c, 1, null, 'UTF-8');
                                if (strlen($c) > 3) {
                                    if (strpos($c, ':') !== false) {
                                        $itemParts = explode(':', $c, 2);
                                        $items[] = [
                                            'type' => 'pair',
                                            'label' => $cleanText($itemParts[0]),
                                            'value' => $cleanText($itemParts[1])
                                        ];
                                    } else {
                                        $items[] = [
                                            'type' => 'list_item',
                                            'content' => $cleanText($c)
                                        ];
                                    }
                                }
                            }
                        }

                        if (count($items) > 0) {
                            $sections[$headingText] = $items;
                        }
                    }

                    $sections = array_filter($sections, function($items) {
                        return count($items) > 0;
                    });
                } catch (\Exception $e) {
                    \Log::error('Error parsing product description for PDF: ' . $e->getMessage());
                }
            }

            // Build dynamic product detail URL
            $clientBaseUrl = env('CLIENT_BASE_URL', 'https://al-saadi-shop.example.com');
            $categorySlug = $product->category->slug ?? 'product';
            $productUrl = "{$clientBaseUrl}/{$categorySlug}/product/{$product->id}";

            $qrCodeBase64 = null;
            if (
                extension_loaded('gd')
                && class_exists(\chillerlan\QRCode\QROptions::class)
                && class_exists(\chillerlan\QRCode\QRCode::class)
            ) {
                try {
                    $qrOptions = new \chillerlan\QRCode\QROptions([
                        'outputInterface' => \chillerlan\QRCode\Output\QRGdImagePNG::class,
                        'outputBase64'  => true,
                        'scale'         => 5,
                        'addQuietzone'  => true,
                        'quietzoneSize' => 1,
                    ]);
                    $qrCodeBase64 = (new \chillerlan\QRCode\QRCode($qrOptions))->render($productUrl);
                } catch (\Throwable $e) {
                    \Log::warning('QR code generation failed for product PDF: ' . $e->getMessage());
                }
            }

            // Calculate stock status dynamically
            $inventory = \App\Models\UpdatedInventory::where('product_id', $product->id)->get();
            $inStock = false;
            if (count($inventory) > 0) {
                foreach ($inventory as $i) {
                    if ($i->quantity > 0) {
                        $inStock = true;
                        break;
                    }
                }
            }
            $product->in_stock = $inStock;

            $formattedPrice = null;
            $formattedOriginalPrice = null;
            if ($product->selling > 0 || $product->offered > 0) {
                $currency = 'JOD';
                $setting = \App\Models\Setting::first();
                if ($setting && $setting->currency) {
                    $currency = $setting->currency;
                }
                $currentPrice = $product->offered > 0 ? $product->offered : $product->selling;
                $formattedPrice = number_format((double)$currentPrice, 2) . ' ' . $currency;
                if ($product->offered > 0 && $product->selling > $product->offered) {
                    $formattedOriginalPrice = number_format((double)$product->selling, 2) . ' ' . $currency;
                }
            }

            $pdfData = [
                'product'        => $product,
                'product_image'  => $productImageBase64,
                'logo'           => $logoBase64,
                'brand_logo'     => $brandLogoBase64,
                'product_url'    => $productUrl,
                'sections'       => $sections,
                'gallery_images' => $galleryImages,
                'arabic_line1'   => $arabicLine1,
                'arabic_line2'   => $arabicLine2,
                'arabic_footer'  => $arabicFooter,
                'price'          => $formattedPrice,
                'original_price' => $formattedOriginalPrice,
                'qr_code'        => $qrCodeBase64,
                'pdf_date'       => now()->format('d M Y'),
            ];

            $qrTempPath = null;
            if ($qrCodeBase64 && preg_match('#^data:image/png;base64,(.+)$#', $qrCodeBase64, $qrMatches)) {
                $qrTempPath = storage_path('app/pdf_qr_' . $product->id . '_' . uniqid('', true) . '.png');
                file_put_contents($qrTempPath, base64_decode($qrMatches[1]));
            }

            $footerUrl  = $productUrl;
            $footerDate = now()->format('d M Y');

            // Keep in sync with @page margins in product_info.blade.php
            $pageMarginX       = 26;
            $pageBottomInset   = 14;
            $footerBlockHeight = 52;

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.product_info', $pdfData);
            $pdf->setCallbacks([
                [
                    'event' => 'end_document',
                    'f' => function (int $pageNumber, int $pageCount, $canvas, $fontMetrics) use ($footerUrl, $footerDate, $qrTempPath, $pageMarginX, $pageBottomInset, $footerBlockHeight) {
                        if ($pageNumber !== 1) {
                            return;
                        }

                        $pageWidth  = $canvas->get_width();
                        $pageHeight = $canvas->get_height();
                        $footerTop  = $pageHeight - $pageBottomInset - $footerBlockHeight;

                        $canvas->page_line($pageMarginX, $footerTop, $pageWidth - $pageMarginX, $footerTop, [0.87, 0.87, 0.87], 0.5);

                        $font = $fontMetrics->getFont('tahoma', 'normal')
                            ?? $fontMetrics->getFont('dejavu sans', 'normal');

                        if (!$font) {
                            return;
                        }

                        $urlSize   = 9;
                        $urlWidth  = $fontMetrics->getTextWidth($footerUrl, $font, $urlSize);
                        $canvas->page_text(($pageWidth - $urlWidth) / 2, $footerTop + 11, $footerUrl, $font, $urlSize, [0.1, 0.23, 0.42]);

                        $dateSize  = 8;
                        $dateWidth = $fontMetrics->getTextWidth($footerDate, $font, $dateSize);
                        $canvas->page_text(($pageWidth - $dateWidth) / 2, $footerTop + 23, $footerDate, $font, $dateSize, [0, 0, 0]);

                        if ($qrTempPath && file_exists($qrTempPath)) {
                            $qrSize = 38;
                            $canvas->image($qrTempPath, $pageWidth - $pageMarginX - $qrSize, $footerTop + 4, $qrSize, $qrSize);
                        }
                    },
                ],
            ]);

            $sanitizedTitle = \Illuminate\Support\Str::slug($product->title);
            $filename = "product-{$sanitizedTitle}.pdf";

            try {
                return $pdf->download($filename);
            } finally {
                if ($qrTempPath && file_exists($qrTempPath)) {
                    @unlink($qrTempPath);
                }
            }

        } catch (\Throwable $e) {
            \Log::error('Product PDF generation failed: ' . $e->getMessage(), [
                'product_id' => $id,
                'trace'      => $e->getTraceAsString(),
            ]);

            return response()->json(['message' => $e->getMessage()], 500);
        }
    }



    public function trackOrder(Request $request)
    {
        try {
            $lang = $request->header('language');

            $query = Order::with('ordered_products.shipping_place')
                ->where('order', $request->tracking_id);

            if ($lang) {

                $query = $query->with('ordered_products');
                $query = $query->with(['ordered_products.product' => function ($query) use ($lang) {
                    $query->leftJoin('product_langs as pl',
                        function ($join) use ($lang) {
                            $join->on('products.id', '=', 'pl.product_id');
                            $join->where('pl.lang', $lang);
                        })
                        ->select('products.id', 'products.title', 'products.image', 'products.selling',
                            'products.offered', 'products.shipping_rule_id',
                            'products.bundle_deal_id', 'products.unit', 'pl.title');
                }]);

            } else {
                $query = $query->with('ordered_products.product');
            }

            $order = $query->first();

            if (is_null($order)) {
                return response()->json(Validation::nothing_found(201, null, 'form', $lang));
            }
            return response()->json(new Response('', $order));

        } catch (\Exception $e) {
            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function page(Request $request, $slug)
    {
        try {
            $lang = $request->header('language');

            $cacheKey = 'pages.' . $slug . $lang;
            if (!$lang) {
                $cacheKey = 'pages.' . $slug;
            }

            $page = Utils::cacheRemember($cacheKey, function () use ($slug, $lang) {

                if ($lang) {

                    $query = Page::query();
                    $query = $query->where('slug', $slug);
                    $query = $query->leftJoin('page_langs as cl', function ($join) use ($lang) {
                        $join->on('cl.page_id', '=', 'pages.id');
                        $join->where('cl.lang', $lang);
                    });
                    $query = $query->select('pages.*', 'cl.description', 'cl.title');

                    $page = $query->first();

                    if ($page->description == 'Sitemap') {

                        $query = Category::query();

                        $query = $query->leftJoin('category_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.category_id', '=', 'categories.id');
                            $join->where('cl.lang', $lang);
                        });


                        $page['categories'] = $query->where('categories.status', Config::get('constants.status.PUBLIC'))
                            ->select('categories.id', 'cl.title', 'categories.slug', 'categories.updated_at')
                            ->get();

                        $queryP = Product::query();

                        $queryP = $queryP->leftJoin('product_langs as pl', function ($join) use ($lang) {
                            $join->on('pl.product_id', '=', 'products.id');
                            $join->where('pl.lang', $lang);
                        });


                        $page['products'] = $queryP->where('products.status', Config::get('constants.status.PUBLIC'))
                            ->select('products.id', 'pl.title', 'products.slug', 'products.updated_at')
                            ->get();

                        $page['client_base'] = env('CLIENT_BASE_URL');
                    }
                } else {

                    $page = Page::where('slug', $slug)
                        ->select('slug', 'title', 'description', 'meta_title', 'meta_description', 'meta_keywords',
                            'page_from_component')
                        ->first();

                    if ($page->description == 'Sitemap') {


                        $query = Category::query();

                        $page['categories'] = $query->where('status', Config::get('constants.status.PUBLIC'))
                            ->select('id', 'title', 'slug', 'updated_at')
                            ->get();


                        $queryP = Product::query();
                        $page['products'] = $queryP->where('products.status', Config::get('constants.status.PUBLIC'))
                            ->select('products.id', 'products.title', 'products.slug', 'products.updated_at')
                            ->get();


                        $page['client_base'] = env('CLIENT_BASE_URL');
                    }
                }

                if (!is_null($page)) {

                    //return response()->json(new Response(null, $page));

                    return $page;
                }

                return [];


                //return response()->json(new Response(null, []));

            });

            return response()->json(new Response(null, $page));
        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function flashSale(Request $request, $id = null)
    {
        try {

            $lang = $request->header('language');

            if (!is_null($id)) {
                $flashSaleQuery = FlashSale::query();

                if ($lang) {
                    $flashSaleQuery = $flashSaleQuery->leftJoin('flash_sale_langs as cl',
                        function ($join) use ($lang) {
                            $join->on('cl.flash_sale_id', '=', 'flash_sales.id');
                            $join->where('cl.lang', $lang);
                        });
                    $flashSaleQuery = $flashSaleQuery->select('flash_sales.*', 'cl.title');
                }


                $flashSale = $flashSaleQuery->where('flash_sales.id', $id)
                    ->where('flash_sales.status', Config::get('constants.status.PUBLIC'))
                    ->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                    ->first();

                if (!is_null($flashSale)) {
                    $query = FlashSaleProduct::query();
                    $query = $query->where('flash_sale_id', $id);

                    if ($lang) {

                        $query = $query->join('products as p', function ($join) use ($lang) {
                            $join->on('p.id', '=', 'flash_sale_products.product_id');
                            $join->where('p.status', Config::get('constants.status.PUBLIC'));

                            $join->leftJoin('product_langs as avl',
                                function ($join) use ($lang) {
                                    $join->on('p.id', '=', 'avl.product_id');
                                    $join->where('avl.lang', $lang);
                                });

                        });

                        $query = $query->select('flash_sale_products.*', 'p.id', 'p.title',
                            'p.selling', 'p.offered', 'p.slug',
                            'p.image', 'p.review_count', 'p.rating', 'avl.title', 'avl.badge');


                    } else {
                        $query = $query->join('products as p', function ($join) {
                            $join->on('p.id', '=', 'flash_sale_products.product_id');
                            $join->where('p.status', Config::get('constants.status.PUBLIC'));
                        });

                        $query = $query->select('flash_sale_products.*', 'p.id', 'p.title',
                            'p.selling', 'p.offered', 'p.badge', 'p.slug',
                            'p.image', 'p.review_count', 'p.rating');
                    }


                    $data = $query->paginate(Config::get('constants.frontend.PAGINATION'));

                    return response()->json(new Response(null, $data));
                }

                return response()->json(Validation::frontendError());

            } else {
                $flashSaleQuery = FlashSale::query();
                if ($lang) {
                    $flashSaleQuery = $flashSaleQuery->with(['products' => function($query) use ($lang){
                        $query->with(['product_data' => function ($query) use ($lang) {
                            $query->leftJoin('product_langs as avl',
                                function ($join) use ($lang) {
                                    $join->on('products.id', '=', 'avl.product_id');
                                    $join->where('avl.lang', $lang);
                                });

                            $query->select(['products.id', 'avl.title', 'avl.badge', 'products.selling',
                                'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                'products.rating'
                            ]);
                        }])->limit(Config::get('constants.homePagePagination.FLASH_PRODUCTS'));;
                    }])
                        ->leftJoin('flash_sale_langs as cl', function ($join) use ($lang) {
                            $join->on('cl.flash_sale_id', '=', 'flash_sales.id');
                            $join->where('cl.lang', $lang);
                        })
                        ->select(['flash_sales.*', 'cl.title']);

                } else {
                    $flashSaleQuery = $flashSaleQuery->with(['products' => function($query) use ($lang){
                        $query->with(['product_data' => function ($query) use ($lang) {
                            $query->select(['products.id', 'products.title', 'products.badge', 'products.selling',
                                'products.offered', 'products.slug', 'products.image', 'products.review_count',
                                'products.rating'
                            ]);

                        }])->limit(Config::get('constants.homePagePagination.FLASH_PRODUCTS'));
                    }])
                        ->select(['flash_sales.*']);
                }


                $flashSales = $flashSaleQuery
                    ->where('status', Config::get('constants.status.PUBLIC'))
                    ->where('end_time', '>=', date('Y-m-d H:i:s'))
                    ->get();

                return response()->json(new Response(null, $flashSales));
            }

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function productSuggestion(Request $request, $id)
    {

        try {
            $lang = $request->header('language');

            $primaryCategory = ProductCategory::where('product_id', $id)
                ->with('category.parent_data')
                ->orderBy('primary')
                ->first();

            $categoryId = -1;
            $subCategoryId = -1;

            if ($primaryCategory && $primaryCategory->category->parent_data) {
                $categoryId = $primaryCategory->category->parent_data->id;
                $subCategoryId = $primaryCategory->category->id;

            } else if($primaryCategory){
                $categoryId = $primaryCategory->category->id;
            }

            $product = Product::select('id')->find($id);
            $data['suggestion_1'] = [];
            $data['suggestion_2'] = [];

            if ($product) {

                $qSug1 = Product::query();

                $qSug1 = $qSug1->where('products.status', Config::get('constants.status.PUBLIC'))
                    ->leftJoin('flash_sales', function ($join) {

                        $join->on('products.id', '=', 'flash_sale_products.product_id');

                        $join->leftJoin('flash_sale_products', function ($join) {
                            $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                        });
                        $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                            ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                    });


                $qSug1 = $qSug1->join('product_categories as pc', function ($join) use ($subCategoryId) {
                    $join->on('products.id', '=', 'pc.product_id');
                    $join->where('pc.category_id', $subCategoryId);

                });
                $qSug1 = $qSug1->where('pc.product_id', '!=', $id);


                $qSug2 = DB::table('products')
                    ->join('product_categories as pc', 'pc.product_id', '=', 'products.id')
                    ->where('pc.category_id', $categoryId)
                    ->whereNotIn('products.id', function ($query) use ($subCategoryId) {
                        $query->select('product_id')
                            ->from('product_categories')
                            ->where('category_id', $subCategoryId);
                    });

                $qSug2 = $qSug2->where('products.status', Config::get('constants.status.PUBLIC'))
                    ->leftJoin('flash_sales', function ($join) {

                        $join->on('products.id', '=', 'flash_sale_products.product_id');

                        $join->leftJoin('flash_sale_products', function ($join) {
                            $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                        });
                        $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                            ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                    });

                if ($lang) {

                    $qSug1 = $qSug1->leftJoin('product_langs as pl', function ($join) use ($lang) {
                        $join->on('pl.product_id', '=', 'products.id');
                        $join->where('pl.lang', $lang);
                    });

                    $qSug1 = $qSug1->select('products.id', 'pl.title', 'pl.badge',
                        'products.selling', 'products.offered', 'products.slug',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');


                    $qSug2 = $qSug2->leftJoin('product_langs as pl', function ($join) use ($lang) {
                        $join->on('pl.product_id', '=', 'products.id');
                        $join->where('pl.lang', $lang);
                    });

                    $qSug2 = $qSug2->select('products.id', 'pl.title', 'pl.badge',
                        'products.selling', 'products.offered', 'products.slug',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');
                } else {

                    $qSug1 = $qSug1->select('products.id', 'products.title', 'products.badge',
                        'products.selling', 'products.offered', 'products.slug',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');

                    $qSug2 = $qSug2->select('products.id', 'products.title', 'products.badge',
                        'products.selling', 'products.offered', 'products.slug',
                        'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                        'flash_sales.end_time');
                }


                $data['suggestion_1'] = $qSug1->paginate(Config::get('constants.imageSlider.PAGINATION'));
                $data['suggestion_2'] = $qSug2->paginate(Config::get('constants.imageSlider.PAGINATION'));


                $count1 = Config::get('constants.imageSlider.PAGINATION') - count($data['suggestion_1']);
                $count2 = Config::get('constants.imageSlider.PAGINATION') - count($data['suggestion_2']);

                if ($request->page == 1 && ($count1 > 0 || $count2 > 0)) {

                    $tempQuery = DB::table('products')
                        ->distinct()
                        ->join('product_categories as pc', 'pc.product_id', '=', 'products.id')
                        ->whereNotIn('products.id', function ($query) use ($categoryId, $subCategoryId) {
                            $query->select('product_id')
                                ->from('product_categories')
                                ->where('category_id', $subCategoryId)
                                ->orWhere('category_id', $categoryId);
                        });


                    $tempQuery = $tempQuery->where('products.status', Config::get('constants.status.PUBLIC'))
                        ->leftJoin('flash_sales', function ($join) {

                            $join->on('products.id', '=', 'flash_sale_products.product_id');

                            $join->leftJoin('flash_sale_products', function ($join) {
                                $join->on('flash_sales.id', '=', 'flash_sale_products.flash_sale_id');
                            });
                            $join->where('flash_sales.end_time', '>=', date('Y-m-d H:i:s'))
                                ->where('flash_sales.status', Config::get('constants.status.PUBLIC'));
                        });


                    $tempQuery = $tempQuery->where('products.id', '!=', $id);


                    if ($lang) {


                        $tempQuery = $tempQuery->leftJoin('product_langs as pl', function ($join) use ($lang) {
                            $join->on('pl.product_id', '=', 'products.id');
                            $join->where('pl.lang', $lang);
                        });

                        $tempQuery = $tempQuery->select('products.id', 'pl.title', 'pl.badge',
                            'products.selling', 'products.offered', 'products.slug',
                            'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                            'flash_sales.end_time');
                    } else {

                        $tempQuery = $tempQuery->select('products.id', 'products.title', 'products.badge',
                            'products.selling', 'products.offered', 'products.slug',
                            'products.image', 'products.review_count', 'products.rating', 'flash_sale_products.price',
                            'flash_sales.end_time');
                    }


                    $productsOtherCategory = $tempQuery->limit($count1 + $count2)->get();

                    if ($count1 > 0) {
                        $spliced1 = array_slice($productsOtherCategory->toArray(), 0, $count1);
                        $updated1 = $data['suggestion_1']->toBase()->merge($spliced1);
                        $data['suggestion_1'] = $data['suggestion_1']->setCollection($updated1);
                    }

                    if ($count2 > 0) {
                        $spliced2 = array_slice($productsOtherCategory->toArray(), $count1 - 1, $count2);
                        $updated2 = $data['suggestion_2']->toBase()->merge($spliced2);
                        $data['suggestion_2'] = $data['suggestion_2']->setCollection($updated2);
                    }
                }


                return response()->json(new Response(null, $data));

            }

        } catch (\Exception $e) {

            if ($e instanceof \PDOException) {
                return response()->json(Validation::error(null, explode('.', $e->getMessage())[0]));
            } else {
                return response()->json(Validation::error(null, $e->getMessage()));
            }
        }
    }


    public function sitemap()
    {
        try {
            $categories = Category::where('status', Config::get('constants.status.PUBLIC'))
                ->select('slug', 'updated_at')
                ->get();

            $products = Product::where('status', Config::get('constants.status.PUBLIC'))
                ->with('category.parentRecursive')
                ->select('id', 'slug', 'updated_at', 'category_id')
                ->get();

            $client_base = env('SITE_URL', 'https://al-saadi-shop.example.com');

            return response()->json(new Response(null, [
                'categories' => $categories,
                'products' => $products,
                'client_base' => $client_base
            ]));
        } catch (\Exception $e) {
            return response()->json(new Response(null, $e->getMessage(), 500));
        }
    }
}

