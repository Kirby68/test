<?php

namespace App\Http\Controllers\Swagger;

use App\Http\Controllers\Controller;

/**
 * 
 * @OA\Get(
 *     path="/api/organizations",
 *     summary="Организации",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 *  @OA\Get(
 *     path="/api/organizations/1",
 *     summary="Организация",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/building/1",
 *     summary="Поиск по строению",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/activity/1",
 *     summary="Поиск по активности",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/search/name",
 *     summary="Поиск по имени",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/search/activity",
 *     summary="Поиск по активности",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/radius",
 *     summary="Поиск в радиусе",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/organizations/rectangle",
 *     summary="Поиск по координатам",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/buildings",
 *     summary="Здания",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 * 
 * @OA\Get(
 *     path="/api/activities",
 *     summary="Активности",
 *     tags={"Get"},
 *     
 *     @OA\Response(
 *         response=200,
 *         description="Ok",
 *         @OA\JsonContent(
 *              @OA\Property(property="id", type="integer", example="1"),
 *              @OA\Property(property="name", type="string", example="Some name"),
 *              @OA\Property(property="building_id", type="integer", example="1"),
 *              @OA\Property(property="created_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *              @OA\Property(property="updated_at", type="integer", example="2025-11-14T18:06:47.000000Z"),
 *             ),
 *         ),
 *      ),
 */
class PostController extends Controller
{
    
}
