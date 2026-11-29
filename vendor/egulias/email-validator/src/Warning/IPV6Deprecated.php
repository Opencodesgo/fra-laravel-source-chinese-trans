<?php
/**
 * Egulias，EmailValidator，警告，IPV6 弃用
 */

namespace Egulias\EmailValidator\Warning;

class IPV6Deprecated extends Warning
{
    public const CODE = 13;

    public function __construct()
    {
        $this->message = 'Deprecated form of IPV6';
        $this->rfcNumber = 5321;
    }
}
