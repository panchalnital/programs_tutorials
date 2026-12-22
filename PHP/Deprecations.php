## PHP Deprecated Features List

A deprecated feature still works temporarily but produces an `E_DEPRECATED` warning and may be removed in a future PHP version.

### PHP 8.5

* Backtick execution operator: `` `command` `` — use `shell_exec()`.
* Non-canonical casts:

  * `(boolean)` → `(bool)`
  * `(integer)` → `(int)`
  * `(double)` → `(float)`
  * `(binary)` → `(string)`
* Semicolon after `case` instead of a colon.
* Returning `null` from `__debugInfo()`.
* `__sleep()` and `__wakeup()` are soft-deprecated; use `__serialize()` and `__unserialize()`.
* Using `null` as an array key.
* Incrementing non-numeric strings; use `str_increment()`.
* `curl_close()` and `curl_share_close()`.
* `finfo_close()`, `imagedestroy()` and `xml_parser_free()`.
* `mysqli_execute()` alias; use `mysqli_stmt_execute()`.
* `socket_set_timeout()` alias; use `stream_set_timeout()`.
* `SplObjectStorage::attach()`, `detach()` and `contains()`.
* Local `$http_response_header`; use `http_get_last_response_headers()`.
* PDO driver-specific constants on the base `PDO` class.

[Official PHP 8.5 deprecations](https://www.php.net/manual/en/migration85.deprecated.php)

### PHP 8.4

* Implicitly nullable typed parameters:

```php
// Deprecated
function save(User $user = null) {}

// Correct
function save(?User $user = null) {}
```

* Optional parameter before a required parameter.
* Using `_` as a class name.
* `trigger_error($message, E_USER_ERROR)`.
* `E_STRICT`.
* Raising zero to a negative power.
* `mysqli_ping()`, `mysqli_kill()` and `mysqli_refresh()`.
* `lcg_value()`; use `Random\Randomizer::getFloat()`.
* `ReflectionMethod` constructor with one argument.
* Default CSV escape parameter; pass it explicitly.
* `xml_set_object()`.
* `SOAP_FUNCTIONS_ALL`.

[Official PHP 8.4 deprecations](https://www.php.net/manual/en/migration84.deprecated.php)

### PHP 8.3

* Incrementing empty or non-alphanumeric strings.
* Decrementing empty or non-numeric strings.
* Calling `get_class()` or `get_parent_class()` without an argument.
* Static calls to `FFI::cast()`, `FFI::new()` and `FFI::type()`.
* `assert_options()` and `ASSERT_*` constants.
* `MT_RAND_PHP`.
* Negative width passed to `mb_strimwidth()`.
* Calling `ReflectionProperty::setValue()` with only one argument.
* Disabling SQLite exceptions using `SQLite3::enableExceptions(false)`.

[Official PHP 8.3 deprecations](https://www.php.net/manual/en/migration83.deprecated.php)

### PHP 8.2

* Creating dynamic object properties:

```php
class User
{
    public string $name;
}

$user = new User();

// Deprecated because email isn't declared
$user->email = 'user@example.com';
```

* `"${variable}"` string interpolation; use `"{$variable}"`.
* Relative callables such as `"self::method"`.
* `utf8_encode()` and `utf8_decode()`.
* MBString pseudo-encodings such as `HTML-ENTITIES`, `Base64` and `Uuencode`.

[Official PHP 8.2 deprecations](https://www.php.net/manual/en/migration82.deprecated.php)

### PHP 8.1

* Passing `null` to a non-nullable built-in function parameter.
* Implicit float-to-integer conversion that loses precision.
* Implementing `Serializable` without `__serialize()` and `__unserialize()`.
* Accessing static properties or methods directly through a trait.
* Creating an array automatically from `false`.
* Passing non-string values to `ctype_*()` functions.
* `strftime()`, `gmstrftime()` and `strptime()`.
* `date_sunrise()` and `date_sunset()`.
* `FILTER_SANITIZE_STRING`.
* `mhash_*()` functions.
* Array-pointer functions such as `current()` or `reset()` on objects.
* `PDO::FETCH_SERIALIZE`.

[Official PHP 8.1 deprecations](https://www.php.net/manual/en/migration81.deprecated.php)

### PHP 8.0

* Required parameter after an optional parameter:

```php
// Deprecated
function create($options = [], $name) {}

// Correct
function create($options, $name) {}
```

* Boolean-returning comparison callbacks in sorting functions.
* Procedural ZIP functions; use `ZipArchive`.
* `ReflectionParameter::getClass()`, `isArray()` and `isCallable()`.
* `libxml_disable_entity_loader()`.
* Old PostgreSQL function aliases such as `pg_numrows()` and `pg_errormessage()`.

[Official PHP 8.0 deprecations](https://www.php.net/manual/en/migration80.deprecated.php)

### PHP 7.4

* Nested ternary expressions without parentheses.
* Array/string offsets using curly braces: `$value{0}`.
* `(real)` cast and `is_real()`.
* `array_key_exists()` on objects.
* Reversed `implode()` parameter order.
* `money_format()`.
* `get_magic_quotes_gpc()` and `get_magic_quotes_runtime()`.
* `convert_cyr_string()`.
* Reflection `export()` methods.
* `allow_url_include`.

[Official PHP 7.4 deprecations](https://www.php.net/manual/en/migration74.deprecated.php)

To display deprecated warnings during development:

```php
error_reporting(E_ALL);
ini_set('display_errors', '1');
```

Do not enable `display_errors` in production; log errors instead.
 Historical Deprecations (PHP 7.x)Many features deprecated during the PHP 7 life cycle have been completely removed in modern PHP 8+ environments but are notable when upgrading legacy codebases:PHP 4-Style Constructors: Defining a constructor method with the exact same name as the class is deprecated. __construct() must be used instead.Magic Autoloading: The global __autoload() magic function is deprecated in favor of spl_autoload_register().Inline Code Execution: The create_function() routine is deprecated due to inherent security vulnerabilities. Regular anonymous functions or arrow functions should be used.The each() Function: Deprecated due to poor performance compared to standard foreach loops. [1] (https://www.php.net/manual/en/migration70.deprecated.php), [2] (https://www.php.net/manual/en/migration72.deprecated.php)