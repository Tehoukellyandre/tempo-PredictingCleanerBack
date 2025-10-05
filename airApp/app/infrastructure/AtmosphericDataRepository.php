<?php
namespace App\Infrastructure;

use App\DTO\UserPositionData ; 
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Helpers\Utils;

class AtmosphericDataRepository 
{
    public function getDataAtmospheriqueWithUserPosition(UserPositionData $userPosition)
    {
        
        $apiKey = env('API_KEY');
        $url = env('API_URL');
        $reverseUrl = env('API_URL_REVERSE') ;

        $geoResponse = Http::get($reverseUrl, [
            'lat'   => $userPosition->latitude,
            'lon'   => $userPosition->longitude,
            'limit' => 1,
            'appid' => $apiKey,
        ]);

        $city = $geoResponse->successful() && isset($geoResponse[0]['name'])
            ? $geoResponse[0]['name']
            : 'Ville inconnue';

        try {
            $response = Http::timeout(10)->get($url, [
                'lat'   => $userPosition->latitude,
                'lon'   => $userPosition->longitude,
                'appid' => $apiKey,
            ]);
        } catch (\Throwable $e) {
            Log::error('AirPollution request failed: '.$e->getMessage());
            return response()->json(
                [
                    'error' => 'Impossible de joindre l’API de qualité de l’air', 
                    'detail' => $e->getMessage()
                ], 502);
        }

        if (!$response->ok()) {
            Log::error('AirPollution API error', ['status' => $response->status(), 'body' => $response->body()]);
            return response()->json(['error' => 'API AirPollution a renvoyé une erreur', 'status' => $response->status()], 502);
        }

        $AtmosphericData = $response->json();

        if (empty($AtmosphericData['list'][0] ?? null)) {
            return response()->json(['error' => 'Aucune donnée disponible pour ces coordonnées'], 404);
        }

        $entry = $AtmosphericData['list'][0];
        $aqi = $entry['main']['aqi'] ?? null;
        $components = $entry['components'] ?? [];

        return response()->json([
            'aqi' => $aqi,
            'components' => $components,
            'etat' => Utils::interpretAqi($aqi),
            'city' => $city
        ]);
    }

    public function getDataAtmospheriquePrevision(UserPositionData $userPosition)
    {
        
        $apiKey = env('API_KEY');
        $url = env('API_PREVISION_URL');
        $reverseUrl = env('API_URL_REVERSE') ;

        $geoResponse = Http::get($reverseUrl, [
            'lat'   => $userPosition->latitude,
            'lon'   => $userPosition->longitude,
            'limit' => 1,
            'appid' => $apiKey,
        ]);

        $city = $geoResponse->successful() && isset($geoResponse[0]['name'])
            ? $geoResponse[0]['name']
            : 'Ville inconnue';

        try {
            $response = Http::timeout(10)->get($url, [
                'lat'   => $userPosition->latitude,
                'lon'   => $userPosition->longitude,
                'appid' => $apiKey,
            ]);
        } catch (\Throwable $e) {
            Log::error('AirPollution request failed: '.$e->getMessage());
            return response()->json(
                [
                    'error' => 'Impossible de joindre l’API de qualité de l’air', 
                    'detail' => $e->getMessage()
                ], 502);
        }

        if (!$response->ok()) {
            Log::error('AirPollution API error', ['status' => $response->status(), 'body' => $response->body()]);
            return response()->json(['error' => 'API AirPollution a renvoyé une erreur', 'status' => $response->status()], 502);
        }

        $atmosphericPrevisionsData = $response->json();
        $listPrevisions = [] ;
        foreach($atmosphericPrevisionsData['list']  as  $data )
        {
            
            $aqi = $data['main']['aqi'] ?? null;
            $components = $data['components'] ?? [];
            $timestamp = $data['dt'] ??[] ;
            $cuurentPrevision = [
                'aqi' =>$aqi ,
                'components' => $components,
                'timestamp' => $timestamp , 
                'etat' => Utils::interpretAqi($aqi),
                'city' => $city
            ] ;
            $listPrevisions []=   $cuurentPrevision ;
           
        }

        if (empty($listPrevisions ?? null)) {
            return response()->json(['error' => 'Aucune donnée disponible pour ces coordonnées'], 404);
        }

       

        return response()->json($listPrevisions);
    }

    public function getUserPosition(UserPositionData $userPosition)
    {
        $apiKey = env('API_KEY');
        $reverseUrl = env('API_URL_REVERSE') ;

        $geoResponse = Http::get($reverseUrl, [
            'lat'   => $userPosition->latitude,
            'lon'   => $userPosition->longitude,
            'limit' => 1,
            'appid' => $apiKey,
        ]);

        $city = $geoResponse->successful() && isset($geoResponse[0]['name'])
            ? $geoResponse[0]['name']
            : 'Ville inconnue';
        return response()->json([
            $city ,
        ])    ;

    }
}
