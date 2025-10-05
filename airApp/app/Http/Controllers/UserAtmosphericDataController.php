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
        $latitude = $request->query('latitude'); 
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
    
    public function getUserPosition(UserDataAtmosphericRequest $request)
    {
        $latitude = $request->query('latitude');  // ou $request->input('latitude')
        $longitude = $request->query('longitude'); 
        $this->userPositionDto = new UserPositionData(
            $latitude,
            $longitude,
        );
        $atmosphericDataRepository = new AtmosphericDataRepository();
        $atmosphericData = $atmosphericDataRepository->getUserPosition($this->userPositionDto);

        // Return the JSON response
        return response()->json([
            'success' => true,
            'data' => $atmosphericData
        ]);
    }

    public function getDataAtmospheriquePrevision(UserDataAtmosphericRequest $request)
    {
        $latitude = $request->query('latitude'); 
        $longitude = $request->query('longitude'); 
        $this->userPositionDto = new UserPositionData(
            $latitude,
            $longitude,
        );

        // Retrieve atmospheric data via the repository
        $atmosphericDataRepository = new AtmosphericDataRepository();
        $atmosphericPrevisions = $atmosphericDataRepository->getDataAtmospheriquePrevision($this->userPositionDto);

        // Return the JSON response
        return response()->json([
            'success' => true,
            'data' => $atmosphericPrevisions
        ]);
    } 
}
