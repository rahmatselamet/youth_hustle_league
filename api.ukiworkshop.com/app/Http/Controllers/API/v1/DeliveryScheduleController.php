<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Branch;
use App\Models\Inventory;
use App\Models\SalesOrder;
use App\Models\DeliverySchedule;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;

class DeliveryScheduleController extends Controller
{
    public function index(Request $request)
    {
        try {
            $perPage = isValidReq($request, 'per_page') ? $request->per_page : 20;

            $query = DeliverySchedule::with([
                'salesOrder.customer',
                'salesOrder.customer_type'
            ])
            ->order($request)
            ->filter($request);

            $result = $perPage == 'All' ? $query->get() : $query->paginate($perPage);

            return successResp('', $result);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    public function show($id)
    {
        try {
            $data = DeliverySchedule::with([
                'salesOrder.customer',
                'salesOrder.customer_type',
                'salesOrder.items.part'
            ])->find($id);

            if (!$data) {
                return errorResp('Data tidak ditemukan', 422);
            }

            return successResp('', $data);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    private function sendCreateSalesOrderFactureNotification(DeliverySchedule $delivery)
    {
        $salesOrder = $delivery->salesOrder;

        if (!$salesOrder) {
            return;
        }

        $customerName = optional($salesOrder->customer)->name
            ?: data_get($salesOrder->customer_detail, 'name')
            ?: '-';

        $targetUsers = collect();

        // Notif ke user pembuat sales order
        if ($salesOrder->created_by_id) {
            $creator = \App\Models\User::where('id', $salesOrder->created_by_id)
                ->where('branch_id', $salesOrder->branch_id)
                ->first();

            if ($creator) {
                $targetUsers->push($creator);
            }
        }

        // Notif ke user yang punya permission create pada menu Sales Order Facture
        // Menu id 38 sesuai MenuSeeder
        $factureCreators = getUserByMenu(38, "create");
        foreach ($factureCreators as $targetUser) {
            if ($targetUser->id) {
                $targetUsers->push($targetUser);
            }
        }

        // Hindari notif dobel kalau user creator juga punya permission create
        $targetUsers = $targetUsers->unique('id')->values();

        foreach ($targetUsers as $targetUser) {
            pushNotif([
                "branch_id" => $targetUser->branch_id,
                "user_id" => $targetUser->id,
                "role_id" => $targetUser->role_id,
                "title" => "Sales Order Delivered",
                "message" => "Sales order " . $salesOrder->sales_number . " for customer " . $customerName . " has been delivered, please create sales order facture.",
                "module_type" => "CREATE_SO_FACTURE",
                "module_id" => $salesOrder->id,
            ]);
        }
    }

    public function updateStatus($id, Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'status' => 'required|in:waiting_delivery,on_delivery,delivered,cancel',
                'cancel_reason' => 'nullable|string',
                'redelivery_reason' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $delivery = DeliverySchedule::with('salesOrder.items')->find($id);
            if (!$delivery) {
                return errorResp('Delivery schedule not found', 422);
            }

            $user = Auth::user();
            $newStatus = $request->status;
            $oldStatus = $delivery->status;

            if ($oldStatus === 'delivered' && !in_array($newStatus, ['cancel', 'waiting_delivery'])) {
                return errorResp('Delivered delivery cannot be changed except cancel or redelivery.', 422);
            }

            if ($newStatus === 'on_delivery') {
                if (!$delivery->delivery_date) {
                    $delivery->delivery_date = now()->format('Y-m-d');
                }
                $delivery->delivered_at = null;
            }

            if ($newStatus === 'delivered') {
                if (!$delivery->delivery_date) {
                    $delivery->delivery_date = now()->format('Y-m-d');
                }
                $delivery->delivered_at = now();

                // $salesOrder = $delivery->salesOrder;

                // if ($salesOrder && $salesOrder->consignment) {
                //     $alreadyDeducted = Inventory::where('reference_number', $salesOrder->sales_number)
                //         ->where('reference_module', 'SO_CONSIGNMENT')
                //         ->exists();

                //     if (!$alreadyDeducted) {
                //         foreach ($salesOrder->items as $item) {
                //             Inventory::create([
                //                 'branch_id' => $salesOrder->branch_id,
                //                 'part_id' => $item->part_id,
                //                 'type' => 'K',
                //                 'qty' => $item->qty,
                //                 'reference_number' => $salesOrder->sales_number,
                //                 'created_by_id' => $user->id,
                //                 'reference_module' => 'SO_CONSIGNMENT',
                //             ]);
                //         }
                //     }
                // }
            }

            if ($newStatus === 'cancel') {
                $salesOrder = $delivery->salesOrder;

                if (
                    $oldStatus === 'on_delivery' &&
                    $salesOrder &&
                    in_array($salesOrder->status, ['waiting_payment', 'partial_payment', 'paid'])
                ) {
                    return errorResp('Delivery schedule can`t be cancelled, because Sales Order will be charged', 422);
                }

                if ($oldStatus === 'delivered' && !($user && $user->role_id == 1)) {
                    return errorResp('Delivered delivery can only be cancelled by privileged user.', 422);
                }
            }

            if ($newStatus === 'waiting_delivery') {
                if ($oldStatus === 'delivered' && !($user && $user->role_id == 1)) {
                    return errorResp('Delivered delivery can only be redelivered by privileged user.', 422);
                }

                $delivery->delivery_date = null;
                $delivery->delivered_at = null;
            }

            $delivery->status = $newStatus;
            $delivery->cancel_reason = $newStatus === 'cancel' ? $request->cancel_reason : null;
            $delivery->redelivery_reason = $newStatus === 'waiting_delivery' ? $request->redelivery_reason : ($newStatus === 'cancel' ? null : $delivery->redelivery_reason);
            $delivery->updated_by_id = $user->id;
            $delivery->save();

            if ($oldStatus !== 'delivered' && $newStatus === 'delivered') {
                $delivery->loadMissing('salesOrder');
                $this->sendCreateSalesOrderFactureNotification($delivery);
            }

            if ($newStatus === 'cancel' && $delivery->salesOrder) {
                $hasOtherActiveSchedules = DeliverySchedule::where('sales_order_id', $delivery->sales_order_id)
                    ->where('id', '!=', $delivery->id)
                    ->whereIn('status', ['waiting_delivery', 'on_delivery', 'delivered'])
                    ->exists();

                if (!$hasOtherActiveSchedules) {
                    $delivery->salesOrder->delivery = false;
                    $delivery->salesOrder->save();
                }
            }

            return successResp('Berhasil menyimpan data', $delivery);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    // public function optimizeRoute(Request $request)
    // {
    //     try {
    //         $validator = Validator::make($request->all(), [
    //             'delivery_schedule_ids' => 'required|array|min:1',
    //             'delivery_schedule_ids.*' => 'integer|exists:delivery_schedules,id',
    //             'start_point' => 'nullable|string',
    //             'start_latitude' => 'nullable|numeric|between:-90,90',
    //             'start_longitude' => 'nullable|numeric|between:-180,180',
    //         ]);

    //         if ($validator->fails()) {
    //             return errorResp(implode(",", $validator->messages()->all()), 422);
    //         }

    //         $deliveryIds = collect($request->delivery_schedule_ids)->unique()->values()->all();

    //         $deliveries = DeliverySchedule::with([
    //             'branch',
    //             'salesOrder.customer',
    //             'salesOrder.customer_type',
    //         ])
    //         ->whereIn('id', $deliveryIds)
    //         ->where('status', 'waiting_delivery')
    //         ->get();

    //         if ($deliveries->count() !== count($deliveryIds)) {
    //             return errorResp('Only delivery schedules with status waiting delivery can be optimized.', 422);
    //         }

    //         $branch = $deliveries->first() ? $deliveries->first()->branch : null;

    //         $startPoint = $this->resolveStartPoint($request, $branch);

    //         if (!$startPoint) {
    //             return errorResp('Start point latitude and longitude are required. Please complete branch coordinates or fill start point manually.', 422);
    //         }

    //         $points = [];
    //         $missingCoordinates = [];

    //         foreach ($deliveries as $delivery) {
    //             $salesOrder = $delivery->salesOrder;
    //             $customer = optional($salesOrder)->customer;
    //             $customerDetail = $salesOrder ? $salesOrder->customer_detail : null;

    //             $latitude = data_get($customerDetail, 'latitude');
    //             $longitude = data_get($customerDetail, 'longitude');
    //             $maps = data_get($customerDetail, 'maps');

    //             if ($latitude === null || $longitude === null) {
    //                 $latitude = optional($customer)->latitude;
    //                 $longitude = optional($customer)->longitude;
    //                 $maps = $maps ?: optional($customer)->maps;
    //             }

    //             if ($latitude === null || $longitude === null) {
    //                 $missingCoordinates[] = $salesOrder ? $salesOrder->sales_number : 'Delivery #' . $delivery->id;
    //                 continue;
    //             }

    //             $points[] = [
    //                 'delivery' => $delivery,
    //                 'sales_order' => $salesOrder,
    //                 'customer_name' => data_get($customerDetail, 'name') ?: optional($customer)->name,
    //                 'note' => optional($salesOrder)->note,
    //                 'maps' => $maps,
    //                 'latitude' => (float) $latitude,
    //                 'longitude' => (float) $longitude,
    //             ];
    //         }

    //         if (count($missingCoordinates)) {
    //             return errorResp('Missing customer coordinates for: ' . implode(', ', $missingCoordinates), 422);
    //         }

    //         $remaining = collect($points)->values();
    //         $currentLat = (float) $startPoint['latitude'];
    //         $currentLng = (float) $startPoint['longitude'];

    //         $sequence = 1;
    //         $totalDistanceKm = 0;
    //         $ordered = [];

    //         while ($remaining->isNotEmpty()) {
    //             $nearestIndex = null;
    //             $nearestDistance = null;

    //             foreach ($remaining as $index => $point) {
    //                 $distance = $this->calculateDistanceKm(
    //                     $currentLat,
    //                     $currentLng,
    //                     $point['latitude'],
    //                     $point['longitude']
    //                 );

    //                 if ($nearestDistance === null || $distance < $nearestDistance) {
    //                     $nearestDistance = $distance;
    //                     $nearestIndex = $index;
    //                 }
    //             }

    //             $selected = $remaining->splice($nearestIndex, 1)->first();

    //             $ordered[] = [
    //                 'sequence' => $sequence,
    //                 'delivery_schedule_id' => $selected['delivery']->id,
    //                 'sales_order_id' => optional($selected['sales_order'])->id,
    //                 'sales_number' => optional($selected['sales_order'])->sales_number,
    //                 'customer_name' => $selected['customer_name'],
    //                 'note' => $selected['note'],
    //                 'maps' => $selected['maps'],
    //                 'latitude' => $selected['latitude'],
    //                 'longitude' => $selected['longitude'],
    //                 'distance_from_previous_km' => round($nearestDistance, 2),
    //             ];

    //             $totalDistanceKm += $nearestDistance;
    //             $currentLat = $selected['latitude'];
    //             $currentLng = $selected['longitude'];
    //             $sequence++;
    //         }

    //         return successResp('', [
    //             'start_point' => [
    //                 'maps' => $startPoint['maps'],
    //                 'latitude' => (float) $startPoint['latitude'],
    //                 'longitude' => (float) $startPoint['longitude'],
    //             ],
    //             'deliveries' => $ordered,
    //             'total_distance_km' => round($totalDistanceKm, 2),
    //         ]);
    //     } catch (\Exception $e) {
    //         return errorResp($e->getMessage(), 422);
    //     }
    // }

    public function optimizeRoute(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'delivery_schedule_ids' => 'required|array|min:1',
                'delivery_schedule_ids.*' => 'integer|exists:delivery_schedules,id',
                'start_point' => 'nullable|string',
                'start_latitude' => 'nullable|numeric|between:-90,90',
                'start_longitude' => 'nullable|numeric|between:-180,180',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $deliveryIds = collect($request->delivery_schedule_ids)->unique()->values()->all();

            $deliveries = DeliverySchedule::with([
                'branch',
                'salesOrder.customer',
                'salesOrder.customer_type',
            ])
            ->whereIn('id', $deliveryIds)
            ->where('status', 'waiting_delivery')
            ->get();

            if ($deliveries->count() !== count($deliveryIds)) {
                return errorResp('Only delivery schedules with status waiting delivery can be optimized.', 422);
            }

            $branch = $deliveries->first() ? $deliveries->first()->branch : null;

            $startPoint = $this->resolveStartPoint($request, $branch);

            if (!$startPoint) {
                return errorResp('Start point latitude and longitude are required. Please complete branch coordinates or fill start point manually.', 422);
            }

            $points = [];
            $missingCoordinates = [];

            foreach ($deliveries as $delivery) {
                $salesOrder = $delivery->salesOrder;
                $customer = optional($salesOrder)->customer;
                $customerDetail = $salesOrder ? $salesOrder->customer_detail : null;

                $latitude = data_get($customerDetail, 'latitude');
                $longitude = data_get($customerDetail, 'longitude');
                $maps = data_get($customerDetail, 'maps');

                if ($latitude === null || $longitude === null) {
                    $latitude = optional($customer)->latitude;
                    $longitude = optional($customer)->longitude;
                    $maps = $maps ?: optional($customer)->maps;
                }

                if ($latitude === null || $longitude === null) {
                    $missingCoordinates[] = $salesOrder ? $salesOrder->sales_number : 'Delivery #' . $delivery->id;
                    continue;
                }

                $points[] = [
                    'delivery' => $delivery,
                    'sales_order' => $salesOrder,
                    'customer_name' => data_get($customerDetail, 'name') ?: optional($customer)->name,
                    'note' => optional($salesOrder)->note,
                    'maps' => $maps,
                    'latitude' => (float) $latitude,
                    'longitude' => (float) $longitude,
                ];
            }

            if (count($missingCoordinates)) {
                return errorResp('Missing customer coordinates for: ' . implode(', ', $missingCoordinates), 422);
            }

            $routeMatrix = $this->getRoadRouteMatrix($startPoint, $points);

            $remainingPointIndexes = array_keys($points);
            $currentMatrixIndex = 0;

            $sequence = 1;
            $totalDistanceKm = 0;
            $totalDurationMinutes = 0;
            $ordered = [];

            while (count($remainingPointIndexes)) {
                $nearestPointIndex = null;
                $nearestMatrixIndex = null;
                $nearestDurationSeconds = null;
                $nearestDistanceMeters = null;

                foreach ($remainingPointIndexes as $pointIndex) {
                    $candidateMatrixIndex = $pointIndex + 1;

                    $routeMetric = $this->getMatrixMetric(
                        $routeMatrix,
                        $currentMatrixIndex,
                        $candidateMatrixIndex
                    );

                    if (!$routeMetric) {
                        continue;
                    }

                    if ($nearestDurationSeconds === null || $routeMetric['duration_seconds'] < $nearestDurationSeconds) {
                        $nearestDurationSeconds = $routeMetric['duration_seconds'];
                        $nearestDistanceMeters = $routeMetric['distance_meters'];
                        $nearestPointIndex = $pointIndex;
                        $nearestMatrixIndex = $candidateMatrixIndex;
                    }
                }

                if ($nearestPointIndex === null) {
                    return errorResp('Road duration service could not determine a reachable route for one or more selected deliveries.', 422);
                }

                $selected = $points[$nearestPointIndex];

                $ordered[] = [
                    'sequence' => $sequence,
                    'delivery_schedule_id' => $selected['delivery']->id,
                    'sales_order_id' => optional($selected['sales_order'])->id,
                    'sales_number' => optional($selected['sales_order'])->sales_number,
                    'customer_name' => $selected['customer_name'],
                    'note' => $selected['note'],
                    'maps' => $selected['maps'],
                    'latitude' => $selected['latitude'],
                    'longitude' => $selected['longitude'],
                    'distance_from_previous_km' => round($nearestDistanceMeters / 1000, 2),
                    'duration_from_previous_minute' => round($nearestDurationSeconds / 60, 2),
                ];

                $totalDistanceKm += $nearestDistanceMeters / 1000;
                $totalDurationMinutes += $nearestDurationSeconds / 60;
                $currentMatrixIndex = $nearestMatrixIndex;
                $sequence++;

                $remainingPointIndexes = array_values(array_filter($remainingPointIndexes, function ($pointIndex) use ($nearestPointIndex) {
                    return $pointIndex !== $nearestPointIndex;
                }));
            }

            return successResp('', [
                'start_point' => [
                    'maps' => $startPoint['maps'],
                    'latitude' => (float) $startPoint['latitude'],
                    'longitude' => (float) $startPoint['longitude'],
                ],
                'deliveries' => $ordered,
                'total_distance_km' => round($totalDistanceKm, 2),
                'total_duration_minute' => round($totalDurationMinutes, 2),
                'route_priority' => 'duration',
                'distance_source' => 'road',
            ]);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    private function resolveStartPoint(Request $request, $branch = null)
    {
        if ($request->filled('start_latitude') && $request->filled('start_longitude')) {
            return [
                'maps' => $request->start_point,
                'latitude' => $request->start_latitude,
                'longitude' => $request->start_longitude,
            ];
        }

        if ($branch && $branch->latitude !== null && $branch->longitude !== null) {
            return [
                'maps' => $branch->map_point,
                'latitude' => $branch->latitude,
                'longitude' => $branch->longitude,
            ];
        }

        return null;
    }

    // private function calculateDistanceKm($lat1, $lng1, $lat2, $lng2)
    // {
    //     $earthRadius = 6371;

    //     $latFrom = deg2rad($lat1);
    //     $lngFrom = deg2rad($lng1);
    //     $latTo = deg2rad($lat2);
    //     $lngTo = deg2rad($lng2);

    //     $latDelta = $latTo - $latFrom;
    //     $lngDelta = $lngTo - $lngFrom;

    //     $angle = 2 * asin(sqrt(
    //         pow(sin($latDelta / 2), 2) +
    //         cos($latFrom) * cos($latTo) * pow(sin($lngDelta / 2), 2)
    //     ));

    //     return $earthRadius * $angle;
    // }

    private function getRoadRouteMatrix(array $startPoint, array $points)
    {
        $coordinates = [
            [
                'longitude' => (float) $startPoint['longitude'],
                'latitude' => (float) $startPoint['latitude'],
            ],
        ];

        foreach ($points as $point) {
            $coordinates[] = [
                'longitude' => (float) $point['longitude'],
                'latitude' => (float) $point['latitude'],
            ];
        }

        $coordinateString = collect($coordinates)->map(function ($coordinate) {
            return number_format($coordinate['longitude'], 7, '.', '') . ',' . number_format($coordinate['latitude'], 7, '.', '');
        })->implode(';');

        $baseUrl = rtrim(config('services.osrm.base_url', 'https://router.project-osrm.org'), '/');

        $client = new Client([
            'timeout' => 30,
            'verify' => false,
            'http_errors' => false,
        ]);

        $response = $client->get($baseUrl . '/table/v1/driving/' . $coordinateString, [
            'query' => [
                'annotations' => 'distance,duration',
            ],
        ]);

        $statusCode = $response->getStatusCode();
        $body = json_decode($response->getBody()->getContents(), true);

        if (
            $statusCode >= 400 ||
            !is_array($body) ||
            ($body['code'] ?? null) !== 'Ok' ||
            empty($body['distances']) ||
            empty($body['durations'])
        ) {
            $message = is_array($body) ? ($body['message'] ?? 'Unknown OSRM error') : 'Invalid OSRM response';
            throw new \RuntimeException('Failed to load road route matrix: ' . $message);
        }

        return [
            'distances' => $body['distances'],
            'durations' => $body['durations'],
        ];
    }

    private function getMatrixMetric(array $matrix, $fromIndex, $toIndex)
    {
        $distance = data_get($matrix, 'distances.' . $fromIndex . '.' . $toIndex);
        $duration = data_get($matrix, 'durations.' . $fromIndex . '.' . $toIndex);

        if (
            $distance === null || !is_numeric($distance) ||
            $duration === null || !is_numeric($duration)
        ) {
            return null;
        }

        return [
            'distance_meters' => (float) $distance,
            'duration_seconds' => (float) $duration,
        ];
    }
}