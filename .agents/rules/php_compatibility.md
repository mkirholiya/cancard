# PHP 7.4 Compatibility Rule

The production server for this repository runs **PHP 7.4**.
All PHP and Blade code written, modified, or recommended in this project MUST be strictly compatible with **PHP 7.4**.

### Strictly Prohibited (PHP 8.0+ Features):
1. **Nullsafe operator** (`?->`): NEVER use `$a?->b`. Use standard ternary or null checks (`isset($a->b) ? $a->b : null` or `$a ? $a->b : null`).
2. **Match expressions** (`match ($x) { ... }`): NEVER use `match`. Use `switch` or `if/elseif/else`.
3. **Named arguments** (`func(name: $val)`): NEVER use named arguments. Use standard positional arguments.
4. **Constructor property promotion** (`public function __construct(public string $x)`): Explicitly declare class properties and assign them inside the constructor.
5. **Union types** (`int|string`) & **Intersection types** (`Foo&Bar`): Use PHPDoc annotations (`@param int|string $x`) instead of type hints.
6. **Attributes** (`#[...]`): Use standard PHPDoc annotations.
7. **Enums** (`enum Status: string`): Use classes with `const` values.
8. **Readonly properties** (`public readonly string $x`): Use standard properties with getters.
9. **`mixed` and `never` typehints**: Prohibited in PHP 7.4. Use PHPDoc.
10. **PHP 8+ standalone functions** without polyfills (`str_contains`, `str_starts_with`, `str_ends_with`): Use Laravel helpers `Str::contains()`, `Str::startsWith()`, `Str::endsWith()` or `strpos()`.
11. **Non-capturing catch blocks** (`catch (Exception)`): Always capture the exception variable (`catch (Exception $e)`).
