<?php

namespace Nfse\Dto;

use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;

/**
 * Classe base para todas as DTOs do pacote.
 *
 * Substitui o antigo `Spatie\DataTransferObject\DataTransferObject` (pacote que
 * exige PHP 8+) por uma implementação própria, compatível com PHP 7.4.
 *
 * Cada subclasse pode declarar:
 *
 *   protected static array $mapFrom = [
 *       'propriedadeAmigavel' => 'chaveOriginalNoXmlOuJson', // aceita dot-notation, ex: '@attributes.Id'
 *   ];
 *
 * O construtor aceita tanto um array associativo (estilo antigo/Spatie) quanto
 * argumentos nomeados (named arguments), da mesma forma que a versão PHP 8.1 do pacote.
 * As chaves podem ser tanto o nome amigável da propriedade quanto a chave "crua"
 * definida em $mapFrom (ex.: 'tipoAmbiente' ou 'tpAmb', ambos funcionam).
 *
 * Propriedades cujo tipo é outra Dto são instanciadas automaticamente a partir
 * de arrays aninhados. Propriedades do tipo array cujo docblock declare
 * `@var AlgumaDto[]` também têm cada item convertido automaticamente.
 */
abstract class Dto
{
    /** @var array<string, array<int, array{name:string, type:?string, nullable:bool, allowsNull:bool, arrayOf:?string}>> */
    private static $reflectionCache = [];

    public function __construct(...$args)
    {
        if (isset($args[0]) && is_array($args[0]) && count($args) === 1) {
            $input = $args[0];
        } else {
            $input = $args;
        }

        $this->hydrate($input);
    }

    private function hydrate(array $input): void
    {
        $properties = self::describeProperties(static::class);
        $mapFrom = property_exists(static::class, 'mapFrom') ? static::$mapFrom : [];

        foreach ($properties as $prop) {
            $name = $prop['name'];
            $value = null;
            $found = false;

            // 1) Chave "amigável" (nome da propriedade) tem prioridade
            if (array_key_exists($name, $input)) {
                $value = $input[$name];
                $found = true;
            } elseif (isset($mapFrom[$name])) {
                // 2) Chave crua declarada em $mapFrom (aceita dot-notation)
                $sourceKey = $mapFrom[$name];

                if (strpos($sourceKey, '.') !== false) {
                    if (self::hasDotNotation($input, $sourceKey)) {
                        $value = self::getDotNotation($input, $sourceKey);
                        $found = true;
                    }
                } elseif (array_key_exists($sourceKey, $input)) {
                    $value = $input[$sourceKey];
                    $found = true;
                }
            }

            if (! $found) {
                continue;
            }

            $this->{$name} = self::castValue($value, $prop);
        }
    }

    /**
     * @param array{name:string, type:?string, nullable:bool, allowsNull:bool, arrayOf:?string} $prop
     * @return mixed
     */
    private static function castValue($value, array $prop)
    {
        if ($value === null) {
            return null;
        }

        $type = $prop['type'];

        // Nested DTO única
        if ($type !== null && is_subclass_of($type, self::class)) {
            if ($value instanceof $type) {
                return $value;
            }
            if (is_array($value)) {
                return new $type($value);
            }

            return $value;
        }

        // Array de DTOs (via docblock @var Algo[])
        if ($type === 'array' && $prop['arrayOf'] !== null && is_array($value)) {
            $itemType = $prop['arrayOf'];

            return array_map(function ($item) use ($itemType) {
                if (is_array($item)) {
                    return new $itemType($item);
                }

                return $item;
            }, $value);
        }

        return $value;
    }

    /**
     * @return array<int, array{name:string, type:?string, nullable:bool, allowsNull:bool, arrayOf:?string}>
     */
    private static function describeProperties(string $class): array
    {
        if (isset(self::$reflectionCache[$class])) {
            return self::$reflectionCache[$class];
        }

        $reflection = new ReflectionClass($class);
        $result = [];

        foreach ($reflection->getProperties(ReflectionProperty::IS_PUBLIC) as $property) {
            if ($property->isStatic()) {
                continue;
            }

            $type = $property->getType();
            $typeName = null;
            $allowsNull = true;

            if ($type instanceof ReflectionNamedType) {
                $typeName = $type->getName();
                $allowsNull = $type->allowsNull();
            }

            $arrayOf = null;
            if ($typeName === 'array') {
                $doc = $property->getDocComment();
                if ($doc && preg_match('/@var\s+([\\\\A-Za-z0-9_]+)\s*\[\]/', $doc, $m)) {
                    $arrayOf = ltrim($m[1], '\\');
                    if (strpos($arrayOf, '\\') === false) {
                        // Assume mesmo namespace da propriedade quando a classe não está totalmente qualificada
                        $arrayOf = $property->getDeclaringClass()->getNamespaceName() . '\\' . $arrayOf;
                    }
                }
            }

            $result[] = [
                'name' => $property->getName(),
                'type' => $typeName,
                'nullable' => $allowsNull,
                'allowsNull' => $allowsNull,
                'arrayOf' => $arrayOf,
            ];
        }

        return self::$reflectionCache[$class] = $result;
    }

    private static function hasDotNotation(array $array, string $key): bool
    {
        $keys = explode('.', $key);
        $current = $array;

        foreach ($keys as $k) {
            if (! is_array($current) || ! array_key_exists($k, $current)) {
                return false;
            }
            $current = $current[$k];
        }

        return true;
    }

    /**
     * @return mixed
     */
    private static function getDotNotation(array $array, string $key)
    {
        $keys = explode('.', $key);
        $current = $array;

        foreach ($keys as $k) {
            $current = $current[$k];
        }

        return $current;
    }

    /**
     * Converte a Dto de volta para array associativo simples (chaves = nomes de propriedade),
     * recursivamente. Útil para depuração e serialização manual.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $out = [];
        foreach (get_object_vars($this) as $key => $value) {
            if ($value instanceof self) {
                $out[$key] = $value->toArray();
            } elseif (is_array($value)) {
                $out[$key] = array_map(function ($item) {
                    return $item instanceof self ? $item->toArray() : $item;
                }, $value);
            } else {
                $out[$key] = $value;
            }
        }

        return $out;
    }
}
