<?php
/**
 * Egulias，EmailValidator，警告，IPV6 Max 组
 */

namespace Egulias\EmailValidator\Warning;

class IPV6MaxGroups extends Warning
{
    public const CODE = 75;

    public function __construct()
    {
        $this->message = 'Reached the maximum number of IPV6 groups allowed';
        $this->rfcNumber = 5321;
    }
}
