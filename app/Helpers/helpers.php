<?php
use App\Models\Coupon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Models\Order;
use App\Models\OrderStatus;
use App\Models\User;
use App\Models\Category;
use App\Models\Pincodes;
use App\Models\Product;

use App\Models\Wishlist;
use App\Models\FooterCategory;
use App\Models\Setting;

/**
 *  Function is used for cut string 
 */
if (! function_exists('strWordCut')) {
    function strWordCut($string, $length, $end = '...')
    {
        $string = trim(strip_tags($string));
        if (strlen($string) <= $length) {
            return $string;
        }
        $string = substr($string, 0, $length);
        if (substr($string, -1) !== ' ') {
            $string = substr($string, 0, strrpos($string, ' '));
        }

        return $string.$end;
    }
}

if (!function_exists('productSlug')) {
    function productSlug($slug)
    {
        return Str::slug($slug);
    }
}

if (!function_exists('userWalletDisplayPrice')) {
    function userWalletDisplayPrice($amount = 0, $bypassAmountConversion = false)
    {
        //$currencyData = getCurrencyByIP();
        $currencyData = Config::get('data_from_ip', []);

        $currencySymbol = !empty($currencyData['currency_symbol']) ? $currencyData['currency_symbol'] : '₹';
        $currencyAmount = !empty($currencyData['currency_amount']) ? $currencyData['currency_amount'] : 1;
        $symbolPosition = !empty($currencyData['symbol_position']) ? $currencyData['symbol_position'] : 'before';

        //$currencyMultiplier = !empty($currencyData['currency_multiplier']) ? $currencyData['currency_multiplier'] : 1;
        $currencyMultiplier = 1; // Wallet amount should not be multiplied by country currency multiplier
        
        $amountConverted = ($bypassAmountConversion) ? $amount : ($amount * $currencyAmount) * $currencyMultiplier;

        $formattedAmount = number_format($amountConverted, 2);
        if($symbolPosition === 'after') {
            $formattedAmount = "{$formattedAmount}{$currencySymbol}";
        } else {
            $formattedAmount = "{$currencySymbol}{$formattedAmount}";
        }
        return ['amount' => $formattedAmount, 'raw_amount' => round($amountConverted,2),'currency_symbol'=>$currencySymbol];
    }
}


/**
 *  Function is used for displaying price
 */
if (! function_exists('productDisplayPrice')) {
    function productDisplayPrice($amount = 0, $bypassAmountConversion = false)
    {
        $currencyData = Config::get('data_from_ip', []);

        $currencySymbol = ! empty($currencyData['currency_symbol']) ? $currencyData['currency_symbol'] : '₹';
        $currencyAmount = ! empty($currencyData['currency_amount']) ? $currencyData['currency_amount'] : 1;
        $currencyMultiplier = ! empty($currencyData['currency_multiplier']) ? $currencyData['currency_multiplier'] : 1;
        $symbolPosition = ! empty($currencyData['symbol_position']) ? $currencyData['symbol_position'] : 'before';

        $amountConverted = ($bypassAmountConversion) ? $amount : ($amount * $currencyAmount) * $currencyMultiplier;

        $formattedAmount = number_format($amountConverted, 2);
        if ($symbolPosition === 'after') {
            $formattedAmount = "{$formattedAmount}{$currencySymbol}";
        } else {
            $formattedAmount = "{$currencySymbol}{$formattedAmount}";
        }

        return ['amount' => $formattedAmount, 'raw_amount' => round($amountConverted, 2), 'currency_symbol' => $currencySymbol];
    }
}


/**
 *  Function is used for get currenct currency/country data
 */
if (! function_exists('getUserCurrency')) {
    function getUserCurrency($type = 'symbol')
    {
        $r = Config::get('data_from_ip', []);
        $returnData = '';
        if ($type == 'symbol') {
            $returnData = $r['currency_symbol'] ?? '₹';
        } elseif ($type == 'currency' || $type == 'code' || $type == 'currency_code') {
            $returnData = $r['currency'] ?? 'INR';
        } elseif ($type == 'country') {
            $returnData = $r['country'] ?? 'IN';
        } elseif ($type == 'amount' || $type == 'currency_amount') {
            $returnData = $r['currency_amount'] ?? 1;
        } elseif ($type == 'all') {
            return $r;
        }
        return $returnData;
    }
}

if (!function_exists('generateOrderNumber')) {
    function generateOrderNumber()
    {
        return DB::transaction(function () {
            $lastOrder = Order::latest('id')->first();
            $sequence = $lastOrder ? ((int) $lastOrder->order_number + 1) : 1001;
            $orderNumber = "{$sequence}";

            return $orderNumber;
        });
    }
}

if (!function_exists('footerCategoryContent')) {
    function footerCategoryContent()
    {
        // Footer section 
        // The Company 
        $contactCategory = FooterCategory::with('subcategories')->where('id', 1)->firstOrFail();
        // Quick Link 
        $quickLinkCategory  = FooterCategory::with('subcategories')->where('id', 2)->firstOrFail();
		// Quick Link 
        $policiesCategory = FooterCategory::with('subcategories')->where('id', 3)->firstOrFail();
        // Legal
        $ourCompanyCategory = FooterCategory::with('subcategories')->where('id', 4)->firstOrFail();
        return [
            'contactCategory' => $contactCategory,
            'quickLinkCategory' => $quickLinkCategory,
			'policiesCategory' => $policiesCategory,
            'ourCompanyCategory' => $ourCompanyCategory
        ];
    }
}

if (!function_exists('footerSocialContent')) {
    function footerSocialContent()
    {
        // Footer section 
        // The ScoialContent 
        $socialContent = Setting::where('key', 'LIKE', '%Social%')->get();
        $socialContentArr = array();
        foreach ($socialContent as $key => $content) {
            $socialContentArr[$content->key]= $content->value;
        }
        // @dd($socialContentArr);
        return $socialContentArr;
    }
}

if (!function_exists('getUserOrderStatusHistory')) {
    function getUserOrderStatusHistory($userId =  0,$orderId =  0,$orderItemId =  0)
    {
        return DB::table('order_status_history')->select('order_status','remark','updated_at')->where('user_id', $userId)->where('order_id', $orderId)->where('order_item_id', $orderItemId)->get();
    }
}

