<?php

namespace app\helpers;

use yii;
use yii\db\Connection;

class Dadata
{
    public static function postal($query)
    {
		$return = [];
		
		$token = '23f8003f2df9e85b7534e522966797f5f4092176';
		$secret = 'fea88070c826bce8abb470e52927779a8085d16a';
		$dadata = new \Dadata\DadataClient($token, $secret);
		
		$result = $dadata->suggest("delivery", $_GET['q']);
		foreach ($result as $r) {
			$return['cdek'] = $r['data']['cdek_id'];
			break;	
		}    
		
		return $return;
    }
    
    public static function address($query)
    {
	    $return = [];
	    
	    $token = '23f8003f2df9e85b7534e522966797f5f4092176';
		$secret = 'fea88070c826bce8abb470e52927779a8085d16a';
		
		$dadata = new \Dadata\DadataClient($token, $secret);
		
		$result = $dadata->suggest("address", $query);
		foreach ($result as $r) {
			$value = $r['value'];
			
			$lat = '';
			$lon = '';

			if (isset($r['data']['geo_lat']) && isset($r['data']['geo_lon'])) {
				$lat = $r['data']['geo_lat'];
				$lon = $r['data']['geo_lon'];
			}
			
			$postal = $r['data']['postal_code'];
			$country = $r['data']['country'];
			$region = $r['data']['region_with_type'];
			$city = $r['data']['city_with_type'];
			if ($r['data']['settlement_with_type']) {
				$city .= ', '.$r['data']['settlement_with_type'];
			}
			$street = (string)$r['data']['street_with_type'];
			$house = (string)$r['data']['house_type'].' '.$r['data']['house'];
			$block = $r['data']['block_type'].' '.$r['data']['block'];
			$flat = $r['data']['flat_type'].' '.$r['data']['flat'];
			$kladr = $r['data']['city_kladr_id'];
						
			$return[] = [
				'name' => $value,
				'geo_lat' => $lat,
				'geo_lon' => $lon,
				'postal' => $postal,
				'country' => $country,
				'city' => $city,
				'region' => $region,
				'street' => $street,
				'house' => $house,
				'block' => $block,
				'flat' => $flat,
				'kladr' => $kladr,
			];
		}
		
		return $return;
	}
}