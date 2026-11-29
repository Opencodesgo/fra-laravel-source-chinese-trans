<?php declare(strict_types=1);

/**
 * PhpParser，节点，表达式，Cast，Void_
 */

namespace PhpParser\Node\Expr\Cast;

use PhpParser\Node\Expr\Cast;

class Void_ extends Cast {
    public function getType(): string {
        return 'Expr_Cast_Void';
    }
}
