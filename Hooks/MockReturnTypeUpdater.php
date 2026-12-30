<?php

namespace Psalm\MockeryPlugin\Hooks;

use PhpParser;
use PhpParser\Node\Arg;
use Psalm\Plugin\EventHandler\AfterMethodCallAnalysisInterface;
use Psalm\Plugin\EventHandler\Event\AfterMethodCallAnalysisEvent;
use Psalm\Type;

final class MockReturnTypeUpdater implements AfterMethodCallAnalysisInterface
{
    /**
     * Called after an expression has been checked
     */
    #[\Override]
    public static function afterMethodCallAnalysis(AfterMethodCallAnalysisEvent $event): void
    {
        $return_type_candidate = $event->getReturnTypeCandidate();
        $expr = $event->getExpr();
        $method_id = $event->getMethodId();
        if (
            $return_type_candidate
            && self::isMockMethod($method_id)
            && isset($expr->args[0])
            && $expr->args[0] instanceof Arg
        ) {
            $first_arg = $expr->args[0]->value;

            $fq_class_name = null;

            if (
                $first_arg instanceof PhpParser\Node\Expr\ClassConstFetch
                && $first_arg->name instanceof PhpParser\Node\Identifier
                && $first_arg->name->name === 'class'
            ) {
                /** @var class-string */
                $fq_class_name = $first_arg->class->getAttribute('resolvedName');
            } elseif (
                $first_arg instanceof PhpParser\Node\Expr\BinaryOp\Concat
                && $first_arg->left instanceof PhpParser\Node\Expr\ClassConstFetch
                && $first_arg->left->name instanceof PhpParser\Node\Identifier
                && $first_arg->left->name->name === 'class'
                && $first_arg->right instanceof PhpParser\Node\Scalar\String_
                && $first_arg->right->value[0] === '['
            ) {
                $left = $first_arg->left;
                /** @var class-string */
                $fq_class_name = $left->class->getAttribute('resolvedName');
            } elseif ($first_arg instanceof PhpParser\Node\Scalar\String_) {
                $value = $first_arg->value;
                if (substr($value, 0, 6) === 'alias:') {
                    $value = substr($value, 6);
                } elseif (substr($first_arg->value, 0, 9) === 'overload:') {
                    $value = substr($value, 9);
                }

                $bracket_position = strpos($value, '[');
                if ($bracket_position !== false) {
                    $fq_class_name = substr($value, 0, $bracket_position);
                } else {
                    $fq_class_name = $value;
                }
            }

            if ($fq_class_name) {
                // Psalm keeps no class storage under a name made by class_alias()
                $mocked_types = [new Type\Atomic\TNamedObject(
                    $event->getCodebase()->classlikes->getUnAliasedName(ltrim($fq_class_name, '\\')),
                )];
            } else {
                $mocked_types = self::getTypesOfMockedObject($event, $first_arg);
            }

            if ($mocked_types) {
                foreach ($return_type_candidate->getAtomicTypes() as $return_atomic_type) {
                    if ($return_atomic_type instanceof Type\Atomic\TNamedObject) {
                        $new_return_type = $return_type_candidate->getBuilder();
                        $new_return_type->removeType($return_atomic_type->getId());

                        $return_atomic_type = $return_atomic_type->setValue('Mockery\MockInterface');
                        foreach ($mocked_types as $mocked_type) {
                            $return_atomic_type = $return_atomic_type->addIntersectionType($mocked_type);
                        }

                        $event->setReturnTypeCandidate($new_return_type->addType($return_atomic_type)->freeze());
                        break;
                    }
                }
            }
        }
    }

    /**
     * The types that a mock of an object has besides MockInterface, more than one for an object with an intersection
     * type
     *
     * @return list<
     *     Type\Atomic\TCallableObject
     *     |Type\Atomic\TIterable
     *     |Type\Atomic\TNamedObject
     *     |Type\Atomic\TObjectWithProperties
     *     |Type\Atomic\TTemplateParam
     * >
     */
    private static function getTypesOfMockedObject(
        AfterMethodCallAnalysisEvent $event,
        PhpParser\Node\Expr $object
    ): array {
        $type = $event->getStatementsSource()->getNodeTypeProvider()->getType($object);

        if ($type === null || count($type->getAtomicTypes()) !== 1) {
            return [];
        }

        $object_type = $type->getSingleAtomic();
        $storage_provider = $event->getCodebase()->classlike_storage_provider;

        if (!$object_type instanceof Type\Atomic\TNamedObject || !$storage_provider->has($object_type->value)) {
            return [];
        }

        $storage = $storage_provider->get($object_type->value);

        // The mock can't extend such a class (a closure is one too), so it only forwards the calls to the object
        if ($storage->is_enum || ($storage->final && !$storage->final_from_docblock)) {
            return [];
        }

        return [$object_type->setIntersectionTypes([]), ...array_values($object_type->getIntersectionTypes())];
    }

    /**
     * @psalm-pure
     */
    private static function isMockMethod(string $method_id): bool
    {
        return $method_id === 'Mockery::mock' || $method_id === 'Mockery::spy';
    }
}
