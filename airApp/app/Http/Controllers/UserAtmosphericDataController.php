<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\DTO\UserPositionData ;
use App\Infrastructure\AtmosphericDataRepository;
use App\Http\Requests\UserDataAtmosphericRequest ;

class UserAtmosphericDataController extends Controller
{
    private $userPositionDto  ;
    

     public function getDataAtmospheriqueWithUserPosition(UserDataAtmosphericRequest $request)
    {
        $validated = $request->validated(); 
        $this->userPositionDto = new UserPositionData(
            $validated['latitude'],
            $validated['longitude'],
            $validated['accuracy'] ?? null,
            $validated['altitude'] ?? null,
            $validated['altitudeAccuracy'] ?? null,
            $validated['heading'] ?? null,
            $validated['speed'] ?? null,
            $validated['timestamp']
        );

        // Retrieve atmospheric data via the repository
        $atmosphericDataRepository = new AtmosphericDataRepository();
        $atmosphericData = $atmosphericDataRepository->getDataAtmospheriqueWithUserPosition($this->userPositionDto);

        // Return the JSON response
        return response()->json([
            'success' => true,
            'data' => $atmosphericData
        ]);
    }

     public function getDataAtmospheriqueWithUserPosition2(UserDataAtmosphericRequest $request)
    {
        $latitude = $request->query('latitude');  // ou $request->input('latitude')
        $longitude = $request->query('longitude'); 
        $this->userPositionDto = new UserPositionData(
            $latitude,
            $longitude,
        );

        // Retrieve atmospheric data via the repository
        $atmosphericDataRepository = new AtmosphericDataRepository();
        $atmosphericData = $atmosphericDataRepository->getDataAtmospheriqueWithUserPosition($this->userPositionDto);

        // Return the JSON response
        return response()->json([
            'success' => true,
            'data' => $atmosphericData
        ]);
    }
}
