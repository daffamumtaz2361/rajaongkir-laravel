# Changelog

All notable changes to `RajaongkirLaravel` will be documented in this file.

## Version 2.0

### Breaking Changes
This version migrates from the legacy RajaOngkir API to the new komerce-hosted RajaOngkir API (`rajaongkir.komerce.id`). This is a **major update** with breaking changes.

#### API Migration
- **New Base URL**: Changed from `api.rajaongkir.com` / `pro.rajaongkir.com` to `rajaongkir.komerce.id/api/v1/`
- **Authentication**: API key now sent as HTTP header (`key: YOUR_API_KEY`) instead of request payload parameter
- **Response Structure**: Responses now use `meta` + `data` schema instead of `rajaongkir.status` + `rajaongkir.results`
  - Old: `{ rajaongkir: { status: {...}, results: [...] } }`
  - New: `{ meta: { message, code, status }, data: [...] }`
- **Account Types Deprecated**: Starter/Basic/Pro account types no longer used; single base URL for all accounts

#### Endpoint Changes
- **Province**: `province/` → `destination/province/`
- **City**: `city/?province=X` → `destination/city/:province` (province now a path parameter)
- **District** (formerly Subdistrict): `subdistrict/?city=X` → `destination/district/:city` (city now a path parameter)
- **Domestic Cost**: `cost/` → `calculate/district/domestic-cost/` (origin/destination must be district IDs)
- **International Cost**: `v2/internationalCost/` → `calculate/international-cost/`
- **International Destination**: `v2/internationalDestination/` → `destination/international-destination/` (now supports search/limit/offset)
- **International Origin**: `v2/internationalOrigin/` → `destination/domestic-destination/` (now a search endpoint)
- **Waybill Tracking**: `waybill/` → `track/waybill/` (payload key `waybill` → `awb`)

#### Response Method Changes
- `getQuery()` method removed (not in new API)
- `getStatus()` → `getMeta()` for accessing status information
- `getStatusDescription()` now returns `meta.message` instead of `status.description`
- `CostResponse`: `originDetail()` and `destinationDetail()` removed; use `costs()` and `firstCost()` instead
- `InternationalCostResponse`: `origin()` and `destination()` removed; use `costs()` and `firstCost()` instead

### Migration Guide

#### 1. Update Environment Variables
Update your `.env` file:

```diff
RAJAONGKIR_API_KEY=YOUR_API_KEY
-RAJAONGKIR_ACCOUNT_TYPE=starter
+RAJAONGKIR_BASE_URL=https://rajaongkir.komerce.id/api/v1/
+RAJAONGKIR_TIMEOUT=10

RAJAONGKIR_CACHE_ENABLED=true
RAJAONGKIR_CACHE_DRIVER=file
```

#### 2. Republish Configuration
```bash
php artisan vendor:publish --tag=config --force
```

#### 3. Update City Queries
Cities now require province parameter in the path:

```diff
-$cities = RajaOngkir::city()->get();
-$cities = RajaOngkir::city()->province(11)->get();
+$provinceId = 34;
+$cities = RajaOngkir::city()->get($provinceId);

-$city = RajaOngkir::city()->find(11, 34);
+$city = RajaOngkir::city()->find(34, 11); // (province, city)
```

#### 4. Update District Queries
Districts now require city parameter in the path:

```diff
-$districts = RajaOngkir::district()->city($city_id)->get();
+$districts = RajaOngkir::district()->get($city_id);

-$district = RajaOngkir::district()->find($city_id)->whereID($district_id)->get();
+$district = RajaOngkir::district()->find($city_id, $district_id);
```

#### 5. Update Cost Calculations
Domestic cost now requires district-level origin/destination (not city):

```diff
$parameters = [
-    'origin' => 155,
-    'originType' => 'city',
-    'destination' => 444,
-    'destinationType' => 'city',
-    'weight' => 1300,
-    'courier' => 'jne'
+    'origin' => 59863,        // district ID
+    'destination' => 82807,   // district ID  
+    'weight' => 500,
+    'courier' => 'jne',
+    'price' => 'lowest'       // optional: 'lowest' or 'highest'
];
$costs = RajaOngkir::cost()->get($parameters);
```

For backward compatibility with district-level precision:
```php
// Old subdistrict type → new district type
RajaOngkir::cost()->setDistrictOrigin($origin)->setDistrictDestination($destination);
```

#### 6. Update Waybill Tracking
Waybill payload key changed:

```diff
-$waybill = RajaOngkir::waybill()->find($trackingCode, $courier);
+$waybill = RajaOngkir::waybill()->find($trackingCode, $courier); // now uses 'awb' internally
```

#### 7. Update Response Handling
Adjust how you access response data:

```diff
$response = $costs->response();

// Status checking (unchanged)
if ($response->successfull()) { ... }

// Accessing data
-$results = $response->get(); // array of results
-$origin = $response->originDetail();
-$destination = $response->destinationDetail();
+$results = $response->get(); // array of cost entries
+$costs = $response->costs(); // alias for get()
+$firstCost = $response->firstCost(); // first entry

// Meta information
-$code = $response->getStatusCode();
-$desc = $response->getStatusDescription();
+$code = $response->getStatusCode(); // same
+$message = $response->getStatusDescription(); // now from meta.message
+$meta = $response->getMeta(); // full meta object
```

#### 8. Handle Errors
Error responses now have `data: null` with error info in `meta`:

```php
$response = $costs->response();

if ($response->failed()) {
    $errorMessage = $response->getStatusDescription(); // meta.message
    $errorCode = $response->getStatusCode(); // meta.code
}
```

### Added
- HTTP request timeout configuration via `RAJAONGKIR_TIMEOUT`
- Header-based authentication
- `getMeta()` method for accessing meta information
- `costs()` and `firstCost()` convenience methods on cost responses
- Support for `price` parameter (lowest/highest) in cost calculations
- Search/pagination support for international destinations (`search`, `limit`, `offset`)

### Changed
- Base URL now configurable via `RAJAONGKIR_BASE_URL` environment variable
- API key sent as HTTP header instead of request parameter
- Response structure changed to `meta` + `data` schema
- Error handling now uses `meta.status` and `data: null`
- City and District endpoints now use path parameters instead of query parameters
- `setDistrictOrigin()` and `setDistrictDestination()` now use `district` type internally (was `subdistrict`)

### Deprecated
- Account type configuration (`RAJAONGKIR_ACCOUNT_TYPE`) - no longer required
- `setAccountType()` method - kept for backward compatibility but has no effect
- `originDetail()` and `destinationDetail()` on `CostResponse` - use `costs()` instead
- `origin()` and `destination()` on `InternationalCostResponse` - use `costs()` instead

### Removed
- `getQuery()` method - query information not provided in new API
- Account type routing (starter/basic/pro URLs)
- Legacy `rajaongkir` response wrapper structure

### Notes
- The public `district()` method name remains unchanged for backward compatibility, but internally maps to the new district endpoint (previously called subdistrict)
- The collection's deeper "sub-district" endpoint is intentionally not implemented
- All cache keys remain compatible; existing cached data will expire naturally

## Version 1.0

### Added
- Initial Release
