# Repository Guidelines & Rules

## PHP Version Compatibility
- The production server for this project runs **PHP 7.4**.
- Any code written or modified MUST be strictly compatible with **PHP 7.4**.
- Do NOT use PHP 8+ features such as nullsafe operator (`?->`), `match`, named arguments, constructor property promotion, union types (`type1|type2`), attributes, enums, or non-capturing catch blocks.
- When performing null checks, use standard ternaries (`$object ? $object->property : null`) or `isset()`.
- Use Laravel helpers like `Str::contains()`, `Str::startsWith()`, etc., instead of PHP 8 native functions like `str_contains`.
- Do NOT stage changes (`git add`) without permission.
- Do NOT commit changes without permission.
- Do NOT push changes to branch without permission.
