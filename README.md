PHP GUS API library
===================
[![Packagist](https://img.shields.io/packagist/l/gusapi/gusapi.svg)](https://packagist.org/packages/gusapi/gusapi)
[![Build Status](https://travis-ci.org/johnzuk/GusApi.svg?branch=master)](https://travis-ci.org/johnzuk/GusApi)
[![Codecov](https://img.shields.io/codecov/c/github/johnzuk/GusApi/master.svg)](https://codecov.io/gh/johnzuk/GusApi)
[![Packagist](https://img.shields.io/packagist/v/gusapi/gusapi.svg)](https://packagist.org/packages/gusapi/gusapi)
[![Packagist](https://img.shields.io/packagist/dt/gusapi/gusapi.svg)](https://packagist.org/packages/gusapi/gusapi)
[![StyleCI](https://styleci.io/repos/30836493/shield?branch=master)](https://styleci.io/repos/30836493)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/johnzuk/GusApi/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/johnzuk/GusApi/?branch=master)

PHP GUS API is an object-oriented library to get information from [REGON site](https://api.stat.gov.pl/Home/RegonApi) based on **official** REGON SOAP API.
Official GUS docs [here](https://api.stat.gov.pl/Home/RegonApi).

Installation
======================
This library uses [Composer](https://packagist.org/packages/gusapi/gusapi), just type in:
```bash
composer require gusapi/gusapi
```

This installs the latest stable release (6.x). Version 7.x is under development on the `master` branch. To try it before the release:
```bash
composer require gusapi/gusapi:dev-master
```

Supported Versions
==================
| Version | PHP version | BIR service version                   | Support                          | Doc  |
|---------|-------------|---------------------------------------|----------------------------------|------|
| 7.x     | >= 8.1      | BIR1.2                                | In development                   | [Doc](https://github.com/johnzuk/GusApi/blob/master/README.md)|
| 6.x     | >= 8.0 (>= 8.1 since 6.3.2) | BIR1.1, BIR1.2 since 6.3.0 | Support ends on April 1, 2023    | [Doc](https://github.com/johnzuk/GusApi/blob/6.3.2/README.md)|
| 5.x     | >= 7.1      | BIR1.1 (available since May 2019)     | Support ends on December 1, 2020 | [Doc](https://github.com/johnzuk/GusApi/blob/5.0.0/README.md)|

If you use PHP 8.0, see the [documentation for 6.x](https://github.com/johnzuk/GusApi/blob/6.3.2/README.md). For PHP 7.x, see the [documentation for 5.x](https://github.com/johnzuk/GusApi/blob/5.0.0/README.md).

Upgrade from 6.x to 7.x
=========================
The main changes in 7.x:

* Error entries returned by GUS throw exceptions instead of being returned as report data.
* An empty result with an inactive session throws `InvalidSessionException`.
* Searches with several identifiers return the companies that were found and throw `NotFoundException` only when there are none.
* `logout()` requires an active login and clears the session ID when it succeeds.
* `getBulkReport()` converts the given date to the `Europe/Warsaw` time zone, which can change the calendar day.
* `Builder` accepts custom SOAP options and a socket timeout.

For more information see [UPGRADE.md](UPGRADE.md).

Example for 7.x
======================
See file [examples/readmeExample.php](examples/readmeExample.php).

```php

require_once '../vendor/autoload.php';

use GusApi\Exception\InvalidUserKeyException;
use GusApi\Exception\NotFoundException;
use GusApi\GusApi;
use GusApi\ReportTypes;
use GusApi\BulkReportTypes;

try {
    $gus = new GusApi('your api key here');
    //for development server use:
    //$gus = new GusApi('abcde12345abcde12345', 'dev');

    $nipToCheck = 'xxxxxxxxxx'; //change to valid nip value
    $gus->login();

    $gusReports = $gus->getByNip($nipToCheck);

    var_dump($gus->dataStatus());
    var_dump($gus->getBulkReport(
        new DateTimeImmutable('2019-05-31'),
        BulkReportTypes::REPORT_DELETED_LOCAL_UNITS
    ));

    foreach ($gusReports as $gusReport) {
        //you can change report type to other one
        $reportType = ReportTypes::REPORT_PERSON;
        echo $gusReport->getName();
        echo 'Address: ' . $gusReport->getStreet() . ' ' . $gusReport->getPropertyNumber() . '/' . $gusReport->getApartmentNumber();

        $fullReport = $gus->getFullReport($gusReport, $reportType);
        var_dump($fullReport);
    }
} catch (InvalidUserKeyException $e) {
    echo 'Bad user key';
} catch (NotFoundException $e) {
    echo 'No data found <br>';
    echo 'For more information read server message below: <br>';
    echo sprintf(
        "StatusSesji:%s\nKomunikatKod:%s\nKomunikatTresc:%s\n",
        $gus->getSessionStatus(),
        $gus->getMessageCode(),
        $gus->getMessage()
    );
} catch (SoapFault $e) {
    echo 'Connection or SOAP error: ' . $e->getMessage();
}

```

Error handling
======================
Searches and reports can throw these exceptions:

| Exception | Reason |
|-----------|--------|
| `GusApi\Exception\NotFoundException` | No data was found |
| `GusApi\Exception\InvalidSessionException` | The session is no longer active; call `login()` and repeat the request |
| `GusApi\Exception\InvalidServerResponseException` | GUS returned another error |
| `BadMethodCallException` | `login()` has not been called, or the session was closed with `logout()` |
| `SoapFault` | Connection or SOAP error |

`InvalidSessionException` extends `InvalidServerResponseException`, so catch it first if you handle them differently.

Timeouts and other SOAP options
======================
Pass extra [`SoapClient` options](https://www.php.net/manual/en/soapclient.construct.php) and the number of seconds to wait for data from the server to the `Builder`:

```php
use GusApi\Client\Builder;
use GusApi\GusApi;

$gus = new GusApi('your api key here', 'prod', new Builder(
    'prod',
    soapOptions: ['connection_timeout' => 5],
    socketTimeout: 10
));
```

`connection_timeout` limits only the connection to the service. Without `socketTimeout`, the `default_socket_timeout` ini setting (60 seconds by default) limits the wait for a response.
                        
## Stargazers over time
[![Stargazers over time](https://starchart.cc/johnzuk/GusApi.svg?variant=light)](https://starchart.cc/johnzuk/GusApi)
                    
