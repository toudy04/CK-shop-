<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AddressController extends Controller
{
    public function provinces()
    {
        return Http::get('https://provinces.open-api.vn/api/v1/p/')
            ->throw()
            ->json();
    }

    public function districts($provinceCode)
    {
        return Http::get("https://provinces.open-api.vn/api/v1/p/{$provinceCode}", [
            'depth' => 2
        ])->throw()->json()['districts'];
    }

    public function wards($districtCode)
    {
        return Http::get("https://provinces.open-api.vn/api/v1/d/{$districtCode}", [
            'depth' => 2
        ])->throw()->json()['wards'];
    }
}
