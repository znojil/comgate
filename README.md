# Znojil Comgate

[![Latest Stable Version](https://img.shields.io/packagist/v/znojil/comgate)](https://packagist.org/packages/znojil/comgate)
[![PHP Version Require](https://img.shields.io/packagist/dependency-v/znojil/comgate/php)](https://packagist.org/packages/znojil/comgate)
[![License](https://img.shields.io/packagist/l/znojil/comgate)](LICENSE)
[![Tests](https://github.com/znojil/comgate/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/znojil/comgate/actions/workflows/tests.yml)

A simple and modern PHP library for communicating with the [Comgate payment gateway API](https://apidoc.comgate.cz/api/post/).

## 🚀 Installation

```bash
composer require znojil/comgate
```

## 📖 Usage

### 1. Client Initialization

```php
use Znojil\Comgate\Client;
use Znojil\Comgate\Config;

$config = new Config(
	merchant: 'YOUR_MERCHANT_ID',
	secret: 'YOUR_SECRET',
	test: false // true for test mode
);

$client = new Client($config);
```

### 2. Creating a Payment

```php
use Znojil\Comgate\DTO\PaymentDTO;
use Znojil\Comgate\Enum\Currency;
use Znojil\Comgate\Request\CreateRequest;

$payment = new PaymentDTO(
	price: 10000, // in cents, 10000 = 100.00 CZK
	curr: Currency::Czk,
	label: 'Order #1234',
	refId: 'order-1234',
	fullName: 'John Doe',
	email: 'john@example.com'
);

$result = $client->send(new CreateRequest($payment));

$result->transId; // AB12-CD34-EF56
$result->redirect; // redirect URL for payment gateway
```

If you prefer to redirect the customer directly to the payment gateway:

```php
use Znojil\Comgate\Request\CreateRedirectRequest;

$redirectUrl = $client->send(new CreateRedirectRequest($payment));
// redirect the customer to $redirectUrl
```

### 3. Checking Payment Status

```php
use Znojil\Comgate\Request\StatusRequest;

$status = $client->send(new StatusRequest('AB12-CD34-EF56'));

$status->transId; // AB12-CD34-EF56
$status->status; // PaymentStatus enum
$status->price; // int (cents)
$status->curr; // Currency enum
```

### 4. Using a Custom HTTP Client

By default the library uses [znojil/http](https://github.com/znojil/http). You can inject your own implementation as the second argument to the `Client` constructor. It must implement the `Znojil\Comgate\Http\Client` interface.

```php
use Znojil\Comgate\Client;
use Znojil\Comgate\Http\Client as ComgateHttpClient;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\UriInterface;

class MyCustomHttpClient implements ComgateHttpClient{
	public function send(string $method, string|UriInterface $uri, array $headers = [], mixed $data = null, array $options = []): ResponseInterface{
		// your implementation
	}
}

$client = new Client($config, new MyCustomHttpClient);
```

Your implementation must return the response for any status code - the library turns error statuses (4xx, 5xx) into its own exceptions, so do not throw on them. `$data` is JSON-encoded when the `Content-Type` header is JSON and form-encoded otherwise (an empty array then means no content); `null` means no content. String keys in `$options` are transport-agnostic options defined by this library - your implementation must honor them and reject any other string key with an exception. This library defines them in the `Znojil\Comgate\Http\Option` enum (e.g. `Option::FollowRedirects` - some requests rely on redirects not being followed automatically). Integer keys are raw `CURLOPT_*` constants - non-cURL implementations must reject them with an exception rather than silently ignore them, so that a consumer never ends up with options that silently don't apply.

### 5. Handling Push Notifications

Comgate sends a push notification (HTTP POST) to your server when a payment status changes. Use `Client::accept()` to authenticate and process it:

```php
use Znojil\Comgate\ServerRequest\PaymentStatusServerRequest;

$status = $client->accept(new PaymentStatusServerRequest);

$status->transId; // AB12-CD34-EF56
$status->status; // PaymentStatus enum
$status->price; // int (cents)
$status->curr; // Currency enum
```

`accept()` automatically validates the `merchant` and `secret` from the request body against your `Config`. If they do not match, an `InvalidArgumentException` is thrown.

You can also inject a PSR-7 `ServerRequestInterface` manually - useful in frameworks that provide it:

```php
$status = $client->accept(new PaymentStatusServerRequest, $psrServerRequest);
```

## ⚠️ Error Handling

The client throws exceptions to help you identify the issue:

- `Znojil\Comgate\Exception\ApiException`: For API-level errors returned by Comgate (e.g. invalid parameters). Contains `code` and `message` from the API response.
- `Znojil\Comgate\Exception\ClientException`: For HTTP client-side errors (4xx).
- `Znojil\Comgate\Exception\ServerException`: For HTTP server-side errors (5xx).
- `Znojil\Comgate\Exception\ResponseException`: For other unsuccessful HTTP responses. It is the base class of all exceptions that carry an API response, so they all provide the raw `responseBody`.
- `Znojil\Comgate\Exception\JsonResponseException`: When a response body is not valid JSON or not a JSON object or array (subtype of `UnexpectedResponseException`).
- `Znojil\Comgate\Exception\UnexpectedResponseException`: When a successful response body does not match the expected shape (e.g. an unknown enum value, a missing or mistyped field). The original error, if any, is available as `getPrevious()`.
- `Znojil\Comgate\Exception\InvalidArgumentException`: For invalid input (e.g. invalid credentials, missing required data).

```php
use Znojil\Comgate\Exception\ApiException;
use Znojil\Comgate\Exception\ClientException;
use Znojil\Comgate\Exception\ServerException;

try{
	$result = $client->send(new CreateRequest($payment));
}catch(ApiException $e){
	echo $e->getMessage(); // error message from Comgate
	echo $e->getCode(); // error code from Comgate
}catch(ServerException $e){
	// Comgate server error (5xx)
}catch(ClientException $e){
	// HTTP client error (4xx)
}
```

> All exceptions thrown by the library implement the `Znojil\Comgate\Exception\Exception` marker interface, so a single catch can cover them all.

## 📄 License

This library is open-source software licensed under the [MIT license](https://choosealicense.com/licenses/mit/).
