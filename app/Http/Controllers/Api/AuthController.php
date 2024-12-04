<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AddressResource;
use App\Http\Resources\UserResource;
use App\Models\Address;
use App\Models\User;
use App\Traits\LinkTelegram;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\Address\Entities\Barangay;
use Yajra\Address\Entities\City;
use Yajra\Address\Entities\Province;
use Yajra\Address\Entities\Region;

class AuthController extends Controller
{
  use LinkTelegram;

  public function register(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'name' => ['bail', 'required', 'string', 'max:255'],
      'email' => ['bail', 'required', 'email', 'unique:users,email'],
      'password' => ['bail', 'required', '']
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $user = new User([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
    ]);
    $user->save();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => new UserResource($user),
    ], 201);
  }

  public function login(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'email' => ['bail', 'required', 'email'],
      'password' => ['bail', 'required', 'string'],
    ], [
      'email.required' => 'Provide your email address.',
      'email.email' => 'Provide a valid email address.',
      'password.required' => 'Provide your password.',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    $credentials = request(['email', 'password']);

    if (!Auth::attempt($credentials))
      return response()->json([
        'message' => 'Unauthorized'
      ], 401);

    $user = User::where('email', $request->email)->first();

    $token = $user->createToken('auth_token')->plainTextToken;

    return response()->json([
      'access_token' => $token,
      'token_type' => 'Bearer',
      'user' => new UserResource($user),
    ]);
  }

  public function logout(Request $request)
  {
    $request->user()->currentAccessToken()->delete();

    return response()->json([
      'message' => 'Successfully logged out.'
    ]);
  }

  public function user(Request $request)
  {
    return response()->json([
      'data' => new UserResource($request->user())
    ]);
  }

  public function profilePhoto(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'photo' => ['bail', 'required', 'string', 'regex:/^data:image\/(\w+);base64,/'],
    ], [
      'photo.required' => 'Provide your profile photo.',
      'photo.regex' => 'Provide a valid image.',
    ]);

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    try {
      $user = $request->user();
      $user->profile_photo = $request->photo;
      $user->save();

      return response()->json([
        'message' => 'Profile photo updated successfully.'
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'message' => 'Failed to update profile photo.',
        'error' => $th->getMessage()
      ], 500);
    }
  }

  public function userAddress(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'province_id' => ['required', 'exists:provinces,province_id'],
        'city_id' => ['required', 'exists:cities,city_id', function ($attr, $value, $fail) use ($request) {
          if (!City::where('province_id', $request->province_id)->where('city_id', $value)->exists()) {
            $fail('Please select a city within the same province.');
          }
        }],
        'barangay_id' => ['required', 'exists:barangays,id', function ($attr, $value, $fail) use ($request) {
          if (!Barangay::where('city_id', $request->city_id)->where('id', $value)->exists()) {
            $fail('Please select a barangay within the same city.');
          }
        }],
        'street' => ['nullable', 'string', 'max:255']
      ],
      [
        'province_id.required' => 'Please select your province.',
        'city_id.required' => 'Please select your city.',
        'barangay_id.required' => 'Please select your barangay.',
      ]
    );

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    if ($user = $request->user()) {
      try {
        $user->fill([
          'region_id' => Region::select('id')->where(
            'region_id',
            Province::select('region_id')->where('province_id', $request->province_id)->value('region_id')
          )->value('id'),
          'province_id' => Province::select('id')->where('province_id', $request->province_id)->value('id'),
          'city_id' => City::select('id')->where('city_id', $request->city_id)->value('id'),
          'barangay_id' => $request->barangay_id,
          'street' => $request->street
        ])->save();

        $user->addresses()->create([
          'region_id' => Region::select('id')->where(
            'region_id',
            Province::select('region_id')->where('province_id', $request->province_id)->value('region_id')
          )->value('id'),
          'province_id' => Province::select('id')->where('province_id', $request->province_id)->value('id'),
          'city_id' => City::select('id')->where('city_id', $request->city_id)->value('id'),
          'barangay_id' => $request->barangay_id,
          'street' => $request->street
        ]);

        return response()->json([
          'message' => 'Your address has been set.',
          'user' => new UserResource($user)
        ]);
      } catch (Exception $e) {
        return response()->json([
          'message' => 'Something went wrong. Please try again later.',
          'error' => $e->getMessage()
        ], 500);
      }
    }
    return response()->json([
      'message' => 'You are not authorized to perform this action.',
    ], 401);
  }

  public function subscribeToAddresses(Request $request)
  {
    $validator = Validator::make(
      $request->all(),
      [
        'address' => ['required', 'array'],
        'address.*.province_id' => ['required', 'exists:provinces,province_id'],
        'address.*.city_id' => ['required', 'exists:cities,city_id', function ($attr, $value, $fail) use ($request) {
          $index = explode('.', $attr)[1];
          if (!City::where('province_id', $request->address[$index]['province_id'])->where('city_id', $value)->exists()) {
            $fail('Please select a city within the same province.');
          }
        }],
        'address.*.barangay_id' => ['required', 'exists:barangays,id', function ($attr, $value, $fail) use ($request) {
          $index = explode('.', $attr)[1];
          if (!Barangay::where('city_id', $request->address[$index]['city_id'])->where('id', $value)->exists()) {
            $fail('Please select a barangay within the same city.');
          }
        }],
        'address.*' => [function ($attr, $value, $fail) use ($request) {
          $index = explode('.', $attr)[1];
          $provinceId = $request->address[$index]['province_id'];
          $cityId = $request->address[$index]['city_id'];
          $barangayId = $request->address[$index]['barangay_id'];
          $street = $request->address[$index]['street'];
          if (Address::where(
            'province_id',
            Province::select('id')->where('province_id', $provinceId)->value('id')
          )->where(
            'city_id',
            City::select('id')->where('city_id', $cityId)->value('id')
          )->where('barangay_id', $barangayId)->where('street', $street)
            ->where('user_id', object_get($request->user(), 'id'))->exists()
          ) {
            $fail('You are already subscribed to this address.');
          }
        }]
      ],
      [
        'address.required' => 'Please provide at least one address.',
        'province_id.*.required' => 'Please select a province.',
        'city_id.*.required' => 'Please select a city.',
        'barangay_id.*.required' => 'Please select a barangay.'
      ]
    );

    if ($validator->fails()) {
      return response()->json($validator->errors(), 422);
    }

    if ($user = $request->user()) {
      $addresses = collect($request->address)->map(function ($address) {
        return [
          'region_id' => Region::select('id')->where(
            'region_id',
            Province::select('region_id')->where('province_id', $address['province_id'])->value('region_id')
          )->value('id'),
          'province_id' => Province::select('id')->where('province_id', $address['province_id'])->value('id'),
          'city_id' => City::select('id')->where('city_id', $address['city_id'])->value('id'),
          'barangay_id' => $address['barangay_id'],
          'street' => $address['street']
        ];
      });

      try {
        DB::beginTransaction();
        $user->addresses()->createMany($addresses);
        DB::commit();

        return response()->json([
          'message' => 'Addresses subscribed successfully.',
          'addresses' => AddressResource::collection($user->addresses)
        ]);
      } catch (Exception $e) {
        DB::rollBack();
        return response()->json([
          'message' => 'Something went wrong. Please try again later.',
          'error' => $e->getMessage()
        ], 500);
      }
    }

    return response()->json([
      'message' => 'You are not authorized to perform this action.',
    ], 401);
  }

  public function unsubscribeFromAddress(Request $request)
  {
    if ($user = $request->user()) {
      $address = Address::find($request->address_id);
      if ($address) {
        $address->delete();
      }
      return response()->json([
        'message' => 'Address removed successfully.'
      ]);
    }

    return response()->json([
      'message' => 'You are not authorized to perform this action.',
    ], 401);
  }

  public function generateTelegramLink(Request $request)
  {
    if ($user = $request->user()) {
      $telegramLink = $this->createTelegramDeepLink($user);

      return response()->json([
        'link' => $telegramLink
      ]);
    }

    return response()->json([
      'message' => 'You are not authorized to perform this action.',
    ], 401);
  }
}
