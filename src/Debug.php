<?php

declare(strict_types=1);

namespace Betterde\Voyager;

use Closure;

class Debug
{
    const FLAG_PUBLIC = 0x0100;
    const FLAG_PROTECTED = 0x0200;
    const FLAG_PRIVATE = 0x0400;
    const FLAG_STATIC = 0x0001;
    const FLAG_RETURN_REFERENCE = 0x0800;

    /**
     * Redefine an existing user-defined function at runtime.
     *
     * @param string $functionName The function to redefine
     * @param Closure|string $closureOrArgs A Closure or argument list string (e.g. '$a, $b')
     * @param string|null $code Code body when $closureOrArgs is a string
     * @param bool|null $returnByReference Whether the function should return by reference
     * @param string|null $docComment Doc comment for the function
     * @return bool
     */
    public static function functionRedefine(
        string $functionName,
        Closure|string $closureOrArgs,
        ?string $code = null,
        ?bool $returnByReference = null,
        ?string $docComment = null,
    ): bool {
        return voyager_function_redefine(
            $functionName,
            $closureOrArgs,
            $closureOrArgs instanceof Closure ? $docComment : $code,
            $returnByReference,
            $closureOrArgs instanceof Closure ? null : $docComment,
        );
    }

    /**
     * Redefine an existing method on a user-defined class at runtime.
     *
     * @param string $className The class containing the method
     * @param string $methodName The method to redefine
     * @param Closure|string $closureOrArgs A Closure or argument list string (e.g. '$a, $b')
     * @param string|null $code Code body when $closureOrArgs is a string
     * @param int $flags Visibility flags (use FLAG_* constants, e.g. FLAG_PUBLIC | FLAG_STATIC)
     * @param string|null $docComment Doc comment for the method
     * @return bool
     */
    public static function methodRedefine(
        string $className,
        string $methodName,
        Closure|string $closureOrArgs,
        ?string $code = null,
        int $flags = 0,
        ?string $docComment = null,
    ): bool {
        if ($closureOrArgs instanceof Closure) {
            return voyager_method_redefine(
                $className,
                $methodName,
                $closureOrArgs,
                $flags ?: null,
                $docComment,
            );
        }

        return voyager_method_redefine(
            $className,
            $methodName,
            $closureOrArgs,
            $code,
            $flags ?: null,
            $docComment,
        );
    }
}
