<?php
use App\Models\User;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\PublicHoliday;
use Illuminate\Support\Str;
use Carbon\Carbon;

function getOption($option_name){

    $data = Setting::where('name',$option_name)->first();

    if(empty($data)){

        Setting::insert([
            'name' => $option_name,
            'value' => $option_name,
            'type' => 1,
            'comment' => 'settings',
        ]);
        $data = Setting::where('name',$option_name)->first();
    }
    return $data->value;
}



if (!function_exists('getUpdatedLocale')) {
    function getUpdatedLocale($country)
    {
        switch ($country) {
            case 'de': return 'de-DE';
            case 'at': return 'de-AT';
            case 'ch': return 'de-CH';
            case 'nl': return 'nl-NL';
            case 'fr': return 'fr-CH';
            case 'en': return 'en';
            default:   return 'de-DE';
        }
    }
}

if (!function_exists('detectNumberType')) {

function detectNumberType($raw)
{

    static $META = [
        'DE' => ['cc' => '49', 'mobile' => ['1']],
        'FR' => ['cc' => '33', 'mobile' => ['6','7']],
        'NL' => ['cc' => '31', 'mobile' => ['6']],
        'CH' => ['cc' => '41', 'mobile' => ['7']],
    ];

    if (0 === strpos($raw, '+')) {
        $digits = substr($raw, 1);
    } elseif (0 === strpos($raw, '00')) {
        $digits = substr($raw, 2);
    } else {
        $digits = preg_replace('/\D+/', '', $raw);
    }

    foreach ($META as $iso => $cfg) {
        if (0 !== strpos($digits, $cfg['cc'])) {
            continue;
        }
        $national = substr($digits, strlen($cfg['cc']));
        if ($national === '' || !ctype_digit($national)) {
            return null;
        }
        $first = $national[0];
        if (in_array($first, $cfg['mobile'], true)) {
            return ['country' => $iso, 'type' => 'mobile'];
        }

        // Landlines in DE start with 2‑9, not with 1;
        // FR landlines start with 1‑5; NL start with 1‑5 or 7; CH mostly 2‑5 or 2‑9, etc.
        if (ctype_digit($first) && $first >= '2' && $first <= '5' ||
            ($iso === 'NL' && $first === '7') ||
            ($iso === 'CH' && $first >= '2' && $first <= '6')) {
            return ['country' => $iso, 'type' => 'landline'];
        }
        return ['country' => $iso, 'type' => 'other'];
    }

    return null;  // unsupported country
}

}






function getStatusClass($status){
    if($status == 'pending'){
        return 'warning';
    }else if($status == 'accepted'){
        return 'success';
    }else if($status == 'processing'){
        return 'info';
    }else if($status == 'completed'){
        return 'success';
    }else if($status == 'succeeded'){
        return 'success';
    }else if($status == 'cancel'){
        return 'danger';
    }else{
        return 'danger';
    }
}


//currencyFormat
function currencyFormat($price)
{
    return getOption('currency').number_format($price, 2, '.', '');
}

function durationFormat($duration_minutes, $duration_hours){

    $data = '';
    if ($duration_hours > 0){
        $data .= $duration_hours.' '.__('hours').' ';
    }
    if ($duration_minutes > 0){
        $data .= $duration_minutes.' '.__('minutes').'';
    }

    return $data;
}

function totalDurationFormat($time , $format = '%02d Std %02d Minuten') {

    if ($time < 1) {
        return;
    }
     $hours = floor($time / 60);
     $minutes = ($time % 60);
    return sprintf($format, $hours, $minutes);
}

//get average rating for user
function average_rating($user_id)
{
    $avg_reviews =  User::find($user_id)->reviews()->avg('star');

    return round($avg_reviews,1);
}


//total rating count
function total_review($user_id)
{
    // return User::find($user_id)->name;
    return 10;
}

//format booking id
function formatID($id)
{
    $length = getOption('id_length');
    return '#'.substr(str_repeat(0, $length).$id, - $length);
}

//return average_rating_star html
function average_rating_star($star){
    $html = '';
    $half_star= '';
    $star = (float) $star ;
    if(is_float($star)){

        $whole = floor($star);      // 1
        $fraction = $star - $whole; // .25
        if($fraction > 0.0 || $fraction > 0){
            $half_star = intval($star) + 1;
        }
        $limit = 6;
    }else{
        $limit = 6;
    }
    for($i=1;$i < $limit;$i++){
        if($star >= $i ){
            $html .= '<i class="fas fa-star text-warning"></i>';
        }else if($half_star == $i){
            $html .= '<i class="far fa-star-half-alt text-warning"></i>';
        }else{
            $html .= '<i class="far fa-star text-warning"></i>';
        }
    }

    return $html;
}

function rating_star_icons($star){
    $html = '';
    $half_star= '';
    $star = (float) "$star" ;
    if(is_float($star)){
        $whole = floor($star);      // 1
        $fraction = $star - $whole; // .25
        if($fraction > 0.0 || $fraction > 0){
            $half_star = intval($star) + 1;
        }
        $limit = 6;
    }else{
        $limit = 6;
    }
    for($i=1;$i < $limit;$i++){
        if($star >= $i ){
            $html .= '<i class="fas fa-star text-warning"></i>';
        }else if($half_star == $i){
            $html .= '<i class="fas fa-star-half-alt text-warning"></i>';
        }else{
            $html .= '<i class="far fa-star text-warning"></i>';
        }
    }

    return $html;
}


//transactionIdGenerate
function transactionIdGenerate(){
    $tnx_id = 'txn'.Str::random(7);

    $i = 0;
    while(Transaction::where('transaction_id',$tnx_id)->exists())
    {
        $i++;
        $tnx_id = $tnx_id . $i;
    }

    return $tnx_id;
}

function slugGenerate($title){
    $slug = str_slug( $title);

    $i = 0;
    while(\DB::table('products')->where('slug',$slug)->exists())
    {
        $i++;
        $slug = $slug . $i;
    }

    return $slug;
}

function localDateFormat($date_time){
    return strftime('%d %B %Y %H:%M',strtotime($date_time));
}


function isPublicHoliday(Carbon $date): bool
{
    if(PublicHoliday::where('date',$date->format('Y-m-d'))->exists()){
        return true;
    }


    return false;
}



