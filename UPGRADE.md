# UPGRADE FROM 6.x to 7.0

GusApi
-------
* When a search or report comes back empty and the session is no longer active, `GusApi\Exception\InvalidSessionException` is thrown. Previously searches threw `NotFoundException` and reports returned `[]`. Call `login()` again and repeat the request. The status check makes one extra request for each empty result.

* Error entries returned by GUS now throw exceptions in searches and reports: `NotFoundException` for code 4, `InvalidSessionException` for code 7 and `InvalidServerResponseException` for other codes. If you read `ErrorCode` from the `getFullReport()` result, catch these exceptions instead. `InvalidSessionException` extends `InvalidServerResponseException`, so catch it first if you handle them differently.

* Searches with several identifiers skip "not found" entries and throw `NotFoundException` only when no company was found. The result can contain fewer companies than requested, so compare it with your identifiers if you need all of them.

* A search reply without any entries throws `NotFoundException` instead of returning `[]`.

* `GusApi::logout()` throws `BadMethodCallException` when called before `login()`. After a successful logout the session ID is cleared, so methods that need a session, including `getSessionId()`, throw the same exception until you call `login()` again.

* `GusApi::getBulkReport()` converts the given date to the `Europe/Warsaw` time zone. A date without a time created in a time zone east of Warsaw becomes the previous day, so pass the time zone explicitly: `new DateTimeImmutable('yesterday', new DateTimeZone('Europe/Warsaw'))`.

* `GusApi::dataStatus()` returns midnight in the `Europe/Warsaw` time zone. Previously the result contained the current time of day.

* The `InvalidUserKeyException` message no longer contains the user key.

SoapActionMapper
-------
* Const `SoapActionMapper::NAMESPACE` has been renamed to `SoapActionMapper::BASE_NAMESPACE`.

Response classes
-------
* The public result properties of `LoginResponse`, `LogoutResponse`, `GetValueResponse`, `SearchResponseRaw`, `GetFullReportResponseRaw` and `GetBulkReportResponseRaw` are nullable. Use the getters, which still return a `string` (or `bool` for logout).

# UPGRADE FROM 5.x to 6.0

Installation
------------
Before upgrading this package make sure you are using [PHP 8.0](http://php.net/migration80) or newer as it is required to run version 5.0 of this library.

To upgrade, simply run:
```bash
composer require gusapi/gusapi ^6.0
``` 

Everything should work the same as in versions 5.x - 

GusApi
-------
* The `GusApi::getUserKey` has been removed.

* The `GusApi::setUserKey` has been removed.

* The `GusApi::getResultSearchMessage` has been removed.

ReportTypes
-----
* Const `ReportTypes::REPORT_ACTIVITY_PHYSIC_PERSON` has been removed and replaced by `ReportTypes::REPORT_PERSON`.
* Const `ReportTypes::REPORT_ACTIVITY_PHYSIC_CEIDG` has been removed and replaced by `ReportTypes::REPORT_PERSON_CEIDG`.
* Const `ReportTypes::REPORT_ACTIVITY_PHYSIC_AGRO` has been removed and replaced by `ReportTypes::REPORT_PERSON_AGRO`.
* Const `ReportTypes::REPORT_ACTIVITY_PHYSIC_OTHER_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_OTHER`.
* Const `ReportTypes::REPORT_ACTIVITY_LOCAL_PHYSIC_WKR_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_DELETED_BEFORE_20141108`.
* Const `ReportTypes::REPORT_LOCALS_PHYSIC_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_LOCALS`.
* Const `ReportTypes::REPORT_LOCAL_PHYSIC_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_LOCAL`.
* Const `ReportTypes::REPORT_ACTIVITY_PHYSIC_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_ACTIVITY`.
* Const `ReportTypes::REPORT_ACTIVITY_LOCAL_PHYSIC_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_PERSON_LOCAL_ACTIVITY`.
* Const `ReportTypes::REPORT_PUBLIC_LAW` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION`.
* Const `ReportTypes::REPORT_ACTIVITY_LAW_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION_ACTIVITY`.
* Const `ReportTypes::REPORT_LOCALS_LAW_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION_LOCALS`.
* Const `ReportTypes::REPORT_LOCAL_LAW_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION_LOCAL`.
* Const `ReportTypes::REPORT_ACTIVITY_LOCAL_LAW_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION_LOCAL_ACTIVITY`.
* Const `ReportTypes::REPORT_COMMON_LAW_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_ORGANIZATION_PARTNERS`.
* Const `ReportTypes::REPORT_UNIT_TYPE_PUBLIC` has been removed and replaced by `ReportTypes::REPORT_UNIT_TYPE`.
