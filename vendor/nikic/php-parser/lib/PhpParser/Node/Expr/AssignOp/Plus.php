<?php declare(strict_types=1);

/**
 * PhpParser，节点，表达式，分配 Op，Plus
 */

namespace PhpParser\Node\Expr\AssignOp;

use PhpParser\Node\Expr\AssignOp;

class Plus extends AssignOp {
    public function getType(): string {
        return 'Expr_AssignOp_Plus';
    }
}
