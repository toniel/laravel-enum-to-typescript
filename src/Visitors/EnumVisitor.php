<?php

namespace Toniel\LaravelEnumToTypeScript\Visitors;

use PhpParser\Node;
use PhpParser\NodeVisitorAbstract;

class EnumVisitor extends NodeVisitorAbstract
{
    private array $enums = [];
    private ?string $namespace = null;

    public function beforeTraverse(array $nodes)
    {
        $this->enums = [];
        $this->namespace = null;
        return null;
    }

    public function enterNode(Node $node)
    {
        if ($node instanceof Node\Stmt\Namespace_) {
            $this->namespace = $node->name->toString();
        } elseif ($node instanceof Node\Stmt\Enum_) {
            $enumName = $node->name->toString();
            $cases = [];
            foreach ($node->stmts as $stmt) {
                if ($stmt instanceof Node\Stmt\EnumCase) {
                    if ($stmt->expr instanceof Node\Scalar\String_) {
                        $cases[$stmt->name->toString()] = $stmt->expr->value;
                    } elseif ($stmt->expr instanceof Node\Scalar\LNumber) {
                        $cases[$stmt->name->toString()] = $stmt->expr->value;
                    }
                }
            }
            
            $this->enums[] = [
                'name' => $enumName,
                'fqn' => $this->namespace ? "{$this->namespace}\\{$enumName}" : $enumName,
                'cases' => $cases,
            ];
        }
        return null;
    }

    public function getEnums(): array
    {
        return $this->enums;
    }
}