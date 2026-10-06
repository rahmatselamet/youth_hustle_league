<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use GuzzleHttp\Client;
use GuzzleHttp\TransferStats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MapsController extends Controller
{
    public function extractCoordinate(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'url' => 'required|string',
            ]);

            if ($validator->fails()) {
                return errorResp(implode(",", $validator->messages()->all()), 422);
            }

            $originalUrl = trim($request->url);
            $normalizedUrl = $this->normalizeUrl($originalUrl);

            $coordinates = $this->extractCoordinatesFromUrl($normalizedUrl);
            $resolvedUrl = $normalizedUrl;

            if (!$coordinates) {
                $resolvedUrl = $this->resolveRedirectUrl($normalizedUrl);
                $coordinates = $this->extractCoordinatesFromUrl($resolvedUrl);
            }

            if (!$coordinates) {
                return errorResp('Coordinates not found. Please use a Google Maps link with a location pin or expand the shortened URL first.', 422);
            }

            return successResp('', [
                'original_url' => $originalUrl,
                'normalized_url' => $normalizedUrl,
                'resolved_url' => $resolvedUrl,
                'latitude' => $coordinates['latitude'],
                'longitude' => $coordinates['longitude'],
            ]);
        } catch (\Exception $e) {
            return errorResp($e->getMessage(), 422);
        }
    }

    private function normalizeUrl($url)
    {
        $url = trim($url);

        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'https://' . $url;
        }

        return $url;
    }

    private function resolveRedirectUrl($url)
    {
        try {
            $effectiveUrl = $url;

            $client = new Client([
                'timeout' => 15,
                'verify' => false,
                'allow_redirects' => [
                    'max' => 10,
                    'strict' => true,
                    'referer' => true,
                ],
                'http_errors' => false,
                'headers' => [
                    'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0 Safari/537.36',
                ],
            ]);

            $client->request('GET', $url, [
                'on_stats' => function (TransferStats $stats) use (&$effectiveUrl) {
                    if ($stats->getEffectiveUri()) {
                        $effectiveUrl = (string) $stats->getEffectiveUri();
                    }
                },
            ]);

            return $effectiveUrl ?: $url;
        } catch (\Exception $e) {
            return $url;
        }
    }

    private function extractCoordinatesFromUrl($url)
    {
        if (!$url) {
            return null;
        }

        $decodedUrl = urldecode($url);

        if (preg_match('/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/', $decodedUrl, $matches)) {
            return $this->buildCoordinateResult($matches[1], $matches[2]);
        }

        if (preg_match('/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/', $decodedUrl, $matches)) {
            return $this->buildCoordinateResult($matches[1], $matches[2]);
        }

        $query = parse_url($decodedUrl, PHP_URL_QUERY);
        if ($query) {
            parse_str($query, $queryParams);

            foreach (['q', 'query', 'll', 'destination', 'origin'] as $key) {
                if (!empty($queryParams[$key])) {
                    $pair = $this->extractCoordinatePairFromText($queryParams[$key]);
                    if ($pair) {
                        return $pair;
                    }
                }
            }
        }

        return $this->extractCoordinatePairFromText($decodedUrl);
    }

    private function extractCoordinatePairFromText($text)
    {
        if (!is_string($text) || $text === '') {
            return null;
        }

        if (preg_match('/(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/', $text, $matches)) {
            return $this->buildCoordinateResult($matches[1], $matches[2]);
        }

        return null;
    }

    private function buildCoordinateResult($latitude, $longitude)
    {
        $latitude = (float) $latitude;
        $longitude = (float) $longitude;

        if ($latitude < -90 || $latitude > 90) {
            return null;
        }

        if ($longitude < -180 || $longitude > 180) {
            return null;
        }

        return [
            'latitude' => $latitude,
            'longitude' => $longitude,
        ];
    }
}