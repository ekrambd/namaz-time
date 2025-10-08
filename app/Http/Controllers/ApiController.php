<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Validator;
class ApiController extends Controller
{
    public function namazTimes(Request $request)
    {
    	try
    	{
    		$validator = Validator::make($request->all(), [
    			'date' => 'nullable|date|date_format:d-m-Y',
    			'city' => 'nullable|string',
    			'country' => 'nullable|string'
	        ]);

	        if ($validator->fails()) {
	        	DB::commit();
	            return response()->json([
	                'status' => false,
	                'message' => 'The given data was invalid',
	                'data' => $validator->errors()
	            ], 422);
	        }

	        $date = $request->has('date')?$request->date:date('d-m-Y');
	        $city = $request->has('city')?$request->city:"Dhaka";
	        $country = $request->has('country')?$request->country:"Bangladesh";

	        $curl = curl_init();

			curl_setopt_array($curl, array(
			  CURLOPT_URL => "https://api.aladhan.com/v1/timingsByCity/{$date}?city={$city}&country={$country}&method=1",
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => '',
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 0,
			  CURLOPT_FOLLOWLOCATION => true,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => 'GET',
			));

			$response = curl_exec($curl);

			curl_close($curl);

			$result = json_decode($response,true);

			$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);

			$status = true;

			if($http_code == 200){
				$fajr = date("h:i A", strtotime($result['data']['timings']['Fajr']));
				$sunRise = date("h:i A", strtotime($result['data']['timings']['Sunrise']));
				$juhar = date("h:i A", strtotime($result['data']['timings']['Dhuhr']));
				$asr = date("h:i A", strtotime($result['data']['timings']['Asr']));
				$sunSet = date("h:i A", strtotime($result['data']['timings']['Sunset']));
				$magrib = date("h:i A", strtotime($result['data']['timings']['Maghrib']));
				$isha = date("h:i A", strtotime($result['data']['timings']['Isha']));

				$data = array('fajr'=>$fajr, 'sunRise'=>$sunRise, 'juhar'=>$juhar, 'asr'=>$asr, 'sunSet'=>$sunSet, 'magrib'=>$magrib, 'isha'=>$isha);

			}else{
				$data = new \stdClass();
				$status = false;
			}


			return response()->json(['status'=>$status, 'data'=>$data],$http_code);

    	}catch(Exception $e){
    		return response()->json(['status'=>false, 'code'=>$e->getCode(), 'message'=>$e->getMessage()],500);
    	}
    }
}
