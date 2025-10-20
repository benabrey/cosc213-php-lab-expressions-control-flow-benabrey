## Equality in PHP: `==` vs `===`

Use `===` (strict equality) when you want to compare both **value and type**. This avoids unexpected behavior caused by PHP's type juggling.

Example:
```php
$x = "0";
var_dump($x == false);  // true
var_dump($x === false); // false
